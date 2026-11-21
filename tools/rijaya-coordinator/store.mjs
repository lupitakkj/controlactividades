import { DatabaseSync } from 'node:sqlite';
import { readFileSync } from 'node:fs';
import { randomUUID } from 'node:crypto';

export class Store {
  constructor(path) {
    this.db = new DatabaseSync(path);
    this.db.exec(readFileSync(new URL('./schema.sql', import.meta.url), 'utf8'));
  }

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

  run(sql, ...args) { return this.db.prepare(sql).run(...args); }
  get(sql, ...args) { return this.db.prepare(sql).get(...args); }
  all(sql, ...args) { return this.db.prepare(sql).all(...args); }

  event(kind, taskId, messageId = null, attemptId = null) {
    this.run('INSERT INTO events(kind,task_id,message_id,attempt_id) VALUES (?,?,?,?)',
      kind, taskId, messageId, attemptId);
  }

  init(key, sha) {
    return this.transaction(() => {
      const existing = this.get('SELECT * FROM tasks WHERE pilot_key=?', key);
      if (existing) {
        if (existing.source_sha !== sha) throw new Error('La revisión fijada cambió; use otro folio.');
        return existing.id;
      }
      for (const role of ['frontend', 'qa']) {
        this.run('INSERT INTO agents VALUES (?,?) ON CONFLICT(role) DO NOTHING', randomUUID(), role);
      }
      const id = randomUUID();
      const message = randomUUID();
      this.run("INSERT INTO tasks VALUES (?,?,?,'queued')", id, key, sha);
      this.run("INSERT INTO messages VALUES (?,?,NULL,?,'review',?,NULL,'{}','queued')",
        message, id, this.agent('frontend').id, `${id}:review`);
      this.event('enqueued', id, message);
      return id;
    });
  }

  agent(role) { return this.get('SELECT * FROM agents WHERE role=?', role); }
  chat(role) {
    return this.get('SELECT chats.* FROM chats JOIN agents ON agents.id=chats.agent_id WHERE role=?', role);
  }
  saveChat(role, threadId, profileHash) {
    return this.transaction(() => {
      this.run('INSERT INTO chats VALUES (?,?,?,?)', randomUUID(), this.agent(role).id, threadId, profileHash);
      return this.chat(role);
    });
  }
  message(taskId, kind) { return this.get('SELECT * FROM messages WHERE task_id=? AND kind=?', taskId, kind); }

  claim(taskId, kind) {
    return this.transaction(() => {
      const msg = this.message(taskId, kind);
      if (msg?.state !== 'queued') return null;
      const active = this.get(`SELECT 1 FROM attempts JOIN messages ON messages.id=attempts.message_id
        WHERE recipient_id=? AND attempts.state IN ('processing','blocked') LIMIT 1`, msg.recipient_id);
      if (active) return null;
      const id = randomUUID();
      const number = 1 + this.get('SELECT count(*) AS n FROM attempts WHERE message_id=?', msg.id).n;
      this.run("UPDATE messages SET state='processing' WHERE id=?", msg.id);
      this.run("INSERT INTO attempts VALUES (?,?,?,NULL,NULL,'processing')", id, msg.id, number);
      this.event('claimed', taskId, msg.id, id);
      return { id, msg };
    });
  }

  setTurn(claim, chatId, turnId) {
    this.transaction(() => {
      if (!this.run("UPDATE attempts SET chat_id=?,turn_id=? WHERE id=? AND state='processing' AND turn_id IS NULL",
        chatId, turnId, claim.id).changes) throw new Error('Intento sin reserva activa.');
      this.event('turn_started', claim.msg.task_id, claim.msg.id, claim.id);
    });
  }

  fail(claim, state) {
    if (!['failed', 'blocked'].includes(state)) throw new Error('Estado inválido.');
    this.transaction(() => {
      if (!this.run("UPDATE attempts SET state=? WHERE id=? AND state='processing'", state, claim.id).changes) return;
      this.run('UPDATE messages SET state=? WHERE id=?', state, claim.msg.id);
      this.event(state, claim.msg.task_id, claim.msg.id, claim.id);
    });
  }

  retry(taskId, kind) {
    return this.transaction(() => {
      const msg = this.message(taskId, kind);
      if (msg?.state !== 'failed' ||
          this.get('SELECT count(*) AS n FROM attempts WHERE message_id=?', msg.id).n >= 2) return false;
      this.run("UPDATE messages SET state='queued' WHERE id=?", msg.id);
      this.event('retry_queued', taskId, msg.id);
      return true;
    });
  }

  accept(claim, payload) {
    return this.transaction(() => {
      const { msg, id } = claim;
      if (!this.run("UPDATE attempts SET state='accepted' WHERE id=? AND message_id=? AND state='processing' AND turn_id IS NOT NULL",
        id, msg.id).changes) return false;
      const encoded = JSON.stringify(payload);
      this.run('INSERT INTO receipts VALUES (?,?,?)', msg.id, id, encoded);
      this.run("UPDATE messages SET state='acknowledged' WHERE id=?", msg.id);
      this.event(msg.kind === 'review' ? 'report_saved' : 'ack_saved', msg.task_id, msg.id, id);
      if (msg.kind === 'review') {
        const report = randomUUID();
        this.run("INSERT INTO messages VALUES (?,?,?,?,'report',?,?,?,'queued')", report,
          msg.task_id, msg.recipient_id, this.agent('qa').id, `${msg.task_id}:report`, msg.id, encoded);
        this.run("UPDATE tasks SET state='report_saved' WHERE id=?", msg.task_id);
        this.event('enqueued', msg.task_id, report);
      } else {
        this.run("UPDATE tasks SET state='acknowledged' WHERE id=?", msg.task_id);
      }
      return true;
    });
  }

  close() { this.db.close(); }
}
