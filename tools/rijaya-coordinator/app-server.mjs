import { spawn } from 'node:child_process';
import { createInterface } from 'node:readline';
import { once } from 'node:events';

export class AppServer {
  constructor(binary, cwd, {
    args = ['app-server', '--listen', 'stdio://', '-c', 'web_search="disabled"'],
    onLifecycle = () => {},
  } = {}) {
    this.lifecycle = (kind, code = null, signal = null) =>
      onLifecycle(kind, { pid: this.child.pid ?? null, code, signal });
    this.child = spawn(binary, args, {
      cwd, windowsHide: true, stdio: ['pipe', 'pipe', 'ignore'],
    });
    this.pending = new Map();
    this.seq = 0;
    this.active = null;
    this.closed = false;
    const lost = () => {
      this.closed = true;
      for (const pending of this.pending.values()) pending.reject(new Error('Conexión RPC cerrada.'));
      this.active?.reject(new Error('Conexión RPC cerrada durante el turno.'));
    };
    this.child.on('spawn', () => this.lifecycle('spawn'));
    this.child.on('error', () => { lost(); this.lifecycle('failure'); });
    this.child.on('close', (code, signal) => {
      lost();
      if (!this.closing || code !== 0) this.lifecycle('failure', code, signal);
      this.lifecycle('exit', code, signal);
    });
    this.child.stdin.on('error', lost);
    createInterface({ input: this.child.stdout }).on('line', line => {
      let msg;
      try { msg = JSON.parse(line); } catch { return; }
      if (msg.method && Object.hasOwn(msg, 'id')) {
        this.send({ id: msg.id, error: { code: -32601, message: 'Operación no permitida en el piloto.' } });
      } else if (Object.hasOwn(msg, 'id')) {
        const pending = this.pending.get(msg.id);
        if (msg.error) pending?.reject(new Error('Solicitud RPC rechazada.'));
        else pending?.resolve(msg.result);
      } else if (this.active && msg.params?.threadId === this.active.threadId) {
        if (msg.method === 'item/completed' && msg.params.item?.type === 'agentMessage') {
          this.active.messages.set(msg.params.turnId, msg.params.item.text);
        } else if (msg.method === 'turn/completed') {
          this.active.terminals.set(msg.params.turn?.id, msg.params.turn);
        }
        this.active.check();
      }
    });
  }

  send(message) {
    if (!this.closed && !this.child.stdin.destroyed) this.child.stdin.write(JSON.stringify(message) + '\n');
  }

  rpc(method, params) {
    if (this.closed) return Promise.reject(new Error('App Server no disponible.'));
    const id = ++this.seq;
    let timer;
    return new Promise((resolve, reject) => {
      timer = setTimeout(() => reject(new Error('Tiempo de RPC agotado.')), 15000);
      this.pending.set(id, { resolve, reject });
      this.send({ id, method, params });
    }).finally(() => {
      clearTimeout(timer);
      this.pending.delete(id);
    });
  }

  async initialize() {
    await this.rpc('initialize', { clientInfo: { name: 'rijaya_coordinator', version: '0.1.0' } });
    this.send({ method: 'initialized' });
    this.lifecycle('initialized');
  }

  async accountReady() {
    const result = await this.rpc('account/read', { refreshToken: false });
    return Boolean(result?.account);
  }

  async runTurn(threadId, prompt, outputSchema, onStart) {
    if (this.active) throw new Error('Hay otro turno activo en este proceso.');
    let timer;
    let id;
    const result = new Promise((resolve, reject) => {
      const active = {
        threadId, messages: new Map(), terminals: new Map(), reject,
        check: () => {
          if (id && active.terminals.has(id)) {
            const turn = active.terminals.get(id);
            const text = (turn.items ?? []).filter(item => item.type === 'agentMessage').at(-1)?.text;
            resolve({ status: turn.status, text: text ?? active.messages.get(id) });
          }
        },
      };
      this.active = active;
      timer = setTimeout(() => reject(new Error('Tiempo de turno agotado.')), 180000);
      this.rpc('turn/start', { threadId, input: [{ type: 'text', text: prompt }], outputSchema })
        .then(response => {
          if (this.active !== active) return;
          id = response?.turn?.id;
          if (typeof id !== 'string' || !id) throw new Error('El turno no devolvió ID.');
          onStart(id);
          active.check();
        }).catch(reject);
    });
    try { return await result; } finally {
      clearTimeout(timer);
      this.active = null;
    }
  }

  async close() {
    if (!this.child.pid || this.child.exitCode !== null || this.child.signalCode !== null) return;
    this.closing = true;
    const exited = once(this.child, 'close');
    this.child.stdin.end();
    const timer = setTimeout(() => this.child.kill(), 3000);
    try { await exited; } finally { clearTimeout(timer); }
  }
}
