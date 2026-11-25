const {chromium}=require('C:/Users/Senai/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const assert=require('node:assert/strict');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',headless:true});
 try{
  const page=await browser.newPage();
  await page.setContent('<div id="box" style="height:100px;overflow:auto"><div style="height:1000px">Lista</div></div><div style="height:3000px"></div>');
  await page.addScriptTag({path:require('path').join(__dirname,'rolagem.js')});
  await page.addScriptTag({path:require('path').join(__dirname,'rolagem.js')});
  const values=await page.evaluate(()=>{
   const box=document.getElementById('box');
   const wheel=(target,options={})=>target.dispatchEvent(new WheelEvent('wheel',{bubbles:true,cancelable:true,deltaY:100,...options}));
   wheel(box);const inner=box.scrollTop;
   wheel(document.body);const outer=scrollY;
   wheel(box,{ctrlKey:true});const control=box.scrollTop;
   box.addEventListener('wheel',e=>e.preventDefault(),{once:true});wheel(box);const zoom=box.scrollTop;
   return {inner,outer,control,zoom};
  });
  assert.deepEqual(values,{inner:30,outer:30,control:30,zoom:30});
  await page.evaluate(()=>{const frame=document.createElement('iframe');frame.srcdoc='<div style="height:3000px">Simulador</div>';document.body.prepend(frame);});
  await page.waitForFunction(()=>document.querySelector('iframe').contentDocument.labSlowScroll);
  const nested=page.frames()[1];
  assert.equal(await nested.evaluate(()=>{document.body.dispatchEvent(new WheelEvent('wheel',{bubbles:true,cancelable:true,deltaY:100}));return scrollY;}),30);
  console.log('PASS: portal, painéis, iframe, instalação única e preservação de zoom/Ctrl.');
 }finally{await browser.close();}
})().catch(error=>{console.error(error);process.exit(1);});
