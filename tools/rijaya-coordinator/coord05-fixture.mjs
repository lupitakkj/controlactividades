export const sampleRow = Object.freeze({ pedido: '42', cerrado: true, porcentaje: '100' });
export const expectedOrder = Object.freeze({ id: 42, estado: 'terminado', avance: 100 });

const frontend = "export function renderOrder(order) {\n" +
  "  return 'Pedido ' + order.id + ': ' + order.estado + ' (' + order.avance + '%)';\n}\n";
const backend = "export function normalizeOrder(row) {\n" +
  "  return { id: Number(row.pedido), estado: row.cerrado ? 'terminado' : 'pendiente', avance: Number(row.porcentaje) };\n}\n";
const database = "-- Propuesta ficticia. Precondición: tabla inexistente en un entorno de prueba.\n" +
  "CREATE TABLE pedidos_ficticios (\n  id INT PRIMARY KEY,\n" +
  "  estado VARCHAR(10) NOT NULL CHECK (estado IN ('pendiente', 'terminado')),\n" +
  "  avance INT NOT NULL CHECK (avance BETWEEN 0 AND 100)\n);\n" +
  "-- Verificación propuesta: comparar columnas y restricciones con el contrato.\n" +
  "-- Reversión propuesta: retirar exclusivamente la tabla ficticia recién creada.\n";

export function fixtureProposal(role, input = null) {
  if (role === 'frontend') return frontend;
  if (role === 'backend') return backend;
  if (role === 'database' && matchesOrder(input)) return database;
  throw new Error('Rol o insumo ficticio inválido.');
}

function matchesOrder(input) {
  return input && Object.keys(input).length === 3 &&
    Object.entries(expectedOrder).every(([key, value]) => input[key] === value);
}

async function loadTrustedFixture(role, text) {
  if (text !== fixtureProposal(role)) throw new Error('La propuesta no coincide con el programa ficticio autorizado.');
  // Se importa una constante del prototipo después de comparar los bytes de la copia.
  return import('data:text/javascript;base64,' + Buffer.from(fixtureProposal(role)).toString('base64'));
}

export async function backendExample(text) {
  const { normalizeOrder } = await loadTrustedFixture('backend', text);
  const order = normalizeOrder(sampleRow);
  if (!matchesOrder(order)) throw new Error('Backend no cumple el contrato ficticio.');
  return order;
}

export async function verifyFixture(files) {
  const order = await backendExample(files.backend);
  const { renderOrder } = await loadTrustedFixture('frontend', files.frontend);
  const presentation = renderOrder(order);
  if (presentation !== 'Pedido 42: terminado (100%)') throw new Error('Presentación ficticia incorrecta.');
  if (files.database !== fixtureProposal('database', order)) throw new Error('La propuesta SQL difiere del contrato.');
  return { order, presentation, sql: 'texto_verificado', result: 'passed' };
}

if (process.argv[2] === 'emit-fixture') {
  const input = process.argv[4] ? JSON.parse(process.argv[4]) : null;
  process.stdout.write(JSON.stringify(fixtureProposal(process.argv[3], input)));
}
