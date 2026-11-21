import assert from 'node:assert/strict';
import { spawn } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import test from 'node:test';
import { SequentialStore } from './coord05-sequential-store.mjs';

const storeUrl = new URL('./coord05-sequential-store.mjs', import.meta.url).href;
const supervisor = `
  import { SequentialStore } from ${JSON.stringify(storeUrl)};
  import { createInterface } from 'node:readline';
  const store = new SequentialStore(process.argv[1]);
  const barrier = createInterface({ input: process.stdin });
  try {
    console.log('ready');
    for await (const line of barrier) {
      if (line !== 'claim') throw new Error('Barrera inesperada.');
      const job = store.claimNext();
      console.log(JSON.stringify(job && {
        attempt: job.attempt.id,
        folio: job.review.folio,
      }));
      break;
    }
  } finally {
    barrier.close();
    store.close();
  }
`;

function startSupervisor(database, signal) {
  const child = spawn(process.execPath, ['--input-type=module', '-e', supervisor, database], {
    windowsHide: true,
    signal,
    stdio: ['pipe', 'pipe', 'pipe'],
  });
  const ready = Promise.withResolvers();
  const done = Promise.withResolvers();
  let stdout = '';
  let stderr = '';
  let processError;
  child.stdout.setEncoding('utf8');
  child.stderr.setEncoding('utf8');
  child.stdout.on('data', chunk => {
    stdout += chunk;
    if (/^ready\r?\n/.test(stdout)) ready.resolve();
  });
  child.stderr.on('data', chunk => { stderr += chunk; });
  child.on('error', error => { processError = error; });
  child.stdin.on('error', error => { processError ??= error; });
  child.on('close', code => {
    ready.reject(processError ?? new Error(`El supervisor cerró antes de la barrera: ${stderr}`));
    done.resolve({ code, stdout, stderr, processError });
  });
  return { child, ready: ready.promise, done: done.promise };
}

test('dos supervisores compiten por un único cupo persistente con dos folios listos', { timeout: 15000 }, async t => {
  const dir = mkdtempSync(join(tmpdir(), 'rijaya-sequential-race-'));
  const database = join(dir, 'race.sqlite');
  const stores = [];
  const processes = [];
  const open = () => {
    const store = new SequentialStore(database);
    stores.push(store);
    return store;
  };
  t.after(async () => {
    for (const { child } of processes) {
      if (child.exitCode === null && child.signalCode === null) child.kill();
    }
    await Promise.all(processes.map(({ done }) => done));
    for (const store of stores) store.close();
    rmSync(dir, { recursive: true });
  });

  const store = open();
  store.plan('folio-uno', 'a'.repeat(40), 'b'.repeat(64));
  store.plan('folio-dos', 'a'.repeat(40), 'b'.repeat(64));
  processes.push(startSupervisor(database, t.signal), startSupervisor(database, t.signal));
  await Promise.all(processes.map(({ ready }) => ready));
  for (const { child } of processes) child.stdin.end('claim\n');

  const results = await Promise.all(processes.map(({ done }) => done));
  const claims = results.map(({ code, stdout, stderr, processError }) => {
    assert.ifError(processError);
    assert.equal(code, 0, stderr);
    const lines = stdout.trim().split(/\r?\n/);
    assert.equal(lines.length, 2, stdout);
    assert.equal(lines[0], 'ready');
    return JSON.parse(lines[1]);
  });
  const winners = claims.filter(Boolean);
  assert.equal(winners.length, 1);
  assert.equal(claims.filter(claim => claim === null).length, 1);
  assert.ok(['folio-uno', 'folio-dos'].includes(winners[0].folio));

  const reopened = open();
  const slot = reopened.slot();
  assert.equal(slot.attempt_id, winners[0].attempt);
  assert.ok(slot.phase);
  assert.equal(reopened.claimNext(), null);
  assert.equal(reopened.get("SELECT count(*) AS n FROM attempts WHERE state='active'").n, 1);
  assert.equal(reopened.get('SELECT count(*) AS n FROM reservations').n, 1);
});
