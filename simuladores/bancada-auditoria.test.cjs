'use strict';
// Executar: node --test simuladores/bancada-auditoria.test.cjs
const fs=require('node:fs'),path=require('node:path'),vm=require('node:vm');
const test=require('node:test'),assert=require('node:assert/strict');
const html=fs.readFileSync(path.join(__dirname,'bancada-ladder.php'),'utf8');
const scripts=[...html.matchAll(/<script(?:\s[^>]*)?>([\s\S]*?)<\/script>/g)].map(m=>m[1]).filter(x=>x.trim());
const engine=scripts.find(x=>x.includes('const CYCLE =')),ui=scripts.find(x=>x.includes('function parseProject(text)'));
const cut=(a,b)=>{const start=ui.indexOf(a),end=ui.indexOf(b,start);assert.ok(start>=0&&end>start,'Trecho disponível: '+a);return ui.slice(start,end);};
const helpers=cut('function validateProgramForScenario',"\nel('exportProject').onclick");
test('Todos os scripts da bancada têm sintaxe válida',()=>new vm.Script(scripts.join('\n')));
const api=vm.runInNewContext(engine+'\n'+helpers+'\n;({newState,tick,advance,applyOutput,energized,on,sampleAnalog,check,cfg,parseProject,putPiece,clearSortPiece,sortSensors,sampleSensors,recoverStoredPrograms,validateProgramForScenario,programProblems})');
// These small adapters replace DOM painting only; editor/PLC mutations come from the application.

const setup="const nodes=new Map();const el=id=>{if(!nodes.has(id))nodes.set(id,{});return nodes.get(id);};\nlet id='fan',s=newState(id,[]),running=false,pulses={},cursor={},copiedLD=null,undoStack=[],editorSnapshot='[]',dragged=null;\nlet priorPose=null,lastUi='',lastTime=0,budget=0,message='',writes=0;\nconst performance={now:()=>1234},cloneLD=value=>JSON.parse(JSON.stringify(value));\nconst activeOutput=row=>cursor.part==='out'&&cursor.selected?cursor.selected:row;\nfunction renderEditor(){if(cursor.ri>=s.program.length)pointAt(Math.max(0,s.program.length-1));}\nfunction update(){} function focusLD(){} function clearCheck(){} function inspectLD(){}\nfunction persist(){writes++;} function notify(text){message=text;}\n\n";
const expose="return {\n get state(){return s;},get cursor(){return cursor;},get message(){return message;},get history(){return undoStack.length;},\n setScenario(key,program=[]){id=key;s=newState(key,cloneLD(program));running=false;undoStack=[];editorSnapshot=JSON.stringify(s.program);pointAt(0);message='';},\n select(ri,bi=0,item=null,part='line'){pointAt(ri,bi,item,part);},\n command(cmd){el('toolsLD').onclick({target:{closest(){return {dataset:{tool:cmd}};}}});},\n copy:copyLD,paste:pasteLD,undo:undoLD,\n move(ri,bi,item,target){dragged={ri,bi,contact:item};moveContact(target);dragged=null;},\n run:setRun,press:pressInput,release:releaseInput,releaseAll,reset:resetProcess,\n setClock(){budget=49;priorPose=[100,0,0];lastTime=-999;},\n resetClock:resetFrameClock,get clock(){return {budget,priorPose,lastTime};}\n};";

const editorParts=[
cut('function undoLD(){','let editorContacts=[];'),
cut('function pointAt(','const toolList=['),
cut("el('toolsLD').onclick=","el('ladder').onclick="),
cut('function moveContact(target){','\nlet pendingDrag='),
cut('const heldInputs=new Map();',"\nwindow.addEventListener('blur',releaseAll)"),
cut('function resetProcess(){','function update(paint=true){'),
cut('function edit(){','function sourceInputs(){'),
cut('function resetFrameClock(){',"\nwindow.addEventListener('lab-visibility-change'")
].join('\n');
const app=vm.runInNewContext('(function(){\n'+engine+'\n'+helpers+'\n'+setup+'\n'+editorParts+'\n'+expose+'\n})()');

const references={
  "fan": [
    {
      "tag": "Q0",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "I0"
          },
          {
            "type": "NC",
            "tag": "I1"
          },
          {
            "type": "NC",
            "tag": "I2"
          }
        ],
        [
          {
            "type": "NO",
            "tag": "Q0"
          },
          {
            "type": "NC",
            "tag": "I1"
          },
          {
            "type": "NC",
            "tag": "I2"
          }
        ]
      ],
      "type": "COIL",
      "ms": 2000
    },
    {
      "tag": "T0",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "Q0"
          }
        ]
      ],
      "type": "TON",
      "ms": 2000
    },
    {
      "tag": "Q1",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "Q0"
          },
          {
            "type": "NC",
            "tag": "T0"
          },
          {
            "type": "NC",
            "tag": "Q2"
          }
        ]
      ],
      "type": "COIL",
      "ms": 2000
    },
    {
      "tag": "Q2",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "Q0"
          },
          {
            "type": "NO",
            "tag": "T0"
          },
          {
            "type": "NC",
            "tag": "Q1"
          }
        ]
      ],
      "type": "COIL",
      "ms": 2000
    }
  ],
  "belt": [
    {
      "tag": "Q0",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "I0"
          },
          {
            "type": "NC",
            "tag": "I1"
          },
          {
            "type": "NC",
            "tag": "I2"
          }
        ],
        [
          {
            "type": "NO",
            "tag": "Q0"
          },
          {
            "type": "NC",
            "tag": "I1"
          },
          {
            "type": "NC",
            "tag": "I2"
          }
        ]
      ],
      "type": "COIL",
      "ms": 2000
    },
    {
      "tag": "Q1",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "Q0"
          }
        ]
      ],
      "type": "COIL",
      "ms": 2000
    },
    {
      "tag": "Q2",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "I2"
          }
        ]
      ],
      "type": "COIL",
      "ms": 2000
    }
  ],
  "tank": [
    {
      "tag": "Q0",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "I0"
          },
          {
            "type": "NC",
            "tag": "I1"
          },
          {
            "type": "NC",
            "tag": "I3"
          },
          {
            "type": "NO",
            "tag": "I2"
          }
        ],
        [
          {
            "type": "NO",
            "tag": "I0"
          },
          {
            "type": "NC",
            "tag": "I1"
          },
          {
            "type": "NC",
            "tag": "I3"
          },
          {
            "type": "NO",
            "tag": "Q0"
          }
        ]
      ],
      "type": "COIL",
      "ms": 2000
    },
    {
      "tag": "Q1",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "I1"
          }
        ]
      ],
      "type": "COIL",
      "ms": 2000
    }
  ],
  "sorter": [
    {
      "type": "COIL",
      "tag": "Q0",
      "branches": [
        [
          {
            "tag": "I0",
            "type": "NO"
          },
          {
            "tag": "I1",
            "type": "NC"
          }
        ],
        [
          {
            "tag": "Q0",
            "type": "NO"
          },
          {
            "tag": "I1",
            "type": "NC"
          }
        ]
      ],
      "ms": 2000
    },
    {
      "type": "RESET",
      "tag": "M1",
      "branches": [
        [
          {
            "tag": "I2",
            "type": "NO"
          }
        ]
      ],
      "ms": 2000
    },
    {
      "type": "RESET",
      "tag": "M2",
      "branches": [
        [
          {
            "tag": "I2",
            "type": "NO"
          }
        ]
      ],
      "ms": 2000
    },
    {
      "type": "SET",
      "tag": "M1",
      "branches": [
        [
          {
            "tag": "I3",
            "type": "NO"
          }
        ]
      ],
      "ms": 2000
    },
    {
      "type": "SET",
      "tag": "M2",
      "branches": [
        [
          {
            "tag": "I4",
            "type": "NO"
          }
        ]
      ],
      "ms": 2000
    },
    {
      "type": "COIL",
      "tag": "Q1",
      "branches": [
        [
          {
            "tag": "I7",
            "type": "NO"
          },
          {
            "tag": "M1",
            "type": "NC"
          },
          {
            "tag": "M2",
            "type": "NC"
          }
        ]
      ],
      "ms": 2000
    },
    {
      "type": "COIL",
      "tag": "Q2",
      "branches": [
        [
          {
            "tag": "I8",
            "type": "NO"
          },
          {
            "tag": "M1",
            "type": "NO"
          },
          {
            "tag": "M2",
            "type": "NC"
          }
        ]
      ],
      "ms": 2000
    },
    {
      "type": "COIL",
      "tag": "Q3",
      "branches": [
        [
          {
            "tag": "I9",
            "type": "NO"
          },
          {
            "tag": "M2",
            "type": "NO"
          }
        ]
      ],
      "ms": 2000
    },
    {
      "type": "COIL",
      "tag": "Q4",
      "branches": [
        [
          {
            "tag": "I12",
            "type": "NO"
          }
        ]
      ],
      "ms": 2000
    }
  ],
  "mixer": [
    {
      "type": "SET",
      "tag": "M0",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "I0"
          }
        ]
      ],
      "ms": 5000
    },
    {
      "type": "RESET",
      "tag": "M0",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "I1"
          }
        ]
      ],
      "ms": 5000
    },
    {
      "type": "DIV",
      "tag": "MW0",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "TRUE"
          }
        ]
      ],
      "ms": 5000,
      "a": "AI0",
      "b": 300
    },
    {
      "type": "DIV",
      "tag": "MW1",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "TRUE"
          }
        ]
      ],
      "ms": 5000,
      "a": "AI1",
      "b": 300
    },
    {
      "type": "DIV",
      "tag": "MW2",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "TRUE"
          }
        ]
      ],
      "ms": 5000,
      "a": "AI2",
      "b": 300
    },
    {
      "type": "ADD",
      "tag": "MW3",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "TRUE"
          }
        ]
      ],
      "ms": 5000,
      "a": "MW1",
      "b": "MW2"
    },
    {
      "type": "COIL",
      "tag": "Q0",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "M0"
          },
          {
            "type": "NC",
            "tag": "M1"
          },
          {
            "type": "LT",
            "a": "MW0",
            "b": "MW1"
          }
        ]
      ],
      "ms": 5000
    },
    {
      "type": "COIL",
      "tag": "Q1",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "M0"
          },
          {
            "type": "NC",
            "tag": "M1"
          },
          {
            "type": "GE",
            "a": "MW0",
            "b": "MW1"
          },
          {
            "type": "LT",
            "a": "MW0",
            "b": "MW3"
          }
        ]
      ],
      "ms": 5000
    },
    {
      "type": "COIL",
      "tag": "Q2",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "M0"
          },
          {
            "type": "NC",
            "tag": "M1"
          },
          {
            "type": "GE",
            "a": "MW0",
            "b": "MW3"
          }
        ]
      ],
      "ms": 5000
    },
    {
      "type": "TON",
      "tag": "T0",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "Q2"
          }
        ]
      ],
      "ms": 5000
    },
    {
      "type": "SET",
      "tag": "M1",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "T0"
          }
        ]
      ],
      "ms": 5000
    },
    {
      "type": "COIL",
      "tag": "Q3",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "M0"
          },
          {
            "type": "NO",
            "tag": "M1"
          }
        ]
      ],
      "ms": 5000
    },
    {
      "type": "COIL",
      "tag": "Q4",
      "branches": [
        [
          {
            "type": "NO",
            "tag": "I6"
          }
        ]
      ],
      "ms": 5000
    }
  ]
};
const results=(function(api,app,references){

const results=[];
function testCase(name,fn){try{fn();results.push({name,ok:true});}catch(e){results.push({name,ok:false,error:e.message});}}
function equal(a,b){if(!Object.is(a,b))throw Error('Esperado '+b+', recebido '+a);}
function truth(v){if(!v)throw Error('Condição não satisfeita');}
function rejects(fn){let rejected=false;try{fn();}catch{rejected=true;}truth(rejected);}
const no=tag=>({type:'NO',tag}),nc=tag=>({type:'NC',tag}),row=(type,tag,branches=[[no('TRUE')]],extra={})=>({type,tag,branches,ms:2000,...extra});
for(const [id,program] of Object.entries(references))for(const result of api.check(id,program))testCase(id+' · '+result.label,()=>truth(result.ok));
testCase('Sensores digitais acompanham nível e posição após um único ciclo',()=>{
 for(const id of ['tank','belt']){
  const state=api.newState(id,[]);state.bits.Q0=true;
  if(id==='tank')state.level=79.8;else state.position=.905;
  api.tick(state);equal(state.inputs[id==='tank'?'I3':'I2'],true);
 }
});
testCase('Estados iniciais têm sensores coerentes sem precisar dar RUN',()=>{
 equal(api.newState('tank',[]).inputs.I2,true);
 equal(api.newState('belt',[]).inputs.I2,false);
 equal(api.newState('mixer',[]).inputs.I2,true);
 equal(api.newState('sorter',[]).inputs.I13,false);
});
testCase('Cálculos podem escrever novamente na mesma MW em redes sequenciais',()=>{
 const program=[row('MOV','MW0',undefined,{a:'AI0',b:0}),row('DIV','MW0',undefined,{a:'MW0',b:300})];
 equal(api.programProblems(program).length,0);
 const state=api.newState('tank',program);state.level=50;api.tick(state);equal(state.words.MW0,50);
});
testCase('Validação continua apontando bobinas digitais duplicadas e saídas sem endereço',()=>{
 truth(api.programProblems([row('COIL','Q0'),row('COIL','Q0')]).length>0);
 truth(api.programProblems([row('COIL','')]).length>0);
 equal(api.programProblems([row('SET','M0'),row('RESET','M0')]).length,0);
});
testCase('Um programa salvo inválido não impede recuperação dos demais exercícios',()=>{
 const restored=api.recoverStoredPrograms({fan:references.fan,tank:[{type:'INVALID'}],mixer:references.mixer});
 equal(restored.programs.fan.length,references.fan.length);equal(restored.programs.mixer.length,references.mixer.length);
 equal(restored.programs.tank.length,0);equal(restored.rejected.length,1);
});
testCase('Armazenamento inválido e conteúdo de contato malformado são rejeitados',()=>{
 for(const raw of [null,'broken',[],42])equal(api.recoverStoredPrograms(raw).rejected.length,1);
 const restored=api.recoverStoredPrograms({fan:[row('COIL','Q0',[[{tag:'<img src=x>',type:'NO'}]])]});
 equal(restored.programs.fan.length,0);equal(restored.rejected.length,1);
});
testCase('Formato antigo de contatos paralelos é migrado sem perder a lógica',()=>{
 const legacy=row('COIL','Q0',[[[no('I0'),no('M0')]]]);
 const restored=api.recoverStoredPrograms({fan:[legacy]});
 equal(restored.rejected.length,0);
 const state=api.newState('fan',restored.programs.fan);state.bits.M0=true;api.tick(state);equal(api.on(state,'Q0'),true);
});
testCase('Paralelos excessivamente profundos são rejeitados sem recursão infinita',()=>{
 let slot=no('I0');for(let i=0;i<20;i++)slot=[[slot],[no('I1')]];
 const restored=api.recoverStoredPrograms({fan:[row('COIL','Q0',[[slot]])]});equal(restored.rejected.length,1);
});
testCase('Colar um bloco incompatível não cria nem modifica redes',()=>{
 app.setScenario('sorter',[row('COIL','Q4',[[no('I9')]])]);app.copy();
 app.setScenario('fan');app.paste();equal(app.state.program.length,0);truth(app.message.includes('incompatíveis'));
});
testCase('Colar memórias compatíveis entre exercícios continua funcionando',()=>{
 app.setScenario('fan',[row('SET','M0',[[no('I0')]])]);app.copy();
 app.setScenario('tank');app.paste();equal(app.state.program.length,1);equal(app.state.program[0].tag,'M0');
});
testCase('Copiar e colar bloco matemático preserva operandos e destino',()=>{
 app.setScenario('mixer',[row('DIV','MW0',undefined,{a:'AI1',b:300})]);
 app.select(0,0,app.state.program[0],'out');app.copy();app.paste();
 const pasted=app.state.program[0].outputs[0];equal(pasted.type,'DIV');equal(pasted.tag,'MW0');equal(pasted.a,'AI1');equal(pasted.b,300);
});
testCase('Desfazer restaura sequência de edições sem duplicar o histórico',()=>{
 app.setScenario('fan');app.command('line');app.command('no');equal(app.history,2);
 app.undo();equal(app.state.program.length,1);equal(app.state.program[0].branches[0].length,0);equal(app.history,1);
 app.undo();equal(app.state.program.length,0);equal(app.history,0);
});
testCase('Excluir uma condição de paralelo simplifica o grupo e mantém o contato restante',()=>{
 app.setScenario('fan',[row('COIL','Q0',[[[[no('I0')],[no('I1')]]]])]);
 const branch=app.state.program[0].branches[0];app.select(0,0,branch[0][0][0],'contact');app.command('del');
 equal(branch.length,1);equal(branch[0].tag,'I1');equal(app.cursor.selected.tag,'I1');
});
testCase('Arrastar contato entre ramos conserva os dois contatos sem duplicações',()=>{
 app.setScenario('fan',[row('COIL','Q0',[[no('I0')],[no('I1')]])]);
 const branches=app.state.program[0].branches,source=branches[0][0],target=branches[1][0];
 app.move(0,0,source,{ri:0,bi:1,contact:target,mode:'after'});
 equal(branches[0].length,0);equal(branches[1].length,2);equal(branches[1][1].tag,'I0');
});
testCase('Excluir saída principal promove uma saída paralela sem perder os contatos',()=>{
 app.setScenario('mixer',[row('MOV','MW0',[[no('I0')]],{a:'AI0',b:0,outputs:[{type:'TON',tag:'T0',ms:5000}]})]);
 app.select(0,0,app.state.program[0],'out');app.command('del');
 equal(app.state.program[0].type,'TON');equal(app.state.program[0].tag,'T0');equal(app.state.program[0].ms,5000);
 equal(app.state.program[0].branches[0][0].tag,'I0');equal(app.state.program[0].outputs.length,0);
});
testCase('RUN impede mutações por ferramentas, colar e desfazer',()=>{
 app.setScenario('fan',[row('COIL','Q0',[[no('I0')]])]);app.copy();const before=JSON.stringify(app.state.program);
 app.run(true);app.command('line');app.command('del');app.paste();app.undo();
 equal(JSON.stringify(app.state.program),before);app.run(false);
});
testCase('Botoeira com dois ponteiros só solta após liberar ambos',()=>{
 app.setScenario('fan',[row('COIL','Q0',[[no('I0')]])]);app.run(true);app.press('I0','p1');app.press('I0','p2');
 app.release('p1');equal(app.state.inputs.I0,true);equal(app.state.bits.Q0,true);
 app.release('p2');equal(app.state.inputs.I0,false);equal(app.state.bits.Q0,false);
});
testCase('STOP desliga bobinas, temporizadores, marcas e botoeiras mantidas',()=>{
 app.setScenario('fan',[row('SET','M0',[[no('I0')]]),row('COIL','Q0',[[no('M0')]]),row('TON','T0',[[no('M0')]])]);
 app.run(true);app.press('I0','p1');truth(app.state.bits.Q0);app.state.elapsed.T0=1000;app.run(false);
 equal(Object.keys(app.state.bits).length,0);equal(Object.keys(app.state.elapsed).length,0);equal(app.state.inputs.I0,false);
});
testCase('Perda de foco solta botoeiras momentâneas e atualiza saídas',()=>{
 app.setScenario('fan',[row('COIL','Q0',[[no('I0')]])]);app.run(true);app.press('I0','keyboard');app.releaseAll();
 equal(app.state.inputs.I0,false);equal(app.state.bits.Q0,false);
});
testCase('Reiniciar misturador repõe estoques e preserva programa e referências',()=>{
 app.setScenario('mixer',[row('MOV','MW0',undefined,{a:'AI0',b:0})]);app.state.mixer.a=25;app.state.mixer.stockA=75;
 app.state.mixer.targetA=20;app.state.mixer.targetB=40;app.state.words.MW0=7500;app.state.mixer.good=2;app.reset();
 equal(app.state.level,0);equal(app.state.mixer.stockA,100);equal(app.state.mixer.good,0);equal(app.state.words.MW0,0);
 equal(app.state.analog.AI1,6000);equal(app.state.analog.AI2,12000);equal(app.state.program.length,1);
});
testCase('Ocultar ou reativar a bancada elimina tempo de simulação acumulado',()=>{
 app.setClock();app.resetClock();equal(app.clock.budget,0);equal(app.clock.priorPose,null);equal(app.clock.lastTime,1234);
});
testCase('Válvula 5/2 mantém posição com bobinas desligadas ou simultâneas',()=>{
 const state=api.newState('sorter',[]);state.bits.Q3=true;api.advance(state,500);equal(state.sorter.stroke[2],1);
 state.bits.Q3=false;api.advance(state,500);equal(state.sorter.stroke[2],1);
 state.bits.Q3=state.bits.Q4=true;api.advance(state,500);equal(state.sorter.stroke[2],1);
 state.bits.Q3=false;api.advance(state,500);equal(state.sorter.stroke[2],0);
 state.bits.Q3=true;api.advance(state,500);equal(state.sorter.stroke[2],0);
});
testCase('Cilindros simples retornam quando a saída desliga',()=>{
 const state=api.newState('sorter',[]);state.bits.Q1=state.bits.Q2=true;api.advance(state,500);
 equal(state.sorter.stroke[0],1);equal(state.sorter.stroke[1],1);state.bits={};api.advance(state,500);
 equal(state.sorter.stroke[0],0);equal(state.sorter.stroke[1],0);
});
testCase('Sensores de altura acionam em sequência, capacitivo vê plástico e metal',()=>{
 for(const height of [1,2,3])for(const material of ['plastic','metal']){
  const state=api.newState('sorter',[]);api.putPiece(state,height,material);state.bits.Q0=true;const order=[],seen=new Set();
  for(let i=0;i<180;i++){api.tick(state);const active=['I2','I3','I4'].filter(tag=>state.inputs[tag]);truth(active.length<=1);
   for(const tag of ['I2','I3','I4','I5','I6'])if(state.inputs[tag]&&!seen.has(tag)){seen.add(tag);order.push(tag);}
  }
  equal(order.slice(0,height).join(','),['I2','I3','I4'].slice(0,height).join(','));truth(seen.has('I5'));equal(seen.has('I6'),material==='metal');
 }
});
testCase('Peça não selecionada chega à calha final e conta uma única vez',()=>{
 const state=api.newState('sorter',[]);api.putPiece(state,2,'plastic');state.bits.Q0=true;
 let pulseCount=0;for(let i=0;i<500;i++){api.tick(state);if(state.inputs.I13)pulseCount++;}
 equal(state.sorter.counts.join(','),'0,0,0,1');equal(pulseCount,10);equal(state.sorter.piece,null);
});
testCase('Guia já avançada separa peça sem atravessar o cilindro',()=>{
 const state=api.newState('sorter',[]);api.putPiece(state,1,'plastic');state.bits.Q1=true;api.advance(state,800);
 state.bits.Q0=true;api.advance(state,12000);equal(state.sorter.counts.join(','),'1,0,0,0');equal(state.sorter.piece,null);
});
testCase('Motor parado não move a esteira e limites físicos permanecem finitos',()=>{
 for(const id of ['fan','belt','tank','sorter','mixer']){
  const state=api.newState(id,[]);const position=state.position;api.advance(state,1000);
  equal(state.position,position);truth(Number.isFinite(state.level));truth(Number.isFinite(state.angle));
 }
});
return results;

})(api,app,references);
for(const result of results)test(result.name,()=>assert.equal(result.ok,true,result.error));

test('Geometria dos cinco exercícios permanece finita em 16 estados',()=>{
 const start=ui.indexOf('function createWorkshop(canvas3d){'),end=ui.indexOf("  const pixels=gl?null:canvas3d.getContext('2d');",start);
 assert.ok(start>=0&&end>start);
 const factory=ui.slice(start,end)+'\nreturn {build(){verts=[];anchors=[];actions=[];base();({fan:fanModel,belt:beltModel,tank:tankModel,sorter:sorterModel,mixer:mixerModel})[id]();return {vertices:verts,anchors};}};\n}';
 const address=ui.split('\n').find(line=>line.startsWith('const address='));
 const states=[{"id":"fan"},{"id":"fan","bits":{"Q0":true,"Q2":true}},{"id":"belt"},{"id":"belt","position":0.91,"bits":{"Q0":true}},{"id":"tank","level":0,"bits":{"Q0":true}},{"id":"tank","level":50,"bits":{"Q0":true}},{"id":"tank","level":100,"bits":{"Q0":true}},{"id":"sorter"},{"id":"sorter","height":1,"position":0.8,"bits":{"Q0":true,"Q1":true,"Q3":true}},{"id":"sorter","height":2,"position":0.8,"bits":{"Q0":true,"Q1":true,"Q3":true}},{"id":"sorter","height":3,"position":0.8,"bits":{"Q0":true,"Q1":true,"Q3":true}},{"id":"sorter","height":3,"position":1.15,"bin":3},{"id":"mixer"},{"id":"mixer","a":30,"b":20,"bits":{"Q2":true}},{"id":"mixer","a":20,"b":20,"bits":{"Q0":true,"Q1":true}},{"id":"mixer","a":50,"b":50,"bits":{"Q3":true}}];
 const code=engine+'\n'+address+"\nlet id='fan',s=newState(id,[]);\n"+factory+"\nconst workshop=createWorkshop({getContext(){return null;}});\n"+"\nconst results=[];\nfor(const state of states){\n id=state.id;s=newState(id,[]);s.bits=state.bits??{};s.position=state.position??0;\n if(state.level!==undefined)s.level=state.level;\n if(s.sorter&&state.height){putPiece(s,state.height,'metal');s.position=state.position??0;s.sorter.bin=state.bin??-1;s.sorter.stroke=[.5,.5,.5];}\n if(s.mixer){s.mixer.a=state.a??0;s.mixer.b=state.b??0;}sampleSensors(s);\n const g=workshop.build();\n results.push({id,finite:g.vertices.every(Number.isFinite),aligned:g.vertices.length%33===0,triangles:g.vertices.length/33});\n}\nreturn results;\n";
 const results=vm.runInNewContext('(function(states){'+code+'})('+JSON.stringify(states)+')');
 for(const result of results){assert.ok(result.finite,result.id);assert.ok(result.aligned,result.id);assert.ok(result.triangles>1000,result.id);}
});


