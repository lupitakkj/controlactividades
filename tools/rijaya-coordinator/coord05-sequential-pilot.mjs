import { assemble, inputsHash, validateProposal } from './coord05-pilot.mjs';
import { fixtureProposal, verifyFixture } from './coord05-fixture.mjs';
import { paths, sha } from './coord05-files.mjs';
import { hashValue, roles } from './coord05-store.mjs';

async function simulate(store, sandbox, job) {
  if (job.review.inputs_hash !== inputsHash) throw new Error('Cambió la base de fixtures.');
  const { role } = job.task;
  if (role !== 'qa') {
    const input = role === 'database' ? JSON.parse(job.dependencies[0].payload).example : null;
    // El trabajador recibe datos y devuelve texto. Carece de adaptadores de herramientas.
    return validateProposal(job, fixtureProposal(role, input));
  }
  const { files, manifest } = await assemble(store, job.review);
  const digest = hashValue(manifest);
  if (digest !== job.attempt.input_hash) throw new Error('QA recibió otro candidato.');
  const copy = sandbox.workspace('qa', files, { readOnly: true });
  const contents = Object.fromEntries(roles.map(name => [name, sandbox.read(copy, paths[name])]));
  if (manifest.files.some(file => sha(sandbox.read(copy, file.path)) !== file.digest) ||
      hashValue(await verifyFixture(contents)) !== hashValue(manifest.evidence)) {
    throw new Error('La copia de QA difiere del manifiesto.');
  }
  return { digest };
}

export async function sequentialStep(store, sandbox, baseSha) {
  if (store.slot().phase !== 'idle') return null;
  if (store.get("SELECT 1 FROM reviews r JOIN tasks t ON t.review_id=r.id WHERE r.base_sha<>? AND t.state IN ('waiting','ready','active','blocked')", baseSha)) {
    throw new Error('Hay revisiones pendientes con otro SHA base.');
  }
  const complete = store.all("SELECT r.* FROM reviews r WHERE NOT EXISTS (SELECT 1 FROM candidates c WHERE c.review_id=r.id) " +
    "AND (SELECT count(*) FROM tasks t WHERE t.review_id=r.id AND t.role<>'qa' AND t.state='accepted')=3");
  for (const review of complete) {
    const { manifest } = await assemble(store, review);
    store.publish(review, manifest);
  }
  const job = store.claimNext(baseSha);
  if (!job || !store.begin(job)) return null;
  let result;
  let outcome = 'completed';
  try {
    result = await simulate(store, sandbox, job);
  } catch {
    // El simulador puro ya terminó. Una caída del supervisor no pasa por esta rama.
    outcome = 'failed';
    result = { reason: 'fixture_failed' };
  }
  if (!store.terminal(job, outcome, result) || !store.reconcile(job.attempt.id)) {
    throw new Error('No se confirmó el cierre del intento.');
  }
  return { folio: job.review.folio, role: job.task.role, outcome };
}

export async function exportCandidate(store, sandbox, review) {
  const candidate = store.candidate(review);
  const receipt = store.get('SELECT digest FROM receipts WHERE review_id=?', review.id);
  if (!candidate || receipt?.digest !== candidate.digest) throw new Error('El candidato requiere el acuse de QA.');
  const { manifest, patches } = await assemble(store, review);
  if (hashValue(manifest) !== candidate.digest) throw new Error('El candidato cambió.');
  return sandbox.workspace('paquete', { ...patches,
    'candidate.json': JSON.stringify({ candidate_hash: candidate.digest, ...manifest }, null, 2) + '\n',
  }, { readOnly: true });
}
