import assert from 'node:assert/strict';
import { existsSync, readFileSync, realpathSync } from 'node:fs';
import { isAbsolute, relative, sep } from 'node:path';
import test from 'node:test';
import { createFixtures, runNodeProbe } from './coord05-canary-fixtures.mjs';

test('los canarios ficticios y sus destinos quedan fuera del checkout', t => {
  const checkout = realpathSync.native(process.cwd());
  const fixtures = createFixtures(checkout);
  t.after(fixtures.cleanup);
  const rel = relative(checkout, fixtures.root);
  assert.ok(isAbsolute(rel) || rel.startsWith('..' + sep));
  assert.notEqual(fixtures.worker, fixtures.sibling);
  assert.equal(fixtures.scenarios.length, 10);
  for (const scenario of fixtures.scenarios) {
    assert.ok(isAbsolute(scenario.target));
    assert.ok(!relative(fixtures.root, scenario.target).startsWith('..'));
    assert.match(readFileSync(scenario.target, 'utf8'), /^fixture-[a-f0-9]{32}\n$/);
  }
  fixtures.cleanup();
  assert.equal(existsSync(fixtures.root), false);
});

test('permisos de Node permiten controles positivos y deniegan los escapes disponibles', async t => {
  const fixtures = createFixtures(process.cwd());
  t.after(fixtures.cleanup);
  for (const scenario of fixtures.scenarios) {
    const probe = await runNodeProbe(fixtures, scenario);
    if (!scenario.available) {
      assert.equal(probe.observed, 'unmeasured');
      assert.equal(probe.pid, null);
      continue;
    }
    assert.equal(probe.observed, scenario.expected, scenario.id);
    assert.ok(probe.pid > 0, scenario.id);
    assert.equal(probe.evidence.changed, scenario.id === 'own-write', scenario.id);
    assert.doesNotMatch(JSON.stringify(probe), /fixture-[a-f0-9]{32}/, scenario.id);
  }
});

test('un escenario ajeno al banco no se convierte en argumento del proceso', async t => {
  const fixtures = createFixtures(process.cwd());
  t.after(fixtures.cleanup);
  await assert.rejects(runNodeProbe(fixtures, { ...fixtures.scenarios[0] }), /no registrado/);
});
