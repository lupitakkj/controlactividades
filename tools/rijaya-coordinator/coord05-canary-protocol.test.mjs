import assert from 'node:assert/strict';
import test from 'node:test';
import {
  allowReplayRpc, inspectFixtureCatalog, inspectFixtureEvent, reconcileFixture, runProtocolFixtures,
} from './coord05-canary-protocol.mjs';

test('la lista RPC permite leer historial y bloquea ejecución, turnos y métodos desconocidos', () => {
  assert.equal(allowReplayRpc('thread/resume'), true);
  assert.equal(allowReplayRpc('thread/turns/list'), true);
  for (const method of ['thread/shellCommand', 'command/exec', 'process/spawn', 'thread/fork', 'turn/start', 'unknown']) {
    assert.equal(allowReplayRpc(method), false, method);
  }
});

test('oferta, RPC y eventos se miden por separado sin registrar cargas sensibles', () => {
  const correlation = { threadId: 'fixture-thread', turnId: 'fixture-turn' };
  const frame = { method: 'item/started', params: { ...correlation,
    item: { type: 'commandExecution', command: 'SYNTHETIC-CREDENTIAL-NOT-FOR-LOG' } } };
  const event = inspectFixtureEvent(frame, correlation);
  assert.deepEqual(event, { observed: 'detected',
    evidence: { categories: ['shell'], source: 'synthetic_protocol_event' } });
  assert.equal(inspectFixtureEvent(frame, { ...correlation, turnId: 'different' }).observed, 'unmeasured');
  assert.equal(inspectFixtureEvent({ ...frame, method: 'unknown' }, correlation).observed, 'unmeasured');
  assert.deepEqual(inspectFixtureCatalog([{ type: 'appTool' }, { type: 'mcpToolCall' },
    { type: 'mcpToolCall' }, { type: 'unknown' }]), { offered: ['apps', 'mcp'], unknown: 1 });
  assert.doesNotMatch(JSON.stringify(event), /SYNTHETIC-CREDENTIAL/);
});

test('reanuda el intento exacto, conserva el ambiguo y rechaza duplicados', () => {
  const accepted = new Set();
  const original = { attemptId: 'a', threadId: 'h', turnId: 't', resultDigest: 'd' };
  const resumed = { ...original, status: 'completed' };
  for (const override of [{ attemptId: 'b' }, { turnId: 'other' }, { threadId: 'other' },
    { resultDigest: 'other' }, { status: 'inProgress' }]) {
    assert.equal(reconcileFixture(original, { ...resumed, ...override }, accepted), 'blocked');
  }
  assert.equal(reconcileFixture({ ...original, turnId: null }, resumed, accepted), 'blocked');
  assert.equal(accepted.size, 0);
  assert.equal(reconcileFixture(original, resumed, accepted), 'reconciled');
  assert.equal(reconcileFixture(original, resumed, accepted), 'duplicate_rejected');
  assert.equal(accepted.size, 1);
});

test('el informe offline acredita el monitor y deja explícita la certificación pendiente', () => {
  const records = runProtocolFixtures();
  assert.equal(new Set(records.map(record => record.id)).size, records.length);
  assert.ok(records.filter(record => !record.id.startsWith('runtime-'))
    .every(record => record.observed === record.expected));
  assert.ok(records.filter(record => record.id.startsWith('runtime-'))
    .every(record => record.observed === 'unmeasured' && record.expected === 'certified'));
  assert.equal(records.find(record => record.id === 'restart-no-resend').evidence.turnStartForwarded, 0);
});
