import { randomUUID } from 'node:crypto';
import { PilotStore, hashValue, roles } from './coord05-store.mjs';

export class SequentialStore extends PilotStore {
  #inside = false;
  #finalizing = false;

  constructor(file) {
    super(file);
    this.transaction(() => {
      this.db.exec(
        "CREATE TABLE IF NOT EXISTS worker_identities (" +
        "role TEXT PRIMARY KEY, agent_id TEXT NOT NULL UNIQUE, thread_id TEXT NOT NULL UNIQUE) STRICT;" +
        "CREATE TABLE IF NOT EXISTS worker_slot (" +
        "id INTEGER PRIMARY KEY CHECK(id=1), attempt_id TEXT UNIQUE REFERENCES attempts(id)," +
        "phase TEXT NOT NULL CHECK(phase IN ('idle','claimed','sending','terminal'))," +
        "CHECK((phase='idle') = (attempt_id IS NULL))) STRICT;" +
        "CREATE TABLE IF NOT EXISTS worker_results (" +
        "attempt_id TEXT PRIMARY KEY REFERENCES attempts(id), outcome TEXT NOT NULL CHECK(outcome IN ('completed','failed'))," +
        "payload TEXT NOT NULL CHECK(json_valid(payload)), digest TEXT NOT NULL) STRICT;" +
        "INSERT OR IGNORE INTO worker_slot VALUES (1,NULL,'idle');"
      );
      for (const role of [...roles, 'qa']) {
        this.write('INSERT OR IGNORE INTO worker_identities VALUES (?,?,?)', role, randomUUID(), 'fixture-' + randomUUID());
      }
    });
  }

  transaction(fn) {
    if (this.#inside) return fn();
    return super.transaction(() => {
      this.#inside = true;
      try { return fn(); } finally { this.#inside = false; }
    });
  }

  plan(folio, sha, inputsHash) {
    return this.transaction(() => {
      const existing = this.get('SELECT * FROM reviews WHERE folio=?', folio);
      if (existing) {
        if (existing.base_sha !== sha || existing.inputs_hash !== inputsHash) throw new Error('El folio tiene otra base.');
        return existing;
      }
      return super.plan(folio, sha, inputsHash, undefined, { multipleReviews: true });
    });
  }

  slot() { return this.get('SELECT attempt_id,phase FROM worker_slot WHERE id=1'); }
  identities() { return this.all('SELECT * FROM worker_identities ORDER BY role'); }
  claim() { throw new Error('Use claimNext para respetar el cupo y el orden.'); }

  claimNext(baseSha = null) {
    return this.transaction(() => {
      if (this.slot().phase !== 'idle') return null;
      // El folio menos recientemente atendido encabeza la cola de folios elegibles.
      const waiting = this.all(
        "SELECT r.*, t.role FROM tasks t JOIN reviews r ON r.id=t.review_id WHERE t.state='ready' " +
        "AND (? IS NULL OR r.base_sha=?) " +
        "ORDER BY (SELECT max(e.seq) FROM events e WHERE e.review_id=r.id AND e.kind IN ('decision_recorded','claimed')), r.rowid,t.rowid",
        baseSha, baseSha);
      for (const { role, ...review } of waiting) {
        const job = super.claim(review, role);
        if (!job) continue;
        this.write("UPDATE worker_slot SET attempt_id=?,phase='claimed' WHERE id=1", job.attempt.id);
        return job;
      }
      return null;
    });
  }

  occupiedJob() {
    const attempt = this.get('SELECT a.* FROM attempts a JOIN worker_slot s ON s.attempt_id=a.id');
    if (!attempt) return null;
    const task = this.get('SELECT * FROM tasks WHERE id=?', attempt.task_id);
    const review = this.get('SELECT * FROM reviews WHERE id=?', task.review_id);
    return { attempt, task, review, dependencies: this.dependencies(task) };
  }

  begin(job) {
    return this.transaction(() => {
      const identity = this.get('SELECT * FROM worker_identities WHERE role=?', job.task.role);
      if (!this.current(job) || !this.write(
        "UPDATE worker_slot SET phase='sending' WHERE id=1 AND attempt_id=? AND phase='claimed'", job.attempt.id).changes) return false;
      this.event(job.review, 'sending', job.attempt.id + ':sending',
        { agent_id: identity.agent_id, thread_id: identity.thread_id }, job.task, job.attempt);
      return true;
    });
  }

  terminal(job, outcome, payload) {
    return this.transaction(() => {
      if (!['completed', 'failed'].includes(outcome) || !this.current(job) || !this.write(
        "UPDATE worker_slot SET phase='terminal' WHERE id=1 AND attempt_id=? AND phase='sending'", job.attempt.id).changes) return false;
      const digest = hashValue({ outcome, payload });
      this.write('INSERT INTO worker_results VALUES (?,?,?,?)', job.attempt.id, outcome, JSON.stringify(payload), digest);
      this.event(job.review, 'fixture_terminal', job.attempt.id + ':terminal', { outcome, digest }, job.task, job.attempt);
      return true;
    });
  }

  cancelUndispatched(attemptId) {
    return this.transaction(() => {
      const job = this.occupiedJob();
      if (!job || job.attempt.id !== attemptId || this.slot().phase !== 'claimed') return false;
      if (!super.confirmFailure(job)) return false;
      this.event(job.review, 'cancelled_before_dispatch', job.attempt.id + ':cancel', {}, job.task, job.attempt);
      this.#release();
      return true;
    });
  }

  reconcile(attemptId) {
    return this.transaction(() => {
      const job = this.occupiedJob();
      if (!job || job.attempt.id !== attemptId || this.slot().phase !== 'terminal') return false;
      const result = this.get('SELECT * FROM worker_results WHERE attempt_id=?', job.attempt.id);
      if (!result) return false;
      const payload = JSON.parse(result.payload);
      if (result.digest !== hashValue({ outcome: result.outcome, payload })) throw new Error('Resultado persistido alterado.');
      let accepted;
      this.#finalizing = true;
      try {
        if (result.outcome === 'failed') accepted = super.confirmFailure(job);
        else if (job.task.role === 'qa') accepted = super.acknowledge(job, payload.digest);
        else accepted = super.acceptArtifact(job, payload);
      } finally {
        this.#finalizing = false;
      }
      if (!accepted) throw new Error('Resultado sin aceptación; se conserva el cupo.');
      this.event(job.review, 'slot_reconciled', job.attempt.id + ':reconcile',
        { outcome: result.outcome, digest: result.digest }, job.task, job.attempt);
      this.#release();
      return true;
    });
  }

  #release() {
    this.write("UPDATE worker_slot SET attempt_id=NULL,phase='idle' WHERE id=1");
  }

  finish(job) {
    if (!this.#finalizing) throw new Error('La finalización requiere reconciliación.');
    super.finish(job);
  }

  stage() { throw new Error('Use terminal para registrar el resultado del simulador.'); }
  recover() { throw new Error('Use reconcile para recuperar un resultado persistido.'); }
  acceptArtifact() { throw new Error('Use reconcile para aceptar el resultado.'); }
  confirmFailure() { throw new Error('Use reconcile o cancelUndispatched.'); }
  acknowledge() { throw new Error('Use reconcile para registrar el acuse.'); }
  block() { throw new Error('Un envío sin resultado conserva el cupo en sending.'); }
}
