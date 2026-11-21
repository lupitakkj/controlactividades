import assert from 'node:assert/strict';
import { mkdtempSync, realpathSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import test from 'node:test';
import { Sandbox } from './coord05-files.mjs';
import { fixtureProposal } from './coord05-fixture.mjs';
import { assemble, inputsHash, validateProposal } from './coord05-pilot.mjs';
import { SequentialStore } from './coord05-sequential-store.mjs';
import { exportCandidate, sequentialStep } from './coord05-sequential-pilot.mjs';

const sha = 'a'.repeat(40);
function fixture(t) {
  const root = realpathSync.native(mkdtempSync(join(tmpdir(), 'coord05-sequential-test-')));
  const file = join(root, 'scheduler.sqlite');
  const openStores = new Set();
  const open = () => {
    const db = new SequentialStore(file);
    openStores.add(db);
    return db;
  };
  const close = db => {
    db.close();
    openStores.delete(db);
  };
  t.after(() => {
    for (const db of openStores) close(db);
    rmSync(root, { recursive: true });
  });
  return { open, close, sandbox: new Sandbox(process.cwd(), root) };
}

test('dos folios avanzan sin solapamiento y QA recibe un solo paquete y acuse', async t => {
  const { open, sandbox } = fixture(t);
  const a = open();
  const b = open();
  const reviews = ['uno', 'dos'].map(folio => a.plan(folio, sha, inputsHash));
  assert.deepEqual(a.plan('uno', sha, inputsHash), reviews[0]);
  const sequence = [];
  for (;;) {
    const step = await sequentialStep(sequence.length % 2 ? b : a, sandbox, sha);
    if (!step) break;
    sequence.push(step);
  }
  assert.deepEqual(sequence.map(step => step.folio), ['uno', 'dos', 'uno', 'dos', 'uno', 'dos', 'uno', 'dos']);
  assert.deepEqual(sequence.map(step => step.role), ['frontend','frontend','backend','backend','database','database','qa','qa']);
  const lifecycle = a.all("SELECT kind,attempt_id FROM events WHERE kind IN ('sending','slot_reconciled') ORDER BY seq");
  assert.equal(lifecycle.length, 16);
  for (let i = 0; i < lifecycle.length; i += 2) {
    assert.equal(lifecycle[i].kind, 'sending');
    assert.deepEqual({ ...lifecycle[i + 1] }, { kind: 'slot_reconciled', attempt_id: lifecycle[i].attempt_id });
  }
  for (const review of reviews) {
    const candidate = a.candidate(review);
    assert.equal(a.get('SELECT count(*) AS n FROM receipts WHERE review_id=?', review.id).n, 1);
    assert.equal(a.get("SELECT count(*) AS n FROM events WHERE review_id=? AND kind='qa_ready'", review.id).n, 1);
    const { manifest } = await assemble(a, review);
    assert.equal(a.publish(review, manifest).digest, candidate.digest);
    assert.throws(() => a.approve(review, 'b'.repeat(40), candidate.digest, 'fixture', manifest), /íntegro/);
    assert.throws(() => a.approve(review, sha, 'b'.repeat(64), 'fixture', manifest), /íntegro/);
    assert.ok(await exportCandidate(a, sandbox, review));
  }
  assert.equal(a.get('SELECT count(*) AS n FROM approvals').n, 0);
  assert.deepEqual(a.all('PRAGMA foreign_key_check'), []);
});

test('las llegadas nuevas no adelantan a un folio elegible ya atendido', async t => {
  const { open, sandbox } = fixture(t);
  const store = open();
  store.plan('antiguo', sha, inputsHash);
  assert.equal((await sequentialStep(store, sandbox, sha)).folio, 'antiguo');
  store.plan('nuevo-uno', sha, inputsHash);
  store.plan('nuevo-dos', sha, inputsHash);
  assert.equal((await sequentialStep(store, sandbox, sha)).folio, 'antiguo');
  assert.equal((await sequentialStep(store, sandbox, sha)).folio, 'nuevo-uno');
  assert.equal((await sequentialStep(store, sandbox, sha)).folio, 'nuevo-dos');
});

test('un envío incierto conserva cupo y reserva después de reiniciar', async t => {
  const { open, close } = fixture(t);
  const a = open();
  const review = a.plan('bloqueado', sha, inputsHash);
  a.plan('otro', sha, inputsHash);
  const ids = a.identities();
  assert.equal(new Set(ids.map(x => x.thread_id)).size, 4);
  const job = a.claimNext();
  assert.ok(a.begin(job));
  assert.equal(a.begin(job), false);
  close(a);
  const b = open();
  assert.deepEqual(b.identities(), ids);
  assert.equal(b.slot().phase, 'sending');
  assert.equal(b.claimNext(), null);
  assert.equal(b.cancelUndispatched(job.attempt.id), false);
  assert.throws(() => b.finish(job), /reconciliación/);
  assert.equal(b.reconcile(job.attempt.id), false);
  assert.equal(b.retry(review, job.task.role), false);
  assert.equal(b.get('SELECT count(*) AS n FROM reservations').n, 1);
});

test('reconcilia un resultado guardado sin reenviar y permite cancelar solo antes del envío', async t => {
  const { open, close } = fixture(t);
  const a = open();
  const review = a.plan('recuperar', sha, inputsHash);
  const first = a.claimNext();
  assert.equal(a.cancelUndispatched('otro-id'), false);
  assert.equal(a.cancelUndispatched(first.attempt.id), true);
  assert.equal(a.begin(first), false);
  assert.equal(a.retry(review, first.task.role), true);
  const job = a.claimNext();
  assert.notEqual(job.attempt.id, first.attempt.id);
  assert.ok(a.begin(job));
  const payload = await validateProposal(job, fixtureProposal(job.task.role));
  assert.ok(a.terminal(job, 'completed', payload));
  assert.equal(a.terminal(job, 'completed', payload), false);
  close(a);
  const b = open();
  assert.equal(b.claimNext(), null);
  assert.equal(b.cancelUndispatched(job.attempt.id), false);
  assert.equal(b.reconcile('otro-id'), false);
  assert.equal(b.reconcile(job.attempt.id), true);
  assert.equal(b.reconcile(job.attempt.id), false);
  assert.equal(b.slot().phase, 'idle');
  assert.equal(b.artifacts(review).length, 1);
  assert.equal(b.get("SELECT count(*) AS n FROM events WHERE kind='sending'").n, 1);
});
