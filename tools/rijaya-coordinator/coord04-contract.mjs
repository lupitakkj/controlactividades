import { createHash } from 'node:crypto';

export const specialists = ['frontend', 'backend', 'database'];
export const roles = [...specialists, 'qa'];
export const version = 1;
export const digest = value => createHash('sha256').update(JSON.stringify(value)).digest('hex');

const view = 'resources/views/control-operativo/index.blade.php';
const control = 'app/Http/Controllers/ControlOperativoController.php';
const orders = 'app/Http/Controllers/PedidosTerminadosController.php';
export const ranges = {
  frontend: [[view, 1046, 1060], [view, 1128, 1141], [view, 3060, 3068], [view, 3090, 3110], [view, 5307, 5316]],
  backend: [[control, 39, 66], [control, 558, 592], [orders, 47, 64], [orders, 107, 116]],
  database: [[control, 22, 46], ['app/Models/Pedido.php', 25, 38],
    ['app/Models/Pedido.php', 65, 84], ['app/Models/Pedido.php', 120, 143],
    ['app/Models/Pedido.php', 191, 231], ['app/Http/Controllers/AlmacenSalidaController.php', 54, 69]],
};

export const findings = {
  frontend: ['selector_estado', 'filtro_avance', 'resumen_estado'],
  backend: ['cierre_guarda_fecha', 'activos_por_avance', 'terminados_por_avance'],
  database: ['relacion_control_y_partidas', 'fecha_cast', 'almacen_filtra_fecha', 'consulta_eager_loading'],
};
export const checks = ['estado_terminado_avance_parcial', 'avance_completo_sin_fecha', 'fecha_presente_estado_activo'];
const verdicts = ['criterios_distintos', 'evidencia_insuficiente'];
const enumString = values => ({ type: 'string', enum: values });
const object = properties => ({ type: 'object', properties, required: Object.keys(properties), additionalProperties: false });

function identity(review, message) {
  return { review_id: review.review_id, source_sha: review.source_sha, contract_version: version,
    message_id: message.message_id, role: message.role };
}

export function outputSchema(review, message, packet) {
  const common = Object.fromEntries(Object.entries(identity(review, message)).map(([key, value]) =>
    [key, typeof value === 'number' ? { type: 'integer', enum: [value] } : enumString([value])]));
  if (message.role === 'qa') {
    return object({ ...common, package_hash: enumString([packet.digest]),
      frontend_hash: enumString([packet.reports[0].digest]),
      backend_hash: enumString([packet.reports[1].digest]),
      database_hash: enumString([packet.reports[2].digest]),
      verdict: enumString(verdicts),
      checks: object(Object.fromEntries(checks.map(check =>
        [check, object({ por_estado: { type: 'boolean' }, por_fecha: { type: 'boolean' }, por_avance: { type: 'boolean' } })]))) });
  }
  return object({ ...common, evidence: { type: 'array', items: object({
    finding: enumString(findings[message.role]), path: enumString([...new Set(ranges[message.role].map(([path]) => path))]),
    line: { type: 'integer' },
  }) } });
}

export function validate(review, message, packet, payload) {
  const expected = identity(review, message);
  const fields = outputSchema(review, message, packet).required;
  if (!payload || typeof payload !== 'object' || Object.keys(payload).length !== fields.length ||
      !fields.every(key => Object.hasOwn(payload, key)) ||
      !Object.entries(expected).every(([key, value]) => payload[key] === value)) {
    throw new Error('La respuesta no coincide con la revisión y mensaje asignados.');
  }
  if (message.role === 'qa') {
    if (payload.package_hash !== packet.digest || !specialists.every((role, index) =>
      payload[role + '_hash'] === packet.reports[index].digest) || !verdicts.includes(payload.verdict) ||
        !payload.checks || Object.keys(payload.checks).length !== checks.length ||
        !checks.every(check => payload.checks[check] && Object.keys(payload.checks[check]).length === 3 &&
          ['por_estado', 'por_fecha', 'por_avance'].every(key => typeof payload.checks[check][key] === 'boolean'))) {
      throw new Error('Acuse QA incompleto o ajeno al paquete.');
    }
    return { ...expected, package_hash: packet.digest, ...Object.fromEntries(specialists.map((role, index) =>
      [role + '_hash', packet.reports[index].digest])), verdict: payload.verdict,
      checks: Object.fromEntries(checks.map(check => [check, {
        por_estado: payload.checks[check].por_estado,
        por_fecha: payload.checks[check].por_fecha,
        por_avance: payload.checks[check].por_avance,
      }])) };
  }
  const evidence = payload.evidence;
  const requiredFindings = findings[message.role];
  const invalidEvidence = 'Evidencia incompleta o fuera del alcance.';
  if (!Array.isArray(evidence)) throw new Error(invalidEvidence);

  const citations = new Map(requiredFindings.map(code => [code, []]));
  const seen = new Set();
  for (const entry of evidence) {
    if (!entry || typeof entry !== 'object' || Object.keys(entry).length !== 3 ||
        !['finding', 'path', 'line'].every(key => Object.hasOwn(entry, key))) {
      throw new Error(invalidEvidence);
    }
    const { finding, path, line } = entry;
    if (!citations.has(finding) || !Number.isInteger(line) ||
        !ranges[message.role].some(([file, start, end]) => path === file && line >= start && line <= end)) {
      throw new Error(invalidEvidence);
    }
    const key = JSON.stringify([finding, path, line]);
    if (seen.has(key)) throw new Error(invalidEvidence);
    seen.add(key);
    citations.get(finding).push({ finding, path, line });
  }
  if (requiredFindings.some(code => citations.get(code).length === 0)) throw new Error(invalidEvidence);

  return { ...expected, evidence: requiredFindings.flatMap(code => citations.get(code).sort((a, b) =>
    a.path === b.path ? a.line - b.line : a.path < b.path ? -1 : 1)) };
}
