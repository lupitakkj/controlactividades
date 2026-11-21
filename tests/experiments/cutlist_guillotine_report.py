"""Generate a standalone visualization from real experimental output, no app changes."""
from pathlib import Path
import html
import json

ROOT = Path(__file__).resolve().parents[2]
OUT = ROOT / 'docs/evidencias/CL-CUT-EXPERIMENTO'

def main():
    reference = json.loads((OUT / 'referencia-v2.json').read_text(encoding='utf-8'))
    search = json.loads((OUT / 'busqueda.json').read_text(encoding='utf-8'))
    verdict = json.loads((OUT / 'validacion.json').read_text(encoding='utf-8'))
    alternatives = [{'name': 'V2 de referencia', **verdict['baseline']}] + verdict['alternatives']
    valid = [a for a in alternatives if a.get('valid') is True]
    rows = []
    for a in alternatives:
        status = 'Válida' if a.get('valid') is True else 'Sin secuencia de 14 o menos' if a.get('valid') is None else 'Rechazada'
        count = '—' if a.get('cuts') is None else str(a['cuts'])
        rows.append('<tr><td>'+html.escape(a['name'])+'</td><td>'+count+'</td><td>'+status+'</td></tr>')
    remnants = []
    for remnant in verdict['baseline']['remnants']:
        before = remnant['before_cm']; after = remnant['after_cm']
        values = [remnant['id']] + [before[key] for key in ('x','y','w','h')] + [after[key] for key in ('x','y','w','h')]
        remnants.append('<tr>'+''.join('<td>'+html.escape(str(v))+'</td>' for v in values)+'<td>Íntegro</td></tr>')
    data = {'reference': reference, 'alternatives': valid, 'certificate': verdict['fixed_layout_certificate']}
    encoded = json.dumps(data, ensure_ascii=False).replace('<', '\\u003c')
    page = '''<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>RIJAYA — Experimento local de cortes</title><style>
*{box-sizing:border-box}body{margin:0;background:#f1f5f9;color:#172033;font:15px Arial,sans-serif}main{max-width:1240px;margin:auto;padding:22px}.notice{background:#fff4d5;border:1px solid #e9c259;padding:12px;border-radius:9px}h1{font-size:25px}h2{font-size:18px}.cards{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin:16px 0}.card,section{background:white;border:1px solid #d6dfeb;border-radius:10px;padding:16px}.card b{display:block;color:#175bd4;font-size:26px;margin-bottom:6px}.controls{display:flex;gap:12px;align-items:center;flex-wrap:wrap}button,select{padding:8px;border:1px solid #a9b7cc;border-radius:6px;background:white}input[type=range]{width:260px}svg{display:block;width:100%;height:auto;margin:12px 0;background:#e2e8f0;border:2px solid #334155}section{margin:14px 0}table{border-collapse:collapse;width:100%;font-size:13px}td,th{padding:8px;border:1px solid #d6dfeb;text-align:left}th{background:#eef3fb}.table{overflow:auto}.legend{display:flex;gap:16px;flex-wrap:wrap}.proof{color:#116237;background:#e9f8ef;padding:12px;border-radius:7px}small{color:#52627c}#operation{min-height:22px;font-weight:bold;color:#bb3809}
@media(max-width:650px){main{padding:10px}.cards{grid-template-columns:repeat(2,1fr)}h1{font-size:21px}}
</style></head><body><main>
<div class="notice"><strong>Investigación local · Sin implementación ni despliegue.</strong> Geometría real exportada de V2; piezas y retales permanecen fijos.</div>
<h1>¿Se pueden reducir los 15 cortes?</h1>
<div class="cards"><div class="card"><b>15</b>Referencia V2</div><div class="card"><b id="best">15</b>Mejor secuencia validada</div><div class="card"><b>12 + 2</b>Piezas + retales íntegros</div><div class="card"><b>0,01 cm</b>Kerf respetado</div></div>
<p class="proof">No se encontró una mejora. Certificado geométrico: 15 es el mínimo para ESTE acomodo fijo y ESTE modelo de cortes de un bloque por operación, sin apilamiento.</p>
<section><h2>Simulación por operación</h2><div class="controls"><label>Alternativa <select id="alternative"></select></label><button id="previous">Anterior</button><button id="next">Siguiente corte</button><label>Paso <input id="step" type="range" min="0" value="1"><span id="number"></span></label><label><input id="witnesses" type="checkbox"> Regiones del certificado</label></div>
<p id="operation"></p><svg id="plan" viewBox="0 0 30500 12200" role="img" aria-label="Distribución fija de doce piezas y dos retales recuperables"></svg>
<div class="legend"><span>🟦 Piezas 91,5 × 53</span><span>🟪 Piezas 82 × 9,5 (algunas giradas por V2)</span><span>🟩 Retales protegidos</span><span>Rojo: corte actual · Gris: descarte</span></div>
<small>Las líneas son las operaciones reconstruidas y validadas; una operación corta un bloque completo. La rejilla de cálculo es de centésimas de cm.</small></section>
<section><h2>Retales antes y después — cm</h2><div class="table"><table><thead><tr><th>Retal</th><th>X antes</th><th>Y antes</th><th>Largo antes</th><th>Ancho antes</th><th>X después</th><th>Y después</th><th>Largo después</th><th>Ancho después</th><th>Estado</th></tr></thead><tbody>REMTABLE</tbody></table></div><p>Superficie del motor: <strong>1.595,78 cm²</strong>. Geometría exacta: 1.595,785 cm²; diferencia debida al redondeo de cada retal, sin modificarlo.</p></section>
<section><h2>Comparación de alternativas</h2><div class="table"><table><thead><tr><th>Alternativa</th><th>Cortes</th><th>Validación independiente</th></tr></thead><tbody>ALTTABLE</tbody></table></div></section>
<section><h2>Alcance de la conclusión</h2><p>Los 14 objetos protegidos necesitan 14 bloques terminales. Dos zonas de descarte separadas por R1 no pueden formar un único bloque rectangular; ninguna puede desaparecer con la sierra en 14 operaciones. Se necesitan al menos 16 bloques finales, y 14 cortes solo generan hasta 15. Existe una secuencia válida de 15.</p><p>La conclusión no se extiende a otros acomodos, retales diferentes, cortes de varios bloques simultáneos o configuraciones de máquina. El motor V2 no fue modificado.</p></section>
</main><script>
const data=REPORTDATA;const ns='http://www.w3.org/2000/svg';const plan=document.getElementById('plan');const select=document.getElementById('alternative');const slider=document.getElementById('step');const check=document.getElementById('witnesses');
for(let i=0;i<data.alternatives.length;i++){const o=document.createElement('option');o.value=i;o.textContent=data.alternatives[i].name+' · '+data.alternatives[i].cuts+' cortes';select.append(o)}
function shape(tag,attributes,text){const node=document.createElementNS(ns,tag);for(const[k,v]of Object.entries(attributes))node.setAttribute(k,String(v));if(text)node.textContent=text;plan.append(node);return node}
function draw(){plan.replaceChildren();const a=data.alternatives[Number(select.value)];slider.max=a.operations.length;let n=Math.max(0,Math.min(Number(slider.value),a.operations.length));slider.value=n;document.getElementById('number').textContent=n+' / '+a.cuts;
 for(const o of data.reference.objects){shape('rect',{x:o.x,y:o.y,width:o.w,height:o.h,fill:o.kind==='remnant'?'#c3f2cf':o.id.startsWith('P1')?'#c8ddff':'#dfd1fc',stroke:'#334155','stroke-width':12});shape('text',{x:o.x+o.w/2,y:o.y+o.h/2,'font-size':220,'text-anchor':'middle',fill:'#132d46'},o.id)}
 if(check.checked){for(const [name,w]of Object.entries({A:data.certificate.witness_A_grid,B:data.certificate.witness_B_grid})){shape('rect',{x:w.x,y:w.y,width:w.w,height:w.h,fill:'#fda84b','fill-opacity':.55,stroke:'#ad4803','stroke-width':14});shape('text',{x:w.x+w.w/2,y:w.y+w.h/2,'font-size':230,'text-anchor':'middle'},name)}}
 a.operations.slice(0,n).forEach((op,i)=>{const current=i===n-1;shape('line',{x1:op.segment.from[0],y1:op.segment.from[1],x2:op.segment.to[0],y2:op.segment.to[1],stroke:current?'#de3c1a':'#5f6e85','stroke-width':current?55:22,'stroke-dasharray':current?'':'75 40'});if(current)shape('text',{x:(op.segment.from[0]+op.segment.to[0])/2+90,y:(op.segment.from[1]+op.segment.to[1])/2+200,'font-size':360,fill:'#b12d13'},String(op.order))});
 const op=a.operations[n-1];document.getElementById('operation').textContent=op?'Corte '+op.order+': '+(op.axis==='x'?'vertical':'horizontal')+' en '+(op.position/100).toFixed(2)+' cm absolutos; bloque '+(op.block.w/100).toFixed(2)+' × '+(op.block.h/100).toFixed(2)+' cm.':'Distribución fija antes de cortar.';
 document.getElementById('previous').disabled=n===0;document.getElementById('next').disabled=n===a.cuts;}
select.onchange=()=>{slider.value=1;draw()};slider.oninput=draw;check.onchange=draw;document.getElementById('previous').onclick=()=>{slider.value=Number(slider.value)-1;draw()};document.getElementById('next').onclick=()=>{slider.value=Number(slider.value)+1;draw()};draw();
</script></body></html>'''
    page = page.replace('REMTABLE', ''.join(remnants)).replace('ALTTABLE', ''.join(rows)).replace('REPORTDATA', encoded)
    if not verdict['fixed_layout_certificate'].get('minimum_for_this_model_certified'):
        raise RuntimeError('No publicar visualización con conclusión sin certificado validado')
    (OUT / 'comparacion.html').write_text(page, encoding='utf-8')
    print('Visualización experimental generada desde referencia y validación reales:', OUT / 'comparacion.html')

if __name__ == '__main__':
    main()
