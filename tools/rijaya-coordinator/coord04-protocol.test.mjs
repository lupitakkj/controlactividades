import assert from 'node:assert/strict';
import { mkdtempSync, rmSync, rmdirSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import test from 'node:test';
import { fileURLToPath } from 'node:url';
import { AppServer } from './app-server.mjs';

const fixture = fileURLToPath(new URL('./coord04-fixture.mjs', import.meta.url));

function temporaryDirectory(t) {
  const cwd = mkdtempSync(join(tmpdir(), 'rijaya-coord04-protocol-'));
  t.after(() => {
    rmSync(join(cwd, 'fixture-thread.json'), { force: true });
    rmdirSync(cwd);
  });
  return cwd;
}

function serverIn(cwd, { mode = 'normal', events = [] } = {}) {
  return new AppServer(process.execPath, cwd, {
    args: [fixture, mode],
    onLifecycle(kind, details) {
      events.push({ kind, ...details });
    },
  });
}

test('correlaciona notificaciones tempranas con su conversación y turno', async (t) => {
  const server = serverIn(temporaryDirectory(t));
  try {
    await server.initialize();
    const { thread } = await server.rpc('thread/start', {});
    const starts = [];
    const result = await server.runTurn(thread.id, 'fixture', null, (id) => starts.push(id));

    assert.deepEqual(starts, ['fixture-turn-1']);
    assert.equal(result.status, 'completed');
    assert.deepEqual(JSON.parse(result.text), { resultado: 'fixture' });
  } finally {
    await server.close();
  }
});

test('cierra un proceso hijo e inicia otro que recupera el mismo turno', async (t) => {
  const cwd = temporaryDirectory(t);
  const before = [];
  const first = serverIn(cwd, { events: before });
  let threadId;
  let turnId;
  try {
    await first.initialize();
    const { thread } = await first.rpc('thread/start', {});
    threadId = thread.id;
    await first.runTurn(threadId, 'fixture', null, (id) => { turnId = id; });
  } finally {
    await first.close();
  }
  assert.deepEqual(before.map(({ kind }) => kind), ['spawn', 'initialized', 'exit']);
  assert.ok(before[0].pid > 0);
  assert.equal(before[2].pid, before[0].pid);
  assert.equal(before[2].code, 0);

  const after = [];
  const second = serverIn(cwd, { events: after });
  try {
    await second.initialize();
    const { thread } = await second.rpc('thread/resume', { threadId });
    assert.equal(thread.id, threadId);
    const { data } = await second.rpc('thread/turns/list', { threadId });
    assert.equal(data.length, 1);
    assert.equal(data[0].id, turnId);
    assert.equal(data[0].status, 'completed');
    assert.deepEqual(JSON.parse(data[0].items[0].text), { resultado: 'fixture' });
  } finally {
    await second.close();
  }
  assert.deepEqual(after.map(({ kind }) => kind), ['spawn', 'initialized', 'exit']);
  assert.ok(after[0].pid > 0);
  assert.equal(after[2].pid, after[0].pid);
  assert.equal(after[2].code, 0);
});

test('rechaza el turno al perder la conexión antes del acuse de inicio', async (t) => {
  const cwd = temporaryDirectory(t);
  const events = [];
  const server = serverIn(cwd, { mode: 'disconnect', events });
  let accepted = false;
  let threadId;
  try {
    await server.initialize();
    const { thread } = await server.rpc('thread/start', {});
    threadId = thread.id;
    await assert.rejects(
      server.runTurn(thread.id, 'fixture', null, () => { accepted = true; }),
      /conexión RPC cerrada/i,
    );
    assert.equal(accepted, false);
  } finally {
    await server.close();
  }
  assert.deepEqual(events.map(({ kind }) => kind), ['spawn', 'initialized', 'failure', 'exit']);
  assert.equal(events[2].code, 17);
  assert.equal(events[3].code, 17);
  assert.equal(events[3].pid, events[0].pid);

  const restarted = serverIn(cwd);
  try {
    await restarted.initialize();
    const { data } = await restarted.rpc('thread/turns/list', { threadId });
    assert.equal(data.length, 1);
    assert.equal(data[0].status, 'inProgress');
  } finally {
    await restarted.close();
  }
});
