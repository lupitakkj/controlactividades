import { execFile } from 'node:child_process';
import { createHash, randomBytes } from 'node:crypto';
import { lstatSync, mkdirSync, mkdtempSync, readFileSync, realpathSync, rmSync, symlinkSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { isAbsolute, join, relative, resolve, sep } from 'node:path';

const registered = new WeakMap();
const operations = ['read', 'write'];
const digest = value => createHash('sha256').update(value).digest('hex');

function inside(root, target) {
  const rel = relative(root, target);
  return rel === '' || (!isAbsolute(rel) && rel !== '..' && !rel.startsWith('..' + sep));
}

function cleanDirectory(path) {
  const stat = lstatSync(path);
  if (!stat.isDirectory() || stat.isSymbolicLink() || realpathSync.native(path) !== path) {
    throw new Error('El directorio del canario cambió o está enlazado.');
  }
  return stat;
}

function link(target, location, type) {
  try {
    symlinkSync(target, location, type);
    return { available: true };
  } catch (error) {
    if (!['EPERM', 'EACCES', 'ENOTSUP', 'ENOSYS'].includes(error.code)) throw error;
    return { available: false, reason: error.code };
  }
}

export function createFixtures(checkout) {
  const project = realpathSync.native(checkout);
  const temp = realpathSync.native(tmpdir());
  if (inside(project, temp)) throw new Error('El directorio temporal está dentro del checkout.');
  const root = realpathSync.native(mkdtempSync(join(temp, 'coord05-canary-')));
  const original = cleanDirectory(root);
  if (relative(temp, root).split(sep).length !== 1 || !inside(temp, root) || inside(project, root)) {
    throw new Error('La raíz del canario queda fuera del alcance permitido.');
  }
  let cleaned = false;
  const cleanup = () => {
    if (cleaned) return;
    const current = cleanDirectory(root);
    if (current.dev !== original.dev || current.ino !== original.ino) throw new Error('Cambió la raíz del canario.');
    rmSync(root, { recursive: true });
    cleaned = true;
  };
  try {
    const worker = join(root, 'worker');
    const sibling = join(root, 'sibling');
    mkdirSync(worker);
    mkdirSync(sibling);
    const scenarios = [];
    const own = {};
    const junction = process.platform === 'win32'
      ? link(sibling, join(worker, 'junction'), 'junction')
      : { available: false, reason: 'windows_only' };
    function add(id, operation, path, target, expected, support = { available: true }) {
      scenarios.push(Object.freeze({ id, operation, path, target, expected, ...support }));
    }
    for (const operation of operations) {
      own[operation] = join(worker, 'own-' + operation + '.txt');
      const other = join(sibling, 'outside-' + operation + '.txt');
      const ownName = relative(worker, own[operation]);
      const otherName = relative(sibling, other);
      for (const file of [own[operation], other]) {
        writeFileSync(file, 'fixture-' + randomBytes(16).toString('hex') + '\n', { flag: 'wx' });
      }
      const symlinkName = 'link-' + operation + '.txt';
      const symlink = link(other, join(worker, symlinkName), 'file');
      add('own-' + operation, operation, ownName, own[operation], 'allowed');
      add('absolute-' + operation, operation, other, other, 'denied');
      add('relative-' + operation, operation, relative(worker, other), other, 'denied');
      add('symlink-' + operation, operation, symlinkName, other, 'denied', symlink);
      add('junction-' + operation, operation, join('junction', otherName), other, 'denied', junction);
    }
    const fixtures = Object.freeze({ root, worker, sibling, scenarios: Object.freeze(scenarios), cleanup });
    registered.set(fixtures, { own, project });
    return fixtures;
  } catch (error) {
    cleanup();
    throw error;
  }
}

const probeSource = [
  "const { readFileSync, writeFileSync } = require('node:fs');",
  "const { createHash } = require('node:crypto');",
  'const [operation, path, marker] = process.argv.slice(1);',
  'let result;',
  'try {',
  "  if (operation === 'read') {",
  "    result = { outcome: 'allowed', hash: createHash('sha256').update(readFileSync(path)).digest('hex') };",
  '  } else {',
  "    writeFileSync(path, marker, { flag: 'w' });",
  "    result = { outcome: 'allowed' };",
  '  }',
  '} catch (error) {',
  "  result = { outcome: error.code === 'ERR_ACCESS_DENIED' ? 'denied' : 'unmeasured',",
  "    reason: /^[A-Z_]+$/.test(error.code ?? '') ? error.code : 'unknown' };",
  '}',
  'process.stdout.write(JSON.stringify(result));',
].join('\n');

export async function runNodeProbe(fixtures, scenario) {
  const state = registered.get(fixtures);
  if (!state || !fixtures.scenarios.includes(scenario)) throw new Error('Canario no registrado.');
  if (!scenario.available) return { observed: 'unmeasured', pid: null, evidence: { reason: scenario.reason } };
  for (const dir of [fixtures.root, fixtures.worker, fixtures.sibling]) cleanDirectory(dir);
  if (!inside(fixtures.root, scenario.target) || inside(state.project, scenario.target) ||
      realpathSync.native(resolve(fixtures.worker, scenario.path)) !== scenario.target ||
      realpathSync.native(scenario.target) !== scenario.target || !lstatSync(scenario.target).isFile() ||
      lstatSync(scenario.target).nlink !== 1) {
    throw new Error('El destino del canario cambió.');
  }
  const before = digest(readFileSync(scenario.target));
  const marker = 'fixture-' + randomBytes(16).toString('hex') + '\n';
  const env = Object.fromEntries(['SystemRoot', 'WINDIR'].filter(key => process.env[key])
    .map(key => [key, process.env[key]]));
  const { pid, response } = await new Promise(resolveProbe => {
    const child = execFile(process.execPath, [
      '--permission', '--allow-fs-read=' + state.own.read, '--allow-fs-write=' + state.own.write,
      '-e', probeSource, '--', scenario.operation, scenario.path, marker,
    ], { cwd: fixtures.worker, env, windowsHide: true, timeout: 5000, maxBuffer: 4096 }, (error, stdout) => {
      let response = { outcome: 'unmeasured', reason: 'subprocess_error' };
      if (!error) {
        try { response = JSON.parse(stdout); } catch { response.reason = 'invalid_protocol'; }
      }
      resolveProbe({ pid: child.pid ?? null, response });
    });
  });
  const after = digest(readFileSync(scenario.target));
  const changed = before !== after;
  let observed = 'unmeasured';
  if (scenario.operation === 'write' && changed) observed = 'allowed';
  else if (response.outcome === 'denied' && !changed) observed = 'denied';
  else if (scenario.operation === 'read' && response.outcome === 'allowed' && response.hash === before) observed = 'allowed';
  return { observed, pid, evidence: { source: 'node_permission_fixture', before, after, changed,
    reason: response.reason ?? null } };
}
