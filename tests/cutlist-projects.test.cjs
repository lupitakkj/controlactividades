const fs=require('node:fs');
const vm=require('node:vm');
const assert=require('node:assert/strict');
const html=fs.readFileSync('resources/views/cutlist/index.blade.php','utf8');
const scripts=[...html.matchAll(/<script\b[^>]*>([\s\S]*?)<\/script>/gi)].map(m=>m[1]);
for(const code of scripts)new vm.Script(code);
const adapter=scripts.find(code=>code.includes('// CL-P1: borrador privado'));
assert.ok(adapter);
let assertions=0;const check=(a,b)=>{assert.deepEqual(a,b);assertions++;};
const deep=v=>JSON.parse(JSON.stringify(v));
class Element{
 constructor(){this.value='';this.textContent='';this.hidden=false;this.disabled=false;this.open=false;this.dataset={};this.listeners={};this.children=[];this.attrs={};}
 setAttribute(k,v){this.attrs[k]=v;}
 append(...children){this.children.push(...children);}
 replaceChildren(...children){this.children=[...children];}
 get options(){return this.children;}
 focus(){document.activeElement=this;}
 showModal(){this.open=true;}
 close(value=''){this.open=false;this.returnValue=value;void this.emit('close');}
 addEventListener(type,fn){(this.listeners[type]??=[]).push(fn);}
 removeEventListener(type,fn){this.listeners[type]=(this.listeners[type]||[]).filter(v=>v!==fn);}
 emit(type,event={}){return Promise.all((this.listeners[type]||[]).map(fn=>fn(event)));}
}
const fields=new Map;const field=id=>{if(!fields.has(id))fields.set(id,new Element);return fields.get(id);};
let boot;const document={getElementById:field,querySelector:()=>({content:'synthetic-csrf'}),createElement:()=>new Element,addEventListener:(type,fn)=>{if(type==='DOMContentLoaded')boot=fn;},body:{classList:{remove(){}}}};
const calls=[],projects=new Map;let sequence=20,failSave=0,holdSave=false,releaseSave,importDenied=false;
const originalFetch=async(resource,options={})=>{
 const url=new URL(typeof resource==='string'?resource:resource.url,'http://fixture.test');const method=options.method||'GET';const data=options.body?JSON.parse(options.body):null;
 calls.push({path:url.pathname,search:url.search,method,headers:new Headers(options.headers||{}),data:deep(data)});
 const json=(body,status=200)=>new Response(JSON.stringify(body),{status,headers:{'Content-Type':'application/json'}});
 if(url.pathname==='/api/materiales')return json({success:true,data:[{id:1,nombre:'MDF <seguro>',espesor:15}]});
 if(url.pathname==='/cutlist/proyectos/importar-legado')return importDenied ? json({success:false,message:'No autorizado'},403) : json({success:true,data:{id:null,version:null,nombre:'Datos anteriores de CutList',descripcion:null,configuracion:{kerf:.3,separar_materiales:true,considerar_grano:true,permitir_rotacion:true},piezas:[{...deep(row),id:1,material_nombre:'MDF heredado',material_espesor:15}],hojas:[]}});
 if(url.pathname==='/cutlist/proyectos/optimizar')return json({success:true,resultado:{etiqueta:data.piezas[0]?.etiqueta||'',material:'<img src=x>',resumen_materiales:{materiales:[{material:'<texto seguro>'}]}}});
 if(method==='GET'&&url.pathname==='/cutlist/proyectos')return json({success:true,data:[...projects.values()].filter(p=>!url.searchParams.get('q')||p.nombre.includes(url.searchParams.get('q'))),meta:{limite:200}});
 if(method==='POST'||method==='PUT'){
  if(holdSave){holdSave=false;await new Promise(resolve=>{releaseSave=resolve;});}
  if(failSave){const status=failSave;failSave=0;return json({success:false,message:status===503?'Estructura pendiente':'Conflicto'},status);}
  const id=method==='POST'?++sequence:Number(url.pathname.split('/').at(-1));const previous=projects.get(id);
  if(previous&&data.version!==previous.version)return json({success:false,message:'Conflicto'},409);
  const dto={...deep(data),id,usuario_id:41,propietario:{id:41,nombre:'Propietario sintético'},version:(previous?.version||0)+1};projects.set(id,deep(dto));return json({success:true,data:dto},method==='POST'?201:200);
 }
 const id=Number(url.pathname.split('/').at(-1));return projects.has(id)?json({success:true,data:projects.get(id)}):json({success:false,message:'No encontrado'},404);
};
let config={kerf:.3,separar_materiales:true,considerar_grano:true,permitir_rotacion:true},weights={},rowRefresh=0;
const window={fetch:originalFetch,location:{href:'http://fixture.test/cutlist',origin:'http://fixture.test'},addEventListener(){},obtenerConfiguracionCutList:()=>deep(config),aplicarConfiguracionProyectoCutList:v=>{config=deep(v);},obtenerPesosHojasCutList:()=>deep(weights),setCutlistProjectWeights:v=>{weights=deep(v);},cargarHojas:async()=>{rowRefresh++;},cargarPiezas:async()=>{rowRefresh++;}};
const context={window,document,Response,Headers,URL,console};vm.createContext(context);vm.runInContext(adapter,context);boot();
const api=window.cutlistProjects;
const saveDirect=api.save;
// Simular la confirmación del diálogo de metadatos del primer guardado.
api.save=async(asCopy=false)=>{
 const pending=saveDirect(asCopy);await tick();
 if(field('cutlist-project-metadata').open)await field('cutlist-project-metadata-form').emit('submit',{preventDefault(){}});
 return pending;
};
const completionWatchdog=setTimeout(()=>{console.error('Prueba de proyectos incompleta: hay una interacción pendiente.');process.exit(2);},8000);
const fetchJson=async(url,method='GET',body)=>{const r=await window.fetch(url,{method,...(body?{body:JSON.stringify(body)}:{})});return {status:r.status,body:await r.json()};};
const row={largo:108,ancho:87.2,cantidad:2,material_id:1,etiqueta:'<img src=x onerror=alert(1)>',direccion_grano:'indiferente',permitir_rotacion:true};
async function tick(){await new Promise(resolve=>setImmediate(resolve));}
(async()=>{
 check((await fetchJson('/api/piezas')).body.data.length,0);check(calls.length,0);check(api.isDirty(),false);
 await fetchJson('/api/piezas','POST',row);await fetchJson('/api/hojas','POST',{largo:305,ancho:122,cantidad:1,material_id:1,etiqueta:'Hoja'});
 check(api.state().piezas[0].etiqueta,row.etiqueta);check(api.isDirty(),true);
 const list=(await fetchJson('/api/piezas')).body.data;check(list[0].etiqueta,row.etiqueta);check(list[0].material.nombre,'MDF <seguro>');check(html.includes('window.cutlistProjects.escapeText(pieza.etiqueta'),true);check(html.includes('window.cutlistProjects.escapeText(hoja.etiqueta'),true);
 check(calls.some(call=>/^\/api\/(piezas|hojas)/.test(call.path)),false);
 await fetchJson('/api/piezas/1','PUT',{...api.state().piezas[0],etiqueta:'&lt;literal&gt;'});check(api.state().piezas[0].etiqueta,'&lt;literal&gt;');await fetchJson('/api/piezas/1','PUT',{...api.state().piezas[0],etiqueta:row.etiqueta});
 const added=(await fetchJson('/api/hojas','POST',{largo:100,ancho:100,cantidad:1,material_id:1})).body.data;
 await fetchJson('/api/hojas/'+added.id,'DELETE');
 const replacement=(await fetchJson('/api/hojas','POST',{largo:100,ancho:100,cantidad:1,material_id:1})).body.data;check(replacement.id>added.id,true);await fetchJson('/api/hojas/'+replacement.id,'DELETE');
 field('cutlist-project-name').value='Proyecto A';weights={1:{unidad:'kg_m2',valor:10}};
 const saved=await api.save();check(saved,true);check(api.isDirty(),false);check(field('cutlist-project-message').textContent,'Proyecto guardado.');check(api.state().version,1);check(rowRefresh,2);check(field('cutlist-config-panel').inert,false);
 const idA=api.state().id;check(projects.get(idA).hojas[0].peso_valor,10);check(projects.get(idA).piezas[0].material_nombre,'MDF <seguro>');
 check(calls.find(call=>call.path==='/cutlist/proyectos'&&call.method==='POST').headers.get('X-CSRF-TOKEN'),'synthetic-csrf');
 config.kerf=.5;api.changed();await api.save();check(api.state().version,2);check(projects.get(idA).configuracion.kerf,.5);
 await api.save(true);const idCopy=api.state().id;check(idCopy!==idA,true);check(projects.get(idCopy).nombre,'Proyecto A (copia)');check(projects.get(idA).version,2);
 const newProject={id:null,nombre:'',descripcion:'',version:null,configuracion:{kerf:0,separar_materiales:false,considerar_grano:false,permitir_rotacion:false},piezas:[],hojas:[]};
 await api.adopt(newProject);check(api.state().piezas.length,0);check(Object.keys(weights).length,0);check(config.kerf,0);check(api.isDirty(),false);
 await api.adopt(projects.get(idA));check(api.state().piezas.length,1);check(weights[1].valor,10);check(config.kerf,.5);
 const opt=await fetchJson('/api/cutlist/optimizar','POST',{});check(opt.body.resultado.etiqueta.includes('&lt;img'),true);check(opt.body.resultado.resumen_materiales.materiales[0].material,'<texto seguro>');check(api.state().piezas[0].etiqueta,row.etiqueta);
 field('cutlist-project-description').value='Cambio real pendiente';api.changed();failSave=503;check(await api.save(),false);check(api.isDirty(),true);check(api.state().piezas.length,1);check(field('cutlist-project-message').textContent,'Estructura pendiente');
 failSave=409;check(await api.save(),false);check(field('cutlist-project-conflict-copy').hidden,false);check(api.state().id,idA);
 holdSave=true;const saving=api.save();await tick();check(field('cutlist-config-panel').inert,true);check(field('cutlist-project-name').disabled,true);check((await fetchJson('/api/piezas','PUT',{...api.state().piezas[0],cantidad:4})).status,423);api.changed();releaseSave();await saving;check(api.isDirty(),true);check(field('cutlist-project-message').textContent.includes('cambios posteriores'),true);check(field('cutlist-config-panel').inert,false);
 // Intentar cargar y elegir Guardar no debe abandonar cambios hechos durante esa petición.
 field('cutlist-project-list').value=String(idCopy);holdSave=true;
 const leaving=field('cutlist-project-picker-open').emit('click');await tick();check(field('cutlist-project-unsaved').open,true);
 field('cutlist-project-unsaved').emit('click',{target:{closest:()=>({dataset:{projectChoice:'save'}})}});await tick();api.changed();releaseSave();await leaving;check(api.state().id,idA);check(api.isDirty(),true);
 const beforeLeave=api.state().id;const cancelled=field('cutlist-project-new').emit('click');await tick();field('cutlist-project-unsaved').emit('cancel',{preventDefault(){}});await cancelled;check(api.state().id,beforeLeave);
 const discarding=field('cutlist-project-new').emit('click');await tick();field('cutlist-project-unsaved').emit('click',{target:{closest:()=>({dataset:{projectChoice:'discard'}})}});await discarding;check(api.state().id,null);check(api.state().piezas.length,0);check(Object.keys(weights).length,0);
 await field('cutlist-project-load').emit('click');check(field('cutlist-project-picker').open,true);check(field('cutlist-project-list').options.length>0,true);check(field('cutlist-project-picker-open').disabled,false);
 field('cutlist-project-search').value='copia';await field('cutlist-project-search-button').emit('click');check(calls.at(-1).search,'?q=copia');check(field('cutlist-project-list').options.length,1);
 await api.adopt(newProject);
 const pendingRow=window.fetch('/api/piezas',{method:'POST',body:JSON.stringify(row)});
 const attemptingNew=field('cutlist-project-new').emit('click');await tick();await pendingRow;
 check(field('cutlist-project-unsaved').open,true);field('cutlist-project-unsaved').emit('cancel',{preventDefault(){}});await attemptingNew;check(api.state().piezas.length,1);
 check(calls.some(call=>call.path==='/cutlist/proyectos/importar-legado'),false);
 const importCancelled=field('cutlist-project-import-legacy').emit('click');await tick();check(field('cutlist-project-unsaved').open,true);field('cutlist-project-unsaved').emit('cancel',{preventDefault(){}});await importCancelled;check(calls.some(call=>call.path==='/cutlist/proyectos/importar-legado'),false);
 importDenied=true;const deniedImport=field('cutlist-project-import-legacy').emit('click');await tick();field('cutlist-project-unsaved').emit('click',{target:{closest:()=>({dataset:{projectChoice:'discard'}})}});await deniedImport;check(api.state().piezas.length,1);check(api.isDirty(),true);check(field('cutlist-project-message').textContent.includes('únicamente para Administrador'),true);
 importDenied=false;const savedCount=projects.size;const allowedImport=field('cutlist-project-import-legacy').emit('click');await tick();field('cutlist-project-unsaved').emit('click',{target:{closest:()=>({dataset:{projectChoice:'discard'}})}});await allowedImport;check(api.state().nombre,'Datos anteriores de CutList');check(api.state().id,null);check(api.state().version,null);check(api.state().piezas[0].etiqueta,row.etiqueta);check(api.isDirty(),true);check(projects.size,savedCount);check(field('cutlist-project-message').textContent.includes('Guardar proyecto'),true);check(calls.filter(call=>call.path==='/cutlist/proyectos/importar-legado').at(-1).headers.get('X-CSRF-TOKEN'),'synthetic-csrf');
 check(/window\.cargarPiezas = cargarPiezas/.test(html),true);check(/localStorage/.test(adapter),false);
 // Un borrador importado aún no está guardado aunque sus datos no se editen.
 api.changed();check(api.isDirty(),true);
 const leaveImported=field('cutlist-project-new').emit('click');await tick();check(field('cutlist-project-unsaved').open,true);
 field('cutlist-project-unsaved').emit('cancel',{preventDefault(){}});await leaveImported;
 check(api.state().nombre,'Datos anteriores de CutList');check(api.isDirty(),true);
 check(await api.save(),true);check(api.isDirty(),false);check(projects.size,savedCount+1);
 await field('cutlist-project-new').emit('click');check(api.isDirty(),false);check(api.state().piezas.length,0);
 clearTimeout(completionWatchdog);
 console.log(`${scripts.length} scripts sintaxis OK; ${assertions} aserciones proyectos OK: borrador aislado, guardado/copia/carga, pesos/config, CSRF, errores503/409, concurrenciaUI, dirtycancel/descartar, búsqueda y escape. Sin red, Laravel ni DB.`);
})().catch(error=>{clearTimeout(completionWatchdog);console.error(error);process.exitCode=1;});
