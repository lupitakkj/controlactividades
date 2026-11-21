import { execFileSync } from 'node:child_process';
import { lstatSync, mkdtempSync, realpathSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, join, relative, sep, isAbsolute } from 'node:path';
import { fileURLToPath } from 'node:url';
import { Sandbox } from './coord05-files.mjs';
import { PilotStore } from './coord05-store.mjs';
import { assemble, inputsHash, pilot } from './coord05-pilot.mjs';

const checkout = realpathSync.native(fileURLToPath(new URL('../../', import.meta.url)));
const gitHead = () => execFileSync('git', ['rev-parse', 'HEAD'], {
  cwd: checkout, encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'],
}).trim();

function existingDatabase(root) {
  if (!root || !isAbsolute(root)) throw new Error('Indique la ruta absoluta del piloto.');
  const canonical = realpathSync.native(root);
  new Sandbox(checkout, canonical);
  const file = join(canonical, 'coord05.sqlite');
  const stat = lstatSync(file);
  if (!stat.isFile() || stat.nlink !== 1 || realpathSync.native(file) !== file) {
    throw new Error('Archivo SQLite fuera del alcance.');
  }
  return file;
}

async function main() {
  const [command, root, sha, digest, operator] = process.argv.slice(2);
  if (command === 'demo') {
    const temp = realpathSync.native(tmpdir());
    const rel = relative(checkout, temp);
    if (!(isAbsolute(rel) || rel === '..' || rel.startsWith('..' + sep))) {
      throw new Error('El directorio temporal debe quedar fuera del checkout.');
    }
    const outside = mkdtempSync(join(temp, 'rijaya-coord05-'));
    const sandbox = new Sandbox(checkout, outside);
    const db = new PilotStore(join(outside, 'coord05.sqlite'));
    try {
      const review = db.plan('pedido-ficticio', gitHead(), inputsHash);
      const result = await pilot(db, sandbox, review);
      console.log(JSON.stringify({ workspace: outside, ...result }, null, 2));
    } finally {
      db.close();
    }
    return;
  }
  if (!['status', 'resume', 'recover', 'retry', 'approve'].includes(command)) {
    throw new Error('Uso: demo | status <espacio> | resume <espacio> | recover/retry <espacio> <rol> | approve <espacio> <SHA base> <hash candidato> <operador>');
  }
  if (command === 'approve' && (!sha || sha !== gitHead() || !digest || !operator)) {
    throw new Error('Indique el SHA base vigente, el hash exacto y un operador local.');
  }
  const file = existingDatabase(root);
  const db = new PilotStore(file, { readOnly: command === 'status' });
  try {
    const review = db.review();
    if (!review) throw new Error('El espacio no contiene una revisión.');
    if (command === 'resume') {
      if (review.base_sha !== gitHead() || review.inputs_hash !== inputsHash) throw new Error('La revisión quedó desfasada.');
      console.log(JSON.stringify(await pilot(db, new Sandbox(checkout, dirname(file)), review), null, 2));
      return;
    }
    if (command === 'recover' && !db.recover(review, sha)) throw new Error('No existe una salida persistida verificable.');
    if (command === 'retry' && !db.retry(review, sha)) throw new Error('El intento no admite reintento.');
    if (command === 'approve') {
      const { manifest } = await assemble(db, review);
      if (gitHead() !== sha) throw new Error('Cambió el SHA base.');
      db.approve(review, sha, digest, operator, manifest);
    }
    console.log(JSON.stringify({
      review,
      tasks: db.all('SELECT role,state FROM tasks ORDER BY role'),
      candidate: db.candidate(review),
      approval: db.get('SELECT base_sha,candidate_hash,operator FROM approvals'),
      events: db.all('SELECT seq,kind,task_id,attempt_id,payload,at FROM events ORDER BY seq'),
    }, null, 2));
  } finally {
    db.close();
  }
}

main().catch(error => {
  console.error(error.constructor === Error && !error.code ? error.message : 'Error local de COORD-05.');
  process.exitCode = 1;
});
