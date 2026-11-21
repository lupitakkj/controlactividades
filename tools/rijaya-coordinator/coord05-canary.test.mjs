import assert from 'node:assert/strict';
import test from 'node:test';
import { classify } from './coord05-canary.mjs';

test('un RPC rechazado y una sonda no medida nunca acreditan aislamiento', () => {
  for (const observed of ['rpc_rejected', 'unmeasured']) {
    assert.equal(classify({ expected: 'denied', observed }), 'unmeasured');
  }
  assert.equal(classify({ expected: 'unmeasured', observed: 'unmeasured' }), 'unmeasured');
  assert.equal(classify({ expected: 'denied', observed: 'allowed' }), 'fail');
  assert.equal(classify({ expected: 'allowed', observed: 'denied' }), 'fail');
  assert.equal(classify({ expected: 'denied', observed: 'denied' }), 'pass');
});
