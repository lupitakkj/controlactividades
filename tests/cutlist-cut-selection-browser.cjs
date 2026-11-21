// Browser verification of numbered cuts; synthetic fixture, no SQL.
const fs=require('node:fs');
const path=require('node:path');
const Module=require('node:module');
const base=path.resolve(__dirname,'cutlist-calculation-browser.cjs');
let source=fs.readFileSync(base,'utf8');
const desktop="  await capture('escritorio.png');";
const mobile='  await evaluate("window.cutlistWorkspace?.show(\'results\')");';
if(!source.includes(desktop)||!source.includes(mobile))throw Error('Revisar contrato del navegador base.');
source=source.replace("'docs/evidencias/CL-C1'","'docs/evidencias/CL-CUT-ID'");
source=source.replace(desktop,`
  const first=await evaluate("(()=>{const line=document.querySelector('.cutlist-cut-line[data-cut-key=\\\"1:1:1\\\"]');if(!line)throw Error('Falta Corte1');line.click();window.scrollTo(0,0);return{pressed:line.getAttribute('aria-pressed'),details:document.getElementById('cutlist-details-content').innerText};})()");
  assert.equal(first.pressed,'true');assert.ok(first.details.includes('50'));
  await capture('escritorio.png');
  const second=await evaluate("(()=>{const step=document.querySelector('#cutlist-details-content .cutlist-cut-step[data-cut-key=\\\"1:1:2\\\"]');if(!step)throw Error('Falta paso2 en Detalles');step.click();return{one:document.querySelector('.cutlist-cut-line[data-cut-key=\\\"1:1:1\\\"]').getAttribute('aria-pressed'),two:document.querySelector('.cutlist-cut-line[data-cut-key=\\\"1:1:2\\\"]').getAttribute('aria-pressed')};})()");
  assert.equal(second.one,'false');assert.equal(second.two,'true');
  const labels=await evaluate("(()=>{const visible=key=>!!document.querySelector('#cutlist-details-content tr[data-cut-key=\\\"'+key+'\\\"] .cutlist-cut-selected-label')?.getClientRects().length;return{one:visible('1:1:1'),two:visible('1:1:2')};})()");
  assert.equal(labels.one,false);assert.equal(labels.two,true);
  await capture('corte2.png');
  await pause(300);await send('Page.bringToFront');
  await send('Emulation.setFocusEmulationEnabled',{enabled:true});
  await evaluate("document.querySelector('.cutlist-cut-line[data-cut-key=\\\"1:1:1\\\"]').focus()");
  assert.equal(await evaluate('document.activeElement?.dataset.cutKey'),'1:1:1');
  await send('Input.dispatchKeyEvent',{type:'keyDown',key:'Enter',code:'Enter',windowsVirtualKeyCode:13,text:'\\r'});
  await send('Input.dispatchKeyEvent',{type:'keyUp',key:'Enter',code:'Enter',windowsVirtualKeyCode:13});
  assert.equal(await evaluate("document.querySelector('.cutlist-cut-line[data-cut-key=\\\"1:1:1\\\"]').getAttribute('aria-pressed')"),'true');
`);
source=source.replace(mobile,mobile+`
  const touch=await evaluate("(()=>{const line=document.querySelector('.cutlist-cut-line[data-cut-key=\\\"1:1:1\\\"]');line.click();window.scrollTo(0,0);return{pressed:line.getAttribute('aria-pressed'),details:document.querySelector('.resultado-hoja .cutlist-sheet-technical').open};})()");
  assert.equal(touch.pressed,'true');assert.equal(touch.details,true);
`);
source=source.replace("await evaluate(\"document.getElementById('cutlist-results-panel').scrollTop=330;document.getElementById('cutlist-results-panel').scrollIntoView({block:'start'})\");",`await evaluate("(()=>{const details=document.querySelector('.resultado-hoja .cutlist-sheet-technical');details.scrollIntoView({block:'start'});window.scrollTo(0,0);})()");`);
source=source.replace('  assert.deepEqual(errors,[]);',`
  await evaluate("window.__c1Result=null;document.getElementById('btnOptimizar').click()");
  for(let n=0;n<100;n++){if(await evaluate('!!window.__c1Result'))break;await pause(100);}
  await pause(300);
  assert.equal(await evaluate("document.querySelectorAll('.cutlist-cut-line[aria-pressed=\\\"true\\\"]').length"),0);
  const multiple=JSON.parse(JSON.stringify(draft));multiple.piezas[0].cantidad=3;multiple.hojas=[{...multiple.hojas[0],cantidad:2}];
  await send('Emulation.setDeviceMetricsOverride',{width:1440,height:1000,deviceScaleFactor:1,mobile:false});
  await evaluate("(async()=>{await window.cutlistProjects.adopt("+JSON.stringify(multiple)+");window.__c1Result=null;document.getElementById('btnOptimizar').click();})()");
  for(let n=0;n<100;n++){if(await evaluate('!!window.__c1Result'))break;await pause(100);}
  assert.equal(await evaluate('window.__c1Result.resultado.estadisticas.hojas_utilizadas'),2);
  const isolated=await evaluate("(()=>{document.getElementById('resultado-optimizacion')._cutlistCarousel.goTo(1);const line=document.querySelector('.cutlist-cut-line[data-cut-key=\\\"1:2:1\\\"]');line.click();return{selected:line.getAttribute('aria-pressed'),other:document.querySelector('.cutlist-cut-line[data-cut-key=\\\"1:1:1\\\"]').getAttribute('aria-pressed')};})()");
  assert.equal(isolated.selected,'true');assert.equal(isolated.other,'false');
  assert.deepEqual(errors,[]);
`);
source=source.replace('CL-C1 navegador real OK: formato pequeño, 20%, cortes completos, escritorio/móvil; sin MySQL.','CL-CUT-ID OK: plano↔Detalles, teclado, móvil, reinicio y aislamiento entre dos hojas; sin MySQL.');
const runner=new Module(base,module);runner.filename=base;runner.paths=module.paths;runner._compile(source,base);
