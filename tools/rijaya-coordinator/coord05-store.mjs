import { DatabaseSync } from 'node:sqlite';
import { readFileSync } from 'node:fs';
import { randomUUID } from 'node:crypto';
import { normalizePath, paths, sha } from './coord05-files.mjs';

export const roles = ['frontend', 'backend', 'database'];
const version = 1;
const goals = {
  frontend: 'Presentar id, estado y avance del pedido ficticio.',
  backend: 'Normalizar una fila sintética al contrato acordado.',
  database: 'Proponer como texto una tabla compatible con el ejemplo de Backend.',
  qa: 'Verificar la integración aislada y acusar el hash exacto del candidato.',
};

export const hashValue = value => sha(JSON.stringify(value));

export class PilotStore {
  constructor(file, { readOnly = false } = {}) {
    this.db = new DatabaseSync(file, { readOnly });
    if (!readOnly) this.db.exec(readFileSync(new URL('./coord05-schema.sql', import.meta.url), 'utf8'));
  }

  get(sql, ...args) { return this.db.prepare(sql).get(...args); }
  all(sql, ...args) { return this.db.prepare(sql).all(...args); }
  write(sql, ...args) { return this.db.prepare(sql).run(...args); }
  close() { this.db.close(); }

  transaction(fn) {
    this.db.exec('BEGIN IMMEDIATE');
    try {
      const result = fn();
      this.db.exec('COMMIT');
      return result;
    } catch (error) {
      this.db.exec('ROLLBACK');
      throw error;
    }
  }

  event(review, kind, key, payload = {}, task = null, attempt = null) {
    this.write('INSERT INTO events(review_id,task_id,attempt_id,kind,message_id,idempotency_key,payload) VALUES (?,?,?,?,?,?,?)',
      review.id, task?.id ?? null, attempt?.id ?? null, kind, randomUUID(), key, JSON.stringify(payload));
  }

  review() { return this.get('SELECT * FROM reviews'); }
  task(review, role) { return this.get('SELECT * FROM tasks WHERE review_id=? AND role=?', review.id, role); }

  plan(folio, baseSha, inputsHash, assignments = paths, { multipleReviews = false } = {}) {
    if (!/^[a-z0-9-]{1,60}$/.test(folio) || !/^(?:[a-f0-9]{40}|[a-f0-9]{64})$/.test(baseSha) || !/^[a-f0-9]{64}$/.test(inputsHash)) {
      throw new Error('Contrato inicial inválido.');
    }
    return this.transaction(() => {
      if (!multipleReviews && this.review()) throw new Error('Cada base del piloto contiene una revisión.');
      this.write('INSERT INTO reviews VALUES (?,?,?,?,?)', randomUUID(), folio, baseSha, version, inputsHash);
      const review = this.get('SELECT * FROM reviews WHERE folio=?', folio);
      for (const role of [...roles, 'qa']) {
        const id = randomUUID();
        const path = role === 'qa' ? null : normalizePath(assignments[role]);
        if (path && !Object.values(paths).includes(path)) throw new Error('Archivo ajeno a las fixtures.');
        const dependsOn = role === 'database' ? [this.task(review, 'backend').id]
          : role === 'qa' ? roles.map(name => this.task(review, name).id) : [];
        const contract = { task_id: id, review_id: review.id, folio, base_sha: baseSha, version, role,
          objective: goals[role], inputs_hash: inputsHash, depends_on: dependsOn, reads: path ? [path] : Object.values(paths),
          writes: path ? [path] : [], acceptance: role === 'qa' ? 'Manifiesto y pruebas coherentes' : 'Parche válido y limitado a la reserva' };
        this.write('INSERT INTO tasks VALUES (?,?,?,?,?,?)', id, review.id, role, path, JSON.stringify(contract),
          dependsOn.length ? 'waiting' : 'ready');
        for (const upstream of dependsOn) this.write('INSERT INTO dependencies VALUES (?,?)', id, upstream);
      }
      this.event(review, 'decision_recorded', review.id + ':contract', { version, base_sha: baseSha, inputs_hash: inputsHash });
      return review;
    });
  }

  dependencies(task) {
    return this.all(`SELECT t.id,t.role,t.state,a.digest,a.payload FROM dependencies d JOIN tasks t ON t.id=d.upstream
      LEFT JOIN artifacts a ON a.task_id=t.id WHERE d.task_id=? ORDER BY t.role`, task.id);
  }

  claim(review, role) {
    return this.transaction(() => {
      const task = this.task(review, role);
      if (task?.state !== 'ready') return null;
      const deps = this.dependencies(task);
      if (deps.some(dep => dep.state !== 'accepted' || !dep.digest)) return null;
      const candidate = role === 'qa' ? this.candidate(review) : null;
      if (role === 'qa' && !candidate) return null;
      if (task.path && this.all('SELECT path FROM reservations').some(row =>
        row.path === task.path || row.path.startsWith(task.path + '/') || task.path.startsWith(row.path + '/'))) return null;

      const generation = this.get('SELECT count(*) AS n FROM attempts WHERE task_id=?', task.id).n + 1;
      if (generation > 2) return null;
      const attempt = { id: randomUUID(), generation, input_hash: candidate?.digest ?? deps[0]?.digest ?? null };
      this.write("INSERT INTO attempts VALUES (?,?,?,'active',?)", attempt.id, task.id, generation, attempt.input_hash);
      if (task.path) this.write('INSERT INTO reservations VALUES (?,?)', task.path, attempt.id);
      this.write("UPDATE tasks SET state='active' WHERE id=?", task.id);
      this.event(review, 'claimed', attempt.id + ':claim', { role, generation, input_hash: attempt.input_hash }, task, attempt);
      return { review, task, attempt, dependencies: deps };
    });
  }

  current(job) {
    return this.get(`SELECT a.* FROM attempts a JOIN tasks t ON t.id=a.task_id
      WHERE a.id=? AND a.task_id=? AND a.generation=? AND t.review_id=?`,
    job.attempt.id, job.task.id, job.attempt.generation, job.review.id);
  }

  block(job, reason) {
    return this.transaction(() => {
      if (!['resultado_incierto', 'salida_invalida'].includes(reason) || this.current(job)?.state !== 'active') return false;
      this.write("UPDATE attempts SET state='blocked' WHERE id=?", job.attempt.id);
      this.write("UPDATE tasks SET state='blocked' WHERE id=?", job.task.id);
      this.event(job.review, 'blocked', job.attempt.id + ':blocked', { reason }, job.task, job.attempt);
      return true;
    });
  }

  confirmFailure(job) {
    return this.transaction(() => {
      if (this.current(job)?.state !== 'active') return false;
      this.write("UPDATE attempts SET state='failed' WHERE id=?", job.attempt.id);
      this.write("UPDATE tasks SET state='failed' WHERE id=?", job.task.id);
      this.write('DELETE FROM reservations WHERE attempt_id=?', job.attempt.id);
      this.event(job.review, 'failed_confirmed', job.attempt.id + ':failed', {}, job.task, job.attempt);
      return true;
    });
  }

  retry(review, role) {
    return this.transaction(() => {
      const task = this.task(review, role);
      if (task?.state !== 'failed' || this.get('SELECT count(*) AS n FROM attempts WHERE task_id=?', task.id).n >= 2) return false;
      this.write("UPDATE tasks SET state='ready' WHERE id=?", task.id);
      this.event(review, 'retry_ready', task.id + ':retry', {}, task);
      return true;
    });
  }

  artifacts(review) {
    return this.all(`SELECT t.role,a.digest,a.payload FROM artifacts a JOIN tasks t ON t.id=a.task_id
      WHERE t.review_id=? ORDER BY t.role`, review.id).map(row => ({ ...row, payload: JSON.parse(row.payload) }));
  }

  stage(job, payload, pid) {
    return this.transaction(() => {
      if (this.current(job)?.state !== 'active' || !Number.isInteger(pid) || pid <= 0) return false;
      const digest = hashValue(payload);
      this.write('INSERT INTO staged VALUES (?,?,?)', job.attempt.id, digest, JSON.stringify(payload));
      this.event(job.review, 'worker_exited', job.attempt.id + ':exit', { pid, code: 0, digest }, job.task, job.attempt);
      return true;
    });
  }

  recover(review, role) {
    const task = this.task(review, role);
    if (task?.state !== 'blocked' && task?.state !== 'active') return false;
    const attempt = this.get("SELECT * FROM attempts WHERE task_id=? AND state IN ('active','blocked')", task.id);
    const staged = this.get('SELECT * FROM staged WHERE attempt_id=?', attempt.id);
    if (!staged) return false;
    return this.acceptArtifact({ review, task, attempt }, JSON.parse(staged.payload), true);
  }

  acceptArtifact(job, payload, recovering = false) {
    return this.transaction(() => {
      const current = this.current(job);
      if (!current || !['active', 'blocked'].includes(current.state)) return false;
      const review = this.get('SELECT * FROM reviews WHERE id=?', job.review.id);
      const task = this.get('SELECT * FROM tasks WHERE id=?', current.task_id);
      const reserved = this.get('SELECT path FROM reservations WHERE attempt_id=?', current.id);
      if (!reserved || reserved.path !== task.path || payload.path !== task.path ||
          payload.review_id !== review.id || payload.base_sha !== review.base_sha ||
          payload.attempt_id !== current.id || payload.input_hash !== current.input_hash) {
        throw new Error('Entrega ajena al contrato o a la reserva.');
      }
      const digest = hashValue(payload);
      if (recovering) {
        const staged = this.get('SELECT digest FROM staged WHERE attempt_id=?', current.id);
        const exit = this.get("SELECT payload FROM events WHERE attempt_id=? AND kind='worker_exited'", current.id);
        if (staged?.digest !== digest || !exit || JSON.parse(exit.payload).digest !== digest) return false;
        this.event(job.review, 'recovered', current.id + ':recovered', { digest }, task, current);
      } else if (current.state !== 'active') return false;
      this.write('INSERT INTO artifacts VALUES (?,?,?,?)', task.id, current.id, digest, JSON.stringify(payload));
      this.finish(job);
      this.event(job.review, 'artifact_ready', task.id + ':accepted', { role: task.role, digest }, task, current);
      const database = this.task(job.review, 'database');
      if (task.role === 'backend' && database.state === 'waiting') {
        this.write("UPDATE tasks SET state='ready' WHERE id=?", database.id);
        this.event(job.review, 'dependency_ready', database.id + ':backend', { role: 'backend', digest }, database, current);
      }
      return true;
    });
  }

  finish(job) {
    this.write("UPDATE attempts SET state='accepted' WHERE id=?", job.attempt.id);
    this.write("UPDATE tasks SET state='accepted' WHERE id=?", job.task.id);
    this.write('DELETE FROM reservations WHERE attempt_id=?', job.attempt.id);
  }

  candidate(review) {
    const row = this.get('SELECT * FROM candidates WHERE review_id=?', review.id);
    return row && { digest: row.digest, manifest: JSON.parse(row.manifest) };
  }

  publish(review, manifest) {
    return this.transaction(() => {
      const digest = hashValue(manifest);
      const existing = this.candidate(review);
      if (existing) {
        if (existing.digest !== digest) throw new Error('El candidato es inmutable.');
        return existing;
      }
      const artifacts = this.artifacts(review);
      if (artifacts.length !== roles.length || manifest.review_id !== review.id || manifest.base_sha !== review.base_sha ||
          manifest.inputs_hash !== review.inputs_hash || manifest.contract_version !== review.contract_version ||
          hashValue(manifest.artifacts) !== hashValue(roles.map(role => artifacts.find(item => item.role === role)?.digest))) {
        throw new Error('Candidato incompleto o de otra revisión.');
      }
      this.write('INSERT INTO candidates VALUES (?,?,?)', review.id, digest, JSON.stringify(manifest));
      this.write("UPDATE tasks SET state='ready' WHERE review_id=? AND role='qa'", review.id);
      this.event(review, 'qa_ready', review.id + ':candidate', { digest });
      return { digest, manifest };
    });
  }

  acknowledge(job, digest) {
    return this.transaction(() => {
      const current = this.current(job);
      const qa = this.task(job.review, 'qa');
      if (qa.id !== job.task.id || current?.state !== 'active' ||
          current.input_hash !== digest || this.candidate(job.review)?.digest !== digest) return false;
      this.write('INSERT INTO receipts VALUES (?,?,?)', job.review.id, current.id, digest);
      this.finish(job);
      this.event(job.review, 'qa_acknowledged', job.review.id + ':qa', { digest }, qa, current);
      return true;
    });
  }

  approve(review, sha, digest, operator, verifiedManifest) {
    return this.transaction(() => {
      const current = this.get('SELECT * FROM reviews WHERE id=?', review.id);
      if (!current) throw new Error('Revisión de aprobación inexistente.');
      const candidate = this.candidate(current);
      const receipt = this.get('SELECT * FROM receipts WHERE review_id=?', current.id);
      const artifacts = this.artifacts(current);
      if (current.id !== review.id || !/^[a-z0-9_.-]{1,64}$/i.test(operator) ||
          current.base_sha !== sha || candidate?.digest !== digest || receipt?.digest !== digest ||
          hashValue(candidate.manifest) !== digest || hashValue(verifiedManifest) !== digest ||
          artifacts.some(item => hashValue(item.payload) !== item.digest) ||
          hashValue(roles.map(role => artifacts.find(item => item.role === role)?.digest)) !==
            hashValue(candidate.manifest.artifacts)) {
        throw new Error('La aprobación no corresponde a un candidato QA vigente e íntegro.');
      }
      if (this.get('SELECT 1 FROM approvals WHERE review_id=?', review.id)) return false;
      this.write('INSERT INTO approvals VALUES (?,?,?,?)', review.id, sha, digest, operator);
      this.event(review, 'human_approved', review.id + ':approval', { operator, base_sha: sha, digest });
      return true;
    });
  }
}
