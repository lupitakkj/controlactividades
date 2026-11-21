const fs = require('node:fs');
const vm = require('node:vm');
const assert = require('node:assert/strict');
const source = fs.readFileSync('resources/views/cutlist/index.blade.php', 'utf8');
const scripts = [...source.matchAll(/<script\b[^>]*>([\s\S]*?)<\/script>/gi)].map(match => match[1]);
for (const script of scripts) new vm.Script(script);
const nodes = new Map();
const node = id => {
    if (!nodes.has(id)) nodes.set(id, { value: '', checked: false, listeners: {}, innerHTML: '',
        addEventListener(type, callback) { this.listeners[type] = callback; },
        querySelectorAll() { return []; } });
    return nodes.get(id);
};
let initialize, changes = 0, assertions = 0;
const check = (actual, expected) => { assert.deepEqual(actual, expected); assertions++; };
const document = { getElementById: node, addEventListener(type, callback) { initialize = callback; } };
const window = { cutlistProjects: { changed() { changes++; } } };
const context = { document, window, console };
vm.createContext(context);
const configuration = scripts.find(script => script.includes('function obtenerConfiguracion()'));
vm.runInContext(configuration, context);
initialize();
check(window.obtenerConfiguracionCutList().prioridad_optimizacion, 'menor_cantidad_tableros');
for (const priority of ['menor_cantidad_tableros', 'menor_desperdicio', 'mejores_retales']) {
    window.aplicarConfiguracionProyectoCutList({ prioridad_optimizacion: priority, kerf: .4 });
    check(window.obtenerConfiguracionCutList().prioridad_optimizacion, priority);
    check(window.obtenerConfiguracionCutList().kerf, .4);
}
window.aplicarConfiguracionProyectoCutList({ prioridad_optimizacion: 'invalid' });
check(node('opcionPrioridadOptimizacion').value, 'menor_cantidad_tableros');
node('opcionPrioridadOptimizacion').value = 'mejores_retales';
node('opcionPrioridadOptimizacion').listeners.change();
check(changes, 1);
check(window.obtenerConfiguracionCutList().prioridad_optimizacion, 'mejores_retales');

// Expose the existing renderer only inside this VM; production code is unchanged.
const rendering = scripts.find(script => script.includes('function mostrarResultadoCutList(resultado)'))
    .replace('function mostrarResultadoCutList(resultado) {', 'window.testRender = function(resultado) {');
vm.runInContext(rendering, context);
initialize();
const statistics = { hojas_utilizadas: 1, porcentaje_aprovechamiento: 20,
    porcentaje_desperdicio: .45, porcentaje_retales_recuperables: 79.55,
    detalle_hojas: [{ hoja_id: 1, hoja_numero: 1, largo: 100, ancho: 100,
        porcentaje_aprovechamiento: 20, cantidad_piezas: 1, area_piezas: 2000,
        area_desperdicio: 45, area_retales_recuperables: 7955, retales: [], piezas: [] }] };
const render = lists => {
    window.testRender({ resultado: { estadisticas: statistics, lista_cortes: lists } });
    return node('resultado-optimizacion').innerHTML;
};
const complete = render([{ hoja_id: 1, hoja_numero: 1, lista_completa: true }]);
check(complete.includes('20.00%'), true);
check(complete.includes('0.45%'), true);
check(complete.includes('79.55%'), true);
check(complete.includes('Desperdicio irrecuperable'), true);
check(complete.includes('Retales recuperables'), true);
check(complete.includes('cutlist-cut-warning'), false);
check(render([{ hoja_id: 1, hoja_numero: 1, lista_completa: false }]).includes('role="alert"'), true);
check(render([]).includes('Secuencia de corte pendiente de revisión.'), true);
check(render([{ hoja_id: 2, hoja_numero: 1, lista_completa: true }]).includes('cutlist-cut-warning'), true);
check(render([{ hoja_id: 1, hoja_numero: 2, lista_completa: true }]).includes('cutlist-cut-warning'), true);
console.log(`${scripts.length} scripts sintaxis OK; ${assertions} aserciones configuración/prioridades/indicadores/advertencia por hoja OK. DOM sintético sin red ni DB.`);
