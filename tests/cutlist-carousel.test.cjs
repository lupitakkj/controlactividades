const fs=require('node:fs');
const vm=require('node:vm');
const assert=require('node:assert/strict');
const html=fs.readFileSync('resources/views/cutlist/index.blade.php','utf8');
const scripts=[...html.matchAll(/<script\b[^>]*>([\s\S]*?)<\/script>/gi)].map(m=>m[1]);
for(const code of scripts)new vm.Script(code);
class Element {
 constructor(tag='div'){this.tagName=tag.toUpperCase();this.children=[];this.attrs={};this.listeners={};this.className='';this.hidden=false;this.disabled=false;}
 setAttribute(k,v){this.attrs[k]=v;}
 get classList(){return {remove:c=>{this.className=this.className.split(' ').filter(n=>n!==c).join(' ');}};}
 matches(selector){if(selector.startsWith('.'))return this.className.split(' ').includes(selector.slice(1));return selector.toUpperCase()===this.tagName;}
 closest(selectors){for(let n=this;n;n=n.parent){if(selectors.split(',').some(s=>n.matches(s.trim())))return n;}return null;}
 append(...nodes){for(const n of nodes){n.remove();this.children.push(n);n.parent=this;}}
 before(n){const p=this.parent; n.remove();p.children.splice(p.children.indexOf(this),0,n);n.parent=p;}
 remove(){if(this.parent){this.parent.children=this.parent.children.filter(n=>n!==this);this.parent=null;}}
 contains(n){return n===this||this.children.some(c=>c.contains(n));}
 querySelectorAll(selector){return this.children.flatMap(c=>[...(c.matches(selector)?[c]:[]),...c.querySelectorAll(selector)]);}
 addEventListener(type,fn){(this.listeners[type]??=[]).push(fn);}
 trigger(type,e={}){for(const f of this.listeners[type]??[])f(e);}
}
const document={createElement:tag=>new Element(tag),createTextNode:text=>Object.assign(new Element('#text'),{textContent:text})};
const context={document,window:{getSelection:()=>({isCollapsed:true})}};vm.createContext(context);vm.runInContext(scripts.find(code=>code.includes('window.inicializarCarruselCutList =')),context);
const init=context.window.inicializarCarruselCutList;
let count=0;const check=(actual,expected)=>{assert.deepEqual(actual,expected);count++;};
const setup=n=>{const c=new Element;const sheets=Array.from({length:n},()=>Object.assign(new Element,{className:'resultado-hoja'}));c.append(...sheets);return {c,sheets};};
check(init(null),null);
const empty=setup(0);empty.c._cutlistCarousel={region:new Element};check(init(empty.c),null);check(empty.c._cutlistCarousel,undefined);
const one=setup(1);const single=init(one.c);check(single.index,0);check(single.region.querySelectorAll('.cutlist-carousel-prev')[0].disabled,true);check(single.region.querySelectorAll('.cutlist-carousel-next')[0].disabled,true);check(single.region.querySelectorAll('.cutlist-carousel-toggle')[0].disabled,true);
const {c,sheets}=setup(3);const api=init(c);const prev=api.region.querySelectorAll('.cutlist-carousel-prev')[0],next=api.region.querySelectorAll('.cutlist-carousel-next')[0],toggle=api.region.querySelectorAll('.cutlist-carousel-toggle')[0];
check(sheets.map(n=>n.hidden),[false,true,true]);check(c.querySelectorAll('.resultado-hoja').length,3);check(init(c)===api,true);check(c.querySelectorAll('.cutlist-carousel').length,1);
next.trigger('click');check(api.index,1);check(sheets.map(n=>n.hidden),[true,false,true]);api.goTo(99);check(api.index,2);check(next.disabled,true);api.goTo(-1);check(api.index,0);check(prev.disabled,true);api.goTo(NaN);check(api.index,0);
const select=api.region.querySelectorAll('select')[0];select.value='1';select.trigger('change');check(api.index,1);
api.region.trigger('keydown',{key:'ArrowRight',target:api.region,preventDefault(){}});check(api.index,2);
api.region.trigger('keydown',{key:'ArrowLeft',target:new Element('input'),preventDefault(){throw Error('input intercepted');}});check(api.index,2);
api.region.trigger('keydown',{key:'ArrowLeft',ctrlKey:true,target:api.region,preventDefault(){throw Error('modifier intercepted');}});check(api.index,2);
toggle.trigger('click');check(api.showingAll,true);check(sheets.map(n=>n.hidden),[false,false,false]);check(prev.disabled,true);toggle.trigger('click');check(api.index,2);check(sheets.map(n=>n.hidden),[true,true,false]);
const start=(target=api.region)=>api.region.trigger('touchstart',{target,touches:[{clientX:200,clientY:100}]});const end=(x,y)=>api.region.trigger('touchend',{changedTouches:[{clientX:x,clientY:y}]});
start();end(290,105);check(api.index,1);start();end(100,105);check(api.index,2);start();end(290,200);check(api.index,2);start(new Element('svg'));end(290,105);check(api.index,2);
const overlay=Object.assign(new Element,{className:'plano-cotas-hover'});sheets[2].append(overlay);api.goTo(1);check(c.contains(overlay),false);
for(const child of [...c.children])child.remove();const fresh=Object.assign(new Element,{className:'resultado-hoja'});c.append(fresh);const reinit=init(c);check(reinit===api,false);check(reinit.index,0);check(c.querySelectorAll('.cutlist-carousel').length,1);
check(/@media print[\s\S]*\.cutlist-carousel \.resultado-hoja\[hidden\]\s*\{\s*display:\s*block !important/.test(html),true);
console.log(`${scripts.length} scripts JS sintaxis OK; ${count} aserciones DOM sintetico OK (nulo/0/1/3, limites, selector, teclado, gestos, todas, limpieza, reinicio, CSS print). Sin navegador, red, Laravel ni DB.`);
