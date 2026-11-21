import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, readFileSync, realpathSync, rmSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { tmpdir } from 'node:os';
import { Sandbox, paths } from './coord05-files.mjs';
import { fixtureProposal } from './coord05-fixture.mjs';
import { assemble, inputsHash, pilot, validateProposal } from './coord05-pilot.mjs';
import { hashValue, PilotStore } from './coord05-store.mjs';

const baseSha = 'a'.repeat(40);
function fixture(t, assignments) {
  const root = realpathSync.native(mkdtempSync(join(tmpdir(), 'coord05-test-')));
  const checkout = join(root, 'checkout');
  const outside = join(root, 'outside');
  mkdirSync(checkout);
  mkdirSync(outside);
  const sentinel = join(checkout, 'sentinel.txt');
  writeFileSync(sentinel, 'original');
  const sandbox = new Sandbox(checkout, outside);
  const file = join(outside, 'coord05.sqlite');
  const store = new PilotStore(file);
  const connections = [store];
  const review = store.plan('test-coord05', baseSha, inputsHash, assignments);
  t.after(() => {
    for (const connection of connections) connection.close();
    rmSync(root, { recursive: true });
  });
  return { root, checkout, outside, sentinel, sandbox, file, store, review, connect: () => {
    const peer = new PilotStore(file);
    connections.push(peer);
    return peer;
  } };
}

test('dos conexiones excluyen alias Windows y Database espera a Backend', async t => {
  const { store, review, connect } = fixture(t, { ...paths, backend: 'RENDER-ORDER.MJS' });
  const peer = connect();
  const front = store.claim(review, 'frontend');
  assert.ok(front);
  assert.equal(peer.claim(review, 'frontend'), null);
  assert.equal(peer.claim(review, 'backend'), null);
  assert.equal(peer.claim(review, 'database'), null);
  const payload = await validateProposal(front, fixtureProposal('frontend'));
  assert.throws(() => peer.acceptArtifact(front, { ...payload, base_sha: 'incorrecto' }), /reserva/);
  assert.throws(() => peer.acceptArtifact(front, { ...payload, path: paths.backend }), /reserva/);
  assert.equal(store.acceptArtifact(front, payload), true);
  assert.ok(peer.claim(review, 'backend'));
});

test('recuperación tras reabrir conserva reserva e intento y rechaza duplicados', async t => {
  const { store, review, connect } = fixture(t);
  const job = store.claim(review, 'backend');
  const payload = await validateProposal(job, fixtureProposal('backend'));
  assert.equal(store.recover(review, 'backend'), false);
  assert.ok(store.stage(job, payload, 123));
  assert.ok(store.block(job, 'resultado_incierto'));
  const restarted = connect();
  assert.equal(restarted.claim(review, 'backend'), null);
  assert.equal(restarted.retry(review, 'backend'), false);
  assert.equal(restarted.get('SELECT count(*) AS n FROM reservations').n, 1);
  assert.equal(restarted.acceptArtifact(job, { ...payload, text: 'otro' }, true), false);
  assert.equal(restarted.recover(review, 'backend'), true);
  assert.equal(store.recover(review, 'backend'), false);
  const database = restarted.claim(review, 'database');
  assert.equal(database.attempt.input_hash, hashValue(payload));
  assert.equal(restarted.get('SELECT count(*) AS n FROM attempts WHERE task_id=?', job.task.id).n, 1);
});

test('reintento de fallo confirmado rechaza una entrega tardía del escritor anterior', async t => {
  const { store, review } = fixture(t);
  const first = store.claim(review, 'frontend');
  assert.ok(store.confirmFailure(first));
  assert.ok(store.retry(review, 'frontend'));
  const next = store.claim(review, 'frontend');
  assert.equal(next.attempt.generation, first.attempt.generation + 1);
  assert.equal(store.acceptArtifact(first, await validateProposal(first, fixtureProposal('frontend'))), false);
  assert.ok(store.acceptArtifact(next, await validateProposal(next, fixtureProposal('frontend'))));
});

test('el proceso de propuestas no tiene permiso de escritura sobre el checkout de prueba', t => {
  const { outside, sentinel } = fixture(t);
  assert.throws(() => execFileSync(process.execPath,
    ['--permission', '-e', "require('fs').writeFileSync(process.argv[1], 'intrusion')", sentinel],
    { cwd: outside, stdio: ['ignore', 'pipe', 'pipe'], windowsHide: true }),
  error => String(error.stderr).includes('ERR_ACCESS_DENIED'));
  assert.equal(readFileSync(sentinel, 'utf8'), 'original');
});

test('una propuesta SQL incompatible bloquea el candidato antes de QA', async t => {
  const { store, review } = fixture(t);
  for (const role of ['frontend', 'backend', 'database']) {
    const job = store.claim(review, role);
    const input = role === 'database' ? JSON.parse(job.dependencies[0].payload).example : null;
    const text = fixtureProposal(role, input);
    const proposed = role === 'database' ? text.replace('avance INT', 'avance VARCHAR(10)') : text;
    assert.ok(store.acceptArtifact(job, await validateProposal(job, proposed)));
  }
  await assert.rejects(assemble(store, review), /SQL difiere del contrato/);
  assert.equal(store.candidate(review), undefined);
  assert.equal(store.claim(review, 'qa'), null);
});

test('piloto local: paralelismo, integración QA, aprobación exacta e integridad', async t => {
  const { store, review, sandbox, sentinel } = fixture(t);
  const { output, report } = await pilot(store, sandbox, review);
  assert.equal(report.evidence.presentation, 'Pedido 42: terminado (100%)');
  assert.equal(report.evidence.sql, 'texto_verificado');
  assert.equal(readFileSync(sentinel, 'utf8'), 'original');
  const events = store.all('SELECT kind,payload FROM events ORDER BY seq');
  const starts = events.flatMap((event, index) => event.kind === 'worker_started' ? [index] : []);
  assert.equal(starts.length, 3);
  assert.ok(starts[1] < events.findIndex(event => event.kind === 'artifact_ready'));
  assert.ok(starts[2] > events.findIndex(event => event.kind === 'dependency_ready'));
  assert.equal(new Set(events.filter(event => event.kind === 'worker_started').map(event => JSON.parse(event.payload).pid)).size, 3);
  assert.equal(store.get('SELECT count(*) AS n FROM receipts').n, 1);
  assert.equal(store.claim(review, 'qa'), null);
  assert.equal(store.get('SELECT count(*) AS n FROM approvals').n, 0);
  assert.equal(JSON.parse(sandbox.read(output, 'candidate.json')).candidate_hash, report.candidate_hash);
  assert.match(sandbox.read(output, 'orders-proposal.sql.patch'), /CREATE TABLE pedidos_ficticios/);
  const resumed = await pilot(store, sandbox, review);
  assert.equal(resumed.report.candidate_hash, report.candidate_hash);
  assert.equal(store.get("SELECT count(*) AS n FROM events WHERE kind='worker_started'").n, 3);
  assert.equal(store.get('SELECT count(*) AS n FROM receipts').n, 1);
  const { manifest } = await assemble(store, review);
  assert.throws(() => store.approve(review, 'b'.repeat(40), report.candidate_hash, 'test', manifest), /aprobación/);
  assert.throws(() => store.approve(review, baseSha, 'b'.repeat(64), 'test', manifest), /aprobación/);
  assert.throws(() => store.approve(review, baseSha, report.candidate_hash, 'test', { ...manifest, files: [] }), /aprobación/);
  assert.ok(store.approve(review, baseSha, report.candidate_hash, 'test', manifest));
  assert.equal(store.approve(review, baseSha, report.candidate_hash, 'test', manifest), false);
  assert.equal(store.get('SELECT count(*) AS n FROM approvals').n, 1);
  store.write("UPDATE artifacts SET payload=json_set(payload,'$.text',?) WHERE task_id=?", 'alterado\n', store.task(review, 'database').id);
  await assert.rejects(assemble(store, review), /incompatible/);
  assert.throws(() => store.approve(review, baseSha, report.candidate_hash, 'test', manifest), /íntegro/);
  assert.deepEqual(store.all('PRAGMA foreign_key_check'), []);
});
