// CL-C1: navegador real, vista/servicios reales, solo fixture sintético sin DB.
const fs = require('node:fs');
const os = require('node:os');
const path = require('node:path');
const net = require('node:net');
const {spawn} = require('node:child_process');
const assert = require('node:assert/strict');
const root = path.resolve(__dirname, '..');
const output = path.resolve(root, 'docs/evidencias/CL-C1');
const temporary = fs.mkdtempSync(path.join(os.tmpdir(), 'rijaya-cl-p1-c1-'));
const pause = ms => new Promise(resolve => setTimeout(resolve, ms));
async function free(port) {
  await new Promise((resolve, reject) => {
    const server = net.createServer();
    server.once('error', reject);
    server.listen(port, '127.0.0.1', () => server.close(resolve));
  });
}
async function ready(url) {
  for (let n=0; n<60; n++) {
    try {const r=await fetch(url); if (r.ok) return r;} catch {}
    await pause(250);
  }
  throw new Error('Servidor sintético no disponible');
}
let php, browser, socket;
(async () => {
  await free(18767); await free(18768);
  fs.mkdirSync(output, {recursive:true});
  php=spawn('C:/xampp/php82/php.exe', ['-S','127.0.0.1:18767','tests/fixtures/cutlist-project-router.php'], {
    cwd:root, windowsHide:true, stdio:'ignore', env:{...process.env, RIJAYA_CLP1_FIXTURE_DIR:temporary}
  });
  await ready('http://127.0.0.1:18767/cutlist');
  browser=spawn('C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe', [
    '--headless=new','--disable-gpu','--no-first-run','--no-default-browser-check',
    '--disable-background-networking','--disable-component-update','--disable-sync',
    '--remote-debugging-address=127.0.0.1','--remote-debugging-port=18768',
    '--user-data-dir='+path.join(temporary,'edge'), 'about:blank'
  ], {windowsHide:true, stdio:'ignore'});
  const targets=await (await ready('http://127.0.0.1:18768/json/list')).json();
  const target=targets.find(item=>item.type==='page');
  assert.ok(target);
  socket=new WebSocket(target.webSocketDebuggerUrl);
  await new Promise((resolve,reject)=>{socket.onopen=resolve;socket.onerror=reject;});
  let id=0;const pending=new Map(); const errors=[];
  function send(method,params={}) {
    return new Promise((resolve,reject)=>{const key=++id; const timer=setTimeout(()=>{pending.delete(key);reject(new Error('CDP timeout: '+method));},12000);pending.set(key,{resolve:v=>{clearTimeout(timer);resolve(v);},reject:e=>{clearTimeout(timer);reject(e);}});socket.send(JSON.stringify({id:key,method,params}));});
  }
  socket.onmessage=async event=>{
    const message=JSON.parse(event.data);
    if(message.id) {const p=pending.get(message.id);if(p){pending.delete(message.id);message.error?p.reject(new Error(JSON.stringify(message.error))):p.resolve(message.result);}}
    if(message.method==='Runtime.exceptionThrown') errors.push(message.params.exceptionDetails.text);
    if(message.method==='Page.javascriptDialogOpening') {
      console.log('Diálogo sintético:',message.params.message);
      await send('Page.handleJavaScriptDialog',{accept:false});
    }
    if(message.method==='Fetch.requestPaused') {
      const {requestId,request}=message.params;
      const url=new URL(request.url);
      if(url.hostname==='127.0.0.1'&&url.port==='18767'&&url.pathname==='/cutlist') {
        // El fixture sirve Blade sin el layout autenticado. Solo sustituye su
        // envoltorio por un documento con el mismo viewport; no altera los
        // estilos/scripts ni simula los resultados del motor.
        const view=fs.readFileSync(path.join(root,'resources/views/cutlist/index.blade.php'),'utf8')
          .replace(/\{\{--[\s\S]*?--\}\}/g,'').replace(/<\/?x-app-layout>/g,'');
        const html='<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="synthetic-only"></head><body><p style="font:12px Arial;background:#fef3c7;padding:5px;margin:0">CL-C1 · PRUEBA SINTÉTICA SIN MYSQL · vista sin navegación del layout</p>'+view+'</body></html>';
        await send('Fetch.fulfillRequest',{requestId,responseCode:200,responseHeaders:[{name:'Content-Type',value:'text/html;charset=utf-8'}],body:Buffer.from(html).toString('base64')});
        return;
      }
      const allowed=url.hostname==='127.0.0.1'&&url.port==='18767';
      await send(allowed?'Fetch.continueRequest':'Fetch.failRequest', allowed?{requestId}:{requestId,errorReason:'BlockedByClient'});
    }
  };
  await send('Runtime.enable');await send('Page.enable');
  console.log('CDP conectado; preparando navegación sintética');
  await send('Fetch.enable',{patterns:[{urlPattern:'*'}]});
  await send('Emulation.setDeviceMetricsOverride',{width:1440,height:1000,deviceScaleFactor:1,mobile:false});
  await send('Page.navigate',{url:'http://127.0.0.1:18767/cutlist?actor=alpha'});
  console.log('Documento solicitado; esperando adaptador');
  await pause(1200);
  async function evaluate(expression) {
    const result=await send('Runtime.evaluate',{expression,awaitPromise:true,returnByValue:true});
    if(result.exceptionDetails) throw new Error(JSON.stringify(result.exceptionDetails));
    return result.result.value;
  }
  for(let i=0;i<60;i++) {if(await evaluate('!!window.cutlistProjects && !!window.cargarPiezas'))break;await pause(150);}
  const material={material_id:1, material_nombre:'MDF SINTÉTICO',material_espesor:15,etiqueta:'Prueba CL-C1'};
  const draft={id:null,version:null,nombre:'PRUEBA AISLADA CL-C1 — SIN MYSQL',descripcion:'Una pieza; dos formatos disponibles',
    configuracion:{kerf:.3,separar_materiales:true,considerar_grano:true,permitir_rotacion:false,lado_minimo_retal_cm:10,area_minima_retal_cm2:100,prioridad_optimizacion:'menor_cantidad_tableros'},
    piezas:[{...material,id:1,largo:50,ancho:40,cantidad:1,direccion_grano:'indiferente',permitir_rotacion:false}],
    hojas:[{...material,id:1,largo:100,ancho:100,cantidad:1,peso_valor:null,peso_unidad:null},{...material,id:2,largo:200,ancho:100,cantidad:1,peso_valor:null,peso_unidad:null}]};
  await evaluate(`(async()=>{await window.cutlistProjects.adopt(${JSON.stringify(draft)});const previous=window.fetch;window.fetch=async(...args)=>{const response=await previous(...args);if(String(args[0]).includes('optimizar'))window.__c1Result=await response.clone().json();return response;};document.getElementById('btnOptimizar').click();})()`);
  let result;
  for(let i=0;i<100;i++) {result=await evaluate('window.__c1Result||null');if(result)break;await pause(200);}
  assert.equal(result?.success,true);
  const r=result.resultado;
  assert.equal(r.colocacion.colocadas[0].hoja_id,1);
  assert.equal(r.lista_cortes[0].lista_completa,true);
  assert.ok(r.lista_cortes[0].cantidad_cortes>=2);
  assert.ok(Math.abs(r.estadisticas.porcentaje_aprovechamiento-20)<.01);
  const capture=async name=>{await pause(400);const image=await send('Page.captureScreenshot',{format:'png',captureBeyondViewport:false});fs.writeFileSync(path.join(output,name),Buffer.from(image.data,'base64'));};
  await capture('escritorio.png');
  await send('Emulation.setDeviceMetricsOverride',{width:390,height:844,deviceScaleFactor:1,mobile:true});
  await evaluate("window.cutlistWorkspace?.show('results')");
  await capture('movil.png');
  await evaluate("document.getElementById('cutlist-results-panel').scrollTop=330;document.getElementById('cutlist-results-panel').scrollIntoView({block:'start'})");
  await capture('movil-indicadores.png');
  assert.deepEqual(errors,[]);
  fs.writeFileSync(path.join(output,'navegador.json'),JSON.stringify({entorno:'Edge headless, fixture sintético sin MySQL',red:'Solo127.0.0.1:18767; solicitudes externas bloqueadas',hoja_elegida:1,estadisticas:r.estadisticas,lista_cortes:r.lista_cortes,errores:errors},null,2));
  console.log('CL-C1 navegador real OK: formato pequeño, 20%, cortes completos, escritorio/móvil; sin MySQL.');
})().catch(error=>{console.error(error);process.exitCode=1;}).finally(()=>{
  if(socket)socket.close();if(browser)browser.kill();if(php)php.kill();
});
