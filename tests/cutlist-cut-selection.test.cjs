// Actual renderer and selection controller, synthetic DOM only: no network or SQL.
const fs=require('node:fs');
const vm=require('node:vm');
const assert=require('node:assert/strict');
const html=fs.readFileSync('resources/views/cutlist/index.blade.php','utf8');
const scripts=[...html.matchAll(/<script\b[^>]*>([\s\S]*?)<\/script>/gi)].map(item=>item[1]);
for(const script of scripts)new vm.Script(script);
let assertions=0;const check=(actual,expected)=>{assert.deepEqual(actual,expected);assertions++;};
const fields=new Map();const field=id=>{
 if(!fields.has(id))fields.set(id,{value:'',checked:false,innerHTML:'',addEventListener(){},querySelectorAll(){return[];}});
 return fields.get(id);
};
let boot;
const renderer={document:{getElementById:field,addEventListener(type,fn){boot=fn;}},window:{cutlistProjects:{changed(){}}},console};
vm.createContext(renderer);
vm.runInContext(scripts.find(source=>source.includes('function mostrarResultadoCutList(resultado)'))
 .replace('function mostrarResultadoCutList(resultado) {','window.renderForTest=function(resultado){'),renderer);boot();
const sheet=(number=1)=>({hoja_id:1,hoja_numero:number,largo:100,ancho:100,porcentaje_aprovechamiento:20,
 cantidad_piezas:1,area_piezas:2000,area_desperdicio:45,area_retales_recuperables:7955,piezas:[],retales:[]});
const cut=(extra={})=>({orden:1,tipo:'vertical',ruta:'Tablero',posicion:70,distancia_borde_bloque:50,longitud:70,kerf:.3,
 desde_x:70,desde_y:10,hasta_x:70,hasta_y:80,bloque:{x:20,y:10,largo:80,ancho:70},...extra});
const list=(extra={})=>({hoja_id:1,hoja_numero:1,lista_completa:true,cantidad_cortes:1,cortes:[cut()],...extra});
function render(lists,details=[sheet()]){
 renderer.window.renderForTest({resultado:{estadisticas:{hojas_utilizadas:details.length,detalle_hojas:details},lista_cortes:lists}});
 return field('resultado-optimizacion').innerHTML;
}
let output=render([list({cantidad_cortes:2,cortes:[cut(),cut({orden:2,tipo:'horizontal',desde_x:20,desde_y:50,hasta_x:70,hasta_y:50,longitud:50,distancia_borde_bloque:40})]})]);
check(output.includes('left:70%;top:10%;width:0%;height:70%'),true);
check(output.includes('left:20%;top:50%;width:50%;height:0%'),true);
check(output.includes('left:50%;top:10%'),false); // relative50 is NOT absolute x70.
check(output.includes('data-cut-key="1:1:1"'),true);
check(output.includes('data-cut-key="1:1:2"'),true);
check(output.includes('aria-label="Corte 1: Vertical, a 50.00 cm'),true);
check(output.includes('class="cutlist-cut-number">2</span>'),true);
check(output.includes('>Seleccionado</small>'),true);
check(output.includes('data-cut-key="1:1:1" hidden style='),true);
check(output.includes('aria-pressed="false"'),true);
check(output.includes('data-cut-sheet-key="1:1"'),true);
output=render([list({lista_completa:false})]);check(output.includes('class="cutlist-cut-overlay'),false);
output=render([list({cantidad_cortes:0,cortes:[]})]);check(output.includes('class="cutlist-cut-overlay'),false);
output=render([list({cortes:[cut({hasta_y:101})]})]);check(output.includes('class="cutlist-cut-overlay'),false);
output=render([list({cortes:[cut({desde_x:null})]})]);check(output.includes('class="cutlist-cut-overlay'),false);
output=render([list(),list({hoja_numero:2})],[sheet(),sheet(2)]);
check(output.includes('data-cut-key="1:2:1"'),true);
check(html.includes('width: 28px; min-width: 28px'),true);
check(html.includes('height: 28px; min-height: 28px'),true);
check(html.includes('.cutlist-root .cutlist-cut-selected-label[hidden] { display: none !important; }'),true);

// Small deterministic DOM adapter exercises the real delegated controller.
class Node{
 constructor(kind,key=''){this.kind=kind;this.dataset=key?{cutKey:key}:{};this.attrs={};this.hidden=false;this.disabled=false;this.classes=new Set();
  this.classList={toggle:(name,on)=>on?this.classes.add(name):this.classes.delete(name)};}
 matches(selector){return selector==='button'?['line','step'].includes(this.kind):selector==='tr'?this.kind==='row':selector==='button.cutlist-cut-step'?this.kind==='step':selector==='.cutlist-cut-overlay'?this.kind==='overlay':false;}
 closest(selector){return selector==='.cutlist-sequence-reference'?null:this;}
 setAttribute(name,value){this.attrs[name]=value;}
 getAttribute(name){return this.attrs[name]??null;}
 focus(){this.focused=true;document.activeElement=this;}
 scrollIntoView(){this.scrolled=true;}
 querySelector(selector){return selector==='.cutlist-cut-selected-label'?this.label:selector==='.cutlist-cut-step'?this.step:null;}
}
const makeSheet=key=>{
 const s=new Node('sheet');s.dataset={cutSheetKey:key};s.lines=[new Node('line',key+':1'),new Node('line',key+':2')];
 s.overlays=s.lines.map(line=>{const overlay=new Node('overlay',line.dataset.cutKey);overlay.hidden=true;return overlay;});
 s.lines.forEach((line,index)=>line.dataset.cutDescription=`Corte ${index+1}`);
 s.rows=s.lines.map(line=>{const row=new Node('row',line.dataset.cutKey);row.label={hidden:true};row.step=new Node('step',line.dataset.cutKey);return row;});
 s.message={textContent:''};s.technical={open:false};s.sequence={open:false};
 s.querySelectorAll=selector=>selector==='.cutlist-cut-line'?s.lines:selector==='.cutlist-sequence-table tr[data-cut-key]'?s.rows:[];
 s.querySelector=selector=>selector==='.cutlist-cut-selection-message'?s.message:selector==='.cutlist-sheet-technical'?s.technical:selector==='.cutlist-cut-sequence'?s.sequence:null;
 return s;
};
let allSheets=[makeSheet('1:1'),makeSheet('1:2')],desktop=true,events=[],clickListener;
const clones=allSheets.flatMap(s=>s.rows.map(row=>{const clone=new Node('row',row.dataset.cutKey);clone.label={hidden:true};clone.step=new Node('step',row.dataset.cutKey);return clone;}));
const results={querySelectorAll:()=>allSheets,dispatchEvent:event=>events.push(event)};
const toggle=new Node('toggle');toggle.attrs['aria-expanded']='false';toggle.click=()=>toggle.attrs['aria-expanded']='true';
const content={querySelectorAll:()=>clones};
const document={activeElement:null,
 getElementById:id=>id==='resultado-optimizacion'?results:id==='cutlist-details-toggle'?toggle:id==='cutlist-details-content'?content:null,
 querySelectorAll:()=>allSheets.flatMap(s=>[...s.overlays,...s.lines,...s.rows,...s.rows.map(r=>r.step)]).concat(clones,clones.map(r=>r.step)),
 addEventListener(type,fn){if(type==='DOMContentLoaded')boot=fn;else if(type==='click')clickListener=fn;}};
const selection={document,window:{matchMedia:()=>({matches:desktop})},console,
 CustomEvent:class{constructor(type,options){this.type=type;this.detail=options.detail;}},
 MutationObserver:class{observe(){}},requestAnimationFrame:fn=>fn()};
vm.createContext(selection);
vm.runInContext(scripts.find(source=>source.includes('// CL-CUT-SELECT: una selección por hoja')),selection);boot();
const api=selection.window.cutlistCutSelection;
api.synchronize();
check(allSheets.every(s=>s.overlays.every(o=>o.hidden)),true);
check(allSheets[0].message.textContent,'Selecciona un corte en Detalles para mostrarlo en el plano.');
check(api.select('1:1:1'),true);
check(allSheets[0].overlays[0].hidden,false);check(allSheets[0].overlays[1].hidden,true);
check(allSheets[0].lines[0].getAttribute('aria-pressed'),'true');
check(allSheets[0].lines[1].getAttribute('aria-pressed'),'false');
check(clones[0].classes.has('is-cut-selected'),true);
check(clones[0].label.hidden,false);
check(toggle.getAttribute('aria-expanded'),'true');
check(allSheets[0].message.textContent.includes('Corte 1'),true);
check(events.at(-1).type,'cutlist:cut-selected');
check(api.select('1:1:2'),true);
check(allSheets[0].overlays[0].hidden,true);check(allSheets[0].overlays[1].hidden,false);
check(allSheets[0].lines[0].getAttribute('aria-pressed'),'false');
check(allSheets[0].lines[1].getAttribute('aria-pressed'),'true');
check(api.select('1:2:1'),true);
check(allSheets[0].lines[1].getAttribute('aria-pressed'),'true'); // independent sheet state.
check(allSheets[1].lines[0].getAttribute('aria-pressed'),'true');
check(api.select('1:3:1'),false);
allSheets[1].hidden=true;check(api.select('1:2:2'),false);allSheets[1].hidden=false;
desktop=false;check(api.select('1:1:1'),true);
check(allSheets[0].technical.open,true);check(allSheets[0].sequence.open,true);
let prevented=false;
clickListener({target:allSheets[0].lines[1],preventDefault(){prevented=true;}});
check(prevented,true);check(allSheets[0].dataset.selectedCutKey,'1:1:2');
let referencePrevented=false;
clickListener({target:{closest:selector=>selector==='.cutlist-sequence-reference'?{}:allSheets[0].rows[0]},preventDefault(){referencePrevented=true;}});
check(referencePrevented,false); // native details/summary stays operable.
check(allSheets[0].dataset.selectedCutKey,'1:1:2'); // opening reference does not select another cut.
document.activeElement=null;
clickListener({target:allSheets[0].rows[0].step,preventDefault(){}});
check(allSheets[0].rows[0].step.focused,undefined); // programmatic click does not steal a later focus.
document.activeElement=allSheets[0].rows[1].step;
clickListener({target:allSheets[0].rows[1].step,preventDefault(){}});
check(allSheets[0].rows[1].step.focused,true);
allSheets=[makeSheet('1:1')];api.synchronize();
check(allSheets[0].lines[0].getAttribute('aria-pressed'),'false');
check(allSheets[0].dataset.selectedCutKey,undefined);
check(allSheets[0].overlays.every(o=>o.hidden),true);
console.log(`${scripts.length} scripts válidos; ${assertions} aserciones cortes numerados, coordenadas absolutas, selección bidireccional, foco, móvil, hojas independientes y reinicio aprobadas. Sin red ni DB.`);
