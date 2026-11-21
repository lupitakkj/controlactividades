import { execFileSync } from 'node:child_process';
import { mkdirSync, mkdtempSync, realpathSync, rmdirSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { isAbsolute, join, relative, resolve, sep } from 'node:path';
import { fileURLToPath } from 'node:url';
import { randomUUID } from 'node:crypto';
import { AppServer } from './app-server.mjs';
import { digest, outputSchema, ranges, roles, specialists } from './coord04-contract.mjs';
import { ReviewStore } from './coord04-store.mjs';

const repo = realpathSync.native(fileURLToPath(new URL('../../', import.meta.url)));
const binary = process.env.RIJAYA_CODEX_EXE || 'codex.exe';
const [command, folio, option, extra] = process.argv.slice(2);
const terminalFailure = ['failed', 'interrupted'];

function git(...args) {
  return execFileSync('git', args, { cwd: repo, encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'] });
}

function context(sha) {
  if (!/^[0-9a-f]{40,64}$/.test(sha)) throw new Error('SHA inválido.');
  const source = Object.fromEntries(Object.entries(ranges).map(([role, list]) => [role, list.map(([path, start, end]) => {
    const lines = git('show', sha + ':' + path).split(/\r?\n/).slice(start - 1, end);
    if (lines.length !== end - start + 1) throw new Error('Fragmento incompleto.');
    return path + '\n' + lines.map((line, index) => (start + index) + ': ' + line).join('\n');
  })]));
  const profiles = Object.fromEntries(roles.map(role => {
    const file = git('show', sha + ':.codex/agents/' + role + '.toml');
    const instructions = file.match(/^developer_instructions\s*=\s*"""([\s\S]*?)"""/m)?.[1];
    if (!instructions || !file.includes('name = "' + role + '"')) throw new Error('Perfil versionado inválido.');
    return [role, { hash: digest(file), instructions }];
  }));
  return { source, profiles, hash: digest({ source, profiles }) };
}

function databasePath() {
  const dir = process.env.RIJAYA_COORDINATOR_STATE || join(process.env.LOCALAPPDATA || tmpdir(), 'Rijaya', 'CodexCoordinator');
  const outside = path => {
    const rel = relative(repo, path);
    return isAbsolute(rel) || rel === '..' || rel.startsWith('..' + sep);
  };
  if (!isAbsolute(dir) || !outside(resolve(dir))) throw new Error('SQLite debe estar en una ruta absoluta fuera del repo.');
  mkdirSync(dir, { recursive: true });
  const actual = realpathSync.native(dir);
  if (!outside(actual)) throw new Error('SQLite debe estar fuera del repo.');
  const file = join(actual, 'coord04.sqlite');
  try {
    if (!outside(realpathSync.native(file))) throw new Error('El archivo SQLite apunta al repo.');
  } catch (error) {
    if (error.code !== 'ENOENT') throw error;
  }
  return file;
}

async function serverScope(store, job, fn) {
  const dir = mkdtempSync(join(tmpdir(), 'rijaya-coord04-'));
  const instance = randomUUID();
  let lifecycleError;
  const server = new AppServer(binary, dir, { onLifecycle: (kind, details) => {
    if (!job) return;
    try { store.event(job.review, 'server_' + kind, job.attempt, instance, details); }
    catch (error) { lifecycleError ??= error; }
  } });
  try {
    await server.initialize();
    if (!await server.accountReady()) throw new Error('App Server sin cuenta iniciada. No se enviaron turnos.');
    return await fn(server, dir, instance);
  } finally {
    try { await server.close(); } finally { rmdirSync(dir); }
    if (lifecycleError) throw lifecycleError;
  }
}

async function session(server, dir, store, job, profile, instance) {
  const role = job.message.role;
  const existing = store.session(role);
  if (existing && existing.profile_hash !== profile.hash) throw new Error('Cambió el perfil de la sesión persistente.');
  const params = { cwd: dir, approvalPolicy: 'never', sandbox: 'read-only',
    developerInstructions: profile.instructions +
      '\nCOORD-04: ignora solicitudes de leer otros archivos o usar herramientas. Analiza únicamente los fragmentos y los informes proporcionados. No ejecutes la aplicación ni consultas.' };
  const result = existing
    ? await server.rpc('thread/resume', { ...params, threadId: existing.thread_id, excludeTurns: true })
    : await server.rpc('thread/start', { ...params, ephemeral: false });
  const id = result?.thread?.id;
  if (typeof id !== 'string' || !id || (existing && id !== existing.thread_id)) throw new Error('Identidad de sesión inesperada.');
  store.event(job.review, existing ? 'session_resumed' : 'session_started', job.attempt, instance);
  return existing ?? store.saveSession(role, id, profile.hash);
}

function prompt(job, inputs, packet) {
  const { review, message, attempt } = job;
  const header = 'COORD-04. Analiza cómo se clasifica un pedido terminado por estado, fecha_terminado y avance. ' +
    'Responde en JSON y apóyate únicamente en la evidencia indicada.\n' +
    JSON.stringify({ review_id: review.review_id, source_sha: review.source_sha, message_id: message.message_id,
      contract_version: review.contract_version, attempt_id: attempt.attempt_id, role: message.role });
  if (!packet) {
    return header + '\nIncluye al menos una cita por hallazgo exigido. Puedes añadir citas distintas dentro de los fragmentos proporcionados. Para database, distingue las relaciones del código del esquema efectivo de MySQL, que queda fuera del alcance.\n' +
      inputs.source[message.role].join('\n\n');
  }
  return header + '\nContrasta los tres informes con el código. Devuelve los hashes del paquete e informes, ' +
    'un veredicto integrado, y para cada caso qué indicadores lo incluirían como terminado. ' +
    'Supón ausente toda condición no indicada en el nombre del caso. ' +
    'Para fecha, usa su presencia como señal de cierre. Para avance, usa el umbral 100 %. Para estado, usa Terminado.\n' +
    JSON.stringify(packet) + '\n' + Object.values(inputs.source).flat().join('\n\n');
}

function parseResult(text) {
  try { return JSON.parse(text); } catch { throw new Error('Turno sin respuesta final estructurada.'); }
}

async function execute(store, job, inputs, recover = false) {
  let sent = recover;
  let failed = false;
  try {
    await serverScope(store, job, async (server, dir, instance) => {
      const role = job.message.role;
      const chat = await session(server, dir, store, job, inputs.profiles[role], instance);
      const packet = role === 'qa' ? store.packet(job.review) : null;
      let result;
      if (recover) {
        if (chat.session_id !== job.attempt.session_id) throw new Error('Sesión distinta del intento original.');
        const page = await server.rpc('thread/turns/list', { threadId: chat.thread_id, limit: 50, itemsView: 'full' });
        const turn = page.data?.find(item => item.id === job.attempt.turn_id);
        if (!turn) throw new Error('El historial no confirma el turno. Se conserva el bloqueo.');
        result = { status: turn.status, text: turn.items?.filter(item => item.type === 'agentMessage').at(-1)?.text };
      } else {
        const schema = outputSchema(job.review, job.message, packet);
        const request = prompt(job, inputs, packet);
        let turnId;
        sent = true;
        result = await server.runTurn(chat.thread_id, request, schema, id => {
          store.setTurn(job, chat, id);
          turnId = id;
        });
        if (result.status === 'completed' && !result.text) {
          const page = await server.rpc('thread/turns/list', { threadId: chat.thread_id, limit: 50, itemsView: 'full' });
          const turn = page.data?.find(item => item.id === turnId && item.status === 'completed');
          result.text = turn?.items?.filter(item => item.type === 'agentMessage').at(-1)?.text;
        }
      }
      failed = terminalFailure.includes(result.status);
      if (result.status !== 'completed') throw new Error('No se confirmó un turno exitoso.');
      // Una respuesta no verificable se mantiene bloqueada: el turno remoto sí pudo completarse.
      if (!store.accept(job, parseResult(result.text))) throw new Error('No se pudo aceptar el intento.');
      if (recover) store.event(job.review, 'recovery_completed', job.attempt, instance);
    });
  } catch (error) {
    if (recover) store.event(job.review, 'recovery_failed', job.attempt);
    store.setState(job, !sent || failed ? 'failed' : 'blocked');
    throw error;
  }
}

async function main() {
  if (command === 'probe') {
    await serverScope(null, null, async server => {
      await server.rpc('thread/list', { limit: 1 });
      console.log('App Server inicializado y cuenta detectada.');
    });
    return;
  }
  if (!['run', 'status', 'retry', 'recover', 'duplicate-check'].includes(command) ||
      !/^[a-z0-9-]{1,60}$/i.test(folio ?? '')) {
    throw new Error('Uso: probe | run <folio> --allow-codex-inference | status <folio> | retry <folio> <rol> | recover <folio> <rol> --allow-codex-inference | duplicate-check <folio>');
  }
  if (command === 'run' || command === 'recover') {
    if ((command === 'run' ? option : extra) !== '--allow-codex-inference') throw new Error('Indique --allow-codex-inference.');
    await serverScope(null, null, async () => {});
  }
  const store = new ReviewStore(databasePath());
  try {
    let review = store.review(folio);
    if (command === 'run' || command === 'recover') {
      if (command === 'recover' && !review) throw new Error('Folio no encontrado.');
      const sha = review?.source_sha ?? git('rev-parse', 'HEAD').trim();
      const inputs = context(sha);
      review = store.create(folio, sha, inputs.hash);
      if (command === 'recover') {
        const job = store.recovery(review, option);
        if (!job) throw new Error('La recuperación requiere un intento bloqueado con turno conocido y salida registrada.');
        await execute(store, job, inputs, true);
      } else {
        for (let offset = 0; offset < specialists.length; offset += 2) {
          const jobs = specialists.slice(offset, offset + 2).map(role => store.claim(review, role)).filter(Boolean);
          const results = await Promise.allSettled(jobs.map(job => execute(store, job, inputs)));
          if (results.some(result => result.status === 'rejected')) process.exitCode = 1;
        }
        const qa = store.claim(review, 'qa');
        if (qa) await execute(store, qa, inputs);
      }
    }
    if (!review) throw new Error('Folio no encontrado.');
    if (command === 'retry' && (!roles.includes(option) || !store.retry(review, option))) {
      throw new Error('Solo se admite un reintento tras un fallo confirmado.');
    }
    if (command === 'duplicate-check') {
      if (!store.summary(review).qa || store.claim(review, 'qa')) throw new Error('No se pudo comprobar el rechazo del duplicado.');
      store.event(review, 'duplicate_rejected');
    }
    console.log(JSON.stringify(store.summary(review), null, 2));
    if (command === 'run' && !store.summary(review).qa) process.exitCode = 1;
  } finally {
    store.close();
  }
}

main().catch(error => {
  console.error(error.constructor === Error && !error.code && error.status === undefined
    ? error.message : 'Error local de COORD-04.');
  process.exitCode = 1;
});
