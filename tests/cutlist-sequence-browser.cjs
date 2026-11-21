// Reutiliza el navegador aislado de cálculo; no guarda proyectos ni usa MySQL.
const fs=require('node:fs');
const path=require('node:path');
const Module=require('node:module');
const base=path.resolve(__dirname,'cutlist-calculation-browser.cjs');
let source=fs.readFileSync(base,'utf8');
const desktop="  await capture('escritorio.png');";
const mobile='  await evaluate("window.cutlistWorkspace?.show(\'results\')");';
if(!source.includes(desktop)||!source.includes(mobile))throw Error('Cambió el contrato del navegador base; revisar la prueba.');
source=source.replace("'docs/evidencias/CL-C1'","'docs/evidencias/CL-SEQ1-DETALLES'");
const open=`await evaluate("(()=>{let section;if(window.innerWidth>900){const toggle=document.getElementById('cutlist-details-toggle');if(toggle.getAttribute('aria-expanded')!=='true')toggle.click();section=[...document.querySelectorAll('#cutlist-details-content .cutlist-detail-section')].find(node=>node.querySelector('h3')?.textContent==='Secuencia de cortes');}else{const sheet=[...document.querySelectorAll('.resultado-hoja')].find(node=>!node.hidden);const details=sheet?.querySelector('.cutlist-sheet-technical');if(details)details.open=true;section=sheet?.querySelector('.cutlist-cut-sequence');if(section)section.open=true;}if(!section)throw Error('No existe la secuencia dentro de Detalles');section.scrollIntoView({block:'start'});if(!section.getBoundingClientRect().height)throw Error('La secuencia no es visible en Detalles');const panel=document.getElementById('cutlist-results-panel');if(window.innerWidth<=900)panel.scrollTop=Math.max(0,panel.scrollTop-75);else{const sidebar=document.getElementById('cutlist-details-panel');sidebar.scrollTop=Math.max(0,sidebar.scrollTop-65);}window.scrollTo(0,0);return section.innerText;})()");`;
source=source.replace(desktop,`  const sequenceText=${open}
  assert.ok(sequenceText.includes('Secuencia de cortes'));
  assert.ok(sequenceText.includes('50')&&sequenceText.includes('40'));
  await capture('escritorio.png');`);
source=source.replace(mobile,mobile+'\n  '+open);
source=source.replace("await evaluate(\"document.getElementById('cutlist-results-panel').scrollTop=330;document.getElementById('cutlist-results-panel').scrollIntoView({block:'start'})\");",open);
source=source.replace('CL-C1 navegador real OK: formato pequeño, 20%, cortes completos, escritorio/móvil; sin MySQL.', 'CL-SEQ1 Detalles OK: dos pasos visibles solo en Detalles; escritorio/móvil, sin MySQL.');
const runner=new Module(base,module);runner.filename=base;runner.paths=module.paths;runner._compile(source,base);
