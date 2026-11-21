import { existsSync, readFileSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';
import { createInterface } from 'node:readline';

// Offline protocol fixture. Each invocation is a separate process with its own
// stdio connection. Only the conversation state survives via the test directory.
const mode = process.argv[2] ?? 'normal';
const statePath = join(process.cwd(), 'fixture-thread.json');
const turnId = 'fixture-turn-1';
const threadId = 'fixture-thread-1';
const report = JSON.stringify({ resultado: 'fixture' });
const send = (message) => process.stdout.write(JSON.stringify(message) + '\n');
const respond = (id, result) => send({ id, result });
const fail = (id, message) => send({ id, error: { code: -32000, message } });

function notifyItem(owner, turn, value) {
  send({
    method: 'item/completed',
    params: {
      threadId: owner,
      turnId: turn,
      item: { id: `item-${owner}-${turn}`, type: 'agentMessage', text: value },
    },
  });
}

function notifyCompleted(owner, turn) {
  send({
    method: 'turn/completed',
    params: { threadId: owner, turn: { id: turn, status: 'completed', items: [] } },
  });
}

const input = createInterface({ input: process.stdin });
input.on('line', (line) => {
  const request = JSON.parse(line);
  const { id, method, params } = request;
  if (id === undefined) return;

  switch (method) {
    case 'initialize':
      respond(id, {});
      break;
    case 'account/read':
      respond(id, { account: { type: 'fixture' } });
      break;
    case 'thread/start':
      writeFileSync(statePath, JSON.stringify({ id: threadId, turns: [] }));
      respond(id, { thread: { id: threadId } });
      break;
    case 'thread/resume':
    case 'thread/turns/list': {
      if (params.threadId !== threadId || !existsSync(statePath)) {
        fail(id, 'No se encontró el hilo persistido de prueba');
        break;
      }
      const state = JSON.parse(readFileSync(statePath, 'utf8'));
      const result = method === 'thread/resume'
        ? { thread: { id: state.id } }
        : { data: state.turns, nextCursor: null };
      respond(id, result);
      break;
    }
    case 'turn/start':
      if (mode === 'disconnect') {
        writeFileSync(statePath, JSON.stringify({
          id: threadId,
          turns: [{ id: turnId, status: 'inProgress', items: [] }],
        }));
        process.exit(17);
      }
      writeFileSync(statePath, JSON.stringify({
        id: threadId,
        turns: [{ id: turnId, status: 'completed', items: [{ type: 'agentMessage', text: report }] }],
      }));
      // The terminal and item events arrive out of order before the RPC
      // response, with unrelated conversation and turn events in between.
      notifyCompleted(threadId, turnId);
      notifyItem(threadId, turnId, report);
      notifyItem('unrelated-thread', turnId, 'unrelated conversation');
      notifyCompleted('unrelated-thread', turnId);
      notifyItem(threadId, 'unrelated-turn', 'unrelated turn');
      notifyCompleted(threadId, 'unrelated-turn');
      respond(id, { turn: { id: turnId, status: 'inProgress', items: [] } });
      break;
    default:
      fail(id, 'Método no implementado en la prueba');
  }
});
