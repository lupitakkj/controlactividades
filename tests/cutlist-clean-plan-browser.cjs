// CL-PLANO-LIMPIO: actual view/services, real Edge, isolated synthetic fixture, no DB.
const fs=require('node:fs');
const path=require('node:path');
const net=require('node:net');
const Module=require('node:module');
const base=path.resolve(__dirname,'cutlist-calculation-browser.cjs');
async function ephemeral(){return new Promise((resolve,reject)=>{const probe=net.createServer();probe.once('error',reject);probe.listen(0,'127.0.0.1',()=>{const port=probe.address().port;probe.close(()=>resolve(port));});});}
(async()=>{
 const fixturePort=await ephemeral(),debugPort=await ephemeral();
 let source=fs.readFileSync(base,'utf8');
 const desktop="  await capture('escritorio.png');";
 const mobile='  await evaluate("window.cutlistWorkspace?.show(\'results\')");';
 const mobileScroll='  await evaluate("document.getElementById(\'cutlist-results-panel\').scrollTop=330;document.getElementById(\'cutlist-results-panel\').scrollIntoView({block:\'start\'})");';
 if(!source.includes(desktop)||!source.includes(mobile)||!source.includes(mobileScroll))throw Error('Review base browser harness contract.');
 source=source.replaceAll('18767',String(fixturePort)).replaceAll('18768',String(debugPort));
 source=source.replace("'docs/evidencias/CL-C1'","'docs/evidencias/CL-PLANO-LIMPIO'");
 source=source.replace('CL-C1 · PRUEBA SINTÉTICA SIN MYSQL','CL-PLANO-LIMPIO · PRUEBA SINTÉTICA SIN MYSQL');
 source=source.replace("nombre:'PRUEBA AISLADA CL-C1 — SIN MYSQL',descripcion:'Una pieza; dos formatos disponibles'","nombre:'PRUEBA AISLADA: PLANO LIMPIO — SIN MYSQL',descripcion:'12 piezas, 15 cortes, dos retales protegidos'");
 source=source.replace('  await evaluate(`(async()=>{await window.cutlistProjects.adopt(',`  draft.configuracion.kerf=.01;draft.configuracion.permitir_rotacion=true;
  draft.piezas=[{...draft.piezas[0],largo:91.5,ancho:53,cantidad:6,permitir_rotacion:true,etiqueta:'Pieza A'},{...draft.piezas[0],id:2,largo:82,ancho:9.5,cantidad:6,permitir_rotacion:true,etiqueta:'Pieza B'}];
  draft.hojas=[{...draft.hojas[0],largo:305,ancho:122,cantidad:1}];
  await evaluate(\`(async()=>{await window.cutlistProjects.adopt(`);
 source=source.replace('assert.ok(r.lista_cortes[0].cantidad_cortes>=2);','assert.equal(r.lista_cortes[0].cantidad_cortes,15);');
 source=source.replace('assert.ok(Math.abs(r.estadisticas.porcentaje_aprovechamiento-20)<.01);','assert.ok(Math.abs(r.estadisticas.porcentaje_aprovechamiento-90.76)<.01);');
 source=source.replace(desktop,`
  const cleanState=()=>evaluate("(()=>{const visible=node=>!!node.getClientRects().length&&getComputedStyle(node).visibility!=='hidden'&&getComputedStyle(node).display!=='none';return{lines:[...document.querySelectorAll('.resultado-hoja:not([hidden]) .cutlist-cut-overlay')].filter(visible).map(n=>n.dataset.cutKey||n.querySelector('[data-cut-key]')?.dataset.cutKey),numbers:[...document.querySelectorAll('.resultado-hoja:not([hidden]) .cutlist-cut-number')].filter(visible).length};})()");
  const openDetails=()=>evaluate("(()=>{const sheet=[...document.querySelectorAll('.resultado-hoja')].find(n=>!n.hidden);if(innerWidth>900){const toggle=document.getElementById('cutlist-details-toggle');if(toggle.getAttribute('aria-expanded')!=='true')toggle.click();}else{sheet.querySelector('.cutlist-sheet-technical').open=true;sheet.querySelector('.cutlist-cut-sequence').open=true;}return true;})()");
  const selectStep=async number=>{await evaluate("(()=>{const scope=innerWidth>900?document.getElementById('cutlist-details-content'):document.querySelector('.resultado-hoja:not([hidden])');const button=[...scope.querySelectorAll('.cutlist-cut-step')].find(n=>n.dataset.cutKey.endsWith(':'+"+number+"));if(!button)throw Error('Missing step');button.click();window.scrollTo(0,0);return true;})()");await pause(250);};
  const tableState=()=>evaluate("(()=>{const scope=innerWidth>900?document.getElementById('cutlist-details-content'):document.querySelector('.resultado-hoja:not([hidden])');const table=scope.querySelector('.cutlist-sequence-table');const row=table.querySelector('tbody tr');const parent=table.parentElement;return{display:getComputedStyle(table).display,row:getComputedStyle(row).display,cells:row.cells.length,headers:[...table.querySelectorAll('th')].map(n=>n.textContent.trim()),text:row.innerText,width:table.getBoundingClientRect().width,available:parent.clientWidth};})()");
  const frameDesktop=()=>evaluate("(()=>{const panel=document.getElementById('cutlist-details-panel');const section=[...panel.querySelectorAll('.cutlist-detail-section')].find(n=>n.querySelector('h3')?.textContent==='Secuencia de cortes');section.scrollIntoView({block:'start'});panel.scrollTop=Math.max(0,panel.scrollTop-65);window.scrollTo(0,0);})()");
  assert.deepEqual(await cleanState(),{lines:[],numbers:0});
  await capture('escritorio-sin-seleccion.png');
  await openDetails();await pause(300);
  const desktopTable=await tableState();assert.equal(desktopTable.display,'table');assert.equal(desktopTable.row,'table-row');assert.ok(desktopTable.cells>=3&&desktopTable.cells<=4);assert.ok(desktopTable.width<=desktopTable.available+1,'Desktop compact table must fit the panel');
  await selectStep(1);let state=await cleanState();assert.equal(state.lines.length,1);assert.ok(state.lines[0].endsWith(':1'));assert.equal(state.numbers,1);
  await frameDesktop();await capture('escritorio-corte1.png');
  await selectStep(2);state=await cleanState();assert.equal(state.lines.length,1);assert.ok(state.lines[0].endsWith(':2'));assert.equal(state.numbers,1);
  await frameDesktop();await capture('escritorio-corte2.png');
  await send('Page.bringToFront');await send('Emulation.setFocusEmulationEnabled',{enabled:true});
  await evaluate("(()=>{const button=document.querySelector('#cutlist-details-content .cutlist-cut-step');button.focus();return true;})()");
  await send('Input.dispatchKeyEvent',{type:'keyDown',key:'Enter',code:'Enter',windowsVirtualKeyCode:13,text:'\\r'});await send('Input.dispatchKeyEvent',{type:'keyUp',key:'Enter',code:'Enter',windowsVirtualKeyCode:13});await pause(300);
  state=await cleanState();assert.equal(state.lines.length,1);assert.ok(state.lines[0].endsWith(':1'));
`);
 source=source.replace(mobile,mobile+`
  await openDetails();await pause(250);const mobileTable=await tableState();assert.equal(mobileTable.display,'table');assert.equal(mobileTable.row,'table-row');assert.equal(mobileTable.cells,desktopTable.cells);assert.ok(mobileTable.width<=mobileTable.available+1,'Mobile compact table must fit the panel');
  await selectStep(2);const mobileSelection=await cleanState();assert.equal(mobileSelection.lines.length,1);assert.ok(mobileSelection.lines[0].endsWith(':2'));assert.equal(mobileSelection.numbers,1);
  await evaluate("document.getElementById('cutlist-results-panel').scrollTop=0;window.scrollTo(0,0)");await capture('movil-plano.png');
  await evaluate("(()=>{const panel=document.getElementById('cutlist-results-panel');const sheet=document.querySelector('.resultado-hoja:not([hidden])');sheet.querySelector('.cutlist-cut-sequence').scrollIntoView({block:'start'});panel.scrollTop=Math.max(0,panel.scrollTop-80);window.scrollTo(0,0);})()");
`);
 source=source.replace(mobileScroll,'  // Keep the mobile compact table in the screenshot.');
 source=source.replace('  assert.deepEqual(errors,[]);',`
  await evaluate("window.__c1Result=null;document.getElementById('btnOptimizar').click()");
  for(let n=0;n<100;n++){if(await evaluate('!!window.__c1Result'))break;await pause(100);}await pause(300);
  assert.deepEqual(await cleanState(),{lines:[],numbers:0});
  assert.equal(await evaluate("document.querySelectorAll('.cutlist-cut-line[aria-pressed=\\\"true\\\"]').length"),0);
  fs.writeFileSync(path.join(output,'verificacion-plano.json'),JSON.stringify({entorno:'Edge real, fixture sintético, sin MySQL',inicialSinLineas:true,soloCorteSeleccionado:true,cambioDeSeleccion:true,tecladoEnter:true,reinicioSinLineas:true,desktopTable,mobileTable,redExternaBloqueada:true,errores:errors},null,2));
  assert.deepEqual(errors,[]);
`);
 source=source.replace('CL-C1 navegador real OK: formato pequeño, 20%, cortes completos, escritorio/móvil; sin MySQL.','CL-PLANO-LIMPIO OK: inicialmente sin líneas, selección exclusiva desde tabla, teclado, tabla escritorio/móvil y reinicio; sin MySQL.');
 const runner=new Module(base,module);runner.filename=base;runner.paths=module.paths;runner._compile(source,base);
})().catch(error=>{console.error(error);process.exitCode=1;});
