import assert from 'node:assert/strict';
import test from 'node:test';
import { mkdtempSync, rmSync } from 'node:fs';
import { join } from 'node:path';
import { tmpdir } from 'node:os';
import { checks, digest, findings, ranges, specialists, validate } from './coord04-contract.mjs';
import { ReviewStore } from './coord04-store.mjs';

function fixture(t) {
  const dir = mkdtempSync(join(tmpdir(), 'rijaya-coord04-test-'));
  const path = join(dir, 'test.sqlite');
  const db = new ReviewStore(path);
  const peer = new ReviewStore(path);
  t.after(() => {
    db.close();
    peer.close();
    rmSync(dir, { recursive: true });
  });
  return { db, peer, review: db.create('review-a', 'sha-a', 'context-a') };
}

function claim(db, review, role) {
  const job = db.claim(review, role);
  assert.ok(job);
  const chat = db.session(role) ?? db.saveSession(role, 'thread-' + role, 'profile-' + role);
  db.setTurn(job, chat, 'turn-' + job.attempt.attempt_id);
  return job;
}

function identity(job) {
  return { review_id: job.review.review_id, source_sha: job.review.source_sha,
    contract_version: job.review.contract_version, message_id: job.message.message_id, role: job.message.role };
}

function report(job) {
  const role = job.message.role;
  const [path, line] = ranges[role][0];
  return { ...identity(job), evidence: findings[role].map(finding => ({ finding, path, line })) };
}

function databaseReport(job) {
  return { ...identity(job), evidence: [
    { finding: 'relacion_control_y_partidas', path: 'app/Models/Pedido.php', line: 66 },
    { finding: 'relacion_control_y_partidas', path: 'app/Models/Pedido.php', line: 120 },
    { finding: 'fecha_cast', path: 'app/Models/Pedido.php', line: 35 },
    { finding: 'almacen_filtra_fecha', path: 'app/Http/Controllers/AlmacenSalidaController.php', line: 58 },
    { finding: 'consulta_eager_loading', path: 'app/Http/Controllers/ControlOperativoController.php', line: 22 },
  ] };
}

for (const role of ['frontend', 'backend']) {
  test(`contrato ${role}: conserva informes existentes y exige hallazgos y citas válidas`, t => {
    const { db, review } = fixture(t);
    const job = claim(db, review, role);
    const payload = report(job);
    const verify = data => validate(review, job.message, null, data);
    assert.deepEqual(verify(payload), payload);
    const extra = { ...payload.evidence[0], line: payload.evidence[0].line + 1 };
    assert.equal(verify({ ...payload, evidence: [...payload.evidence, extra] }).evidence.length, 4);
    for (const evidence of [
      payload.evidence.slice(1),
      [...payload.evidence, { ...extra, finding: 'desconocido' }],
      [...payload.evidence, { ...extra, line: -1 }],
      [...payload.evidence, { ...payload.evidence[0] }],
      [...payload.evidence, null],
    ]) {
      assert.throws(() => verify({ ...payload, evidence }), /Evidencia incompleta/);
    }
  });
}

test('contrato database: cinco citas conservadas y hash estable con identidad estricta', t => {
  const { db, review } = fixture(t);
  const job = claim(db, review, 'database');
  const payload = databaseReport(job);
  const verify = data => validate(review, job.message, null, data);
  const canonical = verify(payload);
  assert.deepEqual(canonical, payload);
  assert.deepEqual(verify({ ...payload, evidence: payload.evidence.toReversed() }), canonical);
  assert.equal(digest(verify({ ...payload, evidence: payload.evidence.toReversed() })), digest(canonical));
  for (const field of ['review_id', 'source_sha', 'contract_version', 'message_id', 'role']) {
    assert.throws(() => verify({ ...payload, [field]: 'distinto' }), /no coincide/);
  }
});

test('barrera por revisión, concurrencia limitada y un único acuse de QA', t => {
  const { db, peer, review } = fixture(t);
  const other = peer.create('review-b', 'sha-b', 'context-b');
  const front = claim(db, review, 'frontend');
  const back = claim(peer, review, 'backend');
  assert.equal(peer.claim(other, 'frontend'), null);
  assert.equal(db.claim(review, 'database'), null);
  assert.equal(db.claim(review, 'qa'), null);
  assert.throws(() => peer.accept(front, { ...report(front), review_id: other.review_id }), /no coincide/);
  assert.throws(() => db.create(review.folio, 'otro-sha', 'context-a'), /otro contexto/);
  assert.equal(db.accept(front, report(front)), true);
  const dbOther = claim(peer, other, 'database');
  assert.equal(peer.accept(dbOther, report(dbOther)), true);
  assert.equal(peer.accept(back, report(back)), true);
  assert.equal(db.packet(review), undefined);
  const database = claim(db, review, 'database');
  db.event(review, 'server_exit', database.attempt, 'instancia-db', { pid: 110, code: 0 });
  db.setState(database, 'blocked');
  assert.equal(peer.retry(review, 'database'), false);
  const recovered = peer.recovery(review, 'database');
  assert.equal(recovered.attempt.attempt_id, database.attempt.attempt_id);
  assert.equal(db.recovery(review, 'database'), null);
  const original = databaseReport(database);
  assert.equal(peer.accept(recovered, original), true);
  assert.equal(db.accept(recovered, original), false);
  assert.equal(db.recovery(review, 'database'), null);
  assert.equal(db.summary(review).turns.filter(turn => turn.role === 'database').length, 1);
  const packet = db.packet(review);
  assert.deepEqual(packet.reports.map(row => row.role), specialists);
  assert.ok(packet.reports.every(row => row.report.review_id === review.review_id));
  assert.deepEqual(packet.reports[2].report, original);
  assert.equal(packet.reports[2].digest, digest(original));
  assert.equal(db.get('SELECT count(*) AS n FROM packages WHERE review_id=?', review.review_id).n, 1);
  assert.equal(db.packet(other), undefined);
  const qa = claim(peer, review, 'qa');
  const ack = { ...identity(qa), package_hash: packet.digest, verdict: 'criterios_distintos',
    ...Object.fromEntries(packet.reports.map(row => [row.role + '_hash', row.digest])),
    checks: Object.fromEntries(checks.map(name => [name, { por_estado: true, por_fecha: false, por_avance: false }])),
  };
  assert.throws(() => db.accept(qa, { ...ack, database_hash: 'wrong' }), /Acuse QA/);
  assert.throws(() => db.accept(qa, { ...ack, package_hash: 'wrong' }), /Acuse QA/);
  assert.throws(() => db.accept(qa, { ...ack, checks: {} }), /Acuse QA/);
  assert.equal(db.accept(qa, ack), true);
  assert.equal(peer.accept(qa, ack), false);
  assert.equal(peer.claim(review, 'qa'), null);
  assert.deepEqual(db.summary(review).qa, ack);
  assert.equal(db.get("SELECT count(*) AS n FROM events WHERE kind='qa_enqueued'").n, 1);
  assert.equal(db.get("SELECT count(*) AS n FROM events WHERE kind='qa_acknowledged'").n, 1);
  assert.equal(new Set(db.summary(review).turns.map(turn => turn.thread_id)).size, 4);
  assert.deepEqual(db.query('PRAGMA foreign_key_check'), []);
  assert.equal(db.get('PRAGMA integrity_check').integrity_check, 'ok');
});

test('recuperación conserva el intento y requiere salida registrada y turno conocido', t => {
  const { db, peer, review } = fixture(t);
  const original = claim(db, review, 'frontend');
  db.setState(original, 'blocked');
  assert.equal(peer.retry(review, 'frontend'), false);
  assert.equal(peer.recovery(review, 'frontend'), null);
  db.event(review, 'server_exit', original.attempt, 'instancia-a', { pid: 101, code: 17 });
  const recovered = peer.recovery(review, 'frontend');
  assert.equal(recovered.attempt.attempt_id, original.attempt.attempt_id);
  assert.equal(db.recovery(review, 'frontend'), null);
  assert.equal(db.claim(review, 'frontend'), null);
  assert.equal(peer.accept(recovered, report(recovered)), true);
  assert.equal(db.summary(review).turns.length, 1);
  assert.ok(db.summary(review).events.every(event => Number.isFinite(Date.parse(event.at))));
});

test('fallos conocidos admiten un reintento y una caída con turno desconocido no', t => {
  const { db, peer, review } = fixture(t);
  const initial = db.claim(review, 'frontend');
  db.setState(initial, 'failed');
  assert.equal(peer.retry(review, 'frontend'), true);
  const second = peer.claim(review, 'frontend');
  assert.equal(second.message.message_id, initial.message.message_id);
  assert.equal(second.message.idempotency_key, initial.message.idempotency_key);
  assert.notEqual(second.attempt.attempt_id, initial.attempt.attempt_id);
  db.setState(second, 'failed');
  assert.equal(peer.retry(review, 'frontend'), false);
  const unknown = db.claim(review, 'backend');
  db.setState(unknown, 'blocked');
  db.event(review, 'server_exit', unknown.attempt, 'instancia-b', { pid: 102, code: 17 });
  assert.equal(peer.recovery(review, 'backend'), null);
  assert.equal(peer.retry(review, 'backend'), false);
  assert.equal(peer.claim(review, 'backend'), null);
});
