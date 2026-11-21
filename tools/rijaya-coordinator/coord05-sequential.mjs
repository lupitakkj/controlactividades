import { execFileSync } from 'node:child_process';
import { lstatSync, mkdirSync, realpathSync } from 'node:fs';
import { homedir } from 'node:os';
import { join, relative, isAbsolute, sep } from 'node:path';
import { fileURLToPath } from 'node:url';
import { randomUUID } from 'node:crypto';
import { Sandbox } from './coord05-files.mjs';
import { assemble, inputsHash } from './coord05-pilot.mjs';
import { SequentialStore } from './coord05-sequential-store.mjs';
import { exportCandidate, sequentialStep } from './coord05-sequential-pilot.mjs';

const checkout = realpathSync.native(fileURLToPath(new URL('../../', import.meta.url)));
const currentSha = () => execFileSync('git', ['rev-parse', 'HEAD'], {
  cwd: checkout, encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'],
}).trim();

function ledger() {
  const temp = realpathSync.native(join(homedir(), 'AppData', 'Local', 'Temp'));
  const rel = relative(checkout, temp);
  if (!isAbsolute(rel) && rel !== '..' && !rel.startsWith('..' + sep)) {
    throw new Error('El espacio canónico debe quedar fuera del checkout.');
  }
  const root = join(temp, 'rijaya-coord05-sequential-v1');
  mkdirSync(root, { recursive: true });
  if (realpathSync.native(root) !== root) throw new Error('Raíz canónica enlazada.');
  const sandbox = new Sandbox(checkout, root);
  const file = join(root, 'scheduler.sqlite');
  for (const name of [file, file + '-wal', file + '-shm']) {
    let stat;
    try { stat = lstatSync(name); } catch (error) {
      if (error.code !== 'ENOENT') throw error;
      continue;
    }
    if (!stat.isFile() || stat.nlink !== 1 || realpathSync.native(name) !== name) {
      throw new Error('Archivo del coordinador enlazado.');
    }
  }
  return { root, sandbox, store: new SequentialStore(file) };
}

async function main() {
  const [command, arg, base, digest, operator] = process.argv.slice(2);
  if (!['demo', 'plan', 'step', 'status', 'cancel-undispatched', 'reconcile', 'retry', 'export', 'approve'].includes(command)) {
    throw new Error('Uso: demo | plan <folio> | step | status | cancel-undispatched <intento> | reconcile <intento> | retry <folio> <rol> | export <folio> | approve <folio> <SHA> <hash> <operador>');
  }
  const { root, sandbox, store } = ledger();
  let result;
  try {
    if (command === 'demo') {
      const sha = currentSha();
      const suffix = randomUUID().slice(0, 8);
      const reviews = ['a', 'b'].map(label => store.plan('demo-' + suffix + '-' + label, sha, inputsHash));
      const sequence = [];
      for (;;) {
        const step = await sequentialStep(store, sandbox, sha);
        if (!step) break;
        sequence.push(step);
      }
      result = { root, sequence, slot: store.slot(),
        candidates: await Promise.all(reviews.map(async review => ({
          folio: review.folio, output: await exportCandidate(store, sandbox, review),
          digest: store.candidate(review).digest, state: 'awaiting_human_approval',
        }))) };
    } else if (command === 'plan') {
      result = store.plan(arg ?? '', currentSha(), inputsHash);
    } else if (command === 'step') {
      result = { dispatched: await sequentialStep(store, sandbox, currentSha()), slot: store.slot() };
    } else if (command === 'status') {
      result = { root, slot: store.slot(), identities: store.identities(),
        queue: store.all('SELECT r.folio,t.role,t.state FROM tasks t JOIN reviews r ON r.id=t.review_id ORDER BY r.rowid,t.rowid'),
        events: store.all('SELECT seq,kind,review_id,attempt_id,at FROM events ORDER BY seq DESC LIMIT 40') };
    } else if (command === 'cancel-undispatched' || command === 'reconcile') {
      const changed = command === 'reconcile' ? store.reconcile(arg) : store.cancelUndispatched(arg);
      if (!changed) throw new Error('Operación rechazada: el intento o su evidencia no permiten liberar el cupo.');
      result = { changed, slot: store.slot() };
    } else {
      const review = store.get('SELECT * FROM reviews WHERE folio=?', arg ?? '');
      if (!review) throw new Error('Folio no encontrado.');
      if (command === 'retry') {
        if (!store.retry(review, base ?? '')) throw new Error('No existe un fallo confirmado que admita reintento.');
        result = { queued: true };
      } else if (command === 'export') {
        result = { output: await exportCandidate(store, sandbox, review) };
      } else {
        if (!base || base !== currentSha() || !digest || !operator) throw new Error('SHA, hash u operador inválido.');
        const { manifest } = await assemble(store, review);
        if (base !== currentSha()) throw new Error('El SHA cambió.');
        result = { recorded: store.approve(review, base, digest, operator, manifest) };
      }
    }
    console.log(JSON.stringify(result, null, 2));
  } finally {
    store.close();
  }
}

main().catch(error => {
  console.error(error.constructor === Error && !error.code ? error.message : 'Error local del planificador.');
  process.exitCode = 1;
});
