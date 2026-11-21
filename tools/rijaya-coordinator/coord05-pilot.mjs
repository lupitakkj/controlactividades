import { execFile } from 'node:child_process';
import { promisify } from 'node:util';
import { fileURLToPath } from 'node:url';
import { baseFiles, patchFor, paths, sha } from './coord05-files.mjs';
import { hashValue, roles } from './coord05-store.mjs';
import { backendExample, expectedOrder, fixtureProposal, sampleRow, verifyFixture } from './coord05-fixture.mjs';

const worker = fileURLToPath(new URL('./coord05-fixture.mjs', import.meta.url));
const execute = promisify(execFile);
export const inputsHash = hashValue({ baseFiles, sampleRow, expectedOrder,
  proposals: roles.map(role => sha(fixtureProposal(role, expectedOrder))) });

export async function validateProposal(job, text) {
  const { review, task, attempt } = job;
  if (task.path !== paths[task.role]) throw new Error('La reserva difiere del contrato del piloto.');
  const patch = patchFor(task.path, baseFiles[task.path], text);
  if (!patch.text) throw new Error('La propuesta no contiene cambios.');
  const example = task.role === 'backend' ? await backendExample(text) : null;
  return { review_id: review.id, base_sha: review.base_sha, attempt_id: attempt.id, input_hash: attempt.input_hash,
    path: task.path, text, patch, example };
}

async function work(store, sandbox, job) {
  const { review, task, attempt } = job;
  const dir = sandbox.workspace(task.role, { [task.path]: baseFiles[task.path] });
  const input = task.role === 'database' ? JSON.parse(job.dependencies[0].payload).example : null;
  const child = execute(process.execPath, ['--permission', '--allow-fs-read=' + worker, worker,
    'emit-fixture', task.role, JSON.stringify(input)], {
    cwd: dir, windowsHide: true, timeout: 10000, maxBuffer: 65536,
  });
  store.event(review, 'worker_started', attempt.id + ':start', { pid: child.child.pid ?? null }, task, attempt);
  let result;
  try {
    result = await child;
  } catch (error) {
    // execFile confirmó la terminación si recibió código entero. Una señal o timeout mantiene la reserva.
    if (Number.isInteger(error.code)) store.confirmFailure(job);
    else store.block(job, 'resultado_incierto');
    throw error;
  }
  try {
    sandbox.write(dir, task.path, JSON.parse(result.stdout));
    const payload = await validateProposal(job, sandbox.read(dir, task.path));
    if (!store.stage(job, payload, child.child.pid)) throw new Error('No se pudo registrar la salida del proceso.');
    if (!store.acceptArtifact(job, payload)) throw new Error('Entrega duplicada o sin reserva.');
  } catch (error) {
    store.confirmFailure(job);
    throw error;
  }
}

export async function assemble(store, review) {
  const artifacts = store.artifacts(review);
  if (review.inputs_hash !== inputsHash || artifacts.length !== roles.length) {
    throw new Error('Faltan insumos o cambió la base ficticia.');
  }
  const files = {};
  const patches = {};
  const ordered = roles.map(role => artifacts.find(item => item.role === role));
  for (const { role, payload, digest } of ordered) {
    const path = paths[role];
    const patch = patchFor(path, baseFiles[path], payload.text);
    if (Object.hasOwn(files, path) || payload.path !== path || payload.review_id !== review.id ||
        payload.base_sha !== review.base_sha || hashValue(payload) !== digest ||
        hashValue(patch) !== hashValue(payload.patch)) {
      throw new Error('Parche, origen o hash incompatible.');
    }
    files[path] = payload.text;
    patches[path + '.patch'] = patch.text;
  }
  if (ordered[2].payload.input_hash !== ordered[1].digest) throw new Error('Database usó otra salida de Backend.');
  const evidence = await verifyFixture(Object.fromEntries(roles.map(role => [role, files[paths[role]]])));
  const manifest = { review_id: review.id, base_sha: review.base_sha, contract_version: review.contract_version,
    inputs_hash: review.inputs_hash, artifacts: ordered.map(item => item.digest),
    files: roles.map(role => ({ path: paths[role], digest: sha(files[paths[role]]),
      patch_hash: sha(patches[paths[role] + '.patch']) })), evidence };
  return { manifest, files, patches };
}

export async function pilot(store, sandbox, review) {
  const independent = ['frontend', 'backend'].filter(role => store.task(review, role).state !== 'accepted')
    .map(role => store.claim(review, role)).filter(Boolean);
  const results = await Promise.allSettled(independent.map(job => work(store, sandbox, job)));
  const failure = results.find(result => result.status === 'rejected');
  if (failure) throw failure.reason;
  if (['frontend', 'backend'].some(role => store.task(review, role).state !== 'accepted')) {
    throw new Error('Hay propuestas independientes sin confirmar. Consulte el estado.');
  }

  if (store.task(review, 'database').state !== 'accepted') {
    const database = store.claim(review, 'database');
    if (!database) throw new Error('Database tiene una propuesta sin confirmar.');
    await work(store, sandbox, database);
  }
  const { manifest, files, patches } = await assemble(store, review);
  const candidate = store.publish(review, manifest);
  const qaDir = sandbox.workspace('qa', files, { readOnly: true });
  const copy = Object.fromEntries(roles.map(role => [role, sandbox.read(qaDir, paths[role])]));
  if (manifest.files.some(file => sha(sandbox.read(qaDir, file.path)) !== file.digest) ||
      hashValue(await verifyFixture(copy)) !== hashValue(manifest.evidence)) {
    throw new Error('QA rechazó la copia del candidato.');
  }
  if (store.task(review, 'qa').state !== 'accepted') {
    const qa = store.claim(review, 'qa');
    if (!qa || !store.acknowledge(qa, candidate.digest)) throw new Error('QA no pudo acusar el candidato.');
  }

  const approved = store.get('SELECT 1 FROM approvals WHERE review_id=?', review.id);
  const report = { state: approved ? 'approved' : 'awaiting_human_approval',
    mode: 'local_fixtures', candidate_hash: candidate.digest, ...manifest };
  const output = sandbox.workspace('paquete', { ...patches, 'candidate.json': JSON.stringify(report, null, 2) + '\n' },
    { readOnly: true });
  return { output, report };
}
