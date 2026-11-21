import { DatabaseSync } from 'node:sqlite';
import { readFileSync } from 'node:fs';
import { randomUUID } from 'node:crypto';
import { digest, roles, specialists, validate, version } from './coord04-contract.mjs';

export class ReviewStore {
  constructor(path) {
    this.db = new DatabaseSync(path);
    this.db.exec(readFileSync(new URL('./coord04-schema.sql', import.meta.url), 'utf8'));
  }

  query(sql, ...args) { return this.db.prepare(sql).all(...args); }
  get(sql, ...args) { return this.db.prepare(sql).get(...args); }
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

  event(review, kind, attempt = null, instance = null, details = {}) {
    this.write('INSERT INTO events(review_id,kind,attempt_id,instance_id,pid,exit_code,signal) VALUES (?,?,?,?,?,?,?)',
      review.review_id, kind, attempt?.attempt_id ?? null, instance, details.pid ?? null,
      details.code ?? null, details.signal ?? null);
  }

  review(folio) { return this.get('SELECT * FROM reviews WHERE folio=?', folio); }
  create(folio, sha, contextHash) {
    return this.transaction(() => {
      const current = this.review(folio);
      if (current) {
        if (current.source_sha !== sha || current.contract_version !== version || current.context_hash !== contextHash) {
          throw new Error('El folio pertenece a otro contexto. Use un folio nuevo.');
        }
        return current;
      }
      for (const role of roles) {
        this.write('INSERT INTO agents VALUES (?,?) ON CONFLICT(role) DO NOTHING', randomUUID(), role);
      }
      const id = randomUUID();
      this.write('INSERT INTO reviews VALUES (?,?,?,?,?)', id, folio, sha, version, contextHash);
      const review = this.review(folio);
      for (const role of specialists) this.enqueue(review, role);
      return review;
    });
  }

  enqueue(review, role) {
    this.write("INSERT INTO messages VALUES (?,?,?,?,'queued')", randomUUID(), review.review_id, role,
      review.review_id + ':' + role);
  }

  message(review, role) {
    return this.get('SELECT * FROM messages WHERE review_id=? AND role=?', review.review_id, role);
  }

  claim(review, role) {
    return this.transaction(() => {
      const message = this.message(review, role);
      if (message?.state !== 'queued' || this.get(
        "SELECT 1 FROM attempts WHERE role=? AND state IN ('processing','blocked','recovering')", role) || !this.capacity()) {
        return null;
      }
      const attempt = { attempt_id: randomUUID(), message_id: message.message_id, role };
      const ordinal = 1 + this.get('SELECT count(*) AS n FROM attempts WHERE message_id=?', message.message_id).n;
      this.write("INSERT INTO attempts VALUES (?,?,?,?,'processing',NULL,NULL)", attempt.attempt_id,
        message.message_id, role, ordinal);
      this.write("UPDATE messages SET state='processing' WHERE message_id=?", message.message_id);
      this.event(review, 'claimed', attempt);
      return { review, message, attempt };
    });
  }

  capacity() {
    return this.get("SELECT count(*) AS n FROM attempts WHERE state IN ('processing','recovering')").n < 2;
  }

  session(role) { return this.get('SELECT * FROM sessions WHERE role=?', role); }
  saveSession(role, thread, profile) {
    this.write('INSERT INTO sessions VALUES (?,?,?,?)', randomUUID(), role, thread, profile);
    return this.session(role);
  }

  setTurn(job, session, turn) {
    if (session.role !== job.message.role || typeof turn !== 'string' || !turn ||
        !this.write("UPDATE attempts SET session_id=?,turn_id=? WHERE attempt_id=? AND state='processing' AND turn_id IS NULL",
          session.session_id, turn, job.attempt.attempt_id).changes) throw new Error('Turno sin reserva válida.');
  }

  setState(job, state) {
    const { review, message, attempt } = job;
    return this.transaction(() => {
      if (!this.write("UPDATE attempts SET state=? WHERE attempt_id=? AND state IN ('processing','recovering')",
        state, attempt.attempt_id).changes) return false;
      this.write('UPDATE messages SET state=? WHERE message_id=?', state, message.message_id);
      this.event(review, state, attempt);
      return true;
    });
  }

  retry(review, role) {
    return this.transaction(() => {
      const message = this.message(review, role);
      if (message?.state !== 'failed' || this.get('SELECT count(*) AS n FROM attempts WHERE message_id=?',
        message.message_id).n >= 2) return false;
      this.write("UPDATE messages SET state='queued' WHERE message_id=?", message.message_id);
      this.event(review, 'retry_queued');
      return true;
    });
  }

  recovery(review, role) {
    return this.transaction(() => {
      const message = this.message(review, role);
      if (message?.state !== 'blocked' || !this.capacity()) return null;
      const attempt = this.get("SELECT * FROM attempts WHERE message_id=? AND state='blocked' AND turn_id IS NOT NULL",
        message.message_id);
      if (!attempt || !this.get("SELECT 1 FROM events WHERE attempt_id=? AND kind='server_exit' AND pid IS NOT NULL",
        attempt.attempt_id)) return null;
      this.write("UPDATE attempts SET state='recovering' WHERE attempt_id=?", attempt.attempt_id);
      this.write("UPDATE messages SET state='recovering' WHERE message_id=?", message.message_id);
      this.event(review, 'recovery_started', attempt);
      return { review, message, attempt };
    });
  }

  packet(review) {
    const row = this.get('SELECT * FROM packages WHERE review_id=?', review.review_id);
    return row && { digest: row.digest, ...JSON.parse(row.payload) };
  }

  accept(job, value) {
    const { review, message, attempt } = job;
    return this.transaction(() => {
      if (!this.write(`UPDATE attempts SET state='accepted' WHERE attempt_id=? AND message_id=?
        AND state IN ('processing','recovering') AND turn_id IS NOT NULL`, attempt.attempt_id, message.message_id).changes) return false;
      const payload = validate(review, message, this.packet(review), value);
      this.write("UPDATE messages SET state='accepted' WHERE message_id=?", message.message_id);
      if (message.role === 'qa') {
        this.write('INSERT INTO receipts VALUES (?,?,?,?)', review.review_id, message.message_id,
          attempt.attempt_id, JSON.stringify(payload));
        this.event(review, 'qa_acknowledged', attempt);
        return true;
      }
      this.write('INSERT INTO reports VALUES (?,?,?,?,?,?)', review.review_id, message.role, message.message_id,
        attempt.attempt_id, JSON.stringify(payload), digest(payload));
      this.event(review, 'report_saved', attempt);
      const reports = specialists.map(role => this.get('SELECT role,digest,payload FROM reports WHERE review_id=? AND role=?',
        review.review_id, role));
      if (reports.every(Boolean)) {
        const packet = { review_id: review.review_id, source_sha: review.source_sha, contract_version: version,
          reports: reports.map(row => ({ role: row.role, digest: row.digest, report: JSON.parse(row.payload) })) };
        this.write('INSERT INTO packages VALUES (?,?,?)', review.review_id, digest(packet), JSON.stringify(packet));
        this.enqueue(review, 'qa');
        this.event(review, 'qa_enqueued');
      }
      return true;
    });
  }

  summary(review) {
    const id = review.review_id;
    const receipt = this.get('SELECT payload FROM receipts WHERE review_id=?', id);
    return {
      review,
      messages: this.query('SELECT role,state FROM messages WHERE review_id=? ORDER BY rowid', id),
      turns: this.query(`SELECT a.role,s.session_id,s.thread_id,a.turn_id,a.state FROM attempts a
        JOIN sessions s ON s.session_id=a.session_id JOIN messages m ON m.message_id=a.message_id WHERE m.review_id=?`, id),
      package_hash: this.packet(review)?.digest ?? null,
      reports: this.query('SELECT role,digest,payload FROM reports WHERE review_id=? ORDER BY role', id)
        .map(row => ({ role: row.role, digest: row.digest, report: JSON.parse(row.payload) })),
      qa: receipt ? JSON.parse(receipt.payload) : null,
      events: this.query('SELECT seq,kind,attempt_id,instance_id,pid,exit_code,signal,at FROM events WHERE review_id=? ORDER BY seq', id),
    };
  }
}
