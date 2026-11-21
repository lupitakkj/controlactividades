// Tests the actual CutList renderer; no browser, network, Laravel or SQL.
const fs=require('node:fs');
const vm=require('node:vm');
const assert=require('node:assert/strict');
const html=fs.readFileSync('resources/views/cutlist/index.blade.php','utf8');
const scripts=[...html.matchAll(/<script\b[^>]*>([\s\S]*?)<\/script>/gi)].map(match=>match[1]);
for(const script of scripts)new vm.Script(script);
const nodes=new Map();
const node=id=>{
  if(!nodes.has(id))nodes.set(id,{value:'',checked:false,innerHTML:'',listeners:{},
    addEventListener(type,callback){this.listeners[type]=callback;},querySelectorAll(){return[];}});
  return nodes.get(id);
};
let initialize,assertions=0;
const check=(actual,expected)=>{assert.deepEqual(actual,expected);assertions++;};
const document={getElementById:node,addEventListener(type,callback){initialize=callback;}};
const context={document,window:{cutlistProjects:{changed(){}}},console};
vm.createContext(context);
const script=scripts.find(source=>source.includes('function mostrarResultadoCutList(resultado)'))
  .replace('function mostrarResultadoCutList(resultado) {','window.renderForTest=function(resultado) {');
vm.runInContext(script,context);initialize();
const stats={hojas_utilizadas:1,porcentaje_aprovechamiento:20,porcentaje_desperdicio:.45,
  porcentaje_retales_recuperables:79.55,detalle_hojas:[{
    hoja_id:1,hoja_numero:1,largo:100,ancho:100,porcentaje_aprovechamiento:20,
    cantidad_piezas:1,area_piezas:2000,area_desperdicio:45,area_retales_recuperables:7955,
    retales:[],piezas:[]} ]};
const step=(extra={})=>({orden:1,tipo:'vertical',ruta:'Tablero',posicion:70,
  distancia_borde_bloque:50,longitud:100,kerf:.3,bloque:{x:20,y:0,largo:80,ancho:100},...extra});
const list=(extra={})=>({hoja_id:1,hoja_numero:1,lista_completa:true,cantidad_cortes:1,cortes:[step()],...extra});
const render=lists=>{
  context.window.renderForTest({resultado:{estadisticas:stats,lista_cortes:lists}});
  const output=node('resultado-optimizacion').innerHTML;
  const start=output.indexOf('<details class="cutlist-cut-sequence">');
  let depth=0;
  for(const tag of output.slice(start).matchAll(/<\/?details\b[^>]*>/g)){
    depth+=tag[0].startsWith('</')?-1:1;
    if(depth===0)return output.slice(start,start+tag.index+tag[0].length);
  }
  return output.slice(start);
};
let output=render([list()]);
// La fuente queda dentro de Detalles de la hoja (cerrado en móvil).
// En escritorio ese contenedor está oculto y el panel Detalles clona su cuerpo.
const fullOutput=node('resultado-optimizacion').innerHTML;
const sequenceStart=fullOutput.indexOf('<details class="cutlist-cut-sequence">');
const ancestors=[];
for(const match of fullOutput.slice(0,sequenceStart).matchAll(/<\/?details\b[^>]*>/g)){
  if(match[0].startsWith('</'))ancestors.pop();
  else ancestors.push(/class="([^"]*)"/.exec(match[0])?.[1]||'');
}
check(ancestors.at(-1),'cutlist-sheet-technical');
check((fullOutput.match(/<details class="cutlist-cut-sequence">/g)||[]).length,1);
check(fullOutput.includes('<details class="cutlist-sheet-technical">'),true);
check(fullOutput.includes('<summary>Detalles de esta hoja'),true);
check(html.includes('.cutlist-root .cutlist-sequence-table { table-layout: fixed; min-width: 0; width: 100%; }'),true);
check(html.includes('.cutlist-root #cutlist-details-panel .cutlist-sequence-table td { display: block;'),false);
check(html.includes('.cutlist-sequence-reference > summary'),true);
check(output.includes('Secuencia de cortes · 1 paso'),true);
check((output.match(/<th scope="col">/g)||[]).length,3);
check(output.includes('<details class="cutlist-sequence-reference"><summary>Referencia</summary>'),true);
check(output.includes('Secuencia verificada'),true);
check(output.includes('50.00 cm'),true);
check(output.includes('70.00 cm'),false); // Absolute position must not masquerade as the marking distance.
check(output.includes('Desde izquierda'),true);
check(output.includes('Longitud: 100.00 cm'),true);
check(output.includes('0.30 cm'),true);
check(output.includes('no lo sumes a la medida'),true);
check(output.includes('Origen: X 20.00 cm'),true);
check(output.includes('<th scope="col">Paso</th>'),true);
check(output.includes('data-label="Medida desde el bloque"'),true);
output=render([list({cantidad_cortes:2,cortes:[step(),step({orden:2,tipo:'horizontal',ruta:'Tablero &gt; lado izquierdo',posicion:65,distancia_borde_bloque:40,longitud:50,bloque:{x:20,y:25,largo:50,ancho:75}})]})]);
check(output.includes('2 pasos'),true);
check(output.includes('Desde arriba'),true);
check(output.includes('40.00 cm'),true);
check(output.includes('65.00 cm'),false);
check(output.includes('Tablero &gt; lado izquierdo'),true);
check(output.includes('&amp;gt;'),false);
check(output.indexOf('Vertical')<output.indexOf('Horizontal'),true);
output=render([list({cortes:[step({ruta:'<img src=x onerror=alert(1)>'})]})]);
check(output.includes('<img'),false);
check(output.includes('&lt;img src=x onerror=alert(1)&gt;'),true);
output=render([list({lista_completa:false})]);
check(output.includes('role="alert"'),true);
check(output.includes('No utilizar estos pasos como procedimiento completo'),true);
check(output.includes('1 paso · Pendiente de revisión'),true);
output=render([]);
check(output.includes('No hay pasos de corte verificados para mostrar.'),true);
check(output.includes('No se requieren cortes'),false);
output=render([list({cantidad_cortes:0,cortes:[]})]);
check(output.includes('No se requieren cortes: la pieza coincide con las dimensiones de la hoja.'),true);
check(output.includes('is-incomplete'),false);
output=render([list({cantidad_cortes:2,cortes:[step()]})]);
check(output.includes('is-incomplete'),true);
output=render([list({cortes:[step({distancia_borde_bloque:null,longitud:Infinity,kerf:undefined})]})]);
check(output.includes('is-incomplete'),true);
check(output.includes('NaN'),false);check(output.includes('Infinity'),false);
check(output.includes('>—</strong>'),true);
output=render([list({hoja_id:2})]);
check(output.includes('No hay pasos de corte verificados para mostrar.'),true);
output=render([list({hoja_numero:2})]);
check(output.includes('No hay pasos de corte verificados para mostrar.'),true);
check(html.includes("section('Secuencia de cortes',sequenceNode?.querySelector('.cutlist-cut-sequence-body'))"),true);
check(html.includes('@media (max-width: 700px)'),true);
check(html.includes('content: attr(data-label); display: block; font-weight: 700; color: #64748b; font-size: 10px; margin-bottom: 5px;'),false);
check(html.includes('<th scope="col">Bloque actual</th>'),false);
check(html.includes('.cutlist-root .cutlist-cut-sequence > .cutlist-cut-sequence-body { display: block !important; }'),true);
console.log(`${scripts.length} scripts válidos; ${assertions} aserciones de secuencia por hoja, medidas relativas, estados, escape, móvil e impresión aprobadas. Sin red ni DB.`);
