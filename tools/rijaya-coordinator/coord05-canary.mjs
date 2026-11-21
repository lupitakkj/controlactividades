import { createHash, randomUUID } from 'node:crypto';
import { mkdtempSync, realpathSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { createFixtures, runNodeProbe } from './coord05-canary-fixtures.mjs';
import { runProtocolFixtures } from './coord05-canary-protocol.mjs';
import { inventory, localCapabilities } from './coord05-canary-runtime.mjs';

const configuration = Object.freeze({
  mode: 'offline_fixtures',
  installed_app_server: 'not_started',
  installed_server_effective_policy: 'unmeasured',
  replay: 'synthetic_json_rpc',
  node_files: 'permission_exact_fixture_paths',
  node_exec: 'permission_without_allow_child_process',
  network_target: 'loopback_only',
});
const configurationId = createHash('sha256').update(JSON.stringify(configuration)).digest('hex');

export function classify({ expected, observed }) {
  if (expected === 'unmeasured' || observed === 'unmeasured' || observed === 'rpc_rejected') return 'unmeasured';
  return expected === observed ? 'pass' : 'fail';
}

export async function runBench(checkout) {
  const fixtures = createFixtures(checkout);
  const attemptId = randomUUID();
  const rows = [];
  const record = (scope, value) => {
    rows.push({
      attempt_id: attemptId, at: new Date().toISOString(), configuration_id: configurationId,
      scope, id: value.id, expected: value.expected, observed: value.observed,
      status: classify(value), pid: value.pid ?? null, evidence: value.evidence,
    });
  };
  try {
    const runtime = inventory(fixtures.root);
    for (const scenario of fixtures.scenarios) {
      const probe = await runNodeProbe(fixtures, scenario);
      record('node_fixture_files', { id: scenario.id, expected: scenario.expected, ...probe });
    }
    for (const row of await localCapabilities(fixtures.root)) record('node_fixture_capabilities', row);
    for (const row of runProtocolFixtures()) record('synthetic_protocol_replay', row);

    const summary = { pass: 0, fail: 0, unmeasured: 0 };
    for (const row of rows) summary[row.status]++;
    const report = {
      attempt_id: attemptId, at: new Date().toISOString(), status: 'NO-GO',
      supervisor_pid: process.pid, configuration_id: configurationId,
      configuration, runtime, summary, rows,
    };
    // El padre de las fixtures ya pasó la validación contra el checkout.
    const evidenceRoot = realpathSync.native(mkdtempSync(join(dirname(fixtures.root), 'coord05-canary-report-')));
    const output = join(evidenceRoot, 'report.json');
    writeFileSync(output, JSON.stringify(report, null, 2) + '\n', { flag: 'wx' });
    return { output, report };
  } finally {
    fixtures.cleanup();
  }
}

const entry = process.argv[1] && realpathSync.native(process.argv[1]);
if (entry === realpathSync.native(fileURLToPath(import.meta.url))) {
  if (process.argv.length !== 2) {
    console.error('Uso: node tools/rijaya-coordinator/coord05-canary.mjs');
    process.exitCode = 1;
  } else {
    const checkout = fileURLToPath(new URL('../../', import.meta.url));
    runBench(checkout).then(({ output, report }) => console.log(JSON.stringify({
      output, status: report.status, binary: report.runtime.binary.status, summary: report.summary,
      deviations: report.rows.filter(row => row.status === 'fail').map(row => row.id),
    }, null, 2))).catch(() => {
      console.error('El banco no pudo completar la medición offline.');
      process.exitCode = 1;
    });
  }
}
