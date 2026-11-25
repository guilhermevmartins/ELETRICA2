const {chromium}=require(process.env.PLAYWRIGHT_MODULE||'C:/Users/Senai/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const assert=require('node:assert/strict');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',headless:true});
 try{
  const page=await browser.newPage({viewport:{width:1500,height:1000}}),errors=[];
  page.on('pageerror',e=>errors.push(e.message));
  // Render the real portal without incrementing the public access counter.
  await page.route('**/index.php',async route=>{const response=await route.fetch({method:'POST',postData:''});await route.fulfill({response});});
  await page.goto('http://127.0.0.1:8036/index.php#area-automacao');
  await page.locator('[data-open="bancada-ladder"]:visible').click();
  const frame=await (await page.locator('#frame-bancada-ladder').elementHandle()).contentFrame();
  await frame.locator('#scenario option').first().waitFor({state:'attached'});
  assert.equal(await frame.locator('#scenario option').count(),4);
  await frame.waitForFunction(()=>window.labActive===true);
  for(const scenario of ['fan','belt','tank','sorter']){
   await frame.selectOption('#scenario',scenario);
   assert.ok((await frame.locator('#goal').textContent()).trim());
   await frame.locator('#step').click();
   assert.ok(await frame.evaluate(()=>s.time>0));
  }
  // Parallel outputs share one evaluated condition, including output feedback contacts.
  await frame.selectOption('#scenario','belt');
  await frame.locator('[data-tool=no]').click();
  await frame.locator('.contact small').click();
  await frame.locator('.addressEdit').fill('i.0.1');
  await frame.locator('.addressEdit').press('Enter');
  assert.equal(await frame.locator('.contact small').textContent(),'I0.1');
  await page.keyboard.press('Control+z');
  assert.equal(await frame.locator('.contact small').textContent(),'I0.0');
  await frame.locator('[data-tool=coil]').click();
  await frame.locator('.action small').click();
  await frame.locator('.addressEdit').fill('q.0.0');
  await frame.locator('.addressEdit').press('Enter');
  assert.equal(await frame.locator('.action small').textContent(),'Q0.0');
  await frame.locator('.action small').click();
  await frame.locator('.addressEdit').fill('I0.1');
  await frame.locator('.addressEdit').press('Enter');
  assert.equal(await frame.locator('.addressEdit').evaluate(node=>node.validity.valid),false);
  await frame.locator('.addressEdit').press('Escape');
  assert.equal(await frame.locator('.action small').textContent(),'Q0.0');
  await frame.locator('[data-tool=parallelcoil]').click();
  await frame.selectOption('[data-field=output]','M0');
  assert.equal(await frame.locator('.action').count(),2);
  await frame.locator('[data-tool=parallel]').click();
  assert.equal(await frame.locator('.action').count(),3);
  await frame.locator('[data-tool=undo]').click();
  await frame.locator('.action').first().click();
  await frame.locator('[data-tool=coil]').click();
  assert.equal(await frame.locator('.action').count(),3);
  await frame.locator('[data-tool=undo]').click();
  assert.deepEqual(await frame.evaluate(()=>{s.inputs.I0=true;tick(s,0);return [s.bits.Q0,s.bits.M0];}),[true,true]);
  assert.deepEqual(await frame.evaluate(()=>{s.inputs.I0=false;tick(s,0);return [s.bits.Q0,s.bits.M0];}),[false,false]);
  assert.deepEqual(await frame.evaluate(()=>{
   const state=newState('belt',[{...rung('M0',[[contact('M0','NC')]]),outputs:[{tag:'M1',type:'COIL',ms:2000}]}]);
   tick(state,0);return [state.bits.M0,state.bits.M1];
  }),[true,true]);
  await frame.locator('.action').last().click();
  await page.keyboard.press('Control+c');await page.keyboard.press('Control+v');
  assert.equal(await frame.locator('.action').count(),3);
  await page.keyboard.press('Control+z');
  assert.equal(await frame.locator('.action').count(),2);
  await frame.locator('.contact').click();
  await page.keyboard.press('Control+c');await page.keyboard.press('Control+v');
  assert.equal(await frame.locator('.contact').count(),2);
  await page.keyboard.press('Control+z');
  assert.equal(await frame.locator('.contact').count(),1);
  await frame.locator('.network').click();
  await page.keyboard.press('Control+c');await page.keyboard.press('Control+v');
  assert.equal(await frame.locator('.rung').count(),2);
  await page.keyboard.press('Control+z');
  assert.equal(await frame.locator('.rung').count(),1);
  const box=await frame.locator('#ladder').boundingBox(),palette=await frame.locator('.ladderPalette').boundingBox();
  assert.ok(palette.x>=box.x+box.width);
  for(let i=0;i<12;i++)await frame.locator('[data-tool=line]').click();
  const slowScroll=await frame.evaluate(()=>{
   const node=document.getElementById('ladder');node.scrollTop=0;
   node.dispatchEvent(new WheelEvent('wheel',{deltaY:100,bubbles:true,cancelable:true}));
   return node.scrollTop;
  });
  assert.ok(slowScroll>0&&slowScroll<=36,'Rolagem reduzida: '+slowScroll);
  await page.evaluate(()=>window.scrollBy(0,650));
  await page.waitForTimeout(200);
  assert.equal(await frame.locator('.ladderPalette').evaluate(node=>getComputedStyle(node).position),'fixed');
  const floatingPalette=await frame.locator('.ladderPalette').boundingBox();
  assert.ok(floatingPalette.y>=0&&floatingPalette.y<40,JSON.stringify(floatingPalette));
  await frame.locator('[data-tool=parallelcoil]').click();
  assert.equal(await frame.locator('.action').count(),15);
  await frame.locator('[data-tool=undo]').click();
  for(let i=0;i<12;i++)await frame.locator('[data-tool=undo]').click();
  await page.evaluate(()=>window.scrollTo(0,0));
  const exportEvent=page.waitForEvent('download');await frame.locator('#exportProject').click();
  const exported=JSON.parse(require('fs').readFileSync(await (await exportEvent).path(),'utf8'));
  assert.equal(exported.version,5);
  assert.equal(await frame.evaluate(doc=>parseProject(JSON.stringify(doc)).programs.belt[0].outputs[0].tag,exported),'M0');
  await frame.locator('#run').click();await frame.waitForFunction(()=>s.time>=200);
  await page.evaluate(()=>location.hash='area-automacao');await frame.waitForFunction(()=>window.labActive===false);
  const paused=await frame.evaluate(()=>s.time);await page.waitForTimeout(250);assert.equal(await frame.evaluate(()=>s.time),paused);
  await page.locator('[data-open="bancada-ladder"]:visible').click();await frame.waitForFunction(t=>s.time>t,paused);
  await frame.locator('#stop').click();await frame.locator('#projectName').fill('Verificação da integração');
  const download=page.waitForEvent('download');await frame.locator('#exportProject').click();assert.match((await download).suggestedFilename(),/\.json$/);
  assert.deepEqual(errors,[]);
  if(process.env.LADDER_SCREENSHOT)await page.screenshot({path:process.env.LADDER_SCREENSHOT});
  console.log('PASS: Integração, bobinas paralelas, copiar/colar contato, bobina e rede, desfazer, biblioteca à direita e exportação/importação.');
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exit(1);});

