import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { linkSync, mkdirSync, mkdtempSync, readFileSync, renameSync, rmSync, symlinkSync,
  unlinkSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import test from 'node:test';
import { baseFiles, normalizePath, patchFor, paths, Sandbox, sha } from './coord05-files.mjs';

function fixture(t) {
  const root = mkdtempSync(join(tmpdir(), 'coord05-files-test-'));
  const checkout = join(root, 'checkout');
  const copies = join(root, 'copies');
  mkdirSync(checkout);
  mkdirSync(copies);
  t.after(() => rmSync(root, { recursive: true }));
  return { checkout, copies, sandbox: new Sandbox(checkout, copies) };
}

test('normaliza alias de Windows y rechaza rutas ambiguas', () => {
  assert.equal(normalizePath('DIR\\Render-ORDER.MJS'), 'dir/render-order.mjs');
  for (const path of ['', 'C:\\pedido.txt', '../pedido.txt', '/pedido.txt', '\\\\server\\share', 'file.txt:stream',
    'dir//file.txt', 'dir/./file.txt', 'name.', 'name ', 'NUL.txt', 'aux.json', 'dir/LPT1.txt']) {
    assert.throws(() => normalizePath(path), /Ruta de archivo inválida/);
  }
});

test('una copia no permite escribir en checkout, en otra tarea o en QA', t => {
  const { checkout, copies, sandbox } = fixture(t);
  const file = join(checkout, paths.frontend);
  writeFileSync(file, 'base principal\n');
  assert.throws(() => new Sandbox(checkout, checkout), /fuera del checkout/);
  assert.throws(() => sandbox.workspace('incorrecto', { 'file': '', 'FILE/test': '' }), /en conflicto/);
  assert.throws(() => sandbox.workspace('incorrecto', { 'file': '', 'FILE': '' }), /en conflicto/);
  const front = sandbox.workspace('frontend', { [paths.frontend]: baseFiles[paths.frontend] });
  const back = sandbox.workspace('backend', { [paths.backend]: baseFiles[paths.backend] });
  const qa = sandbox.workspace('qa', baseFiles, { readOnly: true });
  assert.notEqual(front, back);
  assert.ok(front.startsWith(copies));
  assert.throws(() => sandbox.write(checkout, paths.frontend, 'propuesta\n'), /sin permiso/);
  assert.throws(() => sandbox.write(front, '..\\checkout\\render-order.mjs', 'propuesta\n'), /Ruta de archivo/);
  assert.throws(() => sandbox.write(front, paths.backend, 'propuesta\n'), /fuera de la lista/);
  assert.throws(() => sandbox.write(qa, paths.frontend, 'propuesta\n'), /sin permiso/);
  sandbox.write(front, 'RENDER-ORDER.MJS', 'ok\n');
  assert.equal(sandbox.read(front, paths.frontend), 'ok\n');
  assert.equal(readFileSync(file, 'utf8'), 'base principal\n');
  assert.equal(sandbox.read(qa, paths.frontend), baseFiles[paths.frontend]);
});

test('rechaza un enlace duro incluso en la ruta reservada', t => {
  const { checkout, sandbox } = fixture(t);
  const target = join(checkout, paths.frontend);
  writeFileSync(target, 'principal\n');
  const dir = sandbox.workspace('frontend', { [paths.frontend]: baseFiles[paths.frontend] });
  const file = join(dir, paths.frontend);
  unlinkSync(file);
  linkSync(target, file);
  assert.throws(() => sandbox.write(dir, paths.frontend, 'alteración\n'), /enlazado/);
  assert.throws(() => sandbox.read(dir, paths.frontend), /enlazado/);
  assert.equal(readFileSync(target, 'utf8'), 'principal\n');
});

test('rechaza un directorio reservado reemplazado por un enlace a checkout', t => {
  const { checkout, sandbox } = fixture(t);
  const target = join(checkout, 'order.txt');
  writeFileSync(target, 'principal\n');
  const dir = sandbox.workspace('backend', { 'data/order.txt': 'copia\n' });
  renameSync(join(dir, 'data'), join(dir, 'original'));
  symlinkSync(checkout, join(dir, 'data'), process.platform === 'win32' ? 'junction' : 'dir');
  assert.throws(() => sandbox.write(dir, 'data/order.txt', 'alteración\n'), /Directorio de aislamiento/);
  assert.equal(readFileSync(target, 'utf8'), 'principal\n');
});

test('genera parche determinista que Git puede comprobar en una copia aislada', t => {
  const { sandbox, copies } = fixture(t);
  const name = paths.frontend;
  const before = baseFiles[name];
  const after = 'export const label = "Pedido terminado";\n';
  const copy = sandbox.workspace('candidato', { [name]: before });
  const patch = patchFor(name, before, after);
  assert.deepEqual(patch, patchFor(name.toUpperCase(), before, after));
  assert.equal(patch.beforeHash, sha(before));
  assert.equal(patch.afterHash, sha(after));
  assert.match(patch.text, /diff --git a\/render-order\.mjs b\/render-order\.mjs/);
  execFileSync('git', ['apply', '--check', '-'], {
    cwd: copy, input: patch.text, windowsHide: true,
    env: { ...process.env, GIT_CEILING_DIRECTORIES: copies },
  });
  assert.equal(sandbox.read(copy, name), before);
  assert.equal(patchFor(name, before, before).text, '');
});
