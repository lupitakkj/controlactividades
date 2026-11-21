// Real browser screenshots of the generated experimental report, no application/DB.
const fs=require('node:fs');const path=require('node:path');const os=require('node:os');
const net=require('node:net');
const http=require('node:http');const {spawn}=require('node:child_process');const assert=require('node:assert/strict');
const root=path.resolve(__dirname,'../..');const out=path.join(root,'docs/evidencias/CL-CUT-EXPERIMENTO');
const delay=ms=>new Promise(resolve=>setTimeout(resolve,ms));let server,browser,socket;
(async()=>{
 const debugPort=await new Promise((resolve,reject)=>{const probe=net.createServer();probe.once('error',reject);probe.listen(0,'127.0.0.1',()=>{const port=probe.address().port;probe.close(()=>resolve(port));});});
 server=http.createServer((req,res)=>{if(req.url!=='/'){res.writeHead(404);res.end();return;}res.writeHead(200,{'Content-Type':'text/html;charset=utf-8'});res.end(fs.readFileSync(path.join(out,'comparacion.html')));});
 await new Promise((resolve,reject)=>{server.once('error',reject);server.listen(0,'127.0.0.1',resolve);});
 const profile=fs.mkdtempSync(path.join(os.tmpdir(),'rijaya-cut-experiment-browser-'));
 browser=spawn('C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',['--headless=new','--no-first-run','--disable-background-networking','--disable-sync','--remote-debugging-address=127.0.0.1','--remote-debugging-port='+debugPort,'--user-data-dir='+profile,'about:blank'],{windowsHide:true,stdio:'ignore'});
 let target;for(let i=0;i<60;i++){try{const targets=await(await fetch('http://127.0.0.1:'+debugPort+'/json/list')).json();target=targets.find(t=>t.type==='page');if(target)break;}catch{}await delay(200);}assert.ok(target);
 socket=new WebSocket(target.webSocketDebuggerUrl);await new Promise((resolve,reject)=>{socket.onopen=resolve;socket.onerror=reject;});
 let serial=0;const pending=new Map;const errors=[];
 const send=(method,params={})=>new Promise((resolve,reject)=>{const id=++serial;const timer=setTimeout(()=>reject(Error('Timeout '+method)),10000);pending.set(id,{resolve:v=>{clearTimeout(timer);resolve(v)},reject:e=>{clearTimeout(timer);reject(e)}});socket.send(JSON.stringify({id,method,params}));});
 socket.onmessage=event=>{const m=JSON.parse(event.data);if(m.id){const p=pending.get(m.id);if(p){pending.delete(m.id);m.error?p.reject(Error(JSON.stringify(m.error))):p.resolve(m.result);}}if(m.method==='Runtime.exceptionThrown')errors.push(m.params.exceptionDetails.text);};
 await send('Runtime.enable');await send('Page.enable');await send('Network.enable');await send('Network.setBlockedURLs',{urls:['http://*','https://*']});
 // Allow only the synthetic report server by loading its contents via CDP.
 await send('Emulation.setDeviceMetricsOverride',{width:1400,height:1700,deviceScaleFactor:1,mobile:false});
 await send('Page.navigate',{url:'about:blank'});
 const frame=(await send('Page.getFrameTree')).frameTree.frame.id;
 await send('Page.setDocumentContent',{frameId:frame,html:fs.readFileSync(path.join(out,'comparacion.html'),'utf8')});await delay(500);
 const evaluate=async expression=>{const r=await send('Runtime.evaluate',{expression,returnByValue:true,awaitPromise:true});if(r.exceptionDetails)throw Error(JSON.stringify(r.exceptionDetails));return r.result.value;};
 assert.equal(await evaluate("document.querySelectorAll('#plan rect').length"),14);
 assert.equal(await evaluate('data.certificate.minimum_cuts_this_model'),15);
 const capture=async filename=>{const r=await send('Page.captureScreenshot',{format:'png',captureBeyondViewport:false});fs.writeFileSync(path.join(out,filename),Buffer.from(r.data,'base64'));};
 await capture('comparacion.png');
 const state=await evaluate("(()=>{const select=document.getElementById('alternative');select.value=select.options.length-1;select.dispatchEvent(new Event('change'));const slider=document.getElementById('step');slider.value=15;slider.dispatchEvent(new Event('input'));const witnesses=document.getElementById('witnesses');witnesses.checked=true;witnesses.dispatchEvent(new Event('change'));return{paso:document.getElementById('number').textContent,rectangulos:document.querySelectorAll('#plan rect').length,certificado:data.certificate.minimum_for_this_model_certified};})()");
 assert.equal(state.rectangulos,16);assert.equal(state.certificado,true);assert.equal(state.paso,'15 / 15');
 await capture('certificado.png');assert.deepEqual(errors,[]);
 fs.writeFileSync(path.join(out,'captura-verificacion.json'),JSON.stringify({navegador:'Edge real headless',fuente:'comparacion.html generado desde resultados JSON',sin_red_externa:true,sin_base_datos:true,objetos:14,...state,errores:errors},null,2));
 console.log('Capturas reales OK:14objetos,15pasos,2regiones del certificado,0errores; sin aplicación ni DB.');
})().catch(error=>{console.error(error);process.exitCode=1;}).finally(()=>{if(socket)socket.close();if(browser)browser.kill();if(server)server.close();});
