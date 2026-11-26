<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Bancada Ladder · Automação</title>
<script src="../assets/modulo.js"></script>
<style>
#blockGroup{width:100%;margin:0 0 8px;font-size:12px;min-width:0}
#toolsLD button[hidden]{display:none!important}
#ladder .numericLD{min-width:108px;height:64px}
#ladder .numericLD small{font-size:10px;max-width:140px;overflow:hidden;text-overflow:ellipsis}
#ladder .wordValue{top:46px;color:#83dfb0}
#ladder[aria-readonly=true] .contact{cursor:default}
#ladder{touch-action:pan-x pan-y;overscroll-behavior:contain}
#analogPanel{margin:12px 0;padding:12px;background:#17191e;border:1px solid #3a3c45;border-radius:8px;font-size:12px}
.analogHeading{display:flex;justify-content:space-between;gap:10px;margin-bottom:10px}.analogHeading span{color:#77d7e3}
.analogChannel{display:grid;grid-template-columns:155px minmax(60px,1fr) 135px;gap:10px;align-items:center;margin:8px 0}
.analogChannel input{width:100%;accent-color:#dd4352}.analogChannel output{text-align:right;font:12px Consolas,monospace;color:#8de7ed}
.analogHelp{font-size:11px;color:#b3bdca;line-height:1.5;margin:8px 0!important}
#mixerRecipe{display:flex;align-items:end;gap:10px;flex-wrap:wrap;padding:10px 0;border-top:1px solid #363942}
#mixerRecipe label{display:grid;gap:5px}#mixerRecipe input{width:100px}#mixerRecipe button{font-size:12px}
#mixerStatus{padding:10px;background:#20303b;border-left:3px solid #5bc4d5;line-height:1.6}
#wordMonitor{display:grid;grid-template-columns:repeat(4,1fr);gap:6px;margin-top:8px;font:11px Consolas,monospace}
#numericError{display:block;color:#ffb1b6;margin-top:8px;min-height:1em}
@media(max-width:650px){.analogChannel{grid-template-columns:1fr 1fr}.analogChannel label{grid-column:1/-1}#wordMonitor{grid-template-columns:1fr 1fr}}
</style>
<style>
:root{color-scheme:light;--ink:#182d35;--muted:#486169;--line:#d4e1e2;--paper:#fff;--bg:#edf3f2;--green:#116650;--on:#118467;--orange:#a04716;font-family:"Segoe UI",system-ui,sans-serif}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink)}button,select,input{font:inherit}button,select,input[type=number]{background:white;color:var(--ink);border:1px solid #a9bec2;border-radius:7px;padding:.42rem .65rem}button{cursor:pointer;font-weight:600}button:hover{background:#e8f3f0}button:disabled{opacity:.45;cursor:default}button:focus-visible,select:focus-visible,input:focus-visible,summary:focus-visible{outline:3px solid #156fed;outline-offset:2px}.primary{background:var(--green);color:white;border-color:var(--green)}.primary:hover{background:#0c5341}.danger{color:#952f2e}.icon{min-width:30px;padding:.27rem .42rem}.small{font-size:.83rem}.mono{font-family:Consolas,monospace}.muted{color:var(--muted)}.empty{padding:1rem;border:1px dashed #9cb5b4;border-radius:8px;color:var(--muted)}
header{background:#122e35;color:white;padding:1.2rem max(1.4rem,calc((100vw - 1470px)/2));display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap}header h1{font-size:1.75rem;margin:0;letter-spacing:-.035em}header p{margin:.24rem 0 0;color:#c0d9d8}#mode{padding:.35rem .72rem;border:1px solid #789598;border-radius:20px;font:700 .83rem Consolas,monospace}#mode.live{background:#9de5c7;color:#173e32;border-color:#9de5c7}
main{max-width:1510px;margin:auto;padding:1rem 1.25rem 2rem}.toolbar,.titlebar,.runbar,.controls,.tagrow,.branchops,.foot,.rungtop{display:flex;align-items:center;gap:.52rem;flex-wrap:wrap}.toolbar{background:white;border:1px solid var(--line);border-radius:12px;padding:.8rem;margin-bottom:1rem;justify-content:space-between}.toolbar label{font-weight:700}.layout{display:grid;grid-template-columns:minmax(0,1.18fr) minmax(0,1fr);gap:1rem;align-items:start}.stack{display:grid;gap:1rem;min-width:0}.card{background:var(--paper);border:1px solid var(--line);border-radius:12px;overflow:hidden;min-width:0}.titlebar{padding:.75rem .9rem;border-bottom:1px solid var(--line);justify-content:space-between}.titlebar h2{margin:0;font-size:1.08rem}.body{padding:.8rem .9rem}.body p{margin:.2rem 0 .6rem}.goal{line-height:1.48}.ladder{display:grid;gap:.7rem}.rung{border:1px solid var(--line);border-radius:9px;overflow:hidden}.rungtop{background:#f1f6f5;padding:.4rem .55rem;justify-content:space-between}.rungtop strong{font-family:Consolas,monospace}.circuit{display:grid;grid-template-columns:minmax(0,1fr) 146px;padding:.58rem .6rem;gap:.35rem;align-items:center;background:radial-gradient(#dbe6e6 1px,transparent 1px) 0 0/12px 12px}.branches{border-left:3px solid #738b91;border-right:3px solid #738b91;display:grid;gap:.3rem;min-width:0}.branch{display:flex;align-items:center;min-height:66px;border-top:2px solid #82979d;margin-top:7px;padding:0 .25rem .2rem;gap:.26rem;overflow-x:auto}.branch.power{border-color:var(--on)}.contact,.action{display:grid;justify-items:center;gap:.16rem;flex:none;position:relative;background:#fff;border:1px solid var(--line);border-radius:7px;padding:.22rem}.contact select,.action select,.action input{font-size:.74rem;padding:.19rem .2rem;max-width:110px}.contact .symbol,.action .symbol{font:700 1rem Consolas,monospace}.contact.power,.action.power{color:var(--green);background:#d9f5e9;border-color:#5aa88b}.contact .icon{position:absolute;top:1px;right:1px;min-width:15px;padding:0 3px;border:0;font-size:.7rem}.contact .symbol{min-width:83px;text-align:center}.action{justify-self:end;width:100%;border-left:3px solid #738b91}.action input{width:72px}.branchops{flex-wrap:nowrap}.foot{padding:.4rem .65rem .65rem}
canvas{display:block;width:100%;height:auto;background:#e4efee}.controls{min-height:48px}.controls button[aria-pressed=true]{background:#d5f4e7;border-color:#529e84;color:#0b614a}.controls button.stop{border-color:#c18583;color:#8c332f}.controls button.stop[aria-pressed=true]{background:#fce0dc;color:#8c332f}.ioGrid{display:grid;grid-template-columns:1fr 1fr;gap:.38rem .6rem}.tagrow{gap:.38rem;font-size:.81rem}.led{width:.57rem;height:.57rem;border-radius:50%;background:#a5b8bb;display:inline-block}.led.on{background:#0a8966;box-shadow:0 0 0 2px #d0f1e5}.tagrow code{color:#275762}.validation{padding-left:1.4rem;margin:.5rem 0 .1rem;display:grid;gap:.3rem}.ok{color:#096049}.fail{color:#a43122}.save{min-height:1.3rem;font-size:.8rem;color:var(--muted);margin:.68rem 0}.hidden{display:none}
@media(max-width:1030px){.layout{grid-template-columns:1fr}.plantstack{grid-row:1}}@media(max-width:540px){main{padding:.65rem}.circuit{grid-template-columns:minmax(0,1fr) 108px}.action select{width:98px}.ioGrid{grid-template-columns:1fr}.toolbar select{max-width:185px}}
</style>

<style>
:root{--ink:#203741;--green:#006c69;--bg:#e9efee;font-family:"Segoe UI",Arial,sans-serif}
body{background:#edf1ef}header{padding:.85rem max(1.25rem,calc((100vw - 1500px)/2));background:#112a31;border-bottom:3px solid #49c6ad}
header>div{display:grid;grid-template-columns:46px auto;column-gap:12px;align-items:center}header>div::before{content:"";grid-row:span 2;width:46px;height:46px;border:1px solid #79d3c2;border-radius:10px;background:linear-gradient(90deg,transparent 16%,#78e0c3 16% 23%,transparent 23% 77%,#78e0c3 77% 84%,transparent 84%),repeating-linear-gradient(0deg,transparent 0 9px,#78e0c3 9px 13px,transparent 13px 19px);background-size:30px 30px;background-position:center;background-repeat:no-repeat}
header h1{font-size:1.48rem}header p{font-size:.82rem;margin:0;color:#bad4cf}#mode::before{content:"● ";color:#efa860}#mode.live::before{color:#11714d}
.toolbar{box-shadow:0 2px 5px #172e3508;border-color:#cbd6d2}.layout{grid-template-columns:minmax(0,1.45fr) minmax(380px,1fr)}.plantstack{grid-column:1;grid-row:1}.layout>.stack:first-child{grid-column:2;grid-row:1}
.card{border-color:#c8d4d1;box-shadow:0 2px 8px #182b3109}.titlebar{padding:.78rem .95rem}.titlebar h2{font-weight:650}.plantstack>.card:first-child>.titlebar{background:#19383e;color:white;border-color:#456266}.plantstack #machine{color:#a6e2d3;font:600 .75rem Consolas,monospace}
#stage{position:relative;isolation:isolate;background:#bcc9c7;overflow:hidden}#scene3d{width:100%;height:clamp(330px,33vw,540px);display:block;touch-action:none;cursor:grab}#scene3d:active{cursor:grabbing}#stage [hidden]{display:none!important}
#labels3d{position:absolute;inset:0;pointer-events:none;overflow:hidden}#labels3d button{pointer-events:auto;position:absolute;transform:translate(-50%,-118%);white-space:nowrap;color:white;background:#203940ed;border:1px solid #628085;border-radius:4px;font:600 11px/1.1 "Segoe UI",sans-serif;padding:5px 9px;box-shadow:0 2px 4px #0002}#labels3d button:after{content:"";position:absolute;left:50%;top:100%;height:7px;border-left:1px solid #28474b}
#cameraBar{display:flex;align-items:center;gap:4px;position:absolute;bottom:12px;right:12px;padding:4px;background:#163038ee;border-radius:8px}#cameraBar button{border:0;background:transparent;color:white;font-size:.85rem;padding:5px 7px}#cameraBar button:hover{background:#405e60}
#sceneHint{position:absolute;left:12px;top:12px;background:#f6faf5e8;color:#315451;border-radius:5px;padding:4px 8px;pointer-events:none;font:600 11px/1.3 "Segoe UI",sans-serif}
#quickPanel{position:absolute;bottom:53px;right:12px;max-width:90%;padding:8px;background:#f7faf6;border:1px solid #91aaa5;border-radius:8px;box-shadow:0 5px 14px #17312b26}#quickPanel button{margin:2px;font-size:.8rem}
#plantView:fullscreen{display:flex;flex-direction:column;width:100%;height:100%;overflow:hidden;background:#19191c}
#plantView:fullscreen #stage{flex:1 1 0;min-height:0}
#plantView:fullscreen #scene3d{width:100%;height:100%}
#plantView:fullscreen #sortFeed{flex:0 1 auto;max-height:44%;overflow:auto;margin:0;border-radius:0;padding:8px max(12px,env(safe-area-inset-left)) max(8px,env(safe-area-inset-bottom))}
#plantView:fullscreen .sortEntry{align-items:end}
.controls button{border-radius:5px}.ioGrid{background:#f2f6f4;padding:.65rem;border:1px solid #d7e4df;border-radius:7px}.tagrow{min-height:1.4rem}.tagrow [data-value]{margin-left:auto;margin-right:.5rem;font:600 .74rem Consolas,monospace}
@media(max-width:1000px){.layout{grid-template-columns:1fr}.plantstack,.layout>.stack:first-child{grid-column:1;grid-row:auto}.plantstack{order:-1}#scene3d{height:clamp(300px,53vw,450px)}}
@media(max-width:550px){#scene3d{height:295px}.titlebar{padding:.65rem}.layout>.stack:first-child{min-width:0}#sceneHint{font-size:10px}#cameraBar{bottom:5px;right:5px}}
</style><style>body:has(#mode.live) .branchops,body:has(#mode.live) .foot,body:has(#mode.live) .rungtop button,body:has(#mode.live) .contact .icon{display:none}body:has(#mode.live) .contact select{appearance:none;border:0;background:transparent;padding:0;text-align:center}body:has(#mode.live) .contact .symbol{min-width:55px}body:has(#mode.live) .contact{min-width:65px}.branchops button{white-space:nowrap}</style><style>
:root{color-scheme:dark;--ink:#f1f0ed;--muted:#b3b4bb;--line:#39393e;--paper:#202024;--bg:#101012;--green:#db373e;--on:#71dfad;font-family:Inter,"Segoe UI",sans-serif}
body{background:radial-gradient(ellipse at 20% 0,#251b20 0,transparent 44%),#101012;color:var(--ink)}
header{background:#171619;border-color:#ed4047}header>div::before{border-color:#e94850;background:linear-gradient(90deg,transparent 16%,#fc6369 16% 23%,transparent 23% 77%,#fc6369 77% 84%,transparent 84%),repeating-linear-gradient(0deg,transparent 0 9px,#fc6369 9px 13px,transparent 13px 19px);background-size:30px 30px;background-position:center;background-repeat:no-repeat}header p{color:#bab4b9}
.toolbar,.card{background:#202024;border-color:#37363b;border-radius:9px;box-shadow:0 5px 18px #0003}.titlebar,.plantstack>.card:first-child>.titlebar{background:#252529;color:#fff;border-color:#3c393e}.titlebar h2{font-size:1rem}.plantstack #machine{color:#e7c8c8}
button,select,input[type=number]{background:#2c2b30;color:#f0eced;border-color:#49454c;border-radius:5px}button:hover{background:#40333a;border-color:#a24a53}.primary{background:#be2a35;color:white;border-color:#db434c}.primary:hover{background:#d93540}.danger,.fail{color:#ff9297}.ok{color:#82daa7}
#mode{border-color:#6d5157}#mode.live{background:#173b2f;color:#98ecc8;border-color:#346550}#mode.live::before{color:#89e5af}.ioGrid{background:#19191c;border-color:#36353a}.tagrow code{color:#f8a7aa}.led{background:#626168}.led.on{background:#76e2a9;box-shadow:0 0 5px #52bb92}.controls button.stop{color:#ffb0b6;border-color:#9c4d55}.controls button[aria-pressed=true]{background:#254737;color:#baffd9}.controls button.stop[aria-pressed=true]{background:#762d37;color:white}
#cameraBar,#quickPanel{background:#201e22ed;border:1px solid #51494d}#cameraBar button:hover{background:#50333c}#sceneHint{background:#19191cdc;color:#eee5e3}#labels3d button{background:#231f22ef;border-color:#8a787c;border-left:3px solid #ed4a50}
.layout{grid-template-columns:minmax(0,1.15fr) minmax(0,1fr)}#scene3d{height:clamp(330px,33vw,525px)}
#toolsLD{display:flex;align-items:stretch;flex-wrap:wrap;gap:3px;background:#17171a;border:1px solid #37353a;border-radius:6px;padding:5px;margin-bottom:10px}
#toolsLD button{display:grid;place-items:center;gap:2px;border:1px solid transparent;background:transparent;min-width:42px;padding:4px 6px;color:#dedbe0}
#toolsLD button:hover{background:#482a31;border-color:#9e444f;color:white}#toolsLD button b{font:600 17px/1.1 Consolas,monospace;color:#ff9398}#toolsLD button span{font-size:10px}
#toolsLD button:nth-child(2),#toolsLD button[data-tool=branch]{border-left:1px solid #49434a}#toolsLD[inert]{opacity:.5}
#ladder{display:block;max-height:65vh;overflow-y:auto;border:1px solid #39373d;border-radius:5px;background-color:#18181b;background-image:radial-gradient(#333239 1px,transparent 1px);background-size:12px 12px}
#ladder .rung{border:0;border-bottom:1px solid #38353a;border-radius:0;display:grid;grid-template-columns:35px minmax(0,1fr);padding:5px 5px 5px 0;align-items:stretch;overflow:visible}
#ladder .network{border:0;border-radius:0;background:transparent;color:#aaa3aa;font:12px Consolas,monospace}
#ladder .railScroll{overflow-x:auto}
#ladder .rail{display:flex;width:max-content;min-width:100%;align-items:center;border-left:3px solid #ce424d;border-right:2px solid #69666a;min-height:68px;padding:0;box-sizing:border-box}
#ladder .branches{flex:1;display:flex;flex-direction:column;align-items:stretch;border:0;gap:0;overflow:visible}
#ladder .branch{display:flex;align-items:center;min-height:61px;position:relative;overflow:visible;gap:0;padding:0 6px;margin:0;border:0;background:linear-gradient(#8a858c,#8a858c) left center/100% 1.5px no-repeat}
#ladder .branch.power{background-image:linear-gradient(#6fdb9f,#6fdb9f)}
#ladder .branch:not(:only-child)::after{content:"";position:absolute;right:0;top:0;bottom:0;border-right:2px solid #827d83}#ladder .branch:first-child::after{top:50%}#ladder .branch:last-child::after{bottom:50%}
#ladder .contact,#ladder .action{display:inline-flex;align-items:center;justify-content:center;position:relative;flex:none;width:56px;height:46px;padding:0;margin:0;border:1px solid transparent;border-radius:3px;background:transparent;color:#eeeaed}
#ladder .contact b,#ladder .action b{background:#19191c;font:600 18px/1 Consolas,monospace;white-space:nowrap}
#ladder small{position:absolute;top:0;font:11px Consolas,monospace;color:#c7c0c7}
#ladder .action{width:82px;align-self:center;background:linear-gradient(#8a858c,#8a858c) center/100% 1.5px no-repeat}
#ladder .action sub{position:absolute;top:32px;font:10px Consolas,monospace;background:#19191c}#ladder .action sub.elapsed{top:44px;color:#83dfb0}
#ladder .power b{color:#79e2a6}#ladder .insertLD{position:relative;margin-left:auto;background:#222125;color:#aaa0aa;padding:0;width:19px;height:19px;font:13px Consolas}
#ladder .selected{outline:1px solid #f35a63;outline-offset:-1px;background-color:#43262e;color:white}#ladder .selected b{background:#43262e}#ladder .startLD{display:block;margin:22px auto;background:#3d242a;border:1px dashed #ab535f;color:#ffb9bd}
#inspectLD{display:flex;align-items:center;flex-wrap:wrap;gap:6px;padding:8px 0 0;color:#bdb4bd;font-size:12px}#inspectLD strong{font-weight:500}#inspectLD select,#inspectLD input{font-size:12px;max-width:100%}#inspectLD input{width:66px}#ladder[inert] .insertLD{visibility:hidden}
@media(max-width:1000px){.layout{grid-template-columns:1fr}}
</style><style>#runMap{position:absolute;left:9px;bottom:9px;z-index:3;max-width:calc(100% - 18px);width:max-content;background:#19181ced;border:1px solid #615159;border-radius:6px;color:#f7f4f5;box-shadow:0 3px 12px #0004}#runMap summary{cursor:pointer;padding:6px 10px;font-size:12px;font-weight:650}#mapRows{display:grid;gap:2px;padding:0 5px 5px;max-height:38vh;overflow:auto}.mapRow{display:grid;grid-template-columns:39px 1fr auto 19px;align-items:center;text-align:left;gap:8px;min-height:24px;padding:3px 5px;border-radius:3px;border:1px solid transparent;font-size:11px}.mapRow code{color:#ffacb3}.mapRow small{color:#cbc0c6}.mapRow b{font-family:monospace;text-align:center;background:#403d44;border-radius:3px}.mapRow[data-state="1"] b{background:#226146;color:#aaf5c9}.mapRow[data-state="1"] code{color:#89ebbc}.mapRow[data-tag],button[data-tag]{touch-action:none;user-select:none}.mapRow[data-state="1"][data-tag]{border-color:#47936b}#stage:has(#runMap:not([hidden])) #cameraBar{top:8px;bottom:auto}#stage:has(#runMap:not([hidden])) #sceneHint{display:none}@media(max-width:580px){.mapRow{min-height:22px;gap:4px}#mapRows{max-height:145px}}</style><style>.projectFiles{margin-bottom:.55rem}.projectFiles input[type="text"],#projectName{min-width:0;width:clamp(150px,21vw,310px);border:1px solid #49454c;border-radius:5px;color:var(--ink);background:#19191d;padding:.42rem .65rem}#projectStatus:not(:empty){width:100%;font-size:.8rem;color:#d2c9cc}#projectStatus:empty{display:none}</style><style>#ladder .localParallel{display:flex;flex-direction:column;flex:none;margin:4px 3px;background:#18181b}
#ladder .parallelLane{display:flex;align-items:center;position:relative;padding:0 7px;min-height:46px;background:linear-gradient(#968d95,#968d95) center/100% 1.5px no-repeat}
#ladder .parallelLane::before,#ladder .parallelLane::after{content:"";position:absolute;top:0;bottom:0;width:2px;background:#968d95}
#ladder .parallelLane::before{left:0}#ladder .parallelLane::after{right:0}
#ladder .parallelLane:first-child::before,#ladder .parallelLane:first-child::after{top:50%}
#ladder .parallelLane:last-child::before,#ladder .parallelLane:last-child::after{bottom:50%}
#ladder .branch.power .contact:not(.power) b{color:#eeeaed}
#ladder:focus{outline:0}#ladder:focus-visible{outline:1px solid #b65b64}#toolsLD button:disabled{opacity:.4}</style><style>#ladder:not([inert]) .contact{cursor:grab;user-select:none}#ladder .contact.dragSource{opacity:.48}#dropGuide{pointer-events:none;position:fixed;z-index:999;min-width:2px;min-height:2px;border-radius:2px;background:#ff7076;box-shadow:0 0 0 1px #4b1c24}#dropGuide::before{content:attr(data-label);position:absolute;left:0;bottom:100%;margin-bottom:3px;background:#4f2028;color:white;border:1px solid #ce5865;font:600 11px/1.4 "Segoe UI",sans-serif;border-radius:4px;padding:2px 6px;white-space:nowrap}#dragHelp{font-size:.75rem;color:#c6bdc4;margin:0 0 8px}</style><style>#dragBadge{position:fixed;top:0;left:0;pointer-events:none;z-index:1000;background:#2b2127;border:1px solid #bc6370;border-radius:4px;padding:3px 8px;color:white;font:12px Consolas,monospace}#ladder .contact{touch-action:none}</style><style>#sortFeed{border:1px solid var(--line);background:#19191c;border-radius:6px;padding:10px;margin:3px 0 10px}
.sortEntry,.sortReadout,.sortBins{display:flex;align-items:end;gap:8px;flex-wrap:wrap}.sortEntry label{display:grid;gap:3px;font-size:.77rem;color:#c8c1c6}
.sortReadout{justify-content:space-between;color:#e5dbdd;font-size:.8rem;margin:10px 0}.sortBins{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));align-items:stretch;gap:5px}
.sortBins span{border-top:2px solid #779cb1;background:#29282d;padding:5px 7px;font-size:.72rem}.sortBins span:nth-child(2){border-color:#d8aa50}.sortBins span:nth-child(3){border-color:#aa83bb}.sortBins span:nth-child(4){border-color:#87858c}.sortBins b{display:block;font:600 1rem Consolas,monospace}#sortLast{display:block;font-size:.76rem;color:#c9c3c7;margin-top:5px}#sortLast:empty{display:none}#labels3d button[data-action^=height]{font:600 10px/1.1 Consolas,monospace;padding:4px;border-left:2px solid #72a9ac}#labels3d button.beamActive{background:#21583e;color:#ceffdf;border-color:#84ebb2}#labels3d button.chuteActive{background:#205b40;color:#daffe7;border-color:#7cf0a5;box-shadow:0 0 13px #53dc8d}
@media(max-width:480px){.sortBins{grid-template-columns:1fr 1fr}}.sortBins small{font:11px Consolas,monospace;color:#c9c3c7}.sortBins .led{float:right;margin:3px 0}.sortBins [data-active="1"]{background:#234137;color:#b5f7d2}</style><style>
.ladderWorkspace{display:grid;grid-template-columns:minmax(0,1fr) 156px;gap:10px;align-items:start}
.paletteDock{min-width:0;min-height:560px;align-self:stretch}
.ladderPalette{position:relative;max-height:calc(100vh - 24px);overflow:auto;background:#252529;border:1px solid #49454c;border-radius:6px;padding:8px;z-index:20}
.ladderPalette #toolsLD button[data-tool=parallelcoil]{grid-column:1/-1;background:#482a31;border-color:#9e444f}
#ladder small{cursor:text}#ladder .addressEdit{position:absolute;top:-3px;left:50%;transform:translateX(-50%);width:90px;max-width:none;z-index:5;background:#fff;color:#182d35;border:2px solid #ed4047;padding:3px;font:12px Consolas,monospace;text-align:center}
.ladderPalette h3{font-size:.82rem;margin:0 0 8px}.ladderPalette #toolsLD{display:grid;grid-template-columns:1fr 1fr;margin:0;padding:3px}
.ladderPalette #inspectLD{display:grid}.ladderPalette #inspectLD select{width:100%;min-width:0}.ladderPalette p{font-size:.7rem;color:var(--muted);margin-top:8px}
#ladderCard{overflow:visible}#ladder .outputsLD{display:flex;flex-direction:column;border-left:2px solid #827d83;align-self:stretch;justify-content:center}
#ladder .outputsLD .action{min-height:58px;height:58px}#ladder .outputsLD:has(.action:only-child){border-left:0}
@media(max-width:540px){.ladderWorkspace{grid-template-columns:minmax(0,1fr) 116px;gap:5px}.ladderPalette{padding:4px}.ladderPalette #toolsLD button{min-width:0;padding:5px 2px}}
</style><style>
/* RUN locks editing without disabling mouse, touch or scrollbar navigation. */
#ladder[data-running="true"] button:disabled{opacity:1;cursor:default}
#ladder[data-running="true"] .contact{touch-action:pan-x pan-y}
#ladder[data-running="true"] .insertLD{display:none}
</style></head>
<body>
<header><div><h1>Bancada Ladder</h1><p>Laboratório de automação industrial</p></div><span id="mode">STOP</span></header>
<main>
<section class="toolbar projectFiles" aria-label="Arquivo de projeto"><div class="runbar"><label for="projectName">Projeto</label><input id="projectName" maxlength="100" placeholder="Nome do projeto" autocomplete="off"></div><div class="runbar"><button id="exportProject">Salvar projeto</button><button id="importProject">Carregar projeto</button><input id="projectFile" type="file" accept=".json,application/json" hidden></div><output id="projectStatus" aria-live="polite"></output></section>
<section class="toolbar" aria-label="Controles do simulador">
<div class="runbar"><label for="scenario">Exercício</label><select id="scenario"></select></div>
<div class="runbar"><button id="run" class="primary">▶ RUN</button><button id="stop">■ STOP</button><button id="step">Um ciclo</button><button id="reset">Reiniciar planta</button></div>
</section>
<div class="layout">
<div class="stack">
<section class="card" id="ladderCard"><div class="titlebar"><h2>Programa Ladder</h2><div class="runbar"><button id="clear" class="small danger">Limpar</button></div></div>
<div class="body ladderWorkspace"><div><p id="dragHelp">Selecione um contato e clique em NA ou NF para continuar em série na mesma linha. Para criar outro caminho, clique em Paralelo. Ao arrastar, solte na lateral para ligar em série ou no centro para ligar em paralelo.</p><div id="ladder" aria-describedby="dragHelp" class="ladder" tabindex="-1" aria-label="Diagrama Ladder"></div><div id="save" class="save"></div></div><aside class="ladderPalette" aria-label="Biblioteca Ladder"><h3>Adicionar ao Ladder</h3><div id="toolsLD" role="toolbar" aria-label="Ferramentas Ladder"></div><div id="inspectLD"></div><p>Selecione uma rede ou componente e use as ferramentas.<br>Ctrl+C: copiar<br>Ctrl+V: colar<br>Ctrl+Z: desfazer</p></aside></div></section>
<section class="card"><div class="titlebar"><h2>Validação do exercício</h2><button id="test" class="primary">Testar programa</button></div><div class="body" id="results" aria-live="polite">Execute os testes para conferir o comportamento do seu programa.</div></section>
</div>
<div class="stack plantstack">
<section class="card"><div class="titlebar"><h2 id="plantTitle">Planta</h2><span id="machine" class="muted small"></span></div><div id="plantView"><div id="stage"><canvas id="scene3d" tabindex="0" aria-label="Planta industrial em 3D. Arraste para girar ou use as setas. Use mais e menos para zoom."></canvas><details id="runMap" open hidden><summary>Mapa de E/S · RUN</summary><div id="mapRows"></div></details><div id="labels3d"></div><div id="sceneHint">Arraste para girar · role para aproximar</div><div id="cameraBar"><button id="far" aria-label="Afastar">−</button><button id="near" aria-label="Aproximar">+</button><button id="cylinderView" hidden title="Aproximar os cilindros da esteira">Ver pistões</button><button id="viewHome">Vista inicial</button><button id="fullscreen">Tela cheia</button></div><div id="quickPanel" hidden></div></div></div><canvas id="plant" width="840" height="420" aria-label="Planta industrial interativa renderizada em perspectiva isométrica"></canvas><div class="body"><div id="controls" class="controls"></div><section id="sortFeed" hidden aria-label="Alimentação da esteira">
<div class="sortEntry"><label>Altura<select id="sortHeight"><option value="1">Baixa</option><option value="2">Média</option><option value="3">Alta</option></select></label><label>Material<select id="sortMaterial"><option value="plastic">Plástico</option><option value="metal">Metal</option></select></label><button type="button" id="sortInsert" class="primary">Colocar peça</button></div>
<div class="sortReadout"><span id="sortCurrent"></span><span id="sortQueue"></span></div>
<div class="sortBins"><span data-chute="0">Calha baixa <i class="led" aria-hidden="true"></i><b>0</b><small>I1.2 · 0</small></span><span data-chute="1">Calha média <i class="led" aria-hidden="true"></i><b>0</b><small>I1.3 · 0</small></span><span data-chute="2">Calha alta <i class="led" aria-hidden="true"></i><b>0</b><small>I1.4 · 0</small></span><span data-chute="3">Calha final <i class="led" aria-hidden="true"></i><b>0</b><small>I1.5 · 0</small></span></div>
<output id="sortLast" aria-live="polite"></output></section><p class="muted small">Em RUN, mantenha a botoeira pressionada e solte para desativar a entrada. As chaves ficam na posição selecionada. Em STOP, use Um ciclo para inspecionar o programa passo a passo.</p><div id="io" class="ioGrid"></div></div></section>
<section class="card"><div class="titlebar"><h2>Enunciado</h2></div><div class="body goal" id="goal"></div></section>
</div>
</div>
</main>
<script>
'use strict';
const CYCLE = 50;
const MEMORY = ['M0','M1','M2','M3','M4','M5','M6','M7'];
const TIMERS = ['T0','T1','T2','T3'];
const contact = (tag, type='NO') => ({tag,type});
const rung = (tag, branches, ms) => ({tag, branches, type: ms === undefined ? 'COIL' : 'TON', ms: ms ?? 2000});
const rowOutputs=row=>[row,...(row.outputs??[])];

const ANALOG=['AI0','AI1','AI2'];
const WORDS=Array.from({length:16},(_,i)=>'MW'+i);
const NUMERIC=['MOV','ADD','SUB','MUL','DIV'];
const COMPARE={GT:'>',GE:'≥',LT:'<',LE:'≤',EQ:'=',NE:'≠'};
const numericOperand=v=>(typeof v==='number'&&Number.isFinite(v)&&Math.abs(v)<=1e9)||ANALOG.includes(v)||WORDS.includes(v);
function numericValue(s,v){return ANALOG.includes(v)?s.analog[v]:WORDS.includes(v)?s.words[v]:Number(v);}
function numericCondition(s,c){
  const a=numericValue(s,c.a),b=numericValue(s,c.b);
  if(!Number.isFinite(a)||!Number.isFinite(b))return false;
  return {GT:a>b,GE:a>=b,LT:a<b,LE:a<=b,EQ:a===b,NE:a!==b}[c.type]??false;
}
function newMixer(){
  return {a:0,b:0,stockA:100,stockB:100,targetA:30,targetB:20,mixedMs:0,batches:0,good:0,pulseMs:0,discharge:null,last:'',warning:''};
}
function sampleSensors(s){
  sampleAnalog(s);
  if(s.sorter)sortSensors(s);
  if(s.id==='belt')s.inputs.I2=s.position>=.91;
  if(s.id==='tank'){s.inputs.I2=s.level<=25;s.inputs.I3=s.level>=80;}
}
function sampleAnalog(s){
  if(s.mixer){
    const m=s.mixer;s.level=m.a+m.b;
    s.analog.AI0=Math.round(s.level*300);s.analog.AI1=Math.round(m.targetA*300);s.analog.AI2=Math.round(m.targetB*300);
    s.inputs.I2=s.level<=.00001;s.inputs.I3=s.level>=99.99;s.inputs.I4=m.stockA>.00001;s.inputs.I5=m.stockB>.00001;s.inputs.I6=m.pulseMs>0;
  }else if(s.id==='tank')s.analog.AI0=Math.round(s.level*300);
}
function advanceMixer(s,dt){
  const m=s.mixer,sec=dt/1000;m.warning='';m.pulseMs=Math.max(0,m.pulseMs-dt);
  const a=on(s,'Q0')?Math.min(m.stockA,5*sec):0,b=on(s,'Q1')?Math.min(m.stockB,4*sec):0;
  const room=Math.max(0,100-m.a-m.b),fraction=a+b?Math.min(1,room/(a+b)):1;
  m.a+=a*fraction;m.b+=b*fraction;m.stockA=Math.max(0,m.stockA-a*fraction);m.stockB=Math.max(0,m.stockB-b*fraction);
  if(a*fraction+b*fraction>0){m.mixedMs=0;if(m.discharge)m.discharge.invalid=true;}
  if(a+b>room+.000001)m.warning='Tanque cheio: as válvulas de entrada continuam comandadas.';
  if((on(s,'Q0')&&!s.inputs.I4)||(on(s,'Q1')&&!s.inputs.I5))m.warning='Reservatório de alimentação vazio.';
  if(on(s,'Q2')){s.angle+=sec*5;if(m.a+m.b>.01&&!on(s,'Q0')&&!on(s,'Q1')&&!on(s,'Q3'))m.mixedMs+=dt;}
  if(on(s,'Q3')&&m.a+m.b>0){
    if(!m.discharge)m.discharge={a:0,b:0,mixedMs:m.mixedMs,invalid:false,targetA:m.targetA,targetB:m.targetB};
    const d=m.discharge,total=m.a+m.b,amount=Math.min(total,8*sec),da=amount*m.a/total,db=amount*m.b/total;
    d.a+=da;d.b+=db;m.a=Math.max(0,m.a-da);m.b=Math.max(0,m.b-db);
    if(on(s,'Q0')||on(s,'Q1')){d.invalid=true;m.warning='Entrada e descarga simultâneas: lote inválido.';}
    if(m.a+m.b<.000001){
      m.a=m.b=0;m.batches++;
      const good=!d.invalid&&Math.abs(d.a-d.targetA)<=.5&&Math.abs(d.b-d.targetB)<=.5&&d.mixedMs>=5000-CYCLE; // TON and physical actuation differ by at most one scan.
      if(good)m.good++;
      m.last=(good?'Lote aprovado':'Rever dosagem ou mistura')+' · A '+d.a.toFixed(1)+' L / B '+d.b.toFixed(1)+' L · mistura '+(d.mixedMs/1000).toFixed(1)+' s';
      m.pulseMs=500;m.discharge=null;m.mixedMs=0;
    }
  }
  sampleAnalog(s);
}

function isMemoryCoil(type){return type==='SET'||type==='RESET';}
function outputTags(type,plant){
  if(NUMERIC.includes(type))return WORDS;
  if(isMemoryCoil(type))return MEMORY;
  if(type==='TON')return TIMERS;
  return [...Object.keys(plant.q),...MEMORY];
}
const cfg = {
  fan:{
    name:'Exaustor · estrela-triângulo',
    i:{I0:'Liga',I1:'Parada',I2:'Falha térmica'},
    q:{Q0:'Contator principal',Q1:'Contator estrela',Q2:'Contator triângulo'},
    buttons:[['I0','Liga'],['I1','Parada'],['I2','Falha térmica',true]],
    commands:['Mantenha o contator principal energizado após soltar Liga.','Parta em estrela e passe para triângulo após 2,0 s. Intertrave Q1 e Q2.','Desligue os três contatores na parada ou falha térmica e exija novo comando Liga.'],
    tests:[
      ['Parte em estrela e mantém o selo após soltar Liga',s=>{pulse(s,'I0'); return on(s,'Q0')&&on(s,'Q1')&&!on(s,'Q2');}],
      ['Comuta em 2 s, sem sobreposição dos contatores',s=>{
        s.inputs.I0=true;
        let changed=0;
        for(let t=CYCLE;t<=2500;t+=CYCLE){
          tick(s); s.inputs.I0=false;
          if(!on(s,'Q0') || (on(s,'Q1')&&on(s,'Q2'))) return false;
          const delta=on(s,'Q2');
          if(!changed&&delta) changed=t;
          if(!changed&&!on(s,'Q1')) return false;
          if(changed&&(!delta||on(s,'Q1'))) return false;
        }
        return changed>=1950&&changed<=2050;
      }],
      ['Parada em estrela desenergiza as saídas e desfaz o selo',s=>{pulse(s,'I0');if(!on(s,'Q1')) return false;pulse(s,'I1');return off(s)&&!s.unsafe;}],
      ['Térmico em triângulo desenergiza as saídas e impede religamento',s=>{pulse(s,'I0');advance(s,2400);if(!on(s,'Q2'))return false;s.inputs.I2=true;pulse(s,'I0');if(!off(s))return false;s.inputs.I2=false;advance(s,200);return off(s)&&!s.unsafe;}]
    ]
  },
  belt:{
    name:'Esteira · sensor de fim',
    i:{I0:'Partida',I1:'Parada',I2:'Sensor de fim'},
    q:{Q0:'Motor',Q1:'Sinal verde',Q2:'Sinal amarelo'},
    buttons:[['I0','Partida'],['I1','Parada']],
    commands:['Ligue o motor e o sinal verde com Partida e mantenha-os após soltar a botoeira.','Ao detectar a caixa no sensor de fim, desligue motor e verde e acenda o amarelo enquanto o sensor estiver ativo.','Depois de retirar a caixa, exija nova Partida. A botoeira Parada deve desligar o motor.'],
    tests:[
      ['Partida liga motor e sinal verde e mantém o selo',s=>{pulse(s,'I0');return on(s,'Q0')&&on(s,'Q1')&&!on(s,'Q2');}],
      ['Caixa aciona o sensor, para a esteira e acende o amarelo',s=>{pulse(s,'I0');if(!on(s,'Q0'))return false;advance(s,4200);return s.inputs.I2&&!on(s,'Q0')&&!on(s,'Q1')&&on(s,'Q2');}],
      ['Retirada da caixa apaga o amarelo e exige nova partida',s=>{pulse(s,'I0');advance(s,4200);if(!s.inputs.I2||!on(s,'Q2'))return false;s.position=0;advance(s,250);if(on(s,'Q0')||on(s,'Q2'))return false;pulse(s,'I0');return on(s,'Q0')&&on(s,'Q1');}],
      ['Parada manual desliga motor e verde',s=>{pulse(s,'I0');if(!on(s,'Q0'))return false;pulse(s,'I1');return !on(s,'Q0')&&!on(s,'Q1');}]
    ]
  },
  tank:{
    name:'Abastecimento · reservatório',
    i:{I0:'Automático habilitado',I1:'Poço seco',I2:'Demanda de nível baixo',I3:'Nível alto atingido'},
    q:{Q0:'Bomba de abastecimento',Q1:'Alarme de poço seco'},
    buttons:[['I0','Automático',true],['I1','Poço seco',true]],
    commands:['Com Automático ligado e poço disponível, ligue a bomba ao atingir 25% ou menos.','Mantenha o enchimento até 80%. Simule o consumo para observar um novo ciclo.','Desligue a bomba com poço seco e acenda o alarme enquanto essa condição estiver ativa. Desligar Automático também deve desligar a bomba.'],
    tests:[
      ['Sensores de nível iniciam o enchimento só com Automático e nível baixo',s=>{
        advance(s,150);if(on(s,'Q0'))return false;
        s.level=50;s.inputs.I0=true;advance(s,150);if(on(s,'Q0'))return false;
        s.level=21;advance(s,200);
        return on(s,'Q0')&&s.level>21;
      }],
      ['Bomba mantém o enchimento acima do mínimo e para no nível alto',s=>{
        s.inputs.I0=true;advance(s,2000);if(s.level<=25||!on(s,'Q0'))return false;
        advance(s,5200);
        return s.level>=80&&s.inputs.I3&&!on(s,'Q0')&&!on(s,'Q1');
      }],
      ['Poço seco interrompe a bomba e aciona o alarme',s=>{
        s.inputs.I0=true;advance(s,100);if(!on(s,'Q0'))return false;
        s.inputs.I1=true;advance(s,100);if(on(s,'Q0')||!on(s,'Q1'))return false;
        s.inputs.I1=false;advance(s,100);return !on(s,'Q1')&&on(s,'Q0');
      }],
      ['Desligar Automático desliga a bomba',s=>{
        s.inputs.I0=true;advance(s,100);if(!on(s,'Q0'))return false;
        s.inputs.I0=false;advance(s,100);return !on(s,'Q0');
      }]
    ]
  },
  sorter:{
    name:'Esteira — separação por altura',
    i:{I0:'Partida',I1:'Parada',I2:'Altura inferior',I3:'Altura intermediária',I4:'Altura superior',I5:'Capacitivo · presença',I6:'Indutivo · metal',I7:'Presença diante do cilindro 1',I8:'Presença diante do cilindro 2',I9:'Presença diante do cilindro 3',I10:'Queda na calha baixa',I11:'Queda na calha média',I12:'Queda na calha alta',I13:'Fim de curso · calha final'},
    q:{Q0:'Motor da esteira',Q1:'Atuador 1 · baixa',Q2:'Atuador 2 · média',Q3:'Alta · avanço',Q4:'Alta · retorno'},
    buttons:[['I0','Partida'],['I1','Parada']],
    commands:['Escolha a altura e o material e coloque as peças na entrada. A alimentação libera uma por vez, na ordem de inserção.',
      'Programe a partida com selo e a parada do motor Q0.0. Leia os sensores em sequência. A peça baixa aciona I0.2. A média aciona I0.2 e depois I0.3. A alta aciona I0.2, depois I0.3 e por último I0.4.',
      'Memorize o nível mais alto detectado para cada peça. Ao chegar ao capacitivo, a medição de altura está completa. Observe o capacitivo I0.5 detectar os dois materiais e o indutivo I0.6 detectar o metal.',
      'Para baixa e média, mantenha Q0.1 ou Q0.2 ligada enquanto a peça desliza pela guia. Na alta, a válvula 5/2 biestável aceita um pulso em Q0.3 para avançar e em Q0.4 para retornar. Com as duas bobinas desligadas ou ambas ligadas, conserva o último comando. I0.7, I1.0 e I1.1 indicam a passagem diante dos cilindros.',
      'Confirme a queda pela entrada da calha: I1.2 (baixa), I1.3 (média) ou I1.4 (alta). As três calhas laterais geram pulsos de 500 ms. Uma peça que segue até o fim cai na calha final, soma uma unidade e aciona o fim de curso I1.5 enquanto permanece sobre ele.'],
    tests:[
      ['A partida mantém o motor ligado e a parada o desliga',s=>{pulse(s,'I0');if(!on(s,'Q0'))return false;pulse(s,'I1');return !on(s,'Q0');}],
      ...[1,2,3].map(h=>['Separa peças de altura '+['baixa','média','alta'][h-1]+' nos dois materiais',s=>testSortBatch(s,[[h,'plastic'],[h,'metal']])]),
      ['Separa um lote com alturas alternadas',s=>testSortBatch(s,[[3,'metal'],[1,'metal'],[2,'plastic'],[1,'plastic']])],
      ['Comanda somente o cilindro correspondente à peça diante dos desviadores',s=>{
        for(const h of [1,2,3])putPiece(s,h,'plastic');
        pulse(s,'I0');
        for(let n=0;n<1200&&s.sorter.piece;n++){
          const h=s.sorter.piece.height;
          const diante=s.sorter.bin<0&&sortStations.some((_,i)=>on(s,'I'+(7+i)));
          tick(s);
          if(diante&&sortStations.some((_,i)=>i+1!==h&&on(s,'Q'+(i+1))))return false;
        }
        return s.sorter.counts.slice(0,3).every(n=>n===1)&&s.sorter.counts[3]===0&&!s.sorter.wrong;
      }]
    ]
  }
};

cfg.mixer={
  name:'Misturador · dosagem analógica',
  i:{I0:'Partida',I1:'Parada',I2:'Tanque vazio',I3:'Nível máximo',I4:'Produto A disponível',I5:'Produto B disponível',I6:'Lote descarregado'},
  q:{Q0:'Entrada A',Q1:'Entrada B',Q2:'Agitador',Q3:'Descarga',Q4:'Ciclo concluído'},
  buttons:[['I0','Partida'],['I1','Parada']],
  commands:[
    'Programe o ciclo completo neste mesmo editor Ladder. Use I0 para iniciar e I1 para parar.',
    'AI0 mede o nível de 0 a 100 L. AI1 e AI2 são as quantidades de A e B desejadas na receita. Cada sinal é de 0 a 10 V e chega ao CLP como 0 a 30000.',
    'MOV copia o valor bruto. Use MUL, DIV, ADD e SUB para calcular as quantidades em MW e comparadores para controlar a dosagem. Para uma rede incondicional, escolha o contato TRUE.',
    'Dose A e depois B. Feche as entradas e misture por pelo menos 5 segundos antes de descarregar. Sinalize a conclusão em Q4.',
    'Um lote é aprovado com tolerância de ±0,5 L por produto. Adicionar produto após iniciar a descarga invalida o lote. Vazões: A 5 L/s, B 4 L/s e descarga 8 L/s.'
  ],
  tests:[
    ['Conclui a receita 30 L de A + 20 L de B com mistura de 5 s',state=>{pulse(state,'I0');for(let i=0;i<2400&&!state.mixer.batches;i++)tick(state);return state.mixer.good===1;}],
    ['Adapta a dosagem às referências de 20 L de A + 40 L de B',state=>{state.mixer.targetA=20;state.mixer.targetB=40;sampleAnalog(state);pulse(state,'I0');for(let i=0;i<2400&&!state.mixer.batches;i++)tick(state);return state.mixer.good===1;}],
    ['A parada desliga as válvulas e o agitador',state=>{pulse(state,'I0');advance(state,1000);if(!['Q0','Q1','Q2','Q3'].some(tag=>on(state,tag)))return false;state.inputs.I1=true;advance(state,150);return ['Q0','Q1','Q2','Q3'].every(tag=>!on(state,tag));}]
  ]
};

const sortNames=['Baixa','Média','Alta','Final'];
const sortStations=[.56,.73,.90];
const heightStations=[.055,.145,.235];
const sortCapAt=.31,sortIndAt=.405;
function newSorter(){
  return {queue:[],piece:null,slide:0,bin:-1,landedMs:0,counts:[0,0,0,0],pulseMs:[0,0,0],stroke:[0,0,0],highAdvance:false,travel:0,wrong:0,last:''};
}
function feedNext(s){
  const line=s.sorter;
  if(line.piece||!line.queue.length)return;
  line.piece=line.queue.shift();
  line.bin=-1;line.slide=0;s.position=0;
}
function putPiece(s,height,material){
  s.sorter.queue.push({height,material});
  feedNext(s);
}
function sortSensors(s){
  const {piece,bin}=s.sorter;
  const at=pos=>Boolean(piece&&bin<0&&Math.abs(s.position-pos)<=.032);
  for(let i=0;i<3;i++){
    s.inputs['I'+(2+i)]=Boolean(piece&&bin<0&&piece.height>i&&Math.abs(s.position-heightStations[i])<=.17/7.10);
    s.inputs['I'+(7+i)]=at(sortStations[i]);
    s.inputs['I'+(10+i)]=s.sorter.pulseMs[i]>0;
  }
  s.inputs.I13=bin===3&&s.sorter.landedMs>0;
  s.inputs.I5=at(sortCapAt);
  s.inputs.I6=at(sortIndAt)&&piece.material==='metal';
}
// The collision face and both views share these dimensions (world coordinates).
const pistonTravel=1.06,beltEdge=.58,chuteEnd=1.75;
const guide={x0:-.55,x1:.18,z0:-1.42,z1:-.55,halfThickness:.025};
const pieceHalfWidth=.17,sortBeltLength=7.10;
const guideClearance=.012,descentStart=beltEdge+pieceHalfWidth;
// Longitudinal path from the last belt roller to the limit-switch plate.
const finalChuteStart=3.93,finalChuteLength=1.12;
const finalRelease=(finalChuteStart+3.55)/sortBeltLength;
function guideReach(relativeX,stroke){
  const leading=relativeX+pieceHalfWidth;
  const trailing=relativeX-pieceHalfWidth;
  let face=-Infinity;
  if(leading>=guide.x0&&trailing<=guide.x1){
    const t=(Math.min(leading,guide.x1)-guide.x0)/(guide.x1-guide.x0);
    face=guide.z0+(guide.z1-guide.z0)*t+guide.halfThickness;
  }
  // The moving fork and pin also occupy space beyond the flat guide.
  if(leading>=guide.x1-.084&&trailing<=guide.x1+.084)face=Math.max(face,-.514);
  return face+pistonTravel*stroke+pieceHalfWidth+guideClearance;
}
function advanceSorter(s,dt){
  const line=s.sorter;
  const motor=on(s,'Q0');
  const step=motor?dt/7400:0;
  const nextPosition=s.position+step;
  const push=on(s,'Q3'),pull=on(s,'Q4');
  if(push!==pull)line.highAdvance=push;
  if(motor)line.travel=(line.travel+step)%32;
  for(let i=0;i<3;i++){
    line.pulseMs[i]=Math.max(0,line.pulseMs[i]-dt);
    const prev=line.stroke[i],extend=i===2?line.highAdvance:on(s,'Q'+(i+1));
    const stroke=extend?Math.min(1,prev+dt/440):Math.max(0,prev-dt/440);
    line.stroke[i]=stroke;
    if(!line.piece||line.bin>=0)continue;

    // Sweeping the piece along the angled face works even if the blade is stationary.
    const rel=(s.position-sortStations[i])*sortBeltLength;
    const before=guideReach(rel,prev);
    const after=guideReach((nextPosition-sortStations[i])*sortBeltLength,stroke);
    const lateral=line.slide*chuteEnd;
    if(before>lateral+1e-6||after<=lateral)continue;
    line.slide=after/chuteEnd;
    if(after>=beltEdge){
      line.bin=i;
      s.position=nextPosition;
    }
  }
  if(!line.piece)return;
  if(line.landedMs>0){
    line.landedMs=Math.max(0,line.landedMs-dt);
    if(line.landedMs===0)clearSortPiece(s);
    return;
  }
  if(line.bin<0){
    s.position=nextPosition;
    if(s.position>=finalRelease){
      s.position=finalRelease;
      line.bin=3;
    }
    return;
  }

  // Past the belt edge, gravity carries the piece down the actual chute.
  const i=line.bin;
  if(i===3){
    const end=finalRelease+finalChuteLength/sortBeltLength;
    s.position=Math.min(end,s.position+dt/760*(end-finalRelease));
    if(s.position<end)return;
  }else{
    const rel=(s.position-sortStations[i])*sortBeltLength;
    const clearOfHead=guideReach(rel,line.stroke[i])/chuteEnd;
    line.slide=Math.min(1,Math.max(line.slide+dt/760,clearOfHead));
    if(line.slide<1)return;
  }
  const correct=i===3||line.piece.height===i+1;
  line.counts[i]++;
  if(i<3)line.pulseMs[i]=500;
  line.landedMs=i===3?500:200;
  if(!correct)line.wrong++;
  line.last=sortNames[line.piece.height-1]+' → calha '+sortNames[i]+(correct?'':' (calha incorreta)');
}
function clearSortPiece(s){
  const line=s.sorter;
  line.piece=null;line.bin=-1;line.slide=0;s.position=0;
  feedNext(s);
}
function testSortBatch(s,pieces){
  for(const [height,material] of pieces)putPiece(s,height,material);
  pulse(s,'I0');
  for(let i=0;i<pieces.length*400&&s.sorter.piece;i++)tick(s);
  const line=s.sorter;
  return !line.piece&&!line.queue.length&&!line.wrong&&
    line.counts.every((n,i)=>n===pieces.filter(([height])=>height===i+1).length);
}
function newState(id, program){
  const state={id,program,sorter:id==='sorter'?newSorter():null,mixer:id==='mixer'?newMixer():null,analog:{AI0:0,AI1:0,AI2:0},words:Object.fromEntries(WORDS.map(tag=>[tag,0])),errors:[],inputs:{},bits:{},elapsed:{},trace:[],position:0,level:20,consume:false,angle:0,time:0,unsafe:false};
  sampleSensors(state);return state;
}
function on(s,tag){return tag==='TRUE'||Boolean(tag.startsWith('I')?s.inputs[tag]:s.bits[tag]);}
function off(s){return Object.keys(cfg[s.id].q).every(tag=>!on(s,tag));}
// A sequence contains contacts or parallel groups. Each lane is a sequence of its own.
function energized(s,row){
  return row.branches.map(branch=>{
    const contacts=[];
    function scan(sequence,incoming){
      let flow=incoming;
      for(const slot of sequence){
        if(Array.isArray(slot)){
          const outputs=slot.map(lane=>scan(lane,flow));
          flow=outputs.some(Boolean);
        }else{
          flow=flow&&(Object.hasOwn(COMPARE,slot.type)?numericCondition(s,slot):slot.type==='NO'?on(s,slot.tag):!on(s,slot.tag));
          contacts.push(flow);
        }
      }
      return flow;
    }
    const power=branch.length>0&&scan(branch,true);
    return {power,contacts};
  });
}
function tick(s,dt=CYCLE){
  sampleSensors(s);s.errors=[];
  s.trace=s.program.map(row=>{
    const branches=energized(s,row);
    const power=branches.some(branch=>branch.power);
    if(!row.branches.some(branch=>branch.length))return {branches,power:false};
    for(const output of rowOutputs(row)){
      if(!output.tag)continue;
      applyOutput(s,output,power,dt);
    }
    return {branches,power};
  });
  if(!dt)return;
  advancePlant(s,dt);
}
function applyOutput(s,row,power,dt){
    if(NUMERIC.includes(row.type)){
      if(!power)return;
      const a=numericValue(s,row.a),b=numericValue(s,row.b);let value=NaN;
      switch(row.type){case 'MOV':value=a;break;case 'ADD':value=a+b;break;case 'SUB':value=a-b;break;case 'MUL':value=a*b;break;case 'DIV':value=b===0?NaN:a/b;break;}
      if(Number.isFinite(value))s.words[row.tag]=value;
      else s.errors.push(row.type+' em '+row.tag+': resultado inválido'+(row.type==='DIV'&&b===0?' (divisão por zero)':'')+'. Destino preservado.');
    }else if(row.type==='TON'){
      s.elapsed[row.tag]=power?Math.min(row.ms,(s.elapsed[row.tag]??0)+dt):0;
      s.bits[row.tag]=power&&s.elapsed[row.tag]>=row.ms;
    } else if(isMemoryCoil(row.type)){
      if(power)s.bits[row.tag]=row.type==='SET';
    } else {
      s.bits[row.tag]=power;
    }
 }
function advancePlant(s,dt){
  if(s.mixer)advanceMixer(s,dt);
  if(s.id==='fan'){
    s.unsafe ||= on(s,'Q1')&&on(s,'Q2');
    if(on(s,'Q0')&&(on(s,'Q1')||on(s,'Q2')))s.angle+=on(s,'Q2')?.30:.19;
  }
  if(s.id==='belt'&&on(s,'Q0'))s.position=Math.min(1,s.position+.013);
  if(s.id==='tank'){
    const inflow=on(s,'Q0')&&!s.inputs.I1?.49:0;
    s.level=Math.max(0,Math.min(100,s.level+inflow-(s.consume?.27:0)));
  }
  if(s.sorter){advanceSorter(s,dt);sortSensors(s);}
  sampleSensors(s);s.time+=dt;
}
function advance(s,ms){for(let t=0;t<ms;t+=CYCLE)tick(s);}
function pulse(s,tag){s.inputs[tag]=true;advance(s,150);s.inputs[tag]=false;advance(s,150);}
function check(id,program){
  return cfg[id].tests.map(([label,test])=>{
    const s=newState(id,program);
    advance(s,100);
    return {label,ok:Boolean(test(s))};
  });
}
</script>
<script>
const el = id=>document.getElementById(id);
const storeKey='bancada-ladder-aluno-v2';
let saved={};
let lastScenario='fan',restoredTitle='',storageWarning='',storedSnapshot=null;
try{
  const current=localStorage.getItem(storeKey);
  storedSnapshot=current??localStorage.getItem('bancada-ladder-v1');
  const previous=JSON.parse(storedSnapshot??'{}');
  restoredTitle=typeof previous.title==='string'?previous.title.slice(0,100):'';
  saved=previous.programs||{};
  if(current===null){
    // Reconhece os programas de fábrica antigos sem distribuir as respectivas redes.
    const factorySignatures={"fan":4083018754,"belt":1983135206,"tank":2096065501};
    for(const [key,program] of Object.entries(saved)){
      let hash=2166136261;
      for(const ch of JSON.stringify(program))hash=Math.imul(hash^ch.charCodeAt(0),16777619);
      if((hash>>>0)===factorySignatures[key])delete saved[key];
    }
  }
  if(Object.hasOwn(cfg,previous.id))lastScenario=previous.id;
}catch{saved={};storageWarning='O armazenamento salvo não pôde ser lido. Abra uma cópia do projeto em JSON.';}
const recoveredPrograms=recoverStoredPrograms(saved);
saved=recoveredPrograms.programs;
if(recoveredPrograms.rejected.length)storageWarning='Programa salvo inválido em: '+recoveredPrograms.rejected.join(', ')+'. Os demais exercícios foram recuperados.';
if(storageWarning&&storedSnapshot!==null){
  try{localStorage.setItem(storeKey+'-recovery-backup',storedSnapshot);}catch{}
}
if(location.hash==='#mixer')lastScenario='mixer';
let id=lastScenario;
let s=newState(id,programFor(id));
let running=false;
let pulses={};
const openResults='Execute os testes para conferir o comportamento do seu programa.';
const canvas=el('plant');
const ctx=canvas.getContext('2d');
function programFor(key){return saved[key] ?? [];}
function persist(){
  saved[id]=s.program;
  try{
    localStorage.setItem(storeKey,JSON.stringify({id,title:projectNameInput.value,programs:saved}));
    el('save').textContent='Programa salvo neste navegador.';
  }catch{
    el('save').textContent='Armazenamento local indisponível. Mantenha esta aba aberta.';
  }
}

const projectNameInput=el('projectName');
// The portal scrolls outside this auto-sized iframe. Follow its visible viewport.
const paletteLD=document.querySelector('.ladderPalette');
const paletteDock=document.createElement('div');
paletteDock.className='paletteDock';
paletteLD.before(paletteDock);paletteDock.append(paletteLD);
let paletteFrame=0;
function placePalette(){
  paletteFrame=0;
  let offset=0,visibleHeight=window.innerHeight;
  try{
    if(window.frameElement){
      offset=window.frameElement.getBoundingClientRect().top;
      visibleHeight=parent.innerHeight;
    }
  }catch{}
  const dock=paletteDock.getBoundingClientRect();
  const top=Math.max(10,10-offset);
  const bottom=visibleHeight-offset-10;
  const floating=dock.top<top&&dock.bottom>top+80;
  paletteLD.style.position=floating?'fixed':'relative';
  paletteLD.style.top=floating?top+'px':'';
  paletteLD.style.left=floating?dock.left+'px':'';
  paletteLD.style.width=floating?dock.width+'px':'';
  paletteLD.style.maxHeight=Math.max(150,bottom-(floating?top:Math.max(dock.top,top)))+'px';
}
function queuePalette(){if(!paletteFrame)paletteFrame=requestAnimationFrame(placePalette);}
window.addEventListener('scroll',queuePalette,{passive:true});
window.addEventListener('resize',queuePalette);
window.addEventListener('lab-visibility-change',queuePalette);
try{if(parent!==window){parent.addEventListener('scroll',queuePalette,{passive:true});parent.addEventListener('resize',queuePalette);}}catch{}
new ResizeObserver(queuePalette).observe(paletteDock);
queuePalette();
projectNameInput.value=restoredTitle;
projectNameInput.addEventListener('input',persist);
const projectStatus=el('projectStatus');
function allPrograms(){
  return Object.fromEntries(Object.keys(cfg).map(key=>[key,key===id?s.program:programFor(key)]));
}

function validateProgramForScenario(exercise,rows){
  const programs=Object.fromEntries(Object.keys(cfg).map(key=>[key,key===exercise?rows:[]]));
  return parseProject(JSON.stringify({format:'bancada-ladder',version:6,title:'Validação',exercise,programs})).programs[exercise];
}
function recoverStoredPrograms(raw){
  const programs={},rejected=[];
  if(!raw||typeof raw!=='object'||Array.isArray(raw))return {programs,rejected:['armazenamento']};
  for(const key of Object.keys(cfg)){
    if(!Object.hasOwn(raw,key))continue;
    try{
      const rows=JSON.parse(JSON.stringify(raw[key]));
      function migrate(slot,depth=0){
        if(!Array.isArray(slot))return slot;
        if(depth>12)throw Error('Paralelos excessivamente aninhados.');
        if(slot.length&&!Array.isArray(slot[0]))return slot.map(contact=>[contact]);
        return slot.map(lane=>lane.map(child=>migrate(child,depth+1)));
      }
      for(const row of rows)row.branches=row.branches.map(branch=>branch.map(slot=>migrate(slot)));
      programs[key]=validateProgramForScenario(key,rows);
    }catch{programs[key]=[];rejected.push(cfg[key].name);}
  }
  return {programs,rejected};
}
function programProblems(program){
  const problems=[],written=new Map();
  program.forEach((row,ri)=>{
    if(!row.branches.some(branch=>branch.length))return;
    rowOutputs(row).forEach(output=>{
      if(!output.tag){problems.push('Linha '+(ri+1)+' precisa de um endereço de saída.');return;}
      const previous=written.get(output.tag);
      const sequentialNumbers=NUMERIC.includes(previous)&&NUMERIC.includes(output.type);
      if(previous&&!sequentialNumbers&&!(isMemoryCoil(previous)&&isMemoryCoil(output.type)))problems.push('O endereço '+output.tag+' foi escrito em mais de uma linha.');
      written.set(output.tag,output.type);
    });
  });
  return problems;
}

function parseProject(text){
  let doc;
  try{doc=JSON.parse(text);}catch{throw Error('O arquivo precisa conter um projeto Ladder em formato JSON.');}
  if(doc?.format!=='bancada-ladder'||![1,2,3,4,5,6].includes(doc.version))throw Error('Formato ou versão de projeto incompatível.');
  if(typeof doc.title!=='string'||doc.title.length>100||!Object.hasOwn(cfg,doc.exercise)||!doc.programs)throw Error('O cabeçalho do projeto está incompleto.');
  const programs={};
  for(const [key,plant] of Object.entries(cfg)){
    const rows=['sorter','mixer'].includes(key)&&!Object.hasOwn(doc.programs,key)&&doc.exercise!==key?[]:doc.programs[key];
    const inputs=new Set([...(doc.version>=6?['TRUE']:[]),...Object.keys(plant.i),...Object.keys(plant.q),...MEMORY,...TIMERS]);
    const invalid=()=>{throw Error('Rede Ladder inválida no exercício '+plant.name+'.');};
    if(!Array.isArray(rows)||rows.length>1000)invalid();
    programs[key]=rows.map(row=>{
      if(!row||!['COIL','TON','SET','RESET',...(doc.version>=6?NUMERIC:[])].includes(row.type)||typeof row.tag!=='string'||!Array.isArray(row.branches)||!row.branches.length)invalid();
      if(isMemoryCoil(row.type)&&doc.version<4)invalid();
      if(row.tag!==''&&!outputTags(row.type,plant).includes(row.tag))invalid();
      if(!Number.isInteger(row.ms)||row.ms<CYCLE||row.ms>60000||row.ms%CYCLE!==0)invalid();
      const branches=row.branches.map(branch=>{
        if(!Array.isArray(branch))invalid();
        function readContact(c){
          if(c&&doc.version>=6&&Object.hasOwn(COMPARE,c.type)){
            if(!numericOperand(c.a)||!numericOperand(c.b))invalid();
            return {type:c.type,a:c.a,b:c.b};
          }
          if(!c||!inputs.has(c.tag)||!['NO','NC'].includes(c.type))invalid();
          return contact(c.tag,c.type);
        }
        function readSlot(slot,depth=0){
          if(depth>12)invalid();
          if(!Array.isArray(slot))return readContact(slot);
          if(doc.version===1||slot.length<2)invalid();
          if(doc.version===2)return slot.map(c=>[readContact(c)]);
          return slot.map(lane=>{
            if(!Array.isArray(lane)||!lane.length)invalid();
            return lane.map(child=>readSlot(child,depth+1));
          });
        }
        return branch.map(child=>readSlot(child));
      });
      const readOperands=out=>{
        if(!NUMERIC.includes(out.type))return {};
        if(!numericOperand(out.a)||(out.type!=='MOV'&&!numericOperand(out.b)))invalid();
        return {a:out.a,b:out.type==='MOV'?0:out.b};
      };
      const result={tag:row.tag,branches,type:row.type,ms:row.ms,...readOperands(row)};
      if(row.outputs!==undefined){
        if(doc.version<5||!Array.isArray(row.outputs))invalid();
        result.outputs=row.outputs.map(out=>{
          if(!out||!['COIL','TON','SET','RESET',...(doc.version>=6?NUMERIC:[])].includes(out.type)||typeof out.tag!=='string'||(out.tag!==''&&!outputTags(out.type,plant).includes(out.tag))||!Number.isInteger(out.ms)||out.ms<CYCLE||out.ms>60000||out.ms%CYCLE)invalid();
          return {tag:out.tag,type:out.type,ms:out.ms,...readOperands(out)};
        });
      }
      return result;
    });
  }
  return {title:doc.title,exercise:doc.exercise,programs};
}
el('exportProject').onclick=()=>{
  const title=projectNameInput.value.trim()||'Projeto Ladder';
  const programs=allPrograms();
  const rows=Object.values(programs).flat();
  const groups=rows.flatMap(row=>row.branches.flat().filter(Array.isArray));
  const version=6;
  const data={format:'bancada-ladder',version,title,exercise:id,programs};
  if(version===2){
    data.programs=Object.fromEntries(Object.entries(programs).map(([key,rows])=>[key,rows.map(row=>({
      ...row,branches:row.branches.map(branch=>branch.map(slot=>Array.isArray(slot)?slot.map(lane=>lane[0]):slot))
    }))]));
  }
  const url=URL.createObjectURL(new Blob([JSON.stringify(data,null,2)],{type:'application/json'}));
  const a=document.createElement('a');
  a.download=(title.replace(/[<>:"/\\|?*\u0000-\u001f]/g,'-').replace(/[. ]+$/,'')||'Projeto Ladder')+'.ladder.json';
  a.href=url;document.body.appendChild(a);a.click();a.remove();
  setTimeout(()=>URL.revokeObjectURL(url),30000);
  projectStatus.textContent='Download solicitado · '+a.download;
};
const projectPicker=el('projectFile');
el('importProject').onclick=()=>projectPicker.click();
let loadRequest=0;
projectPicker.onchange=async()=>{
  const file=projectPicker.files[0],request=++loadRequest;
  projectPicker.value='';
  if(!file)return;
  try{
    if(file.size>2000000)throw Error('O arquivo excede o limite de 2 MB.');
    const incoming=parseProject(await file.text());
    if(request!==loadRequest)return;
    const current=allPrograms();
    if(Object.values(current).some(rows=>rows.length)&&JSON.stringify(current)!==JSON.stringify(incoming.programs)){
      if(!confirm('Abrir “'+incoming.title+'” e substituir os programas atuais dos exercícios?'))return;
    }
    clearHeld();
    running=false;pulses={};budget=0;
    saved=incoming.programs;id=incoming.exercise;
    projectNameInput.value=incoming.title;
    el('scenario').value=id;
    s=newState(id,programFor(id));loadScenario();
    projectStatus.textContent='Projeto carregado · '+file.name;
  }catch(error){
    if(request===loadRequest)projectStatus.textContent='Falha ao carregar. '+error.message;
  }
};

const options=(values,selected)=>values.map(([v,label])=>'<option value="'+v+'"'+(v===selected?' selected':'')+'>'+label+'</option>').join('');
const tags=()=>['TRUE',...Object.keys(cfg[id].i),...Object.keys(cfg[id].q),...MEMORY,...TIMERS];
const select=(values,selected,field,label)=>'<select data-field="'+field+'" aria-label="'+label+'">'+options(values,selected)+'</select>';
const asOptions=values=>values.map(v=>[v,v]);

let cursor={};
let undoStack=[],editorSnapshot='',copiedLD=null;
const cloneLD=value=>JSON.parse(JSON.stringify(value));
const activeOutput=row=>cursor.part==='out'&&cursor.selected?cursor.selected:row;
function undoLD(){
  if(running||!undoStack.length)return;
  s.program=JSON.parse(undoStack.pop());editorSnapshot=JSON.stringify(s.program);pointAt(0);edit();
}
function copyLD(){
  const row=s.program[cursor.ri];if(!row)return;
  const kind=cursor.part==='contact'?'contact':cursor.part==='out'?'out':'line';
  const value=kind==='contact'?cursor.selected:kind==='out'?activeOutput(row):row;
  copiedLD={kind,value:cloneLD(value)};
  el('save').textContent='Seleção copiada. Use Ctrl+V para colar.';
}
function pasteLD(){
  if(running||!copiedLD)return;
  const {kind}=copiedLD,value=cloneLD(copiedLD.value);
  try{
    const probe=kind==='line'?value:kind==='contact'?rung('',[[value]]):{tag:value.tag,type:value.type,ms:value.ms,branches:[[]],...(NUMERIC.includes(value.type)?{a:value.a,b:value.b??1}:{})};
    validateProgramForScenario(id,[probe]);
  }catch{notify('Não foi possível colar: a seleção contém endereços ou blocos incompatíveis com este exercício.');return;}
  if(kind==='line'){
    const index=s.program.length?cursor.ri+1:0;s.program.splice(index,0,value);pointAt(index);
  }else{
    if(!s.program.length){s.program.push(rung('',[[]]));pointAt(0);}
    const row=s.program[cursor.ri],bi=cursor.bi??0;
    if(kind==='out'){
      const out={tag:value.tag,type:value.type,ms:value.ms,...(NUMERIC.includes(value.type)?{a:value.a,b:value.b??1}:{})};
      (row.outputs??=[]).push(out);pointAt(cursor.ri,0,out,'out');
    }else{
      const branch=row.branches[bi]??row.branches[0];
      insertContact(branch,cursor.part==='contact'?cursor.selected:null,'after',value);
      pointAt(cursor.ri,bi,value,'contact');
    }
  }
  edit();focusLD();
}
let editorContacts=[];
function pointAt(ri,bi=0,selected=null,part='line'){cursor={ri,bi,selected,part};}
pointAt(0);
function positionOf(sequence,contact,group=null,laneIndex=0){
  for(const [index,slot] of sequence.entries()){
    if(slot===contact)return {sequence,index,group,laneIndex};
    if(Array.isArray(slot)){
      for(const [lane,path] of slot.entries()){
        const found=positionOf(path,contact,slot,lane);
        if(found)return found;
      }
    }
  }
}
function insertContact(branch,anchor,mode,added){
  if(!anchor){branch.push(added);return;}
  const {sequence,index,group,laneIndex}=positionOf(branch,anchor);
  if(mode==='before'||mode==='after'){
    sequence.splice(index+(mode==='after'?1:0),0,added);
  }else if(group&&sequence.length===1){
    group.splice(laneIndex+(mode==='below'?1:0),0,[added]);
  }else{
    sequence[index]=mode==='above'?[[added],[anchor]]:[[anchor],[added]];
  }
}
function simplifyGroups(sequence){
  for(let i=sequence.length-1;i>=0;i--){
    const group=sequence[i];
    if(!Array.isArray(group))continue;
    for(let lane=group.length-1;lane>=0;lane--){
      simplifyGroups(group[lane]);
      if(!group[lane].length)group.splice(lane,1);
    }
    if(group.length<2)sequence.splice(i,1,...(group[0]??[]));
  }
}
const toolList=[
 ...NUMERIC.map(type=>[type.toLowerCase(),'['+type+']',type,type==='MOV'?'Copiar valor para MW':'Operação matemática '+type]),
 ...Object.entries(COMPARE).map(([type,symbol])=>[type.toLowerCase(),symbol,type,'Comparar dois valores: '+symbol]),
 ['line','⊞','Rede','Inserir rede após a selecionada'],
 ['no','─┤ ├─','NA','Inserir contato normalmente aberto'],
 ['nc','─┤╱├─','NF','Inserir contato normalmente fechado'],
 ['coil','─( )─','Bobina','Definir saída como bobina'],
 ['parallelcoil','┬( )','Bobina em paralelo','Adicionar bobina em paralelo à saída da rede'],
 ['copy','⧉','Copiar','Copiar seleção (Ctrl+C)'],
 ['paste','▣','Colar','Colar seleção (Ctrl+V)'],
 ['undo','↶','Desfazer','Desfazer alteração (Ctrl+Z)'],
 ['set','─(S)─','SET','Ligar e manter uma memória M'],
 ['reset','─(R)─','RESET','Desligar uma memória M'],
 ['ton','[TON]','TON','Definir temporizador de retardo na energização'],
 ['parallel','┤∥├','Paralelo','Adicionar contato em paralelo ao contato selecionado'],
 ['branch','┬─┬','Ramo','Adicionar ramo completo entre os barramentos da rede'],
 ['up','↑','Subir','Mover rede para cima'],
 ['down','↓','Descer','Mover rede para baixo'],
 ['del','×','Excluir','Excluir a seleção (Delete)']
];

const groupTools={
 structure:['line','branch','up','down','copy','paste','undo','del'],
 contacts:['no','nc','parallel'],
 compare:Object.keys(COMPARE).map(k=>k.toLowerCase()),
 move:['mov'],math:['add','sub','mul','div'],
 outputs:['coil','parallelcoil','set','reset'],timers:['ton']
};
const groupPicker=document.createElement('select');groupPicker.id='blockGroup';
groupPicker.setAttribute('aria-label','Grupo de blocos Ladder');
groupPicker.innerHTML=options([['structure','Redes e edição'],['contacts','Contatos'],['compare','Comparadores'],['move','Movimentação'],['math','Matemáticos'],['outputs','Saídas e memória'],['timers','Temporizadores']],'contacts');
el('toolsLD').before(groupPicker);
function showToolGroup(){for(const b of el('toolsLD').querySelectorAll('[data-tool]'))b.hidden=!groupTools[groupPicker.value].includes(b.dataset.tool);queuePalette();}
groupPicker.onchange=showToolGroup;
const escapeLD=value=>String(value??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
function operandField(field,label,value){
 return '<label>'+label+'<input data-field="'+field+'" value="'+escapeLD(value)+'" list="numericOperands" maxlength="30" placeholder="AI0, MW0 ou número"></label>';
}

el('toolsLD').innerHTML=toolList.map(([k,sym,label,title])=>'<button type="button" data-tool="'+k+'" title="'+title+'" aria-label="'+title+'"><b>'+sym+'</b><span>'+label+'</span></button>').join('');
showToolGroup();
function inspectLD(){
  const {ri,bi,part,selected:obj}=cursor,row=s.program[ri];
  el('toolsLD').querySelector('[data-tool=undo]').disabled=!undoStack.length;
  el('toolsLD').querySelector('[data-tool=paste]').disabled=!copiedLD;
  el('toolsLD').querySelector('[data-tool=parallel]').disabled=part!=='out'&&(part!=='contact'||!obj);
  let fields='';
  let name='Selecione uma rede ou um elemento para editar.';
  if(row){
    name='Rede '+String(ri+1).padStart(2,'0');
    if(part==='contact'&&obj){
      const pos=positionOf(row.branches[bi],obj);
      name+=' / Contato'+(pos?.group?' · paralelo '+(pos.laneIndex+1):'');
      fields=Object.hasOwn(COMPARE,obj.type)
        ?select(Object.entries(COMPARE).map(([type,symbol])=>[type,type+' '+symbol]),obj.type,'kind','Comparação')+operandField('a','Operando A',obj.a)+operandField('b','Operando B',obj.b)
        :select([['NO','NA'],['NC','NF']],obj.type,'kind','Tipo de contato')+select(tags().map(t=>[t,address(t)+' · '+(cfg[id].i[t]??cfg[id].q[t]??(t==='TRUE'?'Sempre verdadeiro':t[0]==='M'?'Memória':'Temporizador'))]),obj.tag,'contact','Endereço do contato');
    }else if(part==='out'){
      const output=activeOutput(row);
      name+=' / '+(output.type==='TON'?'Temporizador':isMemoryCoil(output.type)?'Bobina '+output.type:'Bobina');
      const outs=outputTags(output.type,cfg[id]);
      fields=select([['','Selecione a saída'],...outs.map(t=>[t,address(t)+' · '+(cfg[id].q[t]??(t[0]==='M'?'Memória':'Temporizador'))])],output.tag,'output','Endereço da saída');
      if(NUMERIC.includes(output.type)){
        fields+=operandField('a',output.type==='MOV'?'Origem':'Operando A',output.a??'AI0');
        if(output.type!=='MOV')fields+=operandField('b','Operando B',output.b??1);
        fields+='<small>AI: bruto 0–30000 · MW: valor numérico. MOV apenas copia.</small>';
      }
      if(output.type==='TON')fields+='<label>PT <input data-field="ms" type="number" value="'+output.ms+'" min="50" max="60000" step="50"> ms</label>';
    }else if(part==='branch')name+=' / Ramo '+(bi+1);
  }
  el('inspectLD').innerHTML='<strong>'+name+'</strong>'+fields+'<datalist id="numericOperands">'+[...ANALOG,...WORDS].map(v=>'<option value="'+v+'"></option>').join('')+'</datalist>';
}
function renderEditor(){
  if(cursor.ri>=s.program.length)pointAt(Math.max(0,s.program.length-1));
  const attr=(part,ri,bi)=>cursor.part===part&&cursor.ri===ri&&(bi===undefined||cursor.bi===bi)?' selected':'';
  editorContacts=[];
  function renderSlot(slot){
    if(Array.isArray(slot)){
      const lanes=slot.map(lane=>'<div class="parallelLane">'+lane.map(renderSlot).join('')+'</div>');
      return '<div class="localParallel">'+lanes.join('')+'</div>';
    }
    const key=editorContacts.push(slot)-1;
    if(Object.hasOwn(COMPARE,slot.type))return '<button class="contact numericLD'+(cursor.selected===slot?' selected':'')+'" draggable="false" data-part="contact" data-contact="'+key+'" aria-label="Editar comparador"><small>'+escapeLD(slot.a)+' '+COMPARE[slot.type]+' '+escapeLD(slot.b)+'</small><b>['+slot.type+']</b></button>';
    const selected=cursor.part==='contact'&&cursor.selected===slot?' selected':'';
    return '<button class="contact'+selected+'" draggable="false" data-part="contact" data-contact="'+key+'" aria-label="Editar contato '+address(slot.tag)+'"><small>'+address(slot.tag)+'</small><b>'+(slot.type==='NO'?'─┤ ├─':'─┤╱├─')+'</b></button>';
  }
  el('ladder').innerHTML=s.program.map((row,ri)=>{
    const branches=row.branches.map((branch,bi)=>{
      const parts=branch.map(renderSlot).join('');
      return '<div class="branch" data-branch="'+bi+'">'+parts+'<button class="insertLD'+attr('branch',ri,bi)+'" data-part="branch" title="Selecionar o fim deste ramo">+</button></div>';
    }).join('');
    const outputs=rowOutputs(row).map((out,oi)=>{
      const numeric=NUMERIC.includes(out.type);
      return '<button class="action'+(numeric?' numericLD':'')+(cursor.part==='out'&&cursor.ri===ri&&activeOutput(row)===out?' selected':'')+'" data-part="out" data-output="'+oi+'" title="Editar saída"><small>'+(out.tag?address(out.tag):'Saída')+'</small><b>'+(numeric?'['+out.type+']':out.type==='TON'?'[TON]':isMemoryCoil(out.type)?(out.type==='SET'?'─(S)─':'─(R)─'):out.tag?'─( )─':'＋')+'</b>'+(numeric?'<sub>'+escapeLD(out.a??'AI0')+(out.type==='MOV'?'':' · '+escapeLD(out.b??1))+'</sub><sub class="wordValue"></sub>':out.type==='TON'?'<sub>'+out.ms+' ms</sub><sub class="elapsed"></sub>':isMemoryCoil(out.type)&&out.tag?'<sub class="memoryValue"></sub>':'')+'</button>';
    }).join('');
    return '<section class="rung" data-rung="'+ri+'"><button class="network'+attr('line',ri)+'" data-part="line" title="Selecionar rede">'+String(ri+1).padStart(2,'0')+'</button><div class="railScroll"><div class="rail"><div class="branches">'+branches+'</div><div class="outputsLD">'+outputs+'</div></div></div></section>';
  }).join('')||'<button class="startLD" data-new>＋ Inserir primeira rede</button>';
  inspectLD();
}
el('toolsLD').onclick=e=>{
  let cmd=e.target.closest('[data-tool]')?.dataset.tool;
  if(!cmd||running)return;
  if(cmd==='undo'){undoLD();return;}
  if(cmd==='copy'){copyLD();inspectLD();return;}
  if(cmd==='paste'){pasteLD();return;}
  if(cmd==='line'){
    const dest=s.program.length?cursor.ri+1:0;
    s.program.splice(dest,0,rung('',[[]]));pointAt(dest);edit();return;
  }
  if(!s.program.length){
    if(['up','down','del'].includes(cmd))return;
    s.program.push(rung('',[[]]));pointAt(0);
  }
  const {ri,bi,selected,part}=cursor,row=s.program[ri];
  if(cmd==='parallel'&&part==='out')cmd='parallelcoil';
  const branch=row.branches[bi]??row.branches[0];
  if(Object.hasOwn(COMPARE,cmd.toUpperCase())){
    const added={type:cmd.toUpperCase(),a:'AI0',b:0};
    insertContact(branch,part==='contact'?selected:null,'after',added);pointAt(ri,bi,added,'contact');
  }else if(cmd==='no'||cmd==='nc'||cmd==='parallel'){
    if(cmd==='parallel'&&!selected)return;
    const added=contact(Object.keys(cfg[id].i)[0],cmd==='nc'?'NC':'NO');
    insertContact(branch,part==='contact'?selected:null,cmd==='parallel'?'below':'after',added);
    pointAt(ri,bi,added,'contact');
  }else if(cmd==='branch'){row.branches.push([]);pointAt(ri,row.branches.length-1,null,'branch');}
  else if(cmd==='parallelcoil'){
    const out={tag:'',type:'COIL',ms:2000};(row.outputs??=[]).push(out);pointAt(ri,0,out,'out');
  }else if(['coil','set','reset','ton',...NUMERIC.map(t=>t.toLowerCase())].includes(cmd)){
    const type=cmd.toUpperCase();
    let output=activeOutput(row);
    if(output.tag&&output.type===type){
      output={tag:'',type,ms:2000};(row.outputs??=[]).push(output);
    }
    output.type=type;
    if(NUMERIC.includes(type)){output.a??='AI0';output.b??=1;}
    if(!outputTags(type,cfg[id]).includes(output.tag))output.tag='';
    pointAt(ri,0,output,'out');
  }else if(cmd==='up'||cmd==='down'){
    const other=ri+(cmd==='up'?-1:1);
    if(other<0||other>=s.program.length)return;
    [s.program[ri],s.program[other]]=[s.program[other],row];cursor.ri=other;
  }else if(cmd==='del'){
    if(part==='contact'){
      const {sequence,index}=positionOf(branch,selected);
      sequence.splice(index,1);
      const next=sequence[index]??sequence[index-1];
      simplifyGroups(branch);
      const nearby=Array.isArray(next)?next.flat(Infinity)[0]:next;
      const remaining=nearby??branch.flat(Infinity)[0];
      pointAt(ri,bi,remaining,remaining?'contact':'branch');
    }
    else if(part==='out'){
      const output=activeOutput(row);
      if(output!==row)row.outputs.splice(row.outputs.indexOf(output),1);
      else if(row.outputs?.length)Object.assign(row,row.outputs.shift());
      else {row.type='COIL';row.tag='';}
    }
    else if(part==='branch'){if(row.branches.length>1)row.branches.splice(bi,1);else row.branches[0]=[];}
    else s.program.splice(ri,1);
    if(part!=='contact')pointAt(Math.max(0,Math.min(ri,s.program.length-1)));
  }
  edit();
};
el('ladder').onclick=e=>{
  if(running)return;
  if(e.target.closest('.addressEdit'))return;
  if(e.target.closest('[data-new]')){el('toolsLD').querySelector('[data-tool=line]').click();return;}
  const node=e.target.closest('[data-part]');
  if(!node)return;
  const {ri,bi,contact}=diagramPoint(node);
  pointAt(ri,bi,node.dataset.part==='out'?rowOutputs(s.program[ri])[Number(node.dataset.output)]:contact,node.dataset.part);
  if(e.target.closest('small')&&['contact','out'].includes(node.dataset.part)){
    editAddressLD(node);return;
  }
  renderEditor();update();focusLD();
};
function editAddressLD(node){
  if(running||node.querySelector('input'))return;
  const row=s.program[cursor.ri];
  const output=cursor.part==='out',item=output?activeOutput(row):cursor.selected;
  if(!item)return;
  if(Object.hasOwn(COMPARE,item.type)){inspectLD();el('inspectLD').querySelector('input')?.focus();return;}
  const allowed=output?outputTags(item.type,cfg[id]):tags();
  const input=document.createElement('input');
  input.className='addressEdit';input.value=address(item.tag);
  input.setAttribute('aria-label','Endereço do componente');
  input.autocomplete='off';input.spellcheck=false;
  input.title='Digite o endereço, como I0.1 ou i.0.1. Enter confirma; Esc cancela.';
  let done=false;
  function finish(cancel=false){
    if(done)return;
    let tag=input.value.trim().toUpperCase().replace(/\s/g,'');
    const match=tag.match(/^([IQ])\.?([0-9]+)\.([0-7])$/);
    if(match)tag=match[1]+(Number(match[2])*8+Number(match[3]));
    if(!cancel&&!allowed.includes(tag)){
      input.setCustomValidity('Endereço indisponível neste exercício. Use: '+allowed.map(address).join(', '));
      input.reportValidity();return false;
    }
    done=true;
    if(!cancel){item.tag=tag;edit();}else{renderEditor();update();}
    return true;
  }
  input.onpointerdown=e=>e.stopPropagation();
  input.onclick=e=>e.stopPropagation();
  input.oninput=()=>input.setCustomValidity('');
  input.onkeydown=e=>{
    e.stopPropagation();
    if(e.key==='Enter'){e.preventDefault();if(finish())focusLD();}
    if(e.key==='Escape'){e.preventDefault();finish(true);focusLD();}
  };
  input.onblur=()=>{if(finish()===false)finish(true);};
  node.append(input);input.focus();input.select();
}
el('inspectLD').onchange=e=>{
  if(running)return;
  const row=s.program[cursor.ri],field=e.target.dataset.field,value=e.target.value;
  if(field==='a'||field==='b'){
    const raw=value.trim().toUpperCase(),parsed=[...ANALOG,...WORDS].includes(raw)?raw:raw===''?NaN:Number(raw.replace(',','.'));
    if(!numericOperand(parsed)){notify('Use AI0–AI2, MW0–MW15 ou um número finito de até 1 bilhão.');inspectLD();return;}
    (cursor.part==='out'?activeOutput(row):cursor.selected)[field]=parsed;
  }
  if(field==='output')activeOutput(row).tag=value;
  if(field==='ms')activeOutput(row).ms=Math.max(50,Math.min(60000,CYCLE*Math.round((Number(value)||2000)/CYCLE)));
  if(field==='contact')cursor.selected.tag=value;
  if(field==='kind')cursor.selected.type=value;
  edit();focusLD();
};


const diagram=el('ladder');
let dragged=null;
const dropGuide=document.createElement('div');
dropGuide.id='dropGuide';
dropGuide.hidden=true;
dropGuide.setAttribute('aria-hidden','true');
document.body.appendChild(dropGuide);

function diagramPoint(node){
  return {ri:Number(node.closest('[data-rung]').dataset.rung),
    bi:Number(node.closest('[data-branch]')?.dataset.branch??0),
    contact:editorContacts[node.dataset.contact]??null};
}
function destination(event){
  const branch=event.target.closest('[data-branch]');
  if(!branch||!diagram.contains(branch))return null;
  const node=event.target.closest('.contact');
  if(!node){
    // O espaço livre do ramo, inclusive o botão +, recebe um contato em série.
    const last=branch.querySelector('.insertLD');
    if(event.target.closest('.localParallel'))return null;
    return {...diagramPoint(last),mode:'end',rect:last.getBoundingClientRect()};
  }
  const p=diagramPoint(node);
  if(p.contact===dragged.contact)return null;
  const rect=node.getBoundingClientRect();
  const horizontal=(event.clientX-rect.left)/rect.width;
  const mode=horizontal<.30?'before':horizontal>.70?'after':event.clientY<rect.top+rect.height/2?'above':'below';
  return {...p,mode,rect};
}
function showDropGuide(target){
  if(!target){dropGuide.hidden=true;return;}
  const {rect,mode}=target;
  const horizontal=mode==='above'||mode==='below';
  const text={before:'Série · antes',after:'Série · depois',above:'Paralelo · acima',below:'Paralelo · abaixo',end:'Fim do ramo'};
  dropGuide.dataset.label=text[mode];
  dropGuide.style.left=(mode==='after'?rect.right-2:rect.left)+'px';
  dropGuide.style.top=(mode==='below'?rect.bottom-2:rect.top)+'px';
  dropGuide.style.width=(horizontal?rect.width:3)+'px';
  dropGuide.style.height=(horizontal?3:rect.height)+'px';
  dropGuide.hidden=false;
}
function endContactDrag(){
  dragged?.node.classList.remove('dragSource');
  dragged=null;dropGuide.hidden=true;
}
function moveContact(target){
  const src=dragged;
  const from=s.program[src.ri]?.branches[src.bi],to=s.program[target.ri]?.branches[target.bi];
  if(!from||!to||target.contact===src.contact)return;
  const origin=positionOf(from,src.contact);
  if(!origin)return;
  origin.sequence.splice(origin.index,1);
  insertContact(to,target.contact,target.mode,src.contact);
  simplifyGroups(from);
  pointAt(target.ri,target.bi,src.contact,'contact');
  edit();focusLD();
}

let pendingDrag=null,swallowClick=false;
const dragBadge=document.createElement('span');
dragBadge.id='dragBadge';dragBadge.hidden=true;dragBadge.setAttribute('aria-hidden','true');document.body.appendChild(dragBadge);
function cancelMove(){
  const pointer=pendingDrag?.pointer;
  pendingDrag=null;dragBadge.hidden=true;endContactDrag();
  if(pointer!==undefined&&diagram.hasPointerCapture(pointer))diagram.releasePointerCapture(pointer);
}
diagram.addEventListener('pointerdown',e=>{
  const node=e.target.closest('.contact');
  if(!node||running||e.button!==0||!e.isPrimary)return;
  swallowClick=false;
  pendingDrag={node,pointer:e.pointerId,x:e.clientX,y:e.clientY};
});
function atPointer(e){
  const node=document.elementFromPoint(e.clientX,e.clientY);
  return node&&diagram.contains(node)?destination({target:node,clientX:e.clientX,clientY:e.clientY}):null;
}
window.addEventListener('pointermove',e=>{
  if(!pendingDrag||pendingDrag.pointer!==e.pointerId)return;
  if(!e.buttons||running||!diagram.contains(pendingDrag.node)){cancelMove();return;}
  if(!dragged){
    if(Math.hypot(e.clientX-pendingDrag.x,e.clientY-pendingDrag.y)<5)return;
    const node=pendingDrag.node,p=diagramPoint(node);
    dragged={...p,node};
    if(e.pointerType!=='mouse')diagram.setPointerCapture(e.pointerId);
    node.classList.add('dragSource');
    const item=dragged.contact;
    dragBadge.textContent=Object.hasOwn(COMPARE,item.type)?item.type+' · '+item.a+' '+COMPARE[item.type]+' '+item.b:address(item.tag)+' · '+(item.type==='NO'?'NA':'NF');
    dragBadge.hidden=false;swallowClick=true;
  }
  e.preventDefault();
  dragBadge.style.transform='translate('+Math.round(e.clientX+12)+'px,'+Math.round(e.clientY+15)+'px)';
  const bounds=diagram.getBoundingClientRect();
  if(e.clientX>=bounds.left&&e.clientX<=bounds.right){
    if(e.clientY>=bounds.top&&e.clientY<bounds.top+20)diagram.scrollTop-=4;
    if(e.clientY<=bounds.bottom&&e.clientY>bounds.bottom-20)diagram.scrollTop+=4;
    const rail=document.elementFromPoint(e.clientX,e.clientY)?.closest('.railScroll');
    if(rail){const r=rail.getBoundingClientRect();if(e.clientX<r.left+15)rail.scrollLeft-=10;else if(e.clientX>r.right-15)rail.scrollLeft+=10;}
  }
  showDropGuide(atPointer(e));
});
window.addEventListener('pointerup',e=>{
  if(pendingDrag?.pointer!==e.pointerId)return;
  try{
    if(dragged&&!running&&diagram.contains(dragged.node)){
      const target=atPointer(e);if(target)moveContact(target);
    }
  }finally{cancelMove();}
});
diagram.addEventListener('click',e=>{
  if(swallowClick){swallowClick=false;e.preventDefault();e.stopImmediatePropagation();}
},true);
diagram.addEventListener('pointerdown',()=>{swallowClick=false;},true);
window.addEventListener('keydown',e=>{if(e.key==='Escape'&&pendingDrag){cancelMove();e.preventDefault();}});
window.addEventListener('pointercancel',cancelMove);
diagram.addEventListener('lostpointercapture',e=>{if(e.target===diagram&&e.pointerType!=='mouse')cancelMove();});
window.addEventListener('blur',cancelMove);


document.addEventListener('keydown',e=>{
  if(running||e.repeat||e.altKey||!(e.ctrlKey||e.metaKey)||e.target.matches('input,select,textarea')||e.target.isContentEditable)return;
  if(!e.target.closest('#ladder,#toolsLD,#inspectLD'))return;
  const key=e.key.toLowerCase();
  if(!['c','v','z'].includes(key)||e.shiftKey)return;
  e.preventDefault();
  if(key==='c'){copyLD();inspectLD();}
  if(key==='v')pasteLD();
  if(key==='z')undoLD();
});
function focusLD(){el('ladder').focus({preventScroll:true});}
document.addEventListener('keydown',e=>{
  if(e.key!=='Delete'||e.repeat||e.ctrlKey||e.altKey||e.metaKey||running||!s.program.length)return;
  if(e.target.matches('input,select,textarea')||e.target.isContentEditable)return;
  if(!e.target.closest('#ladder,#toolsLD,#inspectLD'))return;
  e.preventDefault();
  el('toolsLD').querySelector('[data-tool="del"]').click();
  focusLD();
});

const heldInputs=new Map();
const address=tag=>/^[IQ]\d+$/.test(tag)?tag[0]+Math.floor(Number(tag.slice(1))/8)+'.'+(Number(tag.slice(1))%8):tag;
const momentary=tag=>cfg[id].buttons.some(([key,,toggle])=>key===tag&&!toggle);
function pressInput(tag,source){
  if(!running||!momentary(tag)||heldInputs.has(source))return;
  heldInputs.set(source,tag);
  delete pulses[tag];
  s.inputs[tag]=true;
  tick(s,0);
  update();
}
function releaseInput(source){
  const tag=heldInputs.get(source);
  if(!tag)return;
  heldInputs.delete(source);
  if([...heldInputs.values()].includes(tag))return;
  s.inputs[tag]=false;
  if(running){tick(s,0);update();}
}
function clearHeld(){
  for(const tag of heldInputs.values())s.inputs[tag]=false;
  heldInputs.clear();
}
function releaseAll(){
  if(!heldInputs.size)return;
  clearHeld();if(running){tick(s,0);update();}
}
window.addEventListener('blur',releaseAll);
document.addEventListener('visibilitychange',()=>{if(document.hidden)releaseAll();});
function momentaryButton(target){const b=target.closest('button[data-tag]');return b&&momentary(b.dataset.tag)?b:null;}
document.addEventListener('pointerdown',e=>{
  const b=momentaryButton(e.target);
  if(!b||!running||e.button!==0)return;
  b.setPointerCapture(e.pointerId);
  pressInput(b.dataset.tag,'pointer'+e.pointerId);
});
for(const event of ['pointerup','pointercancel','lostpointercapture']){
  document.addEventListener(event,e=>releaseInput('pointer'+e.pointerId),true);
}
document.addEventListener('keydown',e=>{
  const b=momentaryButton(e.target);
  if(!b||!running||!['Space','Enter'].includes(e.code))return;
  e.preventDefault();if(!e.repeat)pressInput(b.dataset.tag,'key'+e.code);
});
document.addEventListener('keyup',e=>{
  if(heldInputs.has('key'+e.code)){e.preventDefault();releaseInput('key'+e.code);}
});
function makeMap(){
  const rows=Object.entries({...cfg[id].i,...cfg[id].q}).map(([tag,name])=>{
    const control=cfg[id].buttons.find(([key])=>key===tag),kind=control?(control[2]?'Chave':'Segurar'):tag[0]==='I'?'Sensor':'Saída';
    const element=control?'button':'div';
    return '<'+element+' class="mapRow" data-watch="'+tag+'"'+(control?' data-tag="'+tag+'" aria-pressed="false"':'')+'><code>'+address(tag)+'</code><span>'+name+'</span><small>'+kind+'</small><b>0</b></'+element+'>';
  });
  el('mapRows').innerHTML=rows.join('');
}
el('mapRows').addEventListener('click',e=>{
  const b=e.target.closest('button');
  if(b&&!momentary(b.dataset.tag))el('controls').querySelector('[data-tag="'+b.dataset.tag+'"]').click();
});
function syncMap(){
  el('runMap').hidden=!running;
  for(const node of document.querySelectorAll('[data-watch]')){
    const active=on(s,node.dataset.watch);
    if(node.dataset.state===String(+active))continue;
    node.dataset.state=String(+active);
    node.querySelector('b').textContent=active?'1':'0';
    if(node.matches('button'))node.setAttribute('aria-pressed',active);
  }
}


const analogPanel=document.createElement('section');analogPanel.id='analogPanel';
el('controls').after(analogPanel);
function renderAnalogPanel(){
  const names=s.mixer?['Nível · 0–100 L','Referência A','Referência B']:['Nível / canal 0','Canal 1','Canal 2'];
  analogPanel.innerHTML='<div class="analogHeading"><strong>Entradas analógicas</strong><span>0–10 V → 0–30000</span></div>'+
    ANALOG.map((tag,i)=>{
      const measured=Boolean(s.mixer||(id==='tank'&&i===0));
      return '<div class="analogChannel"><label>'+tag+' · '+(id!=='tank'&&!s.mixer&&i===0?'Canal 0':names[i])+'</label><input aria-label="Tensão '+tag+'" data-analog="'+tag+'" type="range" min="0" max="10" step=".01" value="'+s.analog[tag]/3000+'"'+(measured?' disabled':'')+'><output data-raw="'+tag+'"></output></div>';
    }).join('')+
    (s.mixer?'<form id="mixerRecipe"><label>Receita A (L)<input name="a" type="number" min="1" max="99" step="1" value="'+s.mixer.targetA+'" required></label><label>Receita B (L)<input name="b" type="number" min="1" max="99" step="1" value="'+s.mixer.targetB+'" required></label><button>Aplicar receita</button></form><p class="analogHelp">Referências não acionam válvulas. Faça os cálculos e a sequência no Ladder.</p><div id="mixerStatus"></div>':'')+
    '<p class="analogHelp">MOV copia o bruto. Faça a escala nos blocos matemáticos, usando MW0–MW15. Para 100 L: bruto × 100 ÷ 30000.</p><details><summary>Memórias numéricas</summary><div id="wordMonitor">'+WORDS.map(tag=>'<span data-word="'+tag+'"></span>').join('')+'</div></details><output id="numericError" role="status"></output>';
  if(s.mixer)el('mixerRecipe').onsubmit=event=>{
    event.preventDefault();if(running)return;
    const form=event.currentTarget,a=Number(form.elements.a.value),b=Number(form.elements.b.value);
    if(s.level>.00001){notify('Reinicie a planta para trocar a receita com o tanque vazio.');return;}
    if(!Number.isFinite(a)||!Number.isFinite(b)||a<1||b<1||a+b>100){notify('Use quantidades positivas com total máximo de 100 L.');return;}
    s.mixer.targetA=a;s.mixer.targetB=b;sampleAnalog(s);update();
  };
}
analogPanel.addEventListener('input',event=>{
  const tag=event.target.dataset.analog;if(!ANALOG.includes(tag)||s.mixer||(id==='tank'&&tag==='AI0'))return;
  const volts=Number(event.target.value);if(!Number.isFinite(volts))return;
  s.analog[tag]=Math.round(Math.max(0,Math.min(10,volts))*3000);update(false);
});
function updateAnalogPanel(){
  for(const tag of ANALOG){
    const value=s.analog[tag]??0,input=analogPanel.querySelector('[data-analog="'+tag+'"]'),output=analogPanel.querySelector('[data-raw="'+tag+'"]');
    if(input&&document.activeElement!==input)input.value=value/3000;
    if(output)output.textContent=value+' · '+(value/3000).toFixed(2)+' V';
  }
  for(const node of analogPanel.querySelectorAll('[data-word]'))node.textContent=node.dataset.word+' = '+Number((s.words[node.dataset.word]??0).toFixed(3));
  if(s.mixer&&el('mixerStatus')){
    const m=s.mixer;el('mixerStatus').textContent='Tanque: '+s.level.toFixed(1)+' L · Mistura: '+(m.mixedMs/1000).toFixed(1)+' s · Aprovados: '+m.good+'/'+m.batches+(m.last?' · '+m.last:'');
    for(const input of el('mixerRecipe').elements)input.disabled=running;
  }
  if(el('numericError'))el('numericError').textContent=s.errors.join(' ')||(s.mixer?.warning??'');
}

function renderPlantControls(){
  renderAnalogPanel();
  makeMap();
  el('cylinderView').hidden=!s.sorter;
  el('sortFeed').hidden=id!=='sorter';
  const module=cfg[id];
  el('plantTitle').textContent=module.name;
  el('goal').innerHTML='<ol>'+module.commands.map(x=>'<li>'+x+'</li>').join('')+'</ol>';
  el('controls').innerHTML=module.buttons.map(([tag,name,toggle])=>'<button data-tag="'+tag+'"'+(toggle?' data-toggle aria-pressed="false"':'')+(tag==='I1'?' class="stop"':'')+'>'+name+'</button>').join('')+
    (id==='belt'?'<button data-machine="box">Reposicionar caixa</button>':'')+
    (id==='tank'?'<button data-machine="consume" aria-pressed="false">Simular consumo</button>':'');
  el('quickPanel').hidden=true;el('quickPanel').replaceChildren();
  for(const b of el('controls').querySelectorAll('button[data-tag]')){const btn=document.createElement('button');btn.textContent=b.textContent;btn.dataset.tag=b.dataset.tag;btn.onclick=()=>{if(!running||!momentary(b.dataset.tag))b.click();};el('quickPanel').appendChild(btn);}
  el('sceneHint').textContent='Arraste para girar · role para aproximar';
  const repo={...module.i,...module.q};
  el('io').innerHTML=Object.entries(repo).map(([tag,name])=>'<div class="tagrow" data-io="'+tag+'"><span class="led"></span><code>'+address(tag)+'</code><span>'+name+'</span><strong data-value>0</strong></div>').join('');
}
el('sortInsert').onclick=()=>{
  if(id!=='sorter')return;
  putPiece(s,Number(el('sortHeight').value),el('sortMaterial').value);
  sourceInputs();update();
};
function updateSorterPanel(){
  const line=s.sorter,piece=line.piece;
  el('sortCurrent').textContent=piece?'Na esteira · '+sortNames[piece.height-1]+' / '+(piece.material==='metal'?'metal':'plástico'):'Esteira vazia';
  if(piece&&line.bin>=0)el('sortCurrent').textContent=(line.landedMs?'Peça recebida · ':'Descendo pela calha · ')+sortNames[line.bin];
  el('sortQueue').textContent='Na fila · '+line.queue.length;
  el('sortLast').textContent=line.last;
  el('sortFeed').querySelectorAll('.sortBins span').forEach((cell,i)=>{
    cell.querySelector('b').textContent=line.counts[i];
    const tag='I'+(10+i),active=on(s,tag);
    cell.dataset.active=String(+active);
    cell.querySelector('.led').classList.toggle('on',active);
    cell.querySelector('small').textContent=address(tag)+' · '+Number(active);
  });
}
function notify(text){el('results').textContent=text;}
function clearCheck(){notify(openResults);}
function resetProcess(){
  priorPose=null;lastUi="";
  clearHeld();
  const targets=s.mixer?[s.mixer.targetA,s.mixer.targetB]:null;
  s=newState(id,s.program);
  if(targets){[s.mixer.targetA,s.mixer.targetB]=targets;sampleAnalog(s);}
  pulses={};
}
function setRun(value){
  if(value&&!running)el('runMap').open=false;
  priorPose=null;lastUi="";
  clearHeld();
  running=value;
  lastTime=performance.now();
  budget=0;
  if(!value){
    s.elapsed={};s.bits={};s.trace=[];s.unsafe=false;s.errors=[];
    for(const tag of Object.keys(pulses))s.inputs[tag]=false;
    pulses={};
  }
  update();
}
function update(paint=true){
  updateAnalogPanel();
  syncMap();
  el('mode').classList.toggle('live',running);
  el('mode').textContent=running?'RUN':'STOP';
  el('run').disabled=running;
  el('step').disabled=running;
  el('reset').disabled=running;
  el('stop').disabled=!running&&!s.trace.length;
  el('toolsLD').inert=running;el('inspectLD').inert=running;
  el('clear').disabled=running;
  groupPicker.disabled=running;
  el('ladder').setAttribute('aria-readonly',String(running));
  // Keep the scroll container interactive in RUN; only lock editing controls.
  el('ladder').inert=false;
  el('ladder').dataset.running=String(running);
  el('ladder').querySelectorAll('button').forEach(button=>{button.disabled=running;});
  el('ladder').querySelectorAll('.insertLD').forEach(button=>{button.hidden=running;});
  el('ladder').querySelectorAll('.rung').forEach((node,ri)=>{
    const row=s.program[ri];
    const trace=s.trace[ri];
    node.querySelectorAll('.branch').forEach((branch,bi)=>{
      const flow=trace?.branches[bi];
      branch.classList.toggle('power',Boolean(flow?.power));
      branch.querySelectorAll('.contact').forEach((c,i)=>c.classList.toggle('power',Boolean(flow?.contacts[i])));
    });
    node.querySelectorAll('.action').forEach((action,oi)=>{
      const output=rowOutputs(row)[oi],latch=isMemoryCoil(output.type);
      action.classList.toggle('power',Boolean(output.tag&&((latch||NUMERIC.includes(output.type))?trace?.power:on(s,output.tag))));
      const word=action.querySelector('.wordValue');if(word)word.textContent=output.tag?String(Number((s.words[output.tag]??0).toFixed(3))):'';
      const bit=action.querySelector('.memoryValue');
      if(bit)bit.textContent=trace?output.tag+' = '+Number(on(s,output.tag)):'';
      const timer=action.querySelector('.elapsed');
      if(timer)timer.textContent=(s.elapsed[output.tag]??0)+' ms';
    });
  });
  for(const node of el('io').querySelectorAll('[data-io]')){
    const value=on(s,node.dataset.io);
    node.querySelector('.led').classList.toggle('on',value);
    node.querySelector('[data-value]').textContent=value?'1':'0';
  }
  for(const button of el('controls').querySelectorAll('[data-toggle]')){
    button.setAttribute('aria-pressed',on(s,button.dataset.tag));
  }
  el('controls').querySelector('[data-machine="consume"]')?.setAttribute('aria-pressed',s.consume);
  let summary;
  if(id==='fan')summary=s.unsafe?'Falha: Q1 e Q2 simultâneos':on(s,'Q1')?'Partida em estrela':on(s,'Q2')?'Contator triângulo acionado':'Exaustor em espera';
  if(id==='belt')summary=s.inputs.I2?'Caixa no sensor':on(s,'Q0')?'Esteira em movimento':'Esteira parada';
  if(id==='tank')summary='Nível: '+Math.round(s.level)+'%'+(on(s,'Q0')?' · bomba acionada':'');
  if(s.mixer)summary='Nível '+s.level.toFixed(1)+' L · AI0 '+s.analog.AI0+' · Lotes '+s.mixer.good+'/'+s.mixer.batches;
  if(s.sorter){summary=on(s,'Q0')?'Esteira em movimento':'Esteira parada';updateSorterPanel();}
  el('machine').textContent=summary;
  if(paint){if(workshop)workshop.draw();else renderMachine();}
}
function edit(){
  const next=JSON.stringify(s.program);
  if(next!==editorSnapshot){undoStack.push(editorSnapshot);if(undoStack.length>100)undoStack.shift();editorSnapshot=next;}
  s.bits={};s.elapsed={};s.trace=[];s.unsafe=false;s.errors=[];
  renderEditor();persist();clearCheck();update();
}
function sourceInputs(){sampleSensors(s);}
function loadScenario(){
  undoStack=[];editorSnapshot=JSON.stringify(s.program);
  pointAt(0);
  resetProcess();
  sourceInputs();renderPlantControls();renderEditor();persist();clearCheck();update();
}
function cycle(){
  for(const [tag,until] of Object.entries(pulses)){
    if(s.time>=until){s.inputs[tag]=false;delete pulses[tag];}
  }
  tick(s);
}
el('scenario').innerHTML=options(Object.entries(cfg).map(([key,module])=>[key,module.name]),id);
el('scenario').addEventListener('change',e=>{id=e.target.value;running=false;s=newState(id,programFor(id));loadScenario();});
el('run').onclick=()=>setRun(true);
el('stop').onclick=()=>setRun(false);
el('step').onclick=()=>{cycle();update();};
el('reset').onclick=()=>{resetProcess();sourceInputs();update();};

el('clear').onclick=()=>{
  if(s.program.length&&confirm('Apagar o programa deste exercício?')){s.program=[];edit();}
};
el('controls').onclick=e=>{
  const button=e.target.closest('button');
  if(!button)return;
  const {tag,machine}=button.dataset;
  if(tag){
    if(button.hasAttribute('data-toggle'))s.inputs[tag]=!s.inputs[tag];
    else if(!running){s.inputs[tag]=true;pulses[tag]=s.time+150;}
  }
  if(machine==='box'){s.position=0;priorPose=null;}
  if(machine==='consume')s.consume=!s.consume;
  sourceInputs();update();
};
el('test').onclick=()=>{
  const problems=programProblems(s.program);
  if(problems.length){notify(problems.join(' '));return;}
  const results=check(id,s.program);
  const passed=results.filter(result=>result.ok).length;
  el('results').innerHTML='<strong>'+passed+' de '+results.length+' testes passaram</strong><ul class="validation">'+results.map(({ok,label})=>'<li class="'+(ok?'ok':'fail')+'">'+(ok?'Passou':'Falhou')+' · '+label+'</li>').join('')+'</ul>';
};
let lastTime=performance.now(),budget=0,lastUi='',priorPose=null;
function motionPose(){return s.sorter?[s.sorter.slide,s.position,s.sorter.travel,...s.sorter.stroke]:s.mixer?[s.angle,0,s.level,s.mixer.stockA,s.mixer.stockB,s.level?s.mixer.b/s.level:0]:[s.angle,s.position,s.level];}
function loop(now){
  if(running && window.labActive && !document.hidden){
    budget+=Math.min(250,Math.max(0,now-lastTime));
    let scanned=false;
    while(budget>=CYCLE){priorPose=motionPose();cycle();budget-=CYCLE;scanned=true;}
    if(scanned){
      const signature=JSON.stringify([s.analog,s.words,s.errors,s.mixer?.mixedMs,s.mixer?.batches,s.mixer?.last,s.mixer?.warning,s.inputs,s.bits,s.elapsed,s.trace,s.consume,s.unsafe,Math.round(s.level),s.sorter?.counts,s.sorter?.bin,s.sorter?.piece?.height,s.sorter?.queue.length]);
      if(lastUi!==signature){update(false);lastUi=signature;}
    }
    const pose=motionPose();
    if(priorPose&&!(s.sorter&&pose[1]<priorPose[1]))for(let i=0;i<pose.length;i++)pose[i]=priorPose[i]+(pose[i]-priorPose[i])*budget/CYCLE;
    if(workshop)workshop.frame(pose,now);else if(scanned)renderMachine();
  }
  lastTime=now;requestAnimationFrame(loop);
}
const iso=(x,y,z)=>[400+(x-y)*1.10,305+(x+y)*.30-z];
function poly(points,color,stroke){
  ctx.beginPath();
  for(const [i,p] of points.entries())i?ctx.lineTo(...p):ctx.moveTo(...p);
  ctx.closePath();ctx.fillStyle=color;ctx.fill();
  if(stroke){ctx.strokeStyle=stroke;ctx.lineWidth=1;ctx.stroke();}
}
function box(x,y,z,w,d,h,colors){
  const a=iso(x,y,z+h),b=iso(x+w,y,z+h),c=iso(x+w,y+d,z+h),e=iso(x,y+d,z+h);
  poly([e,c,iso(x+w,y+d,z),iso(x,y+d,z)],colors[1],'#355057');
  poly([b,c,iso(x+w,y+d,z),iso(x+w,y,z)],colors[2],'#355057');
  poly([a,b,c,e],colors[0],'#355057');
}
function route(points,color,width=3){
  ctx.beginPath();
  for(const [i,p] of points.entries())i?ctx.lineTo(...p):ctx.moveTo(...p);
  ctx.lineJoin='round';ctx.lineCap='round';ctx.strokeStyle=color;ctx.lineWidth=width;ctx.stroke();
}
function circle(x,y,r,fill,stroke,width=1){
  ctx.beginPath();ctx.arc(x,y,r,0,2*Math.PI);ctx.fillStyle=fill;ctx.fill();
  if(stroke){ctx.lineWidth=width;ctx.strokeStyle=stroke;ctx.stroke();}
}
function label(x,y,txt,color='#22434a',size=16){
  ctx.font='600 '+size+'px Segoe UI, sans-serif';ctx.textAlign='center';ctx.fillStyle=color;ctx.fillText(txt,x,y);
}
const gray=['#c7d6d6','#9bb2b3','#748f95'];
const blue=['#86bfcc','#4c8e9c','#356a7b'];
const orange=['#ffcb74','#e4a04a','#b67d36'];
function fan(){
  box(-123,24,0,105,49,16,gray);
  box(-108,28,16,65,32,54,blue);
  const [x,y]=iso(-64,63,131);
  circle(x,y,77,'#d5e3e3','#45636b',7);
  circle(x,y,66,'#a8c0c4','#829fa4',2);
  ctx.save();ctx.translate(x,y);ctx.rotate(s.angle);
  for(let n=0;n<5;n++){
    ctx.rotate(2*Math.PI/5);
    ctx.beginPath();ctx.moveTo(4,0);ctx.quadraticCurveTo(59,-36,59,-8);ctx.quadraticCurveTo(59,8,7,14);ctx.closePath();
    ctx.fillStyle='#496e78';ctx.fill();
  }
  ctx.restore();circle(x,y,11,'#284d56','#8eaab0',3);
  label(x,y-91,'EXAUSTOR');
  box(122,-27,0,118,53,145,gray);
  const [px,py]=iso(182,26,141);
  label(px,py+24,'PAINEL');
  ['Q0','Q1','Q2'].forEach((tag,i)=>{
    const [a,b]=iso(150+i*30,27,89);
    circle(a,b,10,on(s,tag)?'#299e75':'#607c83','#415c62',2);
    label(a,b+26,tag,'#274148',13);
  });
  if(s.unsafe){circle(px,py+100,9,'#da5152');label(px,py+128,'CONFLITO', '#9c3036');}
}
function belt(){
  for(const x of [-181,-68,45,163])box(x,30,0,18,20,61,gray);
  box(-192,-24,57,390,88,16,blue);
  box(-188,-19,73,382,76,7,['#486972','#38535a','#304750']);
  for(let n=0;n<18;n++){
    const x=-185+((n*22+(s.position*366)%22)%377);
    route([iso(x,-17,81),iso(x,53,81)],'#8ba5ad',2);
  }
  const bx=-181+s.position*333;
  box(bx,-3,81,49,40,39,orange);
  const beam=on(s,'I2')?'#d13d39':'#65bab2';
  box(137,-32,80,20,13,24,gray);box(137,57,80,20,13,24,gray);
  route([iso(147,-18,96),iso(147,57,96)],beam,2);
  const [sx,sy]=iso(148,-32,112);label(sx,sy-6,'SENSOR', '#254850',14);
  box(200,-72,0,13,13,141,gray);
  const [lx,ly]=iso(208,-63,145);
  circle(lx,ly,13,on(s,'Q1')?'#27ac79':'#789b8d','#2d6260',2);
  circle(lx,ly-26,13,on(s,'Q2')?'#ffd34d':'#a09873','#706749',2);
  const [mx,my]=iso(9,73,47);label(mx,my+16,'ESTEIRA');
}
function tank(){
  box(-164,-11,0,125,110,26,blue);
  box(-156,-5,26,109,94,3,s.inputs.I1?gray:blue);
  const [wx,wy]=iso(-103,43,26);label(wx,wy+7,s.inputs.I1?'POÇO SECO':'POÇO');
  box(-21,-13,0,57,48,29,blue);
  const [bx,by]=iso(18,37,30);circle(bx,by,9,on(s,'Q0')?'#28aa76':'#66838b','#3b5961',2);
  label(bx,by+27,'BOMBA','#22434a',14);
  route([iso(-67,-1,48),iso(10,-1,48),iso(10,-1,176),iso(118,-1,176),iso(118,-1,144)],'#54737a',11);
  if(on(s,'Q0')&&!s.inputs.I1)route([iso(-67,-1,48),iso(10,-1,48),iso(10,-1,176),iso(118,-1,176),iso(118,-1,144)],'#57c5e5',4);
  box(72,-23,0,126,122,123,['#e5eff1','#c1d3d7','#a7bfc6']);
  const z=10+s.level*1.04;
  const a=iso(72,99,z),b=iso(198,99,z);
  poly([a,b,iso(198,99,7),iso(72,99,7)],'#73c4d9');
  poly([b,iso(198,-23,z),iso(198,-23,7),iso(198,99,7)],'#4ca5c1');
  for(const [level,tag] of [[25,'I2'],[80,'I3']]){
    const [x,y]=iso(197,103,10+level*1.04);circle(x,y,6,on(s,tag)?'#16815e':'#7d989f');label(x+34,y+4,level+'%','#254850',13);
  }
  const [tx,ty]=iso(137,99,118);label(tx,ty+11,'NÍVEL');
  if(on(s,'Q1')){circle(664,113,9,'#d54949');label(664,141,'ALARME','#9b3533',14);}
}
function drawSorterPlan(){
  ctx.fillStyle='#22272d';ctx.fillRect(0,0,840,420);
  const X=p=>46+630*p;
  const beltEnd=X(finalRelease)-10,binEnd=X(finalRelease+finalChuteLength/sortBeltLength);
  ctx.fillStyle='#637d75';ctx.fillRect(beltEnd,134,binEnd-beltEnd+24,115);
  ctx.fillStyle='#2d4441';ctx.fillRect(binEnd-18,140,39,103);
  label(binEnd,270,'Final','#e3eae1',15);
  ctx.fillStyle='#525e65';ctx.fillRect(26,143,beltEnd-26,94);
  ctx.fillStyle='#353e44';ctx.fillRect(30,148,beltEnd-30,82);
  for(let x=33+(s.sorter.travel*630)%24;x<beltEnd-2;x+=24){ctx.fillStyle='#556269';ctx.fillRect(x,149,2,80);}
  const led=tag=>on(s,tag)?'#7cf0a5':'#738089';
  circle(binEnd,235,6,led('I13'));
  for(const [i,p] of heightStations.entries()){
    const x=X(p),tag='I'+(2+i);
    route([[x,150],[x,230]],on(s,tag)?'#85efa7':'#549095',2);
    for(const y of [144,233]){ctx.fillStyle='#c39551';ctx.fillRect(x-6,y-3,12,6);}
    circle(x,144,4,led(tag));label(x,126,address(tag),'#f2d5ac',14);
  }
  for(const [p,t,n] of [[sortCapAt,'I5','Cap.'],[sortIndAt,'I6','Ind.']]){
    circle(X(p),153,9,led(t));label(X(p),126,n,'#ebdbc9',15);
  }
  sortStations.forEach((p,i)=>{
    const x=X(p),colors=['#81b2ca','#e1bc70','#bda0d0'];
    const scaleX=630/sortBeltLength,rodX=x+guide.x1*scaleX;
    const extension=pistonTravel*s.sorter.stroke[i];
    const tipY=190+80*(guide.z1+extension);
    ctx.fillStyle=colors[i];ctx.fillRect(rodX-12,67,24,62);
    ctx.fillStyle='#a7b5ba';ctx.fillRect(rodX-4,129,8,tipY-129);
    route([[x+guide.x0*scaleX,190+80*(guide.z0+extension)],[rodX,tipY]],colors[i],5);
    ctx.fillStyle=colors[i];ctx.fillRect(x-35,235,70,106);
    label(x,363,sortNames[i],'#eee',16);circle(x+25,328,7,led('I'+(10+i)));
    circle(rodX,80,5,on(s,'Q'+(i+1))?'#61cafa':'#53606b');
    if(i===2)circle(rodX,95,5,on(s,'Q4')?'#ffb64f':'#53606b');
  });
  const piece=s.sorter.piece;
  if(piece){
    ctx.fillStyle=piece.material==='metal'?'#c0cbd1':'#f3a158';
    const centerY=190+80*chuteEnd*s.sorter.slide;
    ctx.fillRect(X(s.position)-14,centerY-14,28,28);
  }
}
function renderMachine(){
  if(s.sorter){drawSorterPlan();return;}
  ctx.clearRect(0,0,840,420);
  ctx.fillStyle='#e4efee';ctx.fillRect(0,0,840,420);
  poly([[47,309],[409,204],[795,313],[436,419]],'#cadfdf');
  box(-220,-135,-13,458,270,13,['#dce8e5','#acc5c6','#96b3b6']);
  for(let x=-200;x<=220;x+=40)route([iso(x,-134,1),iso(x,134,1)],'#cadcdb',1);
  for(let y=-120;y<=120;y+=40)route([iso(-219,y,1),iso(237,y,1)],'#cadcdb',1);
  if(id==='fan')fan();
  if(id==='belt')belt();
  if(id==='tank'||s.mixer)tank();
}

// Geometria em coordenadas de mundo. Um único buffer reúne as faces de cada planta.
function createWorkshop(canvas3d){
  const gl=canvas3d.getContext('webgl',{alpha:false,antialias:true,preserveDrawingBuffer:false});
  let program,buffer,u;

  const shadowSize=1024;
  let shadowTarget,shadowMap,shadowStamp='',machineStart=0;
  function prepareShadow(){
    const target=gl.createFramebuffer(),tex=gl.createTexture(),depth=gl.createRenderbuffer();
    gl.bindTexture(gl.TEXTURE_2D,tex);
    gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA,shadowSize,shadowSize,0,gl.RGBA,gl.UNSIGNED_BYTE,null);
    gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MIN_FILTER,gl.NEAREST);gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MAG_FILTER,gl.NEAREST);
    for(const axis of [gl.TEXTURE_WRAP_S,gl.TEXTURE_WRAP_T])gl.texParameteri(gl.TEXTURE_2D,axis,gl.CLAMP_TO_EDGE);
    gl.bindRenderbuffer(gl.RENDERBUFFER,depth);
    gl.renderbufferStorage(gl.RENDERBUFFER,gl.DEPTH_COMPONENT16,shadowSize,shadowSize);
    gl.bindFramebuffer(gl.FRAMEBUFFER,target);
    gl.framebufferTexture2D(gl.FRAMEBUFFER,gl.COLOR_ATTACHMENT0,gl.TEXTURE_2D,tex,0);
    gl.framebufferRenderbuffer(gl.FRAMEBUFFER,gl.DEPTH_ATTACHMENT,gl.RENDERBUFFER,depth);
    if(gl.checkFramebufferStatus(gl.FRAMEBUFFER)===gl.FRAMEBUFFER_COMPLETE){shadowTarget=target;shadowMap=tex;}
    gl.bindFramebuffer(gl.FRAMEBUFFER,null);gl.bindTexture(gl.TEXTURE_2D,null);
  }
  function updateShadows(pose,key){
    // A câmera pode orbitar sem recalcular a projeção da luz.
    const stamp=key+'|'+(s.sorter?.stroke.join(',')??'')+'|'+Math.round(pose[0]*3)+'|'+Math.round(pose[1]*25)+'|'+Math.round(pose[2]);
    if(!shadowTarget||stamp===shadowStamp)return;
    shadowStamp=stamp;
    gl.bindTexture(gl.TEXTURE_2D,null);
    gl.bindFramebuffer(gl.FRAMEBUFFER,shadowTarget);
    gl.viewport(0,0,shadowSize,shadowSize);gl.clearColor(1,1,1,1);gl.clear(gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT);
    gl.uniform1i(u.baking,1);
    gl.drawArrays(gl.TRIANGLES,machineStart,count-machineStart);
    gl.uniform1i(u.baking,0);
    gl.bindFramebuffer(gl.FRAMEBUFFER,null);gl.bindTexture(gl.TEXTURE_2D,shadowMap);
  }

  if(gl){
  const vertex=`attribute vec3 pos,normal,color;\nattribute float objectId,part;\nuniform mediump vec3 eye;\nuniform vec3 right,up,forward,motion,pistons;\nuniform float zoom,aspect;\nvarying mediump vec3 N,C,W;\nvarying mediump float Id;\nuniform bool baking;\nvec3 lampSpace(vec3 p){\n  vec3 q=p-vec3(0.,1.35,0.);\n  return vec3(dot(q,vec3(.776,0.,.631))*.19,dot(q,vec3(.438,.719,-.539))*.23,-dot(q,vec3(-.453,.697,.558))*.16);\n}\nvoid main(){\n vec3 p=pos,n=normal;\n if(part==1.){\n   float a=motion.x;mat2 r=mat2(cos(a),sin(a),-sin(a),cos(a));\n   p.xy=vec2(-1.,1.99)+r*(p.xy-vec2(-1.,1.99));n.xy=r*n.xy;\n }else if(part==2.)p.x+=motion.y*4.94;\n else if(part==3.)p.x+=mod(motion.y*4.7,.238);\n else if(part==4.)p.y=.23+(p.y-.23)*(.07+2.42*motion.z*.01);\n else if(part==5.)p.y=3.+(p.y-3.)*(2.70-2.42*motion.z*.01)/2.70;\n if(part==6.){p.x+=7.10*motion.y;float endT=clamp((7.10*motion.y-${(finalRelease*sortBeltLength).toFixed(4)})/${finalChuteLength},0.,1.);p.y-=.50*min(endT/.78,1.)+.432*pow(max((endT-.78)/.22,0.),2.);p.z+=1.75*motion.x;float z=1.75*motion.x;p.y-=.40*clamp((z-${descentStart})/(1.55-${descentStart}),0.,1.)+.52*pow(clamp((z-1.55)/.20,0.,1.),2.);}\n else if(part==7.)p.x+=mod(motion.z*7.10,.24);\n else if(part==8.)p.z+=pistons.x*${pistonTravel};\n else if(part==9.)p.z+=pistons.y*${pistonTravel};\n else if(part==10.)p.z+=pistons.z*${pistonTravel};\n else if(part>=11.&&part<=13.){float stroke=part==11.?pistons.x:(part==12.?pistons.y:pistons.z);p.z+=clamp((p.z+.77)/.20,0.,1.)*stroke*${pistonTravel};}\n if(part==14.){float a=motion.x;mat2 r=mat2(cos(a),sin(a),-sin(a),cos(a));p.xz=r*p.xz;n.xz=r*n.xz;}\n else if(part==15.)p.y=.83+(p.y-.83)*max(.001,2.47*motion.z*.01);\n else if(part==16.)p.y=.65+(p.y-.65)*max(.001,2.0*pistons.x*.01);\n else if(part==17.)p.y=.65+(p.y-.65)*max(.001,2.0*pistons.y*.01);\n else if(part==18.)p.y=3.45+(p.y-3.45)*(2.62-2.47*motion.z*.01)/2.60;\n vec3 v=p-eye;float d=dot(v,forward);\n gl_Position=vec4(dot(v,right)*zoom/aspect,dot(v,up)*zoom,1.002*d-.2002,d);\n if(baking)gl_Position=vec4(lampSpace(p),1.);\n N=n;C=color;if(part==15.)C=mix(vec3(.16,.50,.57),vec3(.81,.64,.21),pistons.z);W=p;Id=objectId;\n}`;
  const fragment="precision highp float;\nvarying mediump vec3 N,C,W;\nvarying mediump float Id;\nuniform mediump vec3 eye;\nuniform bool picking;\nuniform float station;\nuniform sampler2D shadowTex;\nuniform bool useShadow,baking;\nvec3 lampSpace(vec3 p){\n  vec3 q=p-vec3(0.,1.35,0.);\n  return vec3(dot(q,vec3(.776,0.,.631))*.19,dot(q,vec3(.438,.719,-.539))*.23,-dot(q,vec3(-.453,.697,.558))*.16);\n}\nfloat visibility(vec3 pos,float ndl){\n  if(!useShadow)return 1.;\n  vec3 uvz=lampSpace(pos)*.5+.5;\n  if(min(uvz.x,uvz.y)<.003||max(uvz.x,uvz.y)>.997)return 1.;\n  float lit=0.;\n  for(int j=-1;j<=1;j++)for(int i=-1;i<=1;i++){\n    vec2 code=texture2D(shadowTex,uvz.xy+vec2(float(i),float(j))*.0015).rg;\n    lit+=step(uvz.z-.0014-.001*(1.-ndl),code.x+code.y/255.);\n  }\n  return .32+.68*lit/9.;\n}\nfloat shade(vec2 p,vec2 center,vec2 size){\n  vec2 delta=(p-center)/size;\n  return exp(-dot(delta,delta)*2.0);\n}\nvoid main(){\n  if(baking){float depth=gl_FragCoord.z;gl_FragColor=vec4(floor(depth*255.)/255.,fract(depth*255.),0.,1.);return;}\n  if(picking){gl_FragColor=vec4(Id/255.,0.,0.,1.);return;}\n  vec3 n=normalize(N), view=normalize(eye-W);\n  if(dot(n,view)<0.)n=-n;\n  vec3 key=normalize(vec3(-.65,1.,.8)), rim=normalize(vec3(.8,.7,-.9));\n  float diffuse=max(dot(n,key),0.);float vis=visibility(W,diffuse);\n  float edge=pow(1.-max(dot(n,view),0.),3.);\n  vec3 reflected=reflect(-view,n);\n  float strip=pow(max(0.,1.-abs(reflected.y-.64)*2.8),7.);\n  float metal=1.-smoothstep(.08,.31,max(C.r,max(C.g,C.b))-min(C.r,min(C.g,C.b)));\n  vec3 light=vec3(.34,.38,.46)+diffuse*vis*vec3(.87,.81,.74)+max(dot(n,rim),0.)*vec3(.27,.18,.18);\n  vec3 rgb=C*light+vec3(.81,.85,.9)*(strip*.14*metal+pow(max(dot(n,normalize(key+view)),0.),48.)*.31);\n  vec3 natural=C;\n  float brushed=step(.22,W.y)*step(abs(W.z),2.1)*step(abs(W.x),4.4)*(sin(W.y*180.+sin(W.x*13.)*.7)*.5+.5)*.009;\n  rgb+=metal*(vec3(.74,.82,.91)*pow(max(reflected.y,0.),5.)*.20+brushed)*vis;\n  float card=1.-smoothstep(.01,.08,distance(natural,vec3(.733,.537,.333)));\n  rgb*=1.+card*.035*sin(74.*W.y+4.*W.x);\n  rgb+=edge*vec3(.075,.067,.084);\n  if(W.y>-.26 && W.y<.032){\n    vec2 p=W.xz;\n    float shadow=shade(p,vec2(2.83,-.76),vec2(1.27,.87));\n    if(station<.5)shadow+=shade(p,vec2(-.53,-.57),vec2(1.87,.94));\n    else if(station<1.5)shadow+=shade(p,vec2(-.53,-.29),vec2(3.35,1.1));\n    else shadow+=shade(p,vec2(.80,-.54),vec2(1.67,1.53))+shade(p,vec2(-2.28,.07),vec2(1.3,.87));\n    rgb*=1.-.32*clamp(shadow,0.,1.);\n  }\n  if(W.y>.24 && C.b>C.r*1.9 && C.g>C.r*1.9){\n    float ripple=sin(14.*W.x+8.*W.z+9.*W.y)*sin(9.*W.z-6.*W.x);\n    float reflection=pow(1.-max(dot(n,view),0.),2.);rgb+=vec3(.06,.12,.15)*reflection+vec3(.003,.012,.016)*ripple;\n  }\n  gl_FragColor=vec4(clamp(rgb,0.,1.),1.);\n}";
  function shader(type,src){const sh=gl.createShader(type);gl.shaderSource(sh,src);gl.compileShader(sh);if(!gl.getShaderParameter(sh,gl.COMPILE_STATUS))throw Error(gl.getShaderInfoLog(sh));return sh;}
  program=gl.createProgram();
  gl.attachShader(program,shader(gl.VERTEX_SHADER,vertex));gl.attachShader(program,shader(gl.FRAGMENT_SHADER,fragment));
  gl.linkProgram(program);if(!gl.getProgramParameter(program,gl.LINK_STATUS))throw Error(gl.getProgramInfoLog(program));
  gl.useProgram(program);gl.enable(gl.DEPTH_TEST);
  buffer=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,buffer);
  for(const [name,size,offset] of [['pos',3,0],['normal',3,3],['color',3,6],['objectId',1,9],['part',1,10]]){
    const a=gl.getAttribLocation(program,name);gl.enableVertexAttribArray(a);gl.vertexAttribPointer(a,size,gl.FLOAT,false,44,offset*4);
  }
  u=Object.fromEntries(['eye','right','up','forward','zoom','aspect','picking','station','motion','pistons','baking','useShadow','shadowTex'].map(k=>[k,gl.getUniformLocation(program,k)]));
    prepareShadow();gl.uniform1i(u.useShadow,shadowTarget?1:0);gl.uniform1i(u.shadowTex,0);
  }
  const sub=(a,b)=>a.map((v,i)=>v-b[i]),add=(a,b)=>a.map((v,i)=>v+b[i]),scale=(a,n)=>a.map(v=>v*n);
  const dot=(a,b)=>a.reduce((sum,n,i)=>sum+n*b[i],0);
  const cross=(a,b)=>[a[1]*b[2]-a[2]*b[1],a[2]*b[0]-a[0]*b[2],a[0]*b[1]-a[1]*b[0]];
  const unit=a=>scale(a,1/(Math.hypot(...a)||1));
  const tau=Math.PI*2,cache=new Map();
  let verts=[],anchors=[],count=0,lastKey='',lastPlant='',yaw=.39,pitch=.33,distance=9.35,eye,right,up,forward,actions=[];
  let focus=[0,1.28,0];
  const lens=2.23;
  const steel='#abb9bc',dark='#344956',black='#202d33',light='#4a5058',orange='#f99d32',teal='#bb303d',yellow='#f9bd39';
  function rgb(hex){if(!cache.has(hex))cache.set(hex,[1,3,5].map(k=>parseInt(hex.slice(k,k+2),16)/255));return cache.get(hex);}
  let part=0;
  function face(a,b,c,color,id=0,d=null){
    const n=unit(cross(sub(b,a),sub(c,a))),col=rgb(color);
    for(const p of d?[a,b,c,a,c,d]:[a,b,c])verts.push(...p,...n,...col,id,part);
  }
  function box(x,y,z,w,h,d,color,hit=0){
    const X=x+w/2,L=x-w/2,Y=y+h,Z=z+d/2,B=z-d/2;
    const a=[L,y,B],b=[X,y,B],c=[X,y,Z],e=[L,y,Z],A=[L,Y,B],H=[X,Y,B],C=[X,Y,Z],E=[L,Y,Z];
    face(E,C,H,color,hit,A);face(e,c,C,color,hit,E);face(b,a,A,color,hit,H);face(c,b,H,color,hit,C);face(a,e,E,color,hit,A);face(a,b,c,color,hit,e);
  }
  function tube(a,b,r,color,n=16,hit=0,r2=r){
    const axis=unit(sub(b,a)),v=unit(cross(axis,Math.abs(axis[1])>.9?[1,0,0]:[0,1,0])),w=cross(axis,v);
    const radial=i=>add(scale(v,Math.cos(i*tau/n)),scale(w,Math.sin(i*tau/n)));
    let prev=radial(0);
    for(let i=1;i<=n;i++){
      const next=radial(i),p=add(a,scale(prev,r)),q=add(a,scale(next,r)),P=add(b,scale(prev,r2)),Q=add(b,scale(next,r2));
      const col=rgb(color);
      for(const [point,normal] of [[p,prev],[q,next],[Q,next],[p,prev],[Q,next],[P,prev]])verts.push(...point,...normal,...col,hit,part);
      face(a,q,p,color,hit);face(b,P,Q,color,hit);prev=next;
    }
  }
  function pipe(points,r,color,hit=0){for(let i=1;i<points.length;i++)tube(points[i-1],points[i],r,color,12,hit);}

  // Torneamento em torno do eixo Z. As normais acompanham o perfil da chapa.
  function turned(x,y,profile,finish,segments=48,hit=0){
    const col=rgb(finish);
    const normals=profile.map(([r,z],i)=>{
      const prev=profile[Math.max(0,i-1)],next=profile[Math.min(profile.length-1,i+1)];
      const dz=next[1]-prev[1],dr=next[0]-prev[0],len=Math.hypot(dz,dr)||1;
      return [dz/len,-dr/len];
    });
    for(let i=1;i<profile.length;i++)for(let j=0;j<segments;j++){
      for(const [k,step] of [[i-1,j],[i-1,j+1],[i,j+1],[i-1,j],[i,j+1],[i,j]]){
        const [r,z]=profile[k],a=tau*step/segments,c=Math.cos(a),sn=Math.sin(a);
        verts.push(x+r*c,y+r*sn,z,normals[k][0]*c,normals[k][0]*sn,normals[k][1],...col,hit,part);
      }
    }
  }
  // Caminho de tubos com curvas tangentes entre os trechos retos.
  function bentPipe(points,r,finish,hit=0){
    const path=[points[0]];
    for(let i=1;i<points.length-1;i++){
      const a=points[i-1],b=points[i],c=points[i+1];
      const ab=sub(a,b),cb=sub(c,b),cut=Math.min(r*2.5,Math.hypot(...ab)*.38,Math.hypot(...cb)*.38);
      const start=add(b,scale(unit(ab),cut)),end=add(b,scale(unit(cb),cut));
      for(let j=0;j<=5;j++){
        const t=j/5,k=1-t;
        path.push(start.map((n,axis)=>k*k*n+2*k*t*b[axis]+t*t*end[axis]));
      }
    }
    path.push(points[points.length-1]);pipe(path,r,finish,hit);
  }
  function foot(x,z,height=.15){
    tube([x,.015,z],[x,.064,z],.119,'#262a2c',16);
    tube([x,.065,z],[x,height,z],.038,steel,10);
    tube([x,height-.044,z],[x,height-.012,z],.069,'#bac2c4',6);
  }
  function ring(x,y,z,r,thick,color,n=48){
    // Frente e lateral do aro com furo passante.
    const point=(i,rad,d)=>[x+Math.cos(i*tau/n)*rad,y+Math.sin(i*tau/n)*rad,z+d];
    for(let i=0;i<n;i++){const j=i+1;
      face(point(i,r,0),point(j,r,0),point(j,r,thick),color,0,point(i,r,thick));
      face(point(i,r,thick),point(j,r,thick),point(j,r-.038,thick),color,0,point(i,r-.038,thick));
      face(point(j,r-.038,0),point(i,r-.038,0),point(i,r-.038,thick),color,0,point(j,r-.038,thick));
    }
  }
  function base(){
    
    // Galpão e infraestrutura ao redor da bancada.
    box(0,-.20,-8.5,26,6.5,.20,'#4b515c');
    box(-12.8,-.20,0,.20,6.5,17,'#545b64');
    box(0,-.20,-8.34,26,1.16,.06,'#32383f');
    for(let x=-12;x<=12;x+=3){
      box(x,.0,-8.20,.14,6.1,.17,'#69747f');
      box(x+1.47,2.72,-8.35,2.68,2.12,.10,'#c8dbeb');
      for(const dy of [2.72,3.75,4.83])box(x+1.47,dy,-8.27,2.73,.055,.08,steel);
      box(x+1.47,2.75,-8.26,.055,2.07,.08,steel);
    }
    for(const h of [1.36,1.53])pipe([[-12.5,h,-8.05],[12.5,h,-8.05]],.043,'#688587');
    for(const x of [-9,-3,3,9]){
      box(x,4.99,-8.03,3.9,.15,.22,dark);box(x,5.015,-7.903,3.69,.07,.018,'#eaf4ff');
      pipe([[x-1.14,5.47,-8.12],[x,6.34,-8.12],[x+1.14,5.47,-8.12]],.042,steel);
    }
    box(0,1.17,-8.27,26,.066,.06,'#b43440');
    box(0,5.33,-8.14,26,.20,.28,dark);

    box(0,-.29,0,80,.08,80,'#58616c');
    for(let i=-18;i<=18;i+=2){box(i,-.208,0,.013,.002,38,'#525a63');box(0,-.207,i,38,.002,.013,'#525a63');}
    box(.07,-.204,.12,8.76,.025,4.65,'#48515b');
    box(0,-.18,0,8.7,.14,4.55,dark);box(0,-.04,0,8.66,.05,4.51,'#818893');
    for(let x=-3.94;x<4.1;x+=.36){box(x,.012,2.15,.21,.008,.105,yellow);box(x+.18,.012,2.15,.13,.008,.105,black);}
  }
  function mark(point,text,action){anchors.push({point,text,action});}
  function command(name){actions.push(name);return actions.length;}
  function cabinet(x,z){
    box(x,.02,z,1.48,.15,.87,dark);box(x,.17,z,1.42,1.98,.75,light);
    box(x,.24,z+.389,1.28,1.8,.034,'#292d35');box(x,.265,z+.42,1.23,1.75,.035,'#65707a');
    box(x+.48,.86,z+.46,.055,.32,.075,black);
    box(x,1.58,z+.461,.91,.26,.045,dark);
    for(let i=0;i<3;i++){const tag='Q'+i;const onColor=['#62eeaf','#ffce4a','#64c6fb'][i];
      tube([x-.28+i*.28,1.71,z+.48],[x-.28+i*.28,1.71,z+.52],.072,on(s,tag)?onColor:'#637675',16);
    }
    for(let i=0;i<7;i++)box(x,.43+i*.055,z+.452,.62,.017,.01,dark);
    for(let i=0;i<4;i++)tube([x+(i%2?.55:-.55),i<2?.33:1.96,z+.452],[x+(i%2?.55:-.55),i<2?.33:1.96,z+.47],.026,steel,8);
    box(x,2.02,z+.447,1.2,.036,.015,'#e2454d');
    for(const side of [-1,1]){
      box(x+side*.67,.29,z+.397,.035,1.65,.035,dark);
      box(x+side*.56,.04,z+.43,.21,.045,.12,steel);
    }

    // Dobradiças, lingueta e pictograma na porta do quadro.
    for(const H of [.55,1.78]){
      box(x-.622,H,z+.445,.086,.16,.045,'#263238');
      tube([x-.647,H-.024,z+.47],[x-.647,H+.186,z+.47],.026,steel,12);
    }
    box(x+.49,.995,z+.466,.10,.11,.047,'#a3a6a5');
    const tagZ=z+.450;
    face([x-.54,.965,tagZ],[x-.30,.965,tagZ],[x-.42,1.155,tagZ],'#f1c049');
    face([x-.417,1.126,tagZ+.003],[x-.463,1.046,tagZ+.003],[x-.40,1.058,tagZ+.003],'#242424');
    face([x-.438,1.063,tagZ+.004],[x-.39,1.078,tagZ+.004],[x-.432,.993,tagZ+.004],'#242424');
    const keys=cfg[id].buttons;
    keys.forEach(([tag,title],i)=>{
      const X=x+(i-(keys.length-1)/2)*.40,Y=1.30,Z=z+.52,h=command(tag);
      tube([X,Y,Z-.06],[X,Y,Z],.125,dark,20,h);
      tube([X,Y,Z],[X,Y,Z+(on(s,tag)?.025:.087)],.092,['#24bd83','#e44d45','#ffb43f'][i],20,h);
    });
    mark([x,2.24,z+.1],'Painel de comando','panel');
  }
  function fanModel(){
    const x=-1,y=1.99;
    for(const dx of [-.94,.94]){
      box(x+dx,.01,0,.42,.13,1.5,dark);box(x+dx,.14,-.14,.16,1.83,.20,teal);
      pipe([[x+dx,.19,.55],[x+dx,1.21,-.1]],.065,steel);
    }
    ring(x,y,-.48,1.42,.84,teal);ring(x,y,.36,1.45,.12,steel);

    turned(x,y,[[1.34,.34],[1.36,.42],[1.39,.49],[1.445,.53],[1.475,.506],[1.48,.47],[1.45,.40]],'#b63239',72);
    // Berço, coxins de borracha e caixa de ligação do motor.
    for(const dx of [-.94,.94])for(const dz of [-.56,.56]){
      tube([x+dx,.145,dz],[x+dx,.19,dz],.104,'#303236',16);
      tube([x+dx,.19,dz],[x+dx,.22,dz],.072,steel,6);
    }
    for(let i=0;i<4;i++){
      const a=(i+.5)*tau/4;
      pipe([[x+.4*Math.cos(a),y+.4*Math.sin(a),-.74],[x+1.33*Math.cos(a),y+1.33*Math.sin(a),-.45]],.056,dark);
    }
    box(x,y+.39,-.78,.43,.24,.43,'#39444a');
    bentPipe([[x+.2,y+.47,-.80],[x+.46,y+.47,-.80],[x+.98,y-.08,-.69],[x+.98,.22,-.69],[x+.98,.14,-1.34]],.035,'#22272a');
    // Reforços da carcaça e flange aparafusada.
    for(const depth of [-.41,-.18,.08])ring(x,y,depth,1.445,.045,'#a52e38');
    for(let i=0;i<16;i++){
      const angle=i*tau/16,X=x+1.421*Math.cos(angle),Y=y+1.421*Math.sin(angle);
      tube([X,Y,.477],[X,Y,.502],.035,'#dce1e3',6);
    }
    for(const depth of [-1.01,-.91,-.81,-.71,-.61])tube([x,y,depth],[x,y,depth+.028],.49,steel,28);
    tube([x,y,-1.08],[x,y,-.23],.46,dark,28);
    part=1;
    for(let n=0;n<7;n++){
      const angle=n*tau/7;
      const p=(r,a,z)=>[x+r*Math.cos(angle+a),y+r*Math.sin(angle+a),z];
      // Superfície abaulada com torção gradual da raiz até a ponta.
      const blade=(t,v)=>{
        const r=.235+1.095*t;
        const half=.125+.185*Math.sin(Math.PI*t*.86);
        const sweep=-.23+.59*t*t;
        const twist=(.18-.07*t)*v;
        const crown=.09*(1.-v*v)*Math.sin(.28+2.1*t);
        return p(r,sweep+v*half,.006+twist+crown);
      };
      for(let i=0;i<10;i++)for(let j=0;j<4;j++){
        const t=i/10,T=(i+1)/10,v=-1+j*.5,V=v+.5;
        for(const [radius,width] of [[t,v],[T,v],[T,V],[t,v],[T,V],[t,V]]){
          const pos=blade(radius,width);
          const normal=unit(cross(sub(blade(radius+.002,width),pos),sub(blade(radius,width+.002),pos)));
          verts.push(...pos,...normal,...rgb('#b9c5cb'),0,part);
        }
        if(j===3){
          const a=blade(t,V),b=blade(T,V);
          face(a,b,add(b,[0,0,-.017]),'#64747d',0,add(a,[0,0,-.017]));
        }
      }

    }
    part=0;
    turned(x,y,[[.34,-.09],[.35,.035],[.30,.15],[.205,.243],[.10,.285],[.001,.298]],'#77818a',48);
    for(const r of [.41,.56,.72,.89,1.06,1.23,1.37])turned(x,y,[[r-.010,.426],[r,.437],[r+.012,.426],[r,.414],[r-.010,.426]],'#444e55',48);
    for(let k=0;k<12;k++){const a=k*tau/12;pipe([[x+.28*Math.cos(a),y+.28*Math.sin(a),.40],[x+1.41*Math.cos(a),y+1.41*Math.sin(a),.40]],.013,dark);}
    pipe([[x,.11,-.70],[x,.11,-1.35],[2.53,.11,-1.35],[2.53,.32,-.90]],.053,dark);
    cabinet(2.59,-.58);mark([x,3.47,0],'Exaustor','fanInfo');
  }
  function beltModel(){
    for(const x of [-2.9,-.6,1.35])for(const z of [-.50,.50]){
      box(x,.015,z,.33,.09,.33,dark);box(x,.105,z,.11,.94,.11,steel);
    }
    box(-.72,.81,0,5.55,.20,1.34,teal);box(-.72,1.03,0,5.53,.09,1.16,black);
    for(const z of [-.66,.66])box(-.72,.96,z,5.68,.17,.095,steel);

    // Mancais de rolamento, eixos e esticadores nas duas pontas.
    for(const X of [-3.43,2.01])for(const direction of [-1,1]){
      const Z=direction*.70;
      box(X,.83,Z,.37,.095,.18,'#354850');
      tube([X,.99,Z-direction*.055],[X,.99,Z+direction*.066],.135,'#46636a',20);
      tube([X,.99,Z+direction*.068],[X,.99,Z+direction*.095],.088,'#9ea8a8',20);
      tube([X,.99,Z+direction*.095],[X,.99,Z+direction*.13],.051,'#455057',6);
    }
    for(const X of [-2.9,-.6,1.35])for(const Z of [-.50,.50])foot(X,Z,.14);
    // Redutor com carcaça nervurada acoplado ao tambor de tração.
    box(1.98,.70,.79,.44,.33,.26,'#4d5860');
    for(const X of [1.82,2.14])for(const Y of [.76,.96])
      tube([X,Y,.922],[X,Y,.947],.024,steel,6);
    turned(1.8,.68,[[.18,1.23],[.23,1.26],[.22,1.34],[.17,1.38],[.015,1.39]],'#424d53',28);
    part=3;
    for(let n=0;n<23;n++){
      const x=-3.42+n*.238;
      box(x,1.12,0,.024,.018,1.13,'#69787a');
    }
    part=0;
    for(const x of [-3.47,2.03])tube([x,.984,-.65],[x,.984,.67],.144,steel,22);
    tube([1.8,.68,.66],[1.8,.68,1.25],.25,teal,20);
    for(let n=0;n<6;n++)tube([1.8,.68,.73+n*.075],[1.8,.68,.755+n*.075],.27,dark,20);
    for(const Z of [-.67,.67]){
      for(const X of [-3.0,-1.4,.2,1.6]){
        box(X,.99,Z,.065,.43,.067,dark);
        tube([X,.87,Z],[X,.87,Z+Math.sign(Z)*.035],.046,steel,6);
      }
      pipe([[-3.03,1.40,Z],[1.65,1.40,Z]],.032,steel);
      pipe([[-2.9,.24,Z*.75],[-.6,.80,Z*.75],[1.35,.24,Z*.75]],.03,dark);
    }
    part=2;
    const x=-3.10,h=command('box');
    box(x,1.144,0,.79,.67,.70,'#bb8955',h);
    box(x,1.146,.352,.14,.67,.006,'#cfa46d',h);
    box(x,1.146,-.352,.14,.67,.006,'#cfa46d',h);box(x,1.815,0,.14,.006,.705,'#e9cc91',h);
    box(x,1.49,.354,.34,.21,.006,'#f4ead8',h);
    for(let n=0;n<8;n++)box(x-.13+n*.035,1.52,.359,.012+(n%2)*.009,.114,.003,black,h);
    part=0;
    for(const z of [-.78,.78]){box(1.66,.95,z,.10,.54,.1,steel);box(1.66,1.46,z,.22,.20,.15,yellow);}

    for(const side of [-1,1]){
      const z=side*.78;
      box(1.66,1.471,z-side*.071,.178,.144,.03,'#333a3e');
      tube([1.66,1.54,z-side*.085],[1.66,1.54,z-side*.106],.047,'#762c30',20);
      bentPipe([[1.72,1.46,z],[1.78,1.39,z],[1.78,1.20,z],[1.70,1.1,z],[1.70,.88,side*.62]],.021,'#292b2b');
    }
    pipe([[1.66,1.52,-.71],[1.66,1.52,.71]],.011,s.inputs.I2?'#fc7846':'#da3829');
    cabinet(3.27,-1.10);
    tube([2.04,.01,-.96],[2.04,2.19,-.96],.065,steel);
    for(const [i,col] of [on(s,'Q1')?'#36eb92':'#487e66',on(s,'Q2')?'#ffd452':'#ab8952'].entries()){
      tube([2.04,2.18+i*.20,-.96],[2.04,2.37+i*.20,-.96],.132,col,20);
    }
    mark([x,1.85,.1],'Reposicionar caixa','box');
  }
  function cylinderHousing(x,y,z0,z1,w,h,r,color){
    const a=w/2,b=h/2;
    const rim=[[-a+r,-b],[a-r,-b],[a,-b+r],[a,b-r],[a-r,b],[-a+r,b],[-a,b-r],[-a,-b+r]];
    const back=rim.map(([u,v])=>[x+u,y+v,z0]),front=rim.map(([u,v])=>[x+u,y+v,z1]);
    for(let j=0;j<rim.length;j++){
      const k=(j+1)%rim.length;
      face(back[j],back[k],front[k],color,0,front[j]);
      face([x,y,z1],front[j],front[k],color);
      face([x,y,z0],back[k],back[j],color);
    }
  }
  function sorterCylinder(x,i,accent){
    const mount=x+guide.x1,y=1.15,rear=-2.28,nose=-.87;
    const gunmetal='#45535e',aluminum='#aebac1',chrome='#d5e1e5',rubber='#242e36';
    for(const z of [rear+.14,nose-.07]){
      box(mount,.81,z,.54,.058,.17,gunmetal);
      box(mount,.867,z,.22,.12,.14,'#768792');
      for(const side of [-1,1])tube([mount+side*.215,.867,z],[mount+side*.215,.896,z],.032,chrome,6);
    }
    cylinderHousing(mount,y,rear+.12,nose-.11,.34,.34,.060,aluminum);
    for(const z of [rear,nose-.13])cylinderHousing(mount,y,z,z+.13,.394,.394,.052,gunmetal);
    for(const side of [-1,1]){
      box(mount+side*.115,y+.17,-1.57,.023,.005,1.14,'#4a5963');
      box(mount+side*.172,y-.013,-1.57,.005,.026,1.14,'#52636d');
      for(const sy of [-1,1]){
        const bx=mount+side*.147,by=y+sy*.147;
        tube([bx,by,rear+.10],[bx,by,nose-.10],.021,chrome,8);
        tube([bx,by,nose],[bx,by,nose+.021],.033,'#bac6cd',6);
        tube([bx,by,nose+.021],[bx,by,nose+.023],.015,rubber,6);
      }
    }
    tube([mount,y,nose],[mount,y,-.817],.126,aluminum,20);
    tube([mount,y,-.818],[mount,y,-.784],.102,chrome,6);
    ring(mount,y,-.785,.085,.019,rubber,16);
    box(mount,1.319,-1.64,.13,.035,.23,gunmetal);
    box(mount,1.355,-1.58,.065,.010,.066,on(s,'Q'+(i+1))?'#7cf1b8':'#396c5c');
    if(i===2)box(mount,1.355,-1.69,.065,.010,.066,on(s,'Q4')?'#ffb64f':'#735841');
    for(const [j,z] of [rear+.075,nose-.065].entries()){
      const bx=mount-.062,sideX=mount-.29-j*.045;
      tube([bx,1.345,z],[bx,1.39,z],.055,'#bb9664',6);
      tube([bx,1.39,z],[bx,1.452,z],.042,gunmetal,10);
      tube([bx,1.45,z],[bx,1.472,z],.051,'#4589ae',12);
      const endZ=-1.79+j*.15;
      const path=[[bx,1.465,z],[bx,1.52,z],[bx-.04,1.56,z],[sideX+.05,1.56,z-.015],[sideX,1.50,z-.035],[sideX,.98,endZ],[sideX,.86,endZ]];
      for(let k=1;k<path.length;k++)tube(path[k-1],path[k],.021,j?'#334551':'#467e9e',8);
      box(sideX,.795,endZ,.10,.066,.10,gunmetal);
    }
    // The chrome rod stretches. The fork, cross pin and guide move together.
    part=11+i;
    tube([mount,y,-.77],[mount,y,-.57],.061,chrome,20);
    part=8+i;
    tube([mount,y,-.655],[mount,y,-.622],.078,'#b9c7cf',6);
    for(const side of [-1,1])box(mount+side*.055,y-.064,-.574,.035,.128,.119,gunmetal);
    tube([mount-.084,y,-.56],[mount+.084,y,-.56],.042,chrome,12);
    const a=x+guide.x0,b=x+guide.x1,t=guide.halfThickness;
    const bladePoint=(u,h,depth)=>[a+(b-a)*u,h,guide.z0+(guide.z1-guide.z0)*u+depth];
    const outline=[[0,1.086],[.04,1.052],[.98,1.052],[1,1.073],[1,1.239],[.955,1.285],[.07,1.285],[0,1.226]];
    const front=outline.map(([u,h])=>bladePoint(u,h,t)),back=outline.map(([u,h])=>bladePoint(u,h,-t));
    for(let k=0;k<front.length;k++){
      const n=(k+1)%front.length;
      face(bladePoint(.50,1.16,t),front[k],front[n],'#c9d3d7');
      face(bladePoint(.50,1.16,-t),back[n],back[k],gunmetal);
      face(front[k],back[k],back[n],chrome,0,front[n]);
    }
    face(bladePoint(.025,1.086,t+.002),bladePoint(.985,1.086,t+.002),bladePoint(.985,1.146,t+.002),rubber,0,bladePoint(.025,1.146,t+.002));
    face(bladePoint(.09,1.239,t+.002),bladePoint(.93,1.239,t+.002),bladePoint(.93,1.267,t+.002),accent,0,bladePoint(.09,1.267,t+.002));
    for(const u of [.13,.82]){
      const pin=bladePoint(u,1.193,t);
      tube(pin,[pin[0]-.012,pin[1],pin[2]+.01],.021,'#56636e',8);
    }
    part=0;
  }
  function sorterModel(){
    const xAt=p=>-3.55+p*7.10;
    const binColors=['#6894ac','#dbad52','#a785bb'];
    const beltY=1.02;
    for(const x of [-3.4,-1.3,1.2,3.4]){
      for(const z of [-.48,.48]){box(x,.02,z,.14,.86,.14,steel);box(x,.02,z,.34,.06,.27,dark);}
    }
    box(0,.80,0,7.55,.20,1.16,dark);box(0,1.0,0,7.50,.035,1.1,'#333c43');
    part=7;
    for(let x=-3.73;x<3.58;x+=.24)box(x,beltY+.018,0,.026,.011,1.04,'#626c72');
    part=0;
    for(const x of [-3.74,3.74])tube([x,.92,-.58],[x,.92,.58],.11,steel,16);
    for(const z of [-.61,.61])box(0,.78,z,7.63,.17,.075,steel);
    // Gearmotor, bearing housings and the cable tray on the operator side.
    box(-3.54,.66,.68,.36,.28,.24,'#616e77');
    tube([-3.54,.80,.78],[-3.54,.80,1.14],.17,'#af4c50',16);
    for(const z of [.82,.89,.96,1.03,1.10])tube([-3.54,.80,z],[-3.54,.80,z+.025],.19,'#743f46',12);
    box(-3.54,.97,.95,.19,.11,.18,dark);
    for(const x of [-3.69,3.69])for(const z of [-.63,.63]){
      box(x,.81,z,.22,.20,.065,dark);
      tube([x,.92,z],[x,.92,z+Math.sign(z)*.065],.067,steel,8);
    }
    box(0,.55,-.68,7.29,.08,.12,dark);
    for(const x of [-3.4,-1.3,1.2,3.4])box(x,.26,0,.10,.09,1.08,steel);
    const lamp=tag=>on(s,tag)?'#68f39c':'#44535a';
    // Each beam crosses the belt at the same longitudinal position used by the PLC input.
    for(const [i,p] of heightStations.entries()){
      const x=xAt(p),y=1.17+i*.22,tag='I'+(i+2),active=on(s,tag);
      for(const side of [-1,1]){
        const z=side*.69;
        box(x,.87,z,.21,.055,.20,dark);
        box(x,.925,z,.064,y-.89,.065,steel);
        box(x,y-.065,z,.16,.135,.13,'#ce9138');
        tube([x,y,side*.63],[x,y,side*.57],.060,dark,10);
        tube([x,y,side*.571],[x,y,side*.55],.043,active?'#8bf6ac':'#62949f',10);
      }
      box(x+.045,y+.068,-.69,.052,.025,.064,active?'#91ffae':'#506164');
      tube([x,y,-.548],[x,y,.548],active?.014:.008,active?'#73e99d':'#48828b',6);
      pipe([[x-.055,y,-.75],[x-.10,y-.06,-.80],[x-.10,.81,-.80]],.017,black);
      mark([x,y+.16,-.70],address(tag),'height'+i);
    }
    for(const [p,tag,color] of [[sortCapAt,'I5','#db9750'],[sortIndAt,'I6','#6895be']]){
      const x=xAt(p);
      box(x,.88,-.67,.12,.37,.12,steel);
      tube([x,1.18,-.79],[x,1.18,-.27],.075,color,12);
      tube([x,1.18,-.28],[x,1.18,-.25],.068,lamp(tag),12);
    }
    const first=xAt(sortStations[0])+guide.x1,last=xAt(sortStations[2])+guide.x1;
    for(const z of [-2.14,-.94]){
      box((first+last)/2,.70,z,last-first+.64,.11,.18,dark);
      for(const x of [first-.14,last+.14]){
        box(x,.05,z,.12,.65,.12,steel);
        box(x,.025,z,.25,.045,.25,'#414e57');
      }
    }
    box((first+last)/2,.715,-1.73,last-first+.85,.08,.36,'#626f79');
    for(const [i,p] of sortStations.entries()){
      const x=xAt(p),col=binColors[i];
      sorterCylinder(x,i,col);
      box(x-.23,1.02,.55,.11,.13,.10,on(s,'I'+(7+i))?'#ffb64f':'#44535a');
      face([x-.38,1.0,.58],[x+.38,1.0,.58],[x+.38,.60,1.55],col,0,[x-.38,.60,1.55]);
      for(const dx of [-.39,.39]){
        face([x+dx,1.0,.58],[x+dx,1.12,.58],[x+dx,.72,1.55],steel,0,[x+dx,.60,1.55]);
      }
      box(x,.025,1.58,.95,.08,.87,dark);
      for(const dx of [-.45,.45])box(x+dx,.095,1.58,.055,.46,.87,col);
      box(x,.095,1.99,.94,.40,.055,col);
      box(x,.50,1.99,.20,.08,.065,lamp('I'+(10+i)));
      mark([x,.45,2.02],sortNames[i]+' · '+s.sorter.counts[i],'chute'+i);
    }
    const rampEnd=finalChuteStart+.78*finalChuteLength,plateX=finalChuteStart+finalChuteLength;
    const inlet=3.80,binWidth=1.68,rail=binWidth/2,col='#658d81';
    face([inlet,1.01,-rail],[inlet,1.01,rail],[rampEnd,.52,rail],col,0,[rampEnd,.52,-rail]);
    for(const side of [-rail,rail]){
      face([inlet,1.01,side],[inlet,1.14,side],[rampEnd,.65,side],steel,0,[rampEnd,.52,side]);
      box(plateX,.085,side,.84,.35,.045,col);
    }
    box(plateX,.035,0,.84,.05,binWidth,dark);
    box(plateX+.40,.085,0,.04,.35,binWidth,col);
    box(plateX,.085,0,.54,.035,binWidth-.12,'#abb7b1');
    box(plateX+.26,.10,rail,.20,.15,.12,'#c18b45');
    box(plateX+.26,.25,rail,.11,.035,.10,lamp('I13'));
    mark([plateX,.46,rail],'Final · '+s.sorter.counts[3],'chute3');
    if(s.sorter.piece){
      const {height,material}=s.sorter.piece;
      part=6;
      const h=.22*height,metal=material==='metal';
      box(xAt(0),1.052,0,.34,h,.34,metal?'#bcc7ce':'#e08a40');
      box(xAt(0),1.052+h,0,.27,.013,.27,metal?'#81959f':'#f5ae6a');
      part=0;
    }
    mark([xAt((sortCapAt+sortIndAt)/2),1.50,-.63],'Cap. / Ind.','sortMaterialInfo');
  }
  function tankModel(){
    const x=.47,z=-.15,R=1.19,water=.30+2.42*s.level/100;
    // Reservatório com abertura frontal de inspeção para leitura direta do líquido.
    tube([x,.015,z],[x,.23,z],R+.10,dark,48);
    part=4;
    tube([x,.23,z],[x,1.23,z],R-.06,'#287f90',48);
    part=0;
    for(let i=0;i<40;i++){
      const a=i*tau/40,b=(i+1)*tau/40;
      const p=(angle,y,r=R)=>[x+Math.sin(angle)*r,y,z+Math.cos(angle)*r];
      if(i>=7&&i<=32)face(p(b,.23),p(a,.23),p(a,2.94),'#a7babd',0,p(b,2.94));
      for(const y of [.27,2.87])face(p(b,y,R+.02),p(a,y,R+.02),p(a,y+.075,R+.02),steel,0,p(b,y+.075,R+.02));
    }

    // Cordões circunferenciais na parte fechada do casco.
    for(const Y of [.93,2.07]){
      for(let j=7;j<33;j++){
        const a=j*tau/40,b=(j+1)*tau/40;
        const r=R+.009;
        face([x+r*Math.sin(a),Y,z+r*Math.cos(a)],[x+r*Math.sin(b),Y,z+r*Math.cos(b)],
             [x+r*Math.sin(b),Y+.018,z+r*Math.cos(b)],'#98a3a7',0,[x+r*Math.sin(a),Y+.018,z+r*Math.cos(a)]);
      }
    }
    for(const a of [-1,1])pipe([[x+a*.98,.25,z+.69],[x+a*.98,2.92,z+.69]],.045,dark);
    for(const [pct,tag] of [[25,'I2'],[80,'I3']]){
      const Y=.3+2.42*pct/100;box(x+.98,Y,z+.72,.28,.11,.15,on(s,tag)?'#40c98e':orange);
    }
    box(-2.89,.01,-.40,1.60,.50,1.47,steel);box(-2.89,.515,-.40,1.38,.025,1.26,s.inputs.I1?'#837760':'#3eafbd');
    box(-1.67,.02,1.04,.91,.16,.60,dark);
    tube([-1.99,.47,1.04],[-1.38,.47,1.04],.29,teal,24);
    for(let i=0;i<6;i++)tube([-1.96+i*.085,.47,1.04],[-1.93+i*.085,.47,1.04],.313,dark,20);
    const col='#99a9ac';
    bentPipe([[-2.83,.51,-.48],[-2.83,.68,-.48],[-2.83,.68,1.04],[-1.99,.68,1.04]],.115,col);
    bentPipe([[-1.4,.50,1.04],[-1.16,.50,1.04],[-1.16,3.25,1.04],[-1.16,3.25,-.08],[.18,3.25,-.08],[.18,2.99,-.08]],.11,col);
    part=5;
    if(on(s,'Q0')&&!s.inputs.I1)tube([.18,.30,-.08],[.18,3,-.08],.065,'#77d8e8',16);
    part=0;

    // Corpo espiral e tampa aparafusada da bomba centrífuga.
    turned(-1.42,.53,[[.17,1.02],[.30,1.08],[.34,1.15],[.32,1.25],[.24,1.30],[.12,1.32]],'#b3353c',32);
    for(let i=0;i<8;i++){
      const a=i*tau/8,X=-1.42+.27*Math.cos(a),Y=.53+.27*Math.sin(a);
      tube([X,Y,1.245],[X,Y,1.284],.024,steel,6);
    }
    // Manômetro da linha de recalque.
    pipe([[-1.16,1.37,1.04],[-1.48,1.37,1.04],[-1.48,1.51,1.04]],.034,'#bda576');
    turned(-1.48,1.65,[[.105,1.01],[.156,1.04],[.159,1.11],[.143,1.125]],steel,32);
    tube([-1.48,1.65,1.118],[-1.48,1.65,1.128],.139,'#eee9dc',32);
    for(let i=0;i<=10;i++){
      const a=(-.73+i*.145)*Math.PI;
      pipe([[-1.48+.105*Math.sin(a),1.65+.105*Math.cos(a),1.133],[-1.48+.125*Math.sin(a),1.65+.125*Math.cos(a),1.133]],.005,dark);
    }
    const needle=on(s,'Q0')&&!s.inputs.I1?.60:-2.20;
    pipe([[-1.48,1.65,1.137],[-1.48+.099*Math.sin(needle),1.65+.099*Math.cos(needle),1.137]],.008,'#a6252c');
    // Escala na coluna dianteira e uniões flangeadas na tubulação.
    box(x-.89,.29,z+.87,.105,2.45,.044,'#222a31');
    for(let i=0;i<=20;i++)box(x-.89,.31+i*.118,z+.90,i%5===0?.102:.056,.016,.008,'#e4ded7');
    for(const Y of [.9,2.67]){
      tube([-1.16,Y,1.04],[-1.16,Y+.067,1.04],.18,steel,24);
      for(let i=0;i<6;i++){
        const a=i*tau/6,X=-1.16+.145*Math.cos(a),Z=1.04+.145*Math.sin(a);
        tube([X,Y+.068,Z],[X,Y+.09,Z],.02,dark,6);
      }
    }
    cabinet(3.12,-.96);const h=command('consume');
    pipe([[x+.35,.38,1.00],[x+.35,.38,1.72],[x+1.46,.38,1.72]],.087,dark,h);
    tube([x+.76,.51,1.72],[x+.76,.75,1.72],.050,steel,12,h);
    // Volante da válvula, com haste e três raios solidários.
    const cx=x+.76,cz=1.72,phase=s.consume?Math.PI/4:0;
    for(let i=0;i<24;i++){
      const a=i*tau/24,b=(i+1)*tau/24;
      pipe([[cx+.268*Math.cos(a),.774,cz+.268*Math.sin(a)],[cx+.268*Math.cos(b),.774,cz+.268*Math.sin(b)]],.030,'#bd353c',h);
    }
    for(let i=0;i<3;i++){const a=i*tau/3+phase;
      pipe([[cx,.73,cz],[cx+.25*Math.cos(a),.774,cz+.25*Math.sin(a)]],.024,'#b5333e',h);
    }
    tube([cx,.724,cz],[cx,.797,cz],.059,steel,6,h);
    mark([x+.76,.81,1.72],'Válvula de consumo','consume');
    mark([x,2.98,z],Math.round(s.level)+'% · Reservatório','tankInfo');
  }


  function mixerModel(){
    const m=s.mixer,R=1.14;
    // Tanques em corte didático: o casco aberto permite enxergar nível e hélices.
    function vessel(x,z,r,bottom,top){
      tube([x,bottom-.10,z],[x,bottom,z],r+.06,steel,40);
      for(let i=0;i<40;i++){
        const a=i*tau/40,b=(i+1)*tau/40,p=(t,y,rr=r)=>[x+Math.sin(t)*rr,y,z+Math.cos(t)*rr];
        if(i>=8&&i<=31)face(p(b,bottom),p(a,bottom),p(a,top),'#a9b8bd',0,p(b,top));
        for(const y of [bottom,top-.07])face(p(b,y,r+.02),p(a,y,r+.02),p(a,y+.07,r+.02),steel,0,p(b,y+.07,r+.02));
      }
      for(const side of [-1,1])pipe([[x+side*r*.95,bottom,z+r*.3],[x+side*r*.95,top,z+r*.3]],.035,dark);
    }
    for(const x of [-.88,.88])for(const z of [-.78,.78]){
      foot(x,z,.18);box(x,.18,z,.09,.58,.09,steel);
    }
    vessel(0,0,R,.82,3.38);
    part=15;tube([0,.83,0],[0,1.83,0],R-.07,'#287f90',40);part=0;
    // Régua de nível e transmissor AI0.
    box(-.94,.84,.74,.1,2.45,.04,black);
    for(let i=0;i<=20;i++)box(-.94,.85+i*.121,.77,i%5===0?.1:.055,.012,.012,'#ece7dc');
    box(.78,3.38,0,.3,.22,.32,dark);box(.78,3.605,0,.19,.015,.2,'#54ccd9');
    tube([.78,.87,0],[.78,3.38,0],.018,steel,10);
    box(0,3.39,0,.68,.13,.66,dark);tube([0,3.52,0],[0,4.03,0],.23,teal,24);
    for(let i=0;i<12;i++){const a=i*tau/12;box(.23*Math.cos(a),3.56,.23*Math.sin(a),.035,.41,.035,steel);}
    tube([0,4.03,0],[0,4.11,0],.27,black,24);
    tube([0,.99,0],[0,3.53,0],.045,steel,16);
    part=14;
    for(const y of [1.12,1.75]){
      box(0,y,0,1.68,.05,.12,steel);box(-.74,y-.1,0,.25,.23,.08,steel);box(.74,y-.1,0,.25,.23,.08,steel);
      box(0,y,0,.12,.05,1.68,steel);
    }
    part=0;
    for(const [i,x,color] of [[0,-2.6,'#329eb8'],[1,2.6,'#e6a834']]){
      for(const dx of [-.40,.40])for(const dz of [-.36,.36]){foot(x+dx,-.55+dz,.16);box(x+dx,.16,-.55+dz,.065,.47,.065,steel);}
      vessel(x,-.55,.66,.64,2.72);
      part=16+i;tube([x,.65,-.55],[x,1.65,-.55],.60,color,32);part=0;
      box(x,2.75,-.55,.28,.18,.25,dark);
      const sign=x<0?-1:1,q='Q'+i;
      bentPipe([[x,.75,-.55],[x,.75,.76],[sign*1.65,.75,.76],[sign*1.65,3.7,.76],[sign*.44,3.7,.76],[sign*.44,3.45,.12]],.07,steel);
      box(sign*1.97,.66,.76,.33,.2,.24,dark);box(sign*1.97,.86,.76,.22,.24,.2,on(s,q)?'#49c58e':teal);
      for(const y of [1.05,3.35])tube([sign*1.65,y,.76],[sign*1.65,y+.045,.76],.11,steel,16);
      if(on(s,q)&&(i?m.stockB:m.stockA)>.00001){part=18;tube([sign*.44,.85,.12],[sign*.44,3.45,.12],.038,color,12);part=0;}
      mark([x,2.96,-.55],i?'B · AI2':'A · AI1',i?'mixerB':'mixerA');
    }
    bentPipe([[0,.80,0],[0,.47,0],[0,.47,1.58],[1.05,.47,1.58],[1.05,.25,1.58]],.095,steel);
    box(0,.36,1.1,.3,.23,.35,dark);box(.22,.41,1.1,.2,.19,.23,on(s,'Q3')?'#49c58e':teal);
    box(1.05,.02,1.57,1.05,.12,.66,dark);
    if(on(s,'Q3')&&s.level>0)tube([1.05,.25,1.58],[1.05,.14,1.58],.066,'#3faaba',12);
    cabinet(3.10,-1.80);
    tube([3.10,2.33,-1.80],[3.10,2.61,-1.80],.028,steel,10);
    tube([3.10,2.61,-1.80],[3.10,2.78,-1.80],.075,on(s,'Q4')?'#58e5a0':'#285244',16);
    mark([0,3.6,.15],'Tanque · AI0','mixerLevel');
    mark([0,4.20,0],'Q0.2 · Agitador','mixerMotor');
    mark([.25,.69,1.12],'Q0.3 · Descarga','mixerDrain');
  }

  const pixels=gl?null:canvas3d.getContext('2d');
  let cpuMesh=[],pickedFaces=[],latestMoving=[];
  
  let backLayers=[],projectionKey='',movingFaces=[];
  function transformed(p,part){
    const [x,y,z]=p;
    const pose=shownPose??motionPose();
    const [angle,position,level]=pose;
    if(part===14)return [x*Math.cos(angle)-z*Math.sin(angle),y,x*Math.sin(angle)+z*Math.cos(angle)];
    if(part===15)return [x,.83+(y-.83)*Math.max(.001,2.47*level/100),z];
    if(part===16||part===17)return [x,.65+(y-.65)*Math.max(.001,2*pose[part-13]/100),z];
    if(part===18)return [x,3.45+(y-3.45)*(2.62-2.47*level/100)/2.60,z];
    if(part===6){
      const lateral=chuteEnd*angle;
      const slope=Math.max(0,Math.min(1,(lateral-descentStart)/(1.55-descentStart)));
      const fall=Math.max(0,Math.min(1,(lateral-1.55)/.20));
      const endT=Math.max(0,Math.min(1,(position-finalRelease)*sortBeltLength/finalChuteLength));
      const endDrop=.50*Math.min(endT/.78,1)+.432*Math.pow(Math.max((endT-.78)/.22,0),2);
      return [x+sortBeltLength*position,y-.40*slope-.52*fall*fall-endDrop,z+lateral];
    }
    if(part>=11&&part<=13)return [x,y,z+Math.max(0,Math.min(1,(z+.77)/.20))*pose[3+part-11]*pistonTravel];
    if(part===7)return [x+(level*7.10)%.24,y,z];
    if(part>=8&&part<=10)return [x,y,z+pose[3+part-8]*pistonTravel];
    if(part===1){
      const a=angle,dx=x+1,dy=y-1.99;
      return [-1+dx*Math.cos(a)-dy*Math.sin(a),1.99+dx*Math.sin(a)+dy*Math.cos(a),z];
    }
    if(part===2)return [x+position*4.94,y,z];
    if(part===3)return [x+(position*4.7)%.238,y,z];
    if(part===4)return [x,.23+(y-.23)*(.07+2.42*level/100),z];
    if(part===5)return [x,3+(y-3)*((2.70-2.42*level/100)/2.70),z];
    return p;
  }
  function drawSoftware(aspect){
    const w=canvas3d.width,h=canvas3d.height;
    const project=tri=>{
      const pts=tri.points.map(point=>{
        const v=sub(tri.part?transformed(point,tri.part):point,eye),d=dot(v,forward);
        return [w*(.5+.5*dot(v,right)*lens/aspect/d),h*(.5-.5*dot(v,up)*lens/d),d];
      });
      if(pts.some(p=>p[2]<.1))return null;
      const d=(pts[0][2]+pts[1][2]+pts[2][2])/3;
      return {pts,depth:tri.floor?500+d:d,color:tri.color,hit:tri.hit};
    };
    const paint=(ctx,f)=>{
      const [a,b,c]=f.pts;ctx.beginPath();ctx.moveTo(a[0],a[1]);ctx.lineTo(b[0],b[1]);ctx.lineTo(c[0],c[1]);ctx.closePath();
      ctx.fillStyle=f.color;ctx.fill();ctx.lineWidth=.45;ctx.strokeStyle=f.color;ctx.stroke();
    };
    const key=[lastKey,w,h,yaw,pitch,distance].join('|');
    const center=dot(sub(focus,eye),forward);
    const bucket=f=>Math.max(0,Math.min(9,Math.floor((f.depth-center)*1.5+4)));
    if(projectionKey!==key){
      projectionKey=key;
      const fixed=cpuMesh.filter(t=>!t.part).map(project).filter(Boolean).sort((a,b)=>b.depth-a.depth);
      movingFaces=cpuMesh.filter(t=>t.part);
      pickedFaces=fixed;
      backLayers=[];
      for(const face of fixed){
        const i=bucket(face);
        if(!backLayers[i]){
          const layer=document.createElement('canvas');layer.width=w;layer.height=h;backLayers[i]=layer.getContext('2d');
        }
        paint(backLayers[i],face);
      }
    }
    const moving=movingFaces.map(project).filter(Boolean).sort((a,b)=>b.depth-a.depth);
    latestMoving=moving;
    pixels.fillStyle='#424953';pixels.fillRect(0,0,w,h);
    for(let i=9;i>=0;i--){
      if(backLayers[i])pixels.drawImage(backLayers[i].canvas,0,0);
      for(const f of moving)if(bucket(f)===i)paint(pixels,f);
    }
  }
  function cpuGeometry(baseLength){
    cpuMesh=[];const light=unit([-.55,.95,.65]);
    for(let i=0;i<verts.length;i+=33){
      const n=verts.slice(i+3,i+6),k=.62+.38*Math.max(0,dot(n,light));
      cpuMesh.push({part:verts[i+10],points:[0,11,22].map(j=>verts.slice(i+j,i+j+3)),hit:verts[i+9],floor:i<baseLength,color:'rgb('+verts.slice(i+6,i+9).map(c=>Math.round(255*c*k)).join(',')+')'});
    }
  }
  function selectSoftware(x,y){
    const edge=(p,a,b)=>(p[0]-b[0])*(a[1]-b[1])-(a[0]-b[0])*(p[1]-b[1]);
    const ordered=pickedFaces.concat(latestMoving).sort((a,b)=>a.depth-b.depth);
    for(const f of ordered){
      const p=[x,y],v=f.pts.map((a,k)=>edge(p,a,f.pts[(k+1)%3]));
      if(v.every(d=>d>=0)||v.every(d=>d<=0)){return actions[f.hit-1];}
    }
  }
  function resize(){
    const w=Math.max(1,canvas3d.clientWidth),h=Math.max(1,canvas3d.clientHeight),dpr=Math.min(devicePixelRatio||1,1.6);
    if(canvas3d.width!==Math.round(w*dpr)||canvas3d.height!==Math.round(h*dpr)){canvas3d.width=Math.round(w*dpr);canvas3d.height=Math.round(h*dpr);}
    return w/h;
  }
  function draw(picking=false){
    if(id!==lastPlant){shownPose=null;lastPlant=id;homeCamera();lastKey='';}
    const aspect=resize(),dist=distance*Math.max(1,1.60/aspect);
    eye=add(focus,scale([Math.sin(yaw)*Math.cos(pitch),Math.sin(pitch),Math.cos(yaw)*Math.cos(pitch)],dist));
    forward=unit(sub(focus,eye));right=unit(cross(forward,[0,1,0]));up=cross(right,forward);
    const key=[id,s.sorter?.piece?.height,s.sorter?.piece?.material,s.sorter?.counts.join(','),s.consume,...Object.keys(cfg[id].i).map(tag=>on(s,tag)),...Object.keys(cfg[id].q).map(tag=>on(s,tag))].join('|');
    if(key!==lastKey){
      verts=[];anchors=[];actions=[];base();const baseLength=verts.length;machineStart=baseLength/11;({fan:fanModel,belt:beltModel,tank:tankModel,sorter:sorterModel,mixer:mixerModel})[id]();
      if(!gl)cpuGeometry(baseLength);else gl.bufferData(gl.ARRAY_BUFFER,new Float32Array(verts),gl.STATIC_DRAW);count=verts.length/11;verts=[];lastKey=key;
    }
    if(!gl){drawSoftware(aspect);placeLabels(aspect);return;}
    const pose=shownPose??motionPose();
    gl.uniform3fv(u.motion,pose.slice(0,3));
    gl.uniform3fv(u.pistons,(s.sorter||s.mixer)?pose.slice(3):[0,0,0]);
    if(!picking)updateShadows(pose,key);
    gl.viewport(0,0,canvas3d.width,canvas3d.height);
    gl.clearColor(...(picking?[0,0,0,1]:[.24,.27,.31,1]));gl.clear(gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT);
    for(const [k,v] of Object.entries({eye,right,up,forward}))gl.uniform3fv(u[k],v);
    gl.uniform1f(u.station,id==='fan'?0:(id==='belt'||s.sorter)?1:2);gl.uniform1f(u.zoom,lens);gl.uniform1f(u.aspect,aspect);gl.uniform1i(u.picking,picking?1:0);
    gl.drawArrays(gl.TRIANGLES,0,count);
    if(!picking)placeLabels(aspect);
  }
  function placeLabels(aspect){
    const layer=el('labels3d');
    while(layer.children.length>anchors.length)layer.lastChild.remove();
    anchors.forEach(({point,text,action},i)=>{
      if(action==='mixerLevel')text='AI0 · '+s.analog.AI0+' · '+s.level.toFixed(1)+' L';
      if(action==='mixerA')text='A · '+s.mixer.stockA.toFixed(0)+' L · AI1 '+s.analog.AI1;
      if(action==='mixerB')text='B · '+s.mixer.stockB.toFixed(0)+' L · AI2 '+s.analog.AI2;
      if(action==='box')point=transformed(point,2);
      if(action==='tankInfo')text=Math.round(s.level)+'% · Reservatório';
      let node=layer.children[i];if(!node){node=document.createElement('button');layer.appendChild(node);}
      const v=sub(point,eye),depth=dot(v,forward);
      const height=action?.startsWith('height');
      node.classList.toggle('beamActive',Boolean(height&&on(s,'I'+(2+Number(action.slice(6))))));
      node.title=height?cfg.sorter.i['I'+(2+Number(action.slice(6)))]:text;
      const chute=action?.startsWith('chute');
      const detected=Boolean(chute&&on(s,'I'+(10+Number(action.slice(5)))));
      node.classList.toggle('chuteActive',detected);
      if(detected)text+=action==='chute3'?' · Fim de curso':' · Separada';
      if(node.textContent!==text)node.textContent=text;node.dataset.action=action;
      node.style.left=(50+50*dot(v,right)*lens/(aspect*depth))+'%';
      node.style.top=(50-50*dot(v,up)*lens/depth)+'%';
    });
  }
  function pick(x,y){
    const rect=canvas3d.getBoundingClientRect();if(!gl){return selectSoftware((x-rect.left)/rect.width*canvas3d.width,(y-rect.top)/rect.height*canvas3d.height);}draw(true);
    const pixel=new Uint8Array(4);
    gl.readPixels(Math.floor((x-rect.left)/rect.width*canvas3d.width),Math.floor((rect.bottom-y)/rect.height*canvas3d.height),1,1,gl.RGBA,gl.UNSIGNED_BYTE,pixel);
    draw();return actions[pixel[0]-1];
  }
  function interact(action){
    if(action?.startsWith('mixer')){el('sceneHint').textContent='Misturador · '+el('machine').textContent+' · Use o painel do CLP para partida/parada.';return;}
    if(action?.startsWith('height')){
      const tag='I'+(2+Number(action.slice(6)));
      el('sceneHint').textContent=address(tag)+' · '+cfg.sorter.i[tag]+' · '+(on(s,tag)?'peça detectada':'livre');return;
    }
    if(action==='sortMaterialInfo'){el('sceneHint').textContent='I0.5 capacitivo · presença / I0.6 indutivo · metal';return;}
    if(action?.startsWith('chute')){const i=Number(action.slice(5));el('sceneHint').textContent='Calha '+sortNames[i]+' · sensor '+address('I'+(10+i))+' · '+s.sorter.counts[i]+' peça(s)';return;}
    if(action==='panel'){el('quickPanel').hidden=!el('quickPanel').hidden;return;}
    if(action==='fanInfo'||action==='tankInfo'){el('sceneHint').textContent=action==='fanInfo'?'Exaustor · '+el('machine').textContent:'Reservatório · nível '+Math.round(s.level)+'%';return;}
    const node=el('controls').querySelector('[data-tag="'+action+'"],[data-machine="'+action+'"]');
    if(node)node.click();
  }
  let drag=null;
  canvas3d.onpointerdown=e=>{if(e.button!==0)return;
    if(running){const tag=pick(e.clientX,e.clientY);if(momentary(tag)){canvas3d.setPointerCapture(e.pointerId);pressInput(tag,'pointer'+e.pointerId);return;}}
    drag={x:e.clientX,y:e.clientY,yaw,pitch,moved:false};canvas3d.setPointerCapture(e.pointerId);};
  canvas3d.onpointermove=e=>{if(!drag)return;const dx=e.clientX-drag.x,dy=e.clientY-drag.y;
    if(Math.hypot(dx,dy)>4)drag.moved=true;if(drag.moved){yaw=drag.yaw-dx*.008;pitch=Math.max(.10,Math.min(1.3,drag.pitch+dy*.006));draw();}};
  canvas3d.onpointerup=e=>{if(drag&&!drag.moved){const action=pick(e.clientX,e.clientY);if(action)interact(action);}drag=null;};
  canvas3d.onpointercancel=()=>{drag=null;};
  function zoom(delta){distance=Math.max(s.sorter?3.5:6.5,Math.min(19,distance*delta));draw();}
  canvas3d.addEventListener('wheel',e=>{e.preventDefault();zoom(Math.exp(Math.sign(e.deltaY)*.09));},{passive:false});
  el('labels3d').onclick=e=>{if(e.target.dataset.action)interact(e.target.dataset.action);};
  el('near').onclick=()=>zoom(.88);el('far').onclick=()=>zoom(1.14);
  el('cylinderView').onclick=()=>{
    if(!s.sorter)return;
    focus=[1.67,1.00,-.90];yaw=-.48;pitch=.68;distance=4.45;draw();
  };
  function homeCamera(){
    focus=[s.sorter?.55:0,s.mixer?1.85:1.28,0];
    yaw=s.sorter ? .12 : .39;pitch=s.sorter ? .47 : .33;distance=s.sorter?8.85:s.mixer?10.8:9.35;
  }
  el('viewHome').onclick=()=>{homeCamera();draw();};
  canvas3d.onkeydown=e=>{
    if(!['ArrowLeft','ArrowRight','ArrowUp','ArrowDown','+','-','Home'].includes(e.key))return;
    e.preventDefault();if(e.key==='Home'){el('viewHome').click();return;}
    if(e.key==='+')zoom(.9);if(e.key==='-')zoom(1.1);
    if(e.key==='ArrowLeft')yaw-=.12;if(e.key==='ArrowRight')yaw+=.12;
    if(e.key==='ArrowUp')pitch=Math.min(1.3,pitch+.09);if(e.key==='ArrowDown')pitch=Math.max(.10,pitch-.09);draw();
  };
  new ResizeObserver(()=>draw()).observe(canvas3d);
  let shownPose=null,lastFrame=-Infinity,lastViewState='';
  function frame(pose,now){
    const state=[id,...pose,s.consume,...Object.values(s.inputs),...Object.values(s.bits)].join('|');
    if(state===lastViewState||now-lastFrame<(gl?14:48))return;
    lastFrame=now;lastViewState=state;shownPose=pose;draw();
  }
  return {draw:()=>{shownPose=null;lastViewState='';draw();},frame};
}
el('fullscreen').onclick=async()=>{try{if(document.fullscreenElement)await document.exitFullscreen();else await el('plantView').requestFullscreen();}catch{el('sceneHint').textContent='Use F11 para ampliar a janela.';}};
document.addEventListener('fullscreenchange',()=>{
  const expanded=document.fullscreenElement===el('plantView');
  const feed=el('sortFeed');
  if(expanded&&id==='sorter')el('plantView').append(feed);
  else if(feed.parentElement===el('plantView'))el('controls').after(feed);
  el('fullscreen').textContent=expanded?'Sair da tela cheia':'Tela cheia';
});
let workshop=null;
try{workshop=createWorkshop(el('scene3d'));}catch(error){console.warn('Visualização 3D:',error);}
canvas.hidden=Boolean(workshop);
canvas.style.display=workshop?'none':'block';
if(!workshop){el('stage').style.display='none';canvas.title='Vista isométrica de compatibilidade';}

function resetFrameClock(){lastTime=performance.now();budget=0;priorPose=null;}
window.addEventListener('lab-visibility-change',event=>{if(!event.detail.active)releaseAll();resetFrameClock();});
document.addEventListener('visibilitychange',resetFrameClock);
loadScenario();
if(storageWarning)projectStatus.textContent=storageWarning;
requestAnimationFrame(loop);
</script>
</body></html>
