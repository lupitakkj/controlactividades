import { mkdtempSync, mkdirSync, readFileSync, realpathSync, rmdirSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { resolve, join, isAbsolute, relative } from 'node:path';
import { fileURLToPath } from 'node:url';
import { execFileSync } from 'node:child_process';
import { createHash } from 'node:crypto';
import { AppServer } from './app-server.mjs';
import { Store } from './store.mjs';

const repo = fileURLToPath(new URL('../../', import.meta.url));
const view = 'resources/views/control-operativo/index.blade.php';
const binary = process.env.RIJAYA_CODEX_EXE || 'codex.exe';
const codes = ['selector_varios_estados', 'requiere_revision', 'evidencia_insuficiente'];
const verdicts = ['consistente', 'requiere_revision'];
const [action, ...args] = process.argv.slice(2);

function authRequired() {
  return new Error('App Server no tiene una cuenta iniciada. No se enviaron turnos.');
}

function profile(role) {
  const file = readFileSync(join(repo, '.codex', 'agents', role + '.toml'), 'utf8');
  // Formato deliberadamente acotado a los dos perfiles versionados del piloto.
  const instructions = file.match(/^developer_instructions\s*=\s*"""([\s\S]*?)"""/m)?.[1];
  if (!file.includes('name = "' + role + '"') || !instructions) throw new Error('Perfil local inválido.');
  return {
    hash: createHash('sha256').update(file).digest('hex'),
    instructions: instructions.trim() + '\nPara COORD-03 usa exclusivamente el contexto entregado; no uses herramientas, no accedas al sistema de archivos y devuelve solo el JSON solicitado.',
  };
}

function git(args) {
  return execFileSync('git', args, { cwd: repo, encoding: 'utf8', stdio: ['ignore', 'pipe', 'ignore'] }).trimEnd();
}

function excerpt(sha) {
  if (!/^[a-f0-9]{40,64}$/.test(sha)) throw new Error('Revisión de Git inválida.');
  const source = git(['show', sha + ':' + view]).split(/\r?\n/).slice(1128, 1140);
  if (source.length !== 12 || !source.join('\n').includes('estado-operativo')) {
    throw new Error('El fragmento aprobado del selector cambió; revisar el alcance.');
  }
  return source.map((line, index) => (1129 + index) + ': ' + line).join('\n');
}

function schema(kind, messageId) {
  const common = { message_id: { type: 'string', enum: [messageId] } };
  const fields = kind === 'review'
    ? { ...common, finding: { type: 'string', enum: codes }, evidence_line: { type: 'integer', minimum: 1129, maximum: 1140 } }
    : { ...common, verdict: { type: 'string', enum: verdicts } };
  return { type: 'object', properties: fields, required: Object.keys(fields), additionalProperties: false };
}

function validated(kind, messageId, text) {
  let data;
  try { data = JSON.parse(text); } catch { throw new Error('La salida final no es JSON válido.'); }
  if (data?.message_id !== messageId) throw new Error('La salida no corresponde al mensaje.');
  if (kind === 'review' && codes.includes(data.finding) &&
      Number.isInteger(data.evidence_line) && data.evidence_line >= 1129 && data.evidence_line <= 1140 &&
      Object.keys(data).length === 3) {
    return { message_id: messageId, finding: data.finding, evidence_line: data.evidence_line };
  }
  if (kind === 'report' && verdicts.includes(data.verdict) && Object.keys(data).length === 2) {
    return { message_id: messageId, verdict: data.verdict };
  }
  throw new Error('Salida fuera del contrato del piloto.');
}

async function session(server, store, role, scratch) {
  const { instructions, hash } = profile(role);
  const params = { cwd: scratch, sandbox: 'read-only', approvalPolicy: 'never', developerInstructions: instructions };
  const known = store.chat(role);
  if (known && known.profile_hash !== hash) throw new Error('El perfil cambió desde el alta del chat.');
  const result = known
    ? await server.rpc('thread/resume', { ...params, threadId: known.thread_id, excludeTurns: true })
    : await server.rpc('thread/start', { ...params, ephemeral: false });
  const id = result?.thread?.id;
  if (typeof id !== 'string' || !id || (known && id !== known.thread_id)) throw new Error('ID de chat inesperado.');
  return known || store.saveChat(role, id, hash);
}

async function recoverFrontend(server, store, task, scratch) {
  const saved = store.get("SELECT attempts.turn_id,receipts.payload FROM messages JOIN receipts ON receipts.message_id=messages.id JOIN attempts ON attempts.id=receipts.attempt_id WHERE task_id=? AND kind='review'", task.id);
  if (!saved || !store.chat('frontend')) throw new Error('Falta el informe persistente de frontend.');
  const chat = await session(server, store, 'frontend', scratch);
  // El piloto ejecuta un turno activo por chat. Acota el historial y falla si no puede demostrar continuidad.
  const turns = await server.rpc('thread/turns/list', { threadId: chat.thread_id, limit: 50, itemsView: 'full' });
  const historical = turns.data?.find(turn => turn.id === saved.turn_id && turn.status === 'completed');
  const text = historical?.items?.filter(item => item.type === 'agentMessage').at(-1)?.text;
  const original = store.message(task.id, 'review');
  if (JSON.stringify(validated('review', original.id, text)) !== saved.payload ||
      store.message(task.id, 'report')?.payload !== saved.payload) {
    throw new Error('El historial de frontend no coincide con el informe guardado.');
  }
}

async function deliver(server, store, task, kind, scratch) {
  const claim = store.claim(task.id, kind);
  if (!claim) return false;
  let terminal = false;
  try {
    const role = kind === 'review' ? 'frontend' : 'qa';
    let context;
    if (kind === 'review') {
      context = 'Clasifica si el fragmento ofrece varios estados y cita una línea de evidencia. Solo analiza este fragmento de ' +
        view + ':\n' + excerpt(task.source_sha);
    } else {
      await recoverFrontend(server, store, task, scratch);
      store.transaction(() => store.event('frontend_resumed', task.id, claim.msg.id, claim.id));
      context = 'Contrasta el informe de frontend con el fragmento permitido. Acusa el mensaje actual, no el ID que está dentro del informe. Informe: ' +
        claim.msg.payload + '\nFragmento:\n' + excerpt(task.source_sha);
    }
    const chat = await session(server, store, role, scratch);
    if (role === 'qa' && chat.thread_id === store.chat('frontend')?.thread_id) {
      throw new Error('QA debe usar un chat independiente.');
    }
    const prompt = 'COORD-03. Tarea ' + task.id + ', intento ' + claim.id +
      ', message_id ' + claim.msg.id + '. Devuelve solo los campos del esquema.\n' + context;
    const result = await server.runTurn(chat.thread_id, prompt, schema(kind, claim.msg.id),
      id => store.setTurn(claim, chat.id, id));
    terminal = ['completed', 'failed', 'interrupted'].includes(result.status);
    if (result.status !== 'completed') throw new Error('El turno no terminó satisfactoriamente.');
    const value = validated(kind, claim.msg.id, result.text);
    if (!store.accept(claim, value)) throw new Error('El intento no pudo confirmarse.');
    return true;
  } catch (error) {
    store.fail(claim, terminal ? 'failed' : 'blocked');
    throw error;
  }
}

async function withServer(fn) {
  const scratch = mkdtempSync(join(tmpdir(), 'rijaya-coord03-'));
  const server = new AppServer(binary, scratch);
  try {
    await server.initialize();
    return await fn(server, scratch);
  } finally {
    await server.close();
    rmdirSync(scratch);
  }
}

function show(store, task) {
  const messages = store.all('SELECT id,kind,state FROM messages WHERE task_id=? ORDER BY rowid', task.id);
  const turns = store.all(`SELECT role,thread_id,turn_id,attempts.state FROM attempts
    JOIN messages ON messages.id=attempts.message_id JOIN chats ON chats.id=attempts.chat_id
    JOIN agents ON agents.id=chats.agent_id WHERE task_id=? ORDER BY attempts.rowid`, task.id);
  const events = store.all('SELECT seq,kind FROM events WHERE task_id=? ORDER BY seq', task.id);
  const acks = store.get("SELECT count(*) AS n FROM receipts JOIN messages ON messages.id=receipts.message_id WHERE task_id=? AND kind='report'", task.id).n;
  console.log(JSON.stringify({ state: task.state, messages, turns, events, qa_receipts: acks }, null, 2));
}

async function main() {
  if (action === 'probe') {
    await withServer(async server => {
      await server.rpc('thread/list', { limit: 1 });
      console.log('initialize y thread/list: OK');
      const ready = await server.accountReady();
      console.log('account/read: ' + (ready ? 'cuenta presente; inferencia sin verificar' : 'sin cuenta iniciada'));
      if (!ready) process.exitCode = 2;
    });
    return;
  }
  if (!['run', 'status', 'retry', 'duplicate-check'].includes(action)) {
    throw new Error('Uso: probe | run <folio> --allow-codex-inference | status <folio> | retry <folio> review|report | duplicate-check <folio>');
  }
  const [key, option] = args;
  if (!key || !/^[a-z0-9-]{1,60}$/i.test(key)) throw new Error('Folio inválido.');
  if (action === 'run' && option !== '--allow-codex-inference') {
    throw new Error('El piloto real requiere autorización para usar la inferencia de Codex.');
  }
  const dir = process.env.RIJAYA_COORDINATOR_STATE || join(process.env.LOCALAPPDATA || tmpdir(), 'Rijaya', 'CodexCoordinator');
  if (!isAbsolute(dir)) throw new Error('El directorio SQLite debe ser absoluto.');
  const outsideRepo = target => {
    const rel = relative(realpathSync.native(repo), target);
    return isAbsolute(rel) || rel === '..' || rel.startsWith('..' + (process.platform === 'win32' ? '\\' : '/'));
  };
  if (!outsideRepo(resolve(dir))) throw new Error('SQLite debe quedar fuera del repositorio.');
  mkdirSync(dir, { recursive: true });
  const actualDir = realpathSync.native(dir);
  if (!outsideRepo(actualDir)) throw new Error('SQLite debe quedar fuera del repositorio.');
  const store = new Store(join(actualDir, 'coord03.sqlite'));
  try {
    let task = store.get('SELECT * FROM tasks WHERE pilot_key=?', key);
    if (action === 'run') {
      // Una instancia por etapa: se cierra después de frontend y se crea otra para QA.
      if (!task || task.state === 'queued') {
        await withServer(async (server, scratch) => {
          if (!await server.accountReady()) throw authRequired();
          if (!task) store.init(key, git(['rev-parse', 'HEAD']));
          task = store.get('SELECT * FROM tasks WHERE pilot_key=?', key);
          if (!await deliver(server, store, task, 'review', scratch)) throw new Error('Frontend no está en cola; consulte status.');
        });
      }
      task = store.get('SELECT * FROM tasks WHERE pilot_key=?', key);
      if (task.state === 'report_saved') {
        await withServer(async (server, scratch) => {
          if (!await server.accountReady()) throw authRequired();
          if (!await deliver(server, store, task, 'report', scratch)) throw new Error('QA no está en cola; consulte status.');
        });
      }
    } else {
      if (!task) throw new Error('Folio no encontrado.');
      if (action === 'retry' && (!['review', 'report'].includes(option) || !store.retry(task.id, option))) {
        throw new Error('Solo se permite un reintento manual después de un fallo terminal.');
      }
      if (action === 'duplicate-check') {
        if (task.state !== 'acknowledged') throw new Error('Falta un acuse real previo.');
        if (store.claim(task.id, 'report')) throw new Error('La cola aceptó un mensaje ya confirmado.');
        store.transaction(() => {
          const message = store.message(task.id, 'report');
          if (store.get('SELECT count(*) AS n FROM receipts WHERE message_id=?', message.id).n !== 1 ||
              store.get("SELECT count(*) AS n FROM events WHERE message_id=? AND kind='ack_saved'", message.id).n !== 1) {
            throw new Error('Los acuses y eventos no son consistentes.');
          }
          store.event('duplicate_rejected', task.id, message.id);
        });
      }
    }
    show(store, store.get('SELECT * FROM tasks WHERE pilot_key=?', key));
  } finally { store.close(); }
}

main().catch(error => {
  // No imprimir cuerpos RPC, rutas de ejecución, transcripciones ni excepciones SQLite.
  const safe = error.constructor === Error && !error.code && error.status === undefined
    ? error.message : 'Error local de ejecución.';
  console.error(safe);
  process.exitCode = 1;
});
