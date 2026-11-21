const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict');
const html=fs.readFileSync(process.argv[2] || 'resources/views/cutlist/index.blade.php','utf8');
const scripts=[...html.matchAll(/<script\b[^>]*>([\s\S]*?)<\/script>/gi)].map(x=>x[1]);
for(const script of scripts)new vm.Script(script);
class Element{
 constructor(cls=''){this.className=cls;this.dataset={};this.attrs={};this.children=[];this.listeners={};this.hidden=false;this.textContent='Seccion';}
 setAttribute(k,v){this.attrs[k]=v;}
 append(n){if(n.parent)n.parent.children=n.parent.children.filter(x=>x!==n);this.children.push(n);n.parent=this;}
 querySelector(selector){return this.children.find(n=>'.'+n.className===selector)||null;}
 contains(n){return this===n||this.children.some(x=>x.contains(n));}
 addEventListener(type,fn){this.listeners[type]=fn;}
 focus(){document.activeElement=this;}
}
const ids={};for(const id of ['cutlist-workspace','cutlist-config-panel','cutlist-results-panel','cutlist-pieces','cutlist-sheets','cutlist-options'])ids[id]=new Element;
for(const id of ['cutlist-pieces','cutlist-sheets','cutlist-options']){const header=new Element('card-header'),title=new Element('card-title');header.append(title);ids[id].append(header);ids[id].append(new Element('original-content'));const query=ids[id].querySelector.bind(ids[id]);ids[id].querySelector=s=>s==='.card-title'?title:query(s);}
const tabs=[new Element,new Element];let callback,mobile=false;
const document={activeElement:null,getElementById:id=>ids[id],querySelectorAll:()=>tabs,createElement:()=>new Element,addEventListener:(event,fn)=>{callback=fn;}};
const context={document,window:{matchMedia:()=>({matches:mobile})},MutationObserver:class{observe(){}}};vm.createContext(context);
vm.runInContext(scripts.find(x=>x.includes('// CL-S5: paneles reutilizan')),context);callback();
let count=0;const check=(actual,expected)=>{assert.deepEqual(actual,expected);count++;};
const show=context.window.cutlistWorkspace.show;
show('configuration');check(ids['cutlist-workspace'].dataset.activePanel,'configuration');check(tabs[0].attrs['aria-selected'],'true');check(tabs[1].tabIndex,-1);
tabs[1].listeners.click();check(ids['cutlist-workspace'].dataset.activePanel,'results');check(tabs[1].attrs['aria-selected'],'true');show('invalid');check(ids['cutlist-workspace'].dataset.activePanel,'results');
for(const key of ['ArrowLeft','Home']){tabs[1].listeners.keydown({key,preventDefault(){}});check(ids['cutlist-workspace'].dataset.activePanel,'configuration');check(document.activeElement===tabs[0],true);}
tabs[0].listeners.keydown({key:'End',preventDefault(){}});check(ids['cutlist-workspace'].dataset.activePanel,'results');check(document.activeElement===tabs[1],true);
mobile=true;const field=new Element;ids['cutlist-config-panel'].append(field);document.activeElement=field;show('results');check(document.activeElement===tabs[1],true);
for(const id of ['cutlist-pieces','cutlist-sheets','cutlist-options']){const card=ids[id];const content=card.children.find(x=>x.className==='cutlist-section-content');check(content.children.length,1);const toggle=card.querySelector('.card-header').children.find(x=>x.className==='cutlist-section-toggle');toggle.listeners.click();check(content.hidden,true);check(toggle.attrs['aria-expanded'],'false');toggle.listeners.click();check(content.hidden,false);check(content.children.length,1);}
check(/grid-template-columns: minmax\(300px, 30%\) minmax\(0, 1fr\)/.test(html),true);
check(/\.cutlist-config-scroll[^}]*overflow: auto/.test(html),true);
check(/#cutlist-results-panel[^}]*overflow: auto/.test(html),true);
check(/@media print[\s\S]*#cutlist-results-panel[^}]*overflow: visible !important/.test(html),true);
console.log(`${scripts.length} scripts sintaxis OK; ${count} aserciones paneles/tabs/foco/plegado/CSS OK. DOM sintetico, sin red ni DB.`);
