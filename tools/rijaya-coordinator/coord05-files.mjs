import { createHash } from 'node:crypto';
import { closeSync, fstatSync, ftruncateSync, lstatSync, mkdirSync, mkdtempSync,
  openSync, readFileSync, realpathSync, writeFileSync } from 'node:fs';
import { isAbsolute, join, relative, sep } from 'node:path';

export const paths = Object.freeze({
  frontend: 'render-order.mjs',
  backend: 'normalize-order.mjs',
  database: 'orders-proposal.sql',
});

export const baseFiles = Object.freeze({
  [paths.frontend]: '// Presentación del pedido ficticio.\n',
  [paths.backend]: '// Normalización del pedido ficticio.\n',
  [paths.database]: '-- Propuesta de esquema para pedidos ficticios.\n',
});

export function sha(text) {
  return createHash('sha256').update(text).digest('hex');
}

export function normalizePath(path) {
  if (typeof path !== 'string') throw new Error('Ruta de archivo inválida.');
  const parts = path.replaceAll('\\', '/').split('/');
  for (const part of parts) {
    if (!/^[a-z0-9_-][a-z0-9._-]*$/i.test(part) || part.endsWith('.') ||
        /^(?:con|prn|aux|nul|com[0-9]|lpt[0-9])(?:\.|$)/i.test(part)) {
      throw new Error('Ruta de archivo inválida.');
    }
  }
  return parts.join('/').toLowerCase();
}

function within(root, target) {
  const rel = relative(root, target);
  return rel === '' || (!isAbsolute(rel) && rel !== '..' && !rel.startsWith('..' + sep));
}

function checkText(text) {
  if (typeof text !== 'string' || Buffer.byteLength(text) >= 65536 || /[\0\r]/.test(text) ||
      (text.length > 0 && !text.endsWith('\n'))) {
    throw new Error('Se requiere texto LF de menos de 64 KiB, con salto de línea final.');
  }
}

function directory(path) {
  const stat = lstatSync(path);
  if (!stat.isDirectory() || stat.isSymbolicLink() || realpathSync.native(path) !== path) {
    throw new Error('Directorio de aislamiento inválido.');
  }
}

export class Sandbox {
  #workspaces = new Map();
  #root;
  #checkout;

  constructor(checkout, root) {
    this.#checkout = realpathSync.native(checkout);
    if (!lstatSync(root).isDirectory()) throw new Error('Raíz de aislamiento inválida.');
    this.#root = realpathSync.native(root);
    directory(this.#root);
    if (within(this.#checkout, this.#root)) throw new Error('La raíz debe quedar fuera del checkout.');
  }

  workspace(label, files, { readOnly = false } = {}) {
    if (typeof label !== 'string' || !/^[a-z0-9_-]+$/i.test(label)) throw new Error('Etiqueta inválida.');
    directory(this.#root);
    const entries = Object.entries(files).map(([path, text]) => {
      checkText(text);
      return [normalizePath(path), text];
    });
    const allowed = new Set(entries.map(([path]) => path));
    if (allowed.size !== entries.length || [...allowed].some(path =>
      path.split('/').slice(0, -1).some((_, index, parts) => allowed.has(parts.slice(0, index + 1).join('/'))))) {
      throw new Error('Rutas de trabajo en conflicto.');
    }
    const dir = realpathSync.native(mkdtempSync(join(this.#root, label + '-')));
    if (!within(this.#root, dir) || within(this.#checkout, dir)) throw new Error('Espacio fuera de alcance.');
    for (const [path, text] of entries) {
      const parts = path.split('/');
      const file = parts.pop();
      let parent = dir;
      for (const part of parts) {
        parent = join(parent, part);
        try { mkdirSync(parent); } catch (error) { if (error.code !== 'EEXIST') throw error; }
        directory(parent);
      }
      writeFileSync(join(parent, file), text, { flag: 'wx' });
    }
    this.#workspaces.set(dir, { allowed, readOnly });
    return dir;
  }

  #file(dir, path, writing) {
    const workspace = this.#workspaces.get(dir);
    if (!workspace || (writing && workspace.readOnly)) throw new Error('Espacio sin permiso de acceso.');
    const key = normalizePath(path);
    if (!workspace.allowed.has(key)) throw new Error('Archivo fuera de la lista permitida.');
    directory(this.#root);
    directory(dir);
    const parts = key.split('/');
    const name = parts.pop();
    let parent = dir;
    for (const part of parts) {
      parent = join(parent, part);
      directory(parent);
    }
    const file = join(parent, name);
    const stat = lstatSync(file);
    if (!stat.isFile() || stat.isSymbolicLink() || stat.nlink !== 1 ||
        realpathSync.native(file) !== file || within(this.#checkout, file)) {
      throw new Error('Archivo enlazado o fuera de alcance.');
    }
    return file;
  }

  read(dir, path) {
    const fd = openSync(this.#file(dir, path, false), 'r');
    try {
      const stat = fstatSync(fd);
      if (!stat.isFile() || stat.nlink !== 1 || stat.size >= 65536) throw new Error('Archivo inválido.');
      const text = new TextDecoder('utf-8', { fatal: true, ignoreBOM: true }).decode(readFileSync(fd));
      checkText(text);
      return text;
    } finally { closeSync(fd); }
  }

  write(dir, path, text) {
    checkText(text);
    const fd = openSync(this.#file(dir, path, true), 'r+');
    try {
      const stat = fstatSync(fd);
      if (!stat.isFile() || stat.nlink !== 1) throw new Error('Archivo enlazado o fuera de alcance.');
      writeFileSync(fd, text);
      ftruncateSync(fd, Buffer.byteLength(text));
    } finally { closeSync(fd); }
  }
}

function lines(text) {
  return text ? text.slice(0, -1).split('\n') : [];
}

export function patchFor(path, before, after) {
  const key = normalizePath(path);
  checkText(before);
  checkText(after);
  const prior = lines(before);
  const next = lines(after);
  const text = before === after ? '' : [
    'diff --git a/' + key + ' b/' + key,
    '--- a/' + key,
    '+++ b/' + key,
    '@@ -' + (prior.length ? 1 : 0) + ',' + prior.length + ' +' +
      (next.length ? 1 : 0) + ',' + next.length + ' @@',
    ...prior.map(line => '-' + line),
    ...next.map(line => '+' + line),
  ].join('\n') + '\n';
  return { path: key, beforeHash: sha(before), afterHash: sha(after), text };
}
