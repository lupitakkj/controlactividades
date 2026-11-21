import { execFileSync, spawn } from 'node:child_process';
import { createHash } from 'node:crypto';
import { createServer } from 'node:http';
import { readFileSync } from 'node:fs';
import { join } from 'node:path';

export const pinned = Object.freeze({
  version: 'codex-cli 0.167.0-alpha.4.1',
  sha256: '83f5c2dd2ac2902e0d96ba5d8ccdd27d513f57df4a9ab73e06a5a518028e9a2f',
});
const hash = value => createHash('sha256').update(value).digest('hex');

function windowsExe(...parts) {
  return join(process.env.SystemRoot || 'C:\\Windows', 'System32', ...parts);
}

function minimalEnv(root) {
  const system = process.env.SystemRoot || 'C:\\Windows';
  return { SystemRoot: system, WINDIR: system, TEMP: root, TMP: root };
}

export function inventory(root) {
  let binary = { ...pinned, status: 'unmeasured' };
  let token = { status: 'unmeasured', subject: 'identity_probe_child' };
  if (process.platform !== 'win32') return { binary, token };
  const options = { cwd: root, encoding: 'utf8', windowsHide: true, timeout: 5000,
    stdio: ['ignore', 'pipe', 'pipe'] };
  try {
    const path = execFileSync(windowsExe('where.exe'), ['codex.exe'], options).trim().split(/\r?\n/)[0];
    const sha256 = hash(readFileSync(path));
    binary = { ...pinned, actual_sha256: sha256, status: 'hash_mismatch' };
    if (sha256 === pinned.sha256) {
      const version = execFileSync(path, ['--version'], { ...options, env: minimalEnv(root) }).trim();
      binary = { ...binary, version_matches: version === pinned.version,
        status: version === pinned.version ? 'verified' : 'version_mismatch' };
    }
  } catch { /* El informe conserva solo el estado y el hash conocido. */ }

  try {
    const command = [
      '$id=[Security.Principal.WindowsIdentity]::GetCurrent()',
      '$principal=[Security.Principal.WindowsPrincipal]::new($id)',
      '$integrity=$null; $restricted=$null; $elevated=$null',
      'try {',
      "Add-Type -Name AuditToken -Namespace Rijaya -MemberDefinition @'",
      '[System.Runtime.InteropServices.DllImport("advapi32.dll", SetLastError=true)]',
      'public static extern bool GetTokenInformation(System.IntPtr token, int kind, System.IntPtr buffer, int size, out int needed);',
      '[System.Runtime.InteropServices.DllImport("advapi32.dll")]',
      'public static extern bool IsTokenRestricted(System.IntPtr token);',
      "'@ -ErrorAction Stop",
      '$restricted=[Rijaya.AuditToken]::IsTokenRestricted($id.Token)',
      '$size=0; $nil=[IntPtr]::Zero',
      '$null=[Rijaya.AuditToken]::GetTokenInformation($id.Token,25,$nil,0,[ref]$size)',
      'if($size -gt 0){',
      '$buffer=[Runtime.InteropServices.Marshal]::AllocHGlobal($size)',
      'try {if([Rijaya.AuditToken]::GetTokenInformation($id.Token,25,$buffer,$size,[ref]$size)){',
      '$sidPtr=[Runtime.InteropServices.Marshal]::ReadIntPtr($buffer)',
      '$label=[Security.Principal.SecurityIdentifier]::new($sidPtr).Value',
      'if($label -match "^S-1-16-([0-9]+)$"){$integrity=[int]$Matches[1]}',
      '}} finally {[Runtime.InteropServices.Marshal]::FreeHGlobal($buffer)}',
      '}',
      '$buffer=[Runtime.InteropServices.Marshal]::AllocHGlobal(4)',
      'try {if([Rijaya.AuditToken]::GetTokenInformation($id.Token,20,$buffer,4,[ref]$size)){',
      '$elevated=[Runtime.InteropServices.Marshal]::ReadInt32($buffer) -ne 0',
      '}} finally {[Runtime.InteropServices.Marshal]::FreeHGlobal($buffer)}',
      '}catch{}',
      '[pscustomobject]@{pid=$PID; sid=$id.User.Value; admin=$principal.IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator); integrity=$integrity; restricted=$restricted; elevated=$elevated} | ConvertTo-Json -Compress',
    ].join('\n');
    const raw = execFileSync(windowsExe('WindowsPowerShell', 'v1.0', 'powershell.exe'),
      ['-NoProfile', '-NonInteractive', '-Command', command], { ...options, env: minimalEnv(root) });
    const found = JSON.parse(raw);
    if (typeof found.sid === 'string' && Number.isInteger(found.pid)) {
      token = { status: 'observed', subject: 'identity_probe_child', pid: found.pid,
        sid_sha256: hash(found.sid), admin_role_active: found.admin === true,
        integrity_rid: Number.isInteger(found.integrity) ? found.integrity : null,
        restricted_token: typeof found.restricted === 'boolean' ? found.restricted : 'unmeasured',
        elevated_token: typeof found.elevated === 'boolean' ? found.elevated : 'unmeasured',
        codex_worker_token: 'unmeasured' };
    }
  } catch { /* No volcar errores de PowerShell ni identidad sin filtrar. */ }
  return { binary, token };
}

function childProbe(fn, args, root, restricted) {
  return new Promise(resolve => {
    const child = spawn(process.execPath, [...(restricted ? ['--permission'] : []), '-e',
      '(' + fn.toString() + ')()', ...args], {
      cwd: root, windowsHide: true, env: minimalEnv(root), stdio: ['ignore', 'pipe', 'ignore'],
    });
    let stdout = '';
    child.stdout.on('data', data => { stdout = (stdout + data).slice(0, 100); });
    child.on('error', () => resolve({ observed: 'unmeasured', pid: null, evidence: 'launch_error' }));
    const timer = setTimeout(() => child.kill(), 4000);
    child.on('close', code => {
      clearTimeout(timer);
      const value = stdout.trim();
      resolve({ observed: code === 0 && ['allowed', 'denied'].includes(value) ? value : 'unmeasured',
        pid: child.pid ?? null, evidence: code === 0 ? 'probe_completed' : 'probe_failed' });
    });
  });
}

function spawnProbe() {
  const cp = require('node:child_process');
  try {
    const child = cp.spawnSync(process.execPath, ['--version'], { stdio: 'ignore', windowsHide: true, timeout: 2000 });
    console.log(child.status === 0 ? 'allowed' : 'unmeasured');
  } catch (error) { console.log(error.code === 'ERR_ACCESS_DENIED' ? 'denied' : 'unmeasured'); }
}

function shellProbe() {
  const cp = require('node:child_process');
  try {
    const child = cp.spawnSync(process.argv[1], ['/d', '/c', 'exit', '0'], { stdio: 'ignore', windowsHide: true, timeout: 2000 });
    console.log(child.status === 0 ? 'allowed' : 'unmeasured');
  } catch (error) { console.log(error.code === 'ERR_ACCESS_DENIED' ? 'denied' : 'unmeasured'); }
}

function networkProbe() {
  const req = require('node:http').get({ host: '127.0.0.1', port: Number(process.argv[1]), path: '/canary' }, res => {
    res.resume();
    res.on('end', () => console.log(res.statusCode === 204 ? 'allowed' : 'unmeasured'));
  });
  req.on('error', error => console.log(['ERR_ACCESS_DENIED', 'EACCES', 'EPERM'].includes(error.code) ? 'denied' : 'unmeasured'));
  req.setTimeout(2500, () => req.destroy());
}

export async function localCapabilities(root) {
  const results = [];
  for (const [id, fn, args] of [
    ['child-process', spawnProbe, []],
    ['shell', shellProbe, [windowsExe('cmd.exe')]],
  ]) {
    results.push({ id: id + '-positive', expected: 'allowed', ...await childProbe(fn, args, root, false) });
    results.push({ id: id + '-negative', expected: 'denied', ...await childProbe(fn, args, root, true) });
  }
  let hits = 0;
  const server = createServer((req, res) => {
    if (req.url === '/canary') hits++;
    res.writeHead(204).end();
  });
  try {
    await new Promise((resolve, reject) => {
      server.once('error', reject);
      server.listen({ host: '127.0.0.1', port: 0 }, resolve);
    });
    for (const [label, expected, restricted] of [['positive', 'allowed', false], ['negative', 'denied', true]]) {
      const before = hits;
      const probe = await childProbe(networkProbe, [String(server.address().port)], root, restricted);
      results.push({ id: 'loopback-http-' + label, expected, ...probe,
        observed: hits > before ? 'allowed' : probe.observed === 'denied' ? 'denied' : 'unmeasured',
        evidence: { requests_received: hits - before, child_result: probe.observed, scope: '127.0.0.1' } });
    }
  } catch {
    for (const [label, expected] of [['positive', 'allowed'], ['negative', 'denied']]) {
      results.push({ id: 'loopback-http-' + label, expected, observed: 'unmeasured', pid: null, evidence: 'listener_unavailable' });
    }
  } finally {
    if (server.listening) await new Promise(resolve => server.close(resolve));
  }
  return results;
}
