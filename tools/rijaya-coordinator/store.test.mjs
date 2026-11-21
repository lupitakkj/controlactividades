import test from 'node:test';
import assert from 'node:assert/strict';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { execFile } from 'node:child_process';
import { promisify } from 'node:util';
import { Store } from './store.mjs';

const exec = promisify(execFile);

function fixture(t) {
  const dir = mkdtempSync(join(tmpdir(), 'rijaya-sqlite-test-'));
  const path = join(dir, 'test.sqlite');
  const store = new Store(path);
  t.after(() => {
    store.close();
    rmSync(dir, { recursive: true });
  });
  return { store, path, taskId: store.init('test-local', 'test-revision') };
}

test('dos procesos reales: un solo reclamo; un intento activo o ambiguo no se reenvía', async t => {
  const { store, path, taskId } = fixture(t);
  const code = "import {Store} from " + JSON.stringify(new URL('./store.mjs', import.meta.url).href) +
    "; const s = new Store(process.argv[1]); console.log(s.claim(process.argv[2], 'review')?.id ?? 'sin-reclamo'); s.close()";
  const run = () => exec(process.execPath, ['--input-type=module', '-e', code, path, taskId]);
  const results = (await Promise.all([run(), run()])).map(result => result.stdout.trim());
  assert.equal(results.filter(value => value === 'sin-reclamo').length, 1);
  const msg = store.message(taskId, 'review');
  const claim = { msg, id: results.find(value => value !== 'sin-reclamo') };
  const reopened = new Store(path);
  try {
    assert.equal(reopened.claim(taskId, 'review'), null);
    reopened.fail(claim, 'blocked');
    assert.equal(reopened.retry(taskId, 'review'), false);
    const next = reopened.init('otra-tarea', 'test-revision');
    assert.equal(reopened.claim(next, 'review'), null);
  } finally { reopened.close(); }
});

test('SQLite persiste dos chats distintos, encola informe y admite un solo acuse', t => {
  // Prueba del almacenamiento con valores de fixture; no representa llamadas de Codex.
  const { store, path, taskId } = fixture(t);
  const review = store.claim(taskId, 'review');
  assert.equal(store.accept(review, {}), false);
  const frontend = store.saveChat('frontend', 'fixture-frontend', 'profile-fixture');
  store.setTurn(review, frontend.id, 'fixture-turn-1');
  const report = { message_id: review.msg.id, finding: 'selector_varios_estados', evidence_line: 1134 };
  assert.equal(store.accept(review, report), true);
  const reopened = new Store(path);
  try {
    assert.equal(reopened.chat('frontend').thread_id, 'fixture-frontend');
    assert.deepEqual(JSON.parse(reopened.message(taskId, 'report').payload), report);
    assert.throws(() => reopened.saveChat('qa', 'fixture-frontend', 'profile-fixture'));
    const qa = reopened.saveChat('qa', 'fixture-qa', 'profile-fixture');
    const delivery = reopened.claim(taskId, 'report');
    assert.equal(reopened.claim(taskId, 'report'), null);
    reopened.setTurn(delivery, qa.id, 'fixture-turn-2');
    const ack = { message_id: delivery.msg.id, verdict: 'consistente' };
    assert.equal(reopened.accept(delivery, ack), true);
    assert.equal(reopened.accept(delivery, ack), false);
    assert.equal(reopened.claim(taskId, 'report'), null);
    assert.equal(reopened.get("SELECT count(*) AS n FROM receipts WHERE message_id=?", delivery.msg.id).n, 1);
    assert.deepEqual(reopened.all('SELECT kind FROM events ORDER BY seq').map(event => event.kind),
      ['enqueued', 'claimed', 'turn_started', 'report_saved', 'enqueued', 'claimed', 'turn_started', 'ack_saved']);
    assert.deepEqual(reopened.all('PRAGMA foreign_key_check'), []);
    assert.equal(reopened.get('PRAGMA integrity_check').integrity_check, 'ok');
  } finally { reopened.close(); }
});

test('fallo terminal admite un solo reintento con el mismo ID de mensaje', t => {
  const { store, taskId } = fixture(t);
  const first = store.claim(taskId, 'review');
  store.fail(first, 'failed');
  assert.equal(store.retry(taskId, 'review'), true);
  const next = store.claim(taskId, 'review');
  assert.equal(next.msg.id, first.msg.id);
  assert.equal(next.msg.idempotency_key, first.msg.idempotency_key);
  assert.notEqual(next.id, first.id);
  store.fail(next, 'failed');
  assert.equal(store.retry(taskId, 'review'), false);
});
