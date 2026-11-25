/* Rolagem com passos menores, compartilhada pelo portal e seus simuladores. */
(()=>{
  function install(win){
    let doc;
    try{doc=win.document;if(doc.labSlowScroll)return;doc.labSlowScroll=true;}catch{return;}
    win.addEventListener('wheel',event=>{
      // Os simuladores continuam responsáveis pelo zoom e pelos gestos próprios.
      if(event.defaultPrevented||event.ctrlKey||event.metaKey||event.shiftKey||!event.deltaY||Math.abs(event.deltaX)>Math.abs(event.deltaY))return;
      const unit=event.deltaMode===1?16:event.deltaMode===2?win.innerHeight:1;
      const amount=Math.sign(event.deltaY)*Math.min(36,Math.abs(event.deltaY)*unit*.3);
      const canScroll=node=>node&&node.scrollHeight>node.clientHeight+1&&(amount<0?node.scrollTop>0:node.scrollTop+node.clientHeight<node.scrollHeight-1);
      let scope=win,node=event.target instanceof win.Element?event.target:null,target=null;
      while(scope){
        while(node){
          if(/auto|scroll/.test(scope.getComputedStyle(node).overflowY)&&canScroll(node)){target=node;break;}
          node=node.parentElement;
        }
        if(target)break;
        if(canScroll(scope.document.scrollingElement)){target=scope.document.scrollingElement;break;}
        try{if(scope===scope.parent)break;node=scope.frameElement;scope=scope.parent;if(!node)break;}catch{break;}
      }
      if(target){event.preventDefault();target.scrollTop+=amount;}
    },{passive:false});
    const watched=new WeakSet();
    function watch(frame){
      if(watched.has(frame))return;
      watched.add(frame);
      const connect=()=>{try{install(frame.contentWindow);}catch{}};
      frame.addEventListener('load',connect);connect();
    }
    doc.querySelectorAll('iframe').forEach(watch);
    new win.MutationObserver(records=>{
      for(const record of records)for(const node of record.addedNodes){
        if(node.nodeType!==1)continue;
        if(node.matches('iframe'))watch(node);
        node.querySelectorAll('iframe').forEach(watch);
      }
    }).observe(doc,{childList:true,subtree:true});
  }
  install(window);
})();
