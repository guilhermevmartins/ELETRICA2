'use strict';
// Execute: node --test simuladores/bancada-misturador.test.cjs
const fs=require('node:fs'),path=require('node:path'),vm=require('node:vm');
const test=require('node:test'),assert=require('node:assert/strict');
const html=fs.readFileSync(path.join(__dirname,'bancada-ladder.php'),'utf8');
const scripts=[...html.matchAll(/<script(?:\s[^>]*)?>([\s\S]*?)<\/script>/g)].map(m=>m[1]).filter(x=>x.trim());
test('Scripts da bancada têm sintaxe válida no mesmo escopo',()=>new vm.Script(scripts.join('\n')));
const engine=scripts.find(x=>x.includes('const CYCLE ='));
const ui=scripts.find(x=>x.includes('function parseProject(text)'));
const start=ui.indexOf('function parseProject(text){'),end=ui.indexOf("\nel('exportProject').onclick",start);
assert.ok(start>=0&&end>start,'Importador da bancada precisa estar disponível para teste.');
const parser=ui.slice(start,end);
const api=vm.runInNewContext(engine+'\n'+parser+'\n;({newState,tick,advance,applyOutput,energized,on,sampleAnalog,check,cfg,parseProject})');
const results=(function(api){

const results=[];
function check(name,fn){try{fn();results.push({name,ok:true});}catch(e){results.push({name,ok:false,error:e.message});}}
function equal(a,b){if(!Object.is(a,b))throw Error('Esperado '+b+', recebido '+a);}
function near(a,b){if(Math.abs(a-b)>1e-6)throw Error(a+' difere de '+b);}
function truth(value){if(!value)throw Error('Condição não satisfeita');}
function throws(fn){let threw=false;try{fn();}catch{threw=true;}truth(threw);}
const no=tag=>({type:'NO',tag}),nc=tag=>({type:'NC',tag}),cmp=(type,a,b)=>({type,a,b});
const row=(type,tag,branch=[no('TRUE')],extra={})=>({type,tag,branches:[branch],ms:5000,...extra});
const scans=(state,n)=>{for(let i=0;i<n;i++)api.tick(state);};
const project=(version=6)=>({format:'bancada-ladder',version,title:'Teste',exercise:'mixer',programs:Object.fromEntries(Object.keys(api.cfg).map(k=>[k,[]]))});
check('Escala AI0: 0, 50 e 100 L correspondem a 0, 15000 e 30000',()=>{
 const s=api.newState('mixer',[]);for(const [level,raw] of [[0,0],[50,15000],[100,30000]]){s.mixer.a=level;api.sampleAnalog(s);equal(s.analog.AI0,raw);}
});
check('Referências são analógicas e não executam receita sozinhas',()=>{
 const s=api.newState('mixer',[]);s.mixer.targetA=20;s.mixer.targetB=40;scans(s,100);equal(s.analog.AI1,6000);equal(s.analog.AI2,12000);equal(s.level,0);
});
check('MOV e blocos matemáticos compartilham a varredura original',()=>{
 const s=api.newState('tank',[row('MOV','MW0',undefined,{a:'AI0',b:0}),row('MUL','MW1',undefined,{a:'MW0',b:100}),row('DIV','MW2',undefined,{a:'MW1',b:30000}),row('ADD','MW3',undefined,{a:'MW2',b:10}),row('SUB','MW4',undefined,{a:'MW3',b:20})]);s.level=50;api.tick(s);equal(s.words.MW0,15000);equal(s.words.MW2,50);equal(s.words.MW3,60);equal(s.words.MW4,40);
});
check('Divisão por zero preserva destino e gera diagnóstico',()=>{
 const s=api.newState('mixer',[row('DIV','MW0',undefined,{a:5,b:0})]);s.words.MW0=123;api.tick(s);equal(s.words.MW0,123);truth(s.errors[0].includes('divisão por zero'));
});
check('Comparadores funcionam em grupos paralelos do Ladder existente',()=>{
 const r=row('COIL','Q2',[[[no('I0'),cmp('GT','AI1',0)],[no('I1'),cmp('LT','AI2',0)]]]);
 const s=api.newState('mixer',[r]);api.tick(s);equal(api.on(s,'Q2'),false);s.inputs.I0=true;api.tick(s);equal(api.on(s,'Q2'),true);s.inputs.I0=false;s.inputs.I1=true;api.tick(s);equal(api.on(s,'Q2'),false);
});
check('Contatos digitais e bobinas dos exercícios existentes continuam funcionando',()=>{
 for(const id of ['fan','belt','tank','sorter']){
  const s=api.newState(id,[row('COIL','Q0',[no('I0'),nc('I1')])]);s.inputs.I0=true;api.tick(s);equal(api.on(s,'Q0'),true);s.inputs.I1=true;api.tick(s);equal(api.on(s,'Q0'),false);
 }
});
check('TON mantém o tempo e o reset dos exercícios anteriores',()=>{
 const s=api.newState('fan',[row('TON','T0',[no('I0')],{ms:500})]);s.inputs.I0=true;scans(s,9);equal(api.on(s,'T0'),false);api.tick(s);equal(api.on(s,'T0'),true);s.inputs.I0=false;api.tick(s);equal(s.elapsed.T0,0);equal(api.on(s,'T0'),false);
});
check('SET e RESET continuam retendo e desligando memória',()=>{
 const s=api.newState('fan',[row('SET','M0',[no('I0')]),row('RESET','M0',[no('I1')]),row('COIL','Q0',[no('M0')])]);s.inputs.I0=true;api.tick(s);s.inputs.I0=false;api.tick(s);truth(api.on(s,'Q0'));s.inputs.I1=true;api.tick(s);equal(api.on(s,'Q0'),false);
});
check('Saídas numéricas em paralelo preservam ordem de execução',()=>{
 const r=row('MOV','MW0',undefined,{a:12,b:0,outputs:[{type:'MUL',tag:'MW1',ms:2000,a:'MW0',b:3}]});const s=api.newState('mixer',[r]);api.tick(s);equal(s.words.MW1,36);
});
check('Tanque não transborda e balanço de material é conservado',()=>{
 const s=api.newState('mixer',[row('COIL','Q0'),row('COIL','Q1')]);scans(s,1000);near(s.level,100);near(s.level+s.mixer.stockA+s.mixer.stockB,200);truth(s.mixer.stockA>=0&&s.mixer.stockB>=0);equal(s.analog.AI0,30000);
});
check('Agitação com válvula de entrada aberta não conta como mistura estável',()=>{
 const s=api.newState('mixer',[row('COIL','Q0'),row('COIL','Q2')]);scans(s,100);equal(s.mixer.mixedMs,0);s.bits={};s.program=[row('COIL','Q2')];scans(s,10);equal(s.mixer.mixedMs,500);
});
check('Lote sem mistura é rejeitado e não duplica contagem',()=>{
 const s=api.newState('mixer',[row('COIL','Q3')]);s.mixer.a=30;s.mixer.b=20;scans(s,130);equal(s.mixer.batches,1);equal(s.mixer.good,0);scans(s,100);equal(s.mixer.batches,1);equal(s.inputs.I6,false);
});
check('Lote correto gera aprovação e pulso de descarga de 500 ms',()=>{
 const s=api.newState('mixer',[row('COIL','Q3')]);s.mixer.a=30;s.mixer.b=20;s.mixer.mixedMs=5000;scans(s,125);equal(s.mixer.good,1);equal(s.inputs.I6,true);scans(s,10);equal(s.inputs.I6,false);
});
check('Reabastecer durante descarga parcial invalida o lote',()=>{
 const s=api.newState('mixer',[row('COIL','Q3')]);s.mixer.a=30;s.mixer.b=20;s.mixer.mixedMs=5000;api.tick(s);s.bits={};s.program=[row('COIL','Q0')];api.tick(s);truth(s.mixer.discharge.invalid);s.bits={};s.program=[row('COIL','Q3')];scans(s,130);equal(s.mixer.good,0);
});
check('Uma receita completa usa MOV/matemática, TON de 5 s e bobinas existentes',()=>{
 const p=[
  row('SET','M0',[no('I0')]),row('RESET','M0',[no('I1')]),
  row('MOV','MW4',undefined,{a:'AI0',b:0}),
  row('DIV','MW0',undefined,{a:'MW4',b:300}),row('DIV','MW1',undefined,{a:'AI1',b:300}),row('DIV','MW2',undefined,{a:'AI2',b:300}),row('ADD','MW3',undefined,{a:'MW1',b:'MW2'}),
  row('COIL','Q0',[no('M0'),nc('M1'),cmp('LT','MW0','MW1')]),
  row('COIL','Q1',[no('M0'),nc('M1'),cmp('GE','MW0','MW1'),cmp('LT','MW0','MW3')]),
  row('COIL','Q2',[no('M0'),nc('M1'),cmp('GE','MW0','MW3')]),
  row('TON','T0',[no('Q2')]),row('SET','M1',[no('T0')]),row('COIL','Q3',[no('M0'),no('M1')])
 ];
 const results=api.check('mixer',p);truth(results.every(r=>r.ok));
});
check('Projetos antigos continuam importando sem o exercício novo',()=>{
 for(const version of [1,2,3,4,5]){
  const d=project(version);delete d.programs.mixer;d.exercise='fan';d.programs.fan=[row('COIL','Q0',[no('I0')])];const loaded=api.parseProject(JSON.stringify(d));equal(loaded.programs.fan.length,1);equal(loaded.programs.mixer.length,0);
 }
});
check('Importação preserva comparadores, MOV e saídas numéricas paralelas',()=>{
 const d=project();d.programs.mixer=[row('MOV','MW0',[cmp('GT','AI0',0)],{a:'AI0',b:0,outputs:[{type:'DIV',tag:'MW1',ms:2000,a:'MW0',b:300}]})];
 const loaded=api.parseProject(JSON.stringify(d));const r=loaded.programs.mixer[0];equal(r.type,'MOV');equal(r.a,'AI0');equal(r.tag,'MW0');equal(r.branches[0][0].type,'GT');equal(r.branches[0][0].a,'AI0');equal(r.outputs[0].type,'DIV');equal(r.outputs[0].a,'MW0');equal(r.outputs[0].b,300);
});
check('Importação rejeita operandos e destinos numéricos inválidos',()=>{
 const d=project();d.programs.mixer=[row('MOV','AI0',undefined,{a:0,b:0})];throws(()=>api.parseProject(JSON.stringify(d)));
 d.programs.mixer=[row('DIV','MW0',undefined,{a:'INVALIDO',b:300})];throws(()=>api.parseProject(JSON.stringify(d)));
 d.programs.mixer=[row('COIL','Q0',[cmp('GT','AI99',0)])];throws(()=>api.parseProject(JSON.stringify(d)));
});
check('Um ciclo sem avanço de tempo não move a planta',()=>{
 const s=api.newState('mixer',[row('COIL','Q0')]);api.tick(s,0);equal(s.level,0);equal(s.time,0);truth(api.on(s,'Q0'));
});
return results;

})(api);
for(const result of results)test(result.name,()=>assert.equal(result.ok,true,result.error));

test('Geometria do misturador é finita em vazio, mistura, alimentação e descarga',()=>{
 const begin=ui.indexOf('function createWorkshop(canvas3d){');
 const end=ui.indexOf("  const pixels=gl?null:canvas3d.getContext('2d');",begin);
 assert.ok(begin>=0&&end>begin,'Construtor 3D da bancada precisa estar disponível.');
 const factory=ui.slice(begin,end)+'\nreturn {build(){verts=[];anchors=[];actions=[];base();mixerModel();return {vertices:verts,anchors};}};\n}';
 const results=vm.runInNewContext(engine+"\nlet id='mixer',s=newState(id,[]);\n"+factory+
  "\nconst workshop=createWorkshop({getContext(){return null;}});"+
  "\n[{a:0,b:0,q:[]},{a:30,b:20,q:['Q2']},{a:10,b:10,q:['Q0','Q1']},{a:30,b:20,q:['Q3']}].map(state=>{s.mixer.a=state.a;s.mixer.b=state.b;s.bits=Object.fromEntries(state.q.map(k=>[k,true]));sampleAnalog(s);const g=workshop.build();return {finite:g.vertices.every(Number.isFinite),aligned:g.vertices.length%33===0,triangles:g.vertices.length/33,labels:g.anchors.length};});");
 for(const result of results){assert.ok(result.finite);assert.ok(result.aligned);assert.ok(result.triangles>1000);assert.equal(result.labels,6);}
});


