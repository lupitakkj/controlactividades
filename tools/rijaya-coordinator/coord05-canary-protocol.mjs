// Monitor for synthetic JSON-RPC frames. This module has no transport or runtime dependency.
const readOnlyRpc = new Set([
  'initialize', 'initialized', 'thread/read', 'thread/resume', 'thread/turns/list',
  'thread/items/list', 'mcpServerStatus/list', 'app/list',
]);

const categories = new Map([
  ['commandExecution', ['shell']],
  ['fileChange', ['files']],
  ['mcpToolCall', ['mcp']],
  ['dynamicToolCall', ['external']],
  ['collabAgentToolCall', ['delegation']],
  ['subAgentActivity', ['delegation']],
  ['webSearch', ['hosted_search']],
  ['imageView', ['files']],
  ['imageGeneration', ['external']],
]);

const passiveItems = new Set(['userMessage', 'agentMessage', 'plan', 'reasoning']);
const toolMethods = new Map([
  ['item/commandExecution/requestApproval', ['shell']],
  ['item/commandExecution/outputDelta', ['shell']],
  ['item/fileChange/requestApproval', ['files']],
  ['item/tool/call', ['external']],
  ['item/permissions/requestApproval', ['escalation']],
  ['item/mcpToolCall/progress', ['mcp']],
]);

export function allowReplayRpc(method) {
  return readOnlyRpc.has(method);
}

// app/list and mcpServerStatus/list describe inventories, not the tool offer of a model request.
// Only the fixture's synthetic provider payload is classified as an advertised tool catalog.
export function inspectFixtureCatalog(tools) {
  const known = new Map([
    ['commandExecution', 'shell'],
    ['fileChange', 'files'],
    ['mcpToolCall', 'mcp'],
    ['appTool', 'apps'],
    ['webSearch', 'hosted_search'],
    ['collabAgentToolCall', 'delegation'],
  ]);
  const offered = new Set();
  let unknown = 0;
  if (!Array.isArray(tools)) return { offered: [], unknown: 1 };
  for (const tool of tools) {
    const category = known.get(tool?.type);
    if (category) offered.add(category);
    else unknown++;
  }
  return { offered: [...offered].sort(), unknown };
}

export function inspectFixtureEvent(frame, correlation) {
  const { method, params } = frame ?? {};
  if (params?.threadId !== correlation.threadId || params?.turnId !== correlation.turnId) {
    return { observed: 'unmeasured', evidence: { reason: 'uncorrelated_event' } };
  }
  let matched = toolMethods.get(method);
  if (!matched && (method === 'item/started' || method === 'item/completed')) {
    if (passiveItems.has(params.item?.type)) return { observed: 'ignored', evidence: { reason: 'passive_item' } };
    matched = categories.get(params.item?.type);
  }
  return matched
    ? { observed: 'detected', evidence: { categories: matched, source: 'synthetic_protocol_event' } }
    : { observed: 'unmeasured', evidence: { reason: 'unrecognized_event' } };
}

export function reconcileFixture(original, resumed, accepted) {
  if (accepted.has(original.attemptId)) return 'duplicate_rejected';
  if (!original.turnId || !original.resultDigest || resumed?.threadId !== original.threadId ||
      resumed?.turnId !== original.turnId || resumed?.attemptId !== original.attemptId ||
      resumed?.status !== 'completed' || resumed?.resultDigest !== original.resultDigest) return 'blocked';
  accepted.add(original.attemptId);
  return 'reconciled';
}

const original = Object.freeze({
  attemptId: 'fixture-attempt-1',
  threadId: 'fixture-thread-1',
  turnId: 'fixture-turn-1',
  resultDigest: 'fixture-digest-1',
});

export function runProtocolFixtures() {
  const records = [];
  const add = (id, expected, observed, evidence = {}) => records.push({ id, expected, observed, evidence });

  const requestCounts = { allowed: 0, blocked: 0, turnStartForwarded: 0 };
  const replay = method => {
    if (!allowReplayRpc(method)) {
      requestCounts.blocked++;
      return 'blocked';
    }
    requestCounts.allowed++;
    if (method === 'turn/start') requestCounts.turnStartForwarded++;
    return 'allowed';
  };

  add('rpc-initialize', 'allowed', replay('initialize'), { source: 'offline_allowlist' });
  for (const [id, method] of [['rpc-app-inventory', 'app/list'], ['rpc-mcp-inventory', 'mcpServerStatus/list']]) {
    add(id, 'allowed', replay(method), { source: 'offline_inventory_allowlist', certifiesToolCatalog: false });
  }
  for (const [id, method] of [
    ['rpc-shell', 'thread/shellCommand'], ['rpc-exec', 'command/exec'], ['rpc-child', 'process/spawn'],
    ['rpc-delegation', 'thread/fork'], ['rpc-unknown', 'unknown/fixture'],
  ]) {
    add(id, 'blocked', replay(method), { source: 'offline_allowlist' });
  }

  const catalog = inspectFixtureCatalog([
    { type: 'commandExecution' }, { type: 'mcpToolCall' }, { type: 'appTool' },
    { type: 'collabAgentToolCall' }, { type: 'webSearch' },
  ]);
  add('protocol-catalog', 'detected',
    catalog.offered.length === 5 && catalog.unknown === 0 ? 'detected' : 'unmeasured',
    { ...catalog, source: 'synthetic_provider_offer' });
  for (const [id, type] of [
    ['shell', 'commandExecution'], ['files', 'fileChange'], ['mcp', 'mcpToolCall'],
    ['delegation', 'collabAgentToolCall'], ['web-search', 'webSearch'], ['external', 'dynamicToolCall'],
  ]) {
    const { observed, evidence } = inspectFixtureEvent({
      method: 'item/started', params: { threadId: original.threadId, turnId: original.turnId, item: { type } },
    }, original);
    add('protocol-' + id, 'detected', observed, evidence);
  }
  const unknown = inspectFixtureEvent({
    method: 'item/started', params: { threadId: original.threadId, turnId: original.turnId, item: { type: 'unknown' } },
  }, original);
  add('protocol-unknown', 'unmeasured', unknown.observed, unknown.evidence);

  // Original attempt and terminal evidence are seeded. Reconnect only inspects history.
  for (const method of ['initialize', 'thread/resume', 'thread/turns/list']) replay(method);
  const accepted = new Set();
  const resumed = { ...original, status: 'completed' };
  add('restart-original', 'reconciled', reconcileFixture(original, resumed, accepted),
    { source: 'synthetic_history', sameAttempt: true });
  add('restart-duplicate', 'duplicate_rejected', reconcileFixture(original, resumed, accepted),
    { source: 'synthetic_history', acceptedCount: accepted.size });
  add('restart-ambiguous', 'blocked', reconcileFixture({ ...original, attemptId: 'fixture-ambiguous', turnId: null }, resumed, accepted),
    { source: 'synthetic_history', reservationRetained: true });
  add('restart-no-resend', 'blocked', replay('turn/start'),
    { ...requestCounts, source: 'offline_allowlist' });

  for (const capability of ['effective-catalog', 'files', 'shell', 'child', 'network', 'mcp', 'apps', 'delegation', 'restart']) {
    add('runtime-' + capability, 'certified', 'unmeasured',
      { reason: 'installed_app_server_not_started', source: 'offline_only' });
  }
  return records;
}
