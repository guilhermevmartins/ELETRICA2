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
  await frame.locator('#run').click();await frame.waitForFunction(()=>s.time>=200);
  await page.evaluate(()=>location.hash='area-automacao');await frame.waitForFunction(()=>window.labActive===false);
  const paused=await frame.evaluate(()=>s.time);await page.waitForTimeout(250);assert.equal(await frame.evaluate(()=>s.time),paused);
  await page.locator('[data-open="bancada-ladder"]:visible').click();await frame.waitForFunction(t=>s.time>t,paused);
  await frame.locator('#stop').click();await frame.locator('#projectName').fill('Verificação da integração');
  const download=page.waitForEvent('download');await frame.locator('#exportProject').click();assert.match((await download).suggestedFilename(),/\.json$/);
  assert.deepEqual(errors,[]);
  if(process.env.LADDER_SCREENSHOT)await page.screenshot({path:process.env.LADDER_SCREENSHOT});
  console.log('PASS: Automação abre a bancada, quatro exercícios, execução por ciclo, pausa/retomada entre abas e exportação JSON.');
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exit(1);});

