(() => {
  'use strict';
  const toggle=document.querySelector('.menu-toggle'),nav=document.querySelector('#mobile-nav');
  if(!toggle||!nav)return;
  const close=()=>{nav.hidden=true;toggle.setAttribute('aria-expanded','false');toggle.setAttribute('aria-label','Open navigation');};
  toggle.addEventListener('click',()=>{const open=toggle.getAttribute('aria-expanded')==='true';nav.hidden=open;toggle.setAttribute('aria-expanded',String(!open));toggle.setAttribute('aria-label',open?'Open navigation':'Close navigation');});
  document.addEventListener('keydown',e=>{if(e.key==='Escape'&&!nav.hidden){close();toggle.focus();}});
  document.addEventListener('click',e=>{if(!e.target.closest('.site-header'))close();});
  document.addEventListener('focusin',e=>{if(!e.target.closest('.site-header'))close();});
  window.addEventListener('resize',()=>{if(window.innerWidth>800)close();});
})();

// WooCommerce Blocks dispatch these events after a successful Store API update.
let nailauraBadgeTimer;
['wc-blocks_added_to_cart','wc-blocks_removed_from_cart'].forEach(name=>{
 document.body.addEventListener(name,()=>{
  clearTimeout(nailauraBadgeTimer);
  nailauraBadgeTimer=setTimeout(async()=>{
   if(!window.nailauraCartEndpoint)return;
   try{
    const response=await fetch(window.nailauraCartEndpoint,{method:'POST',credentials:'same-origin'});
    if(!response.ok)return;
    const data=await response.json();
    const markup=data.fragments?.['a.nailaura-cart-link'];
    if(markup){const template=document.createElement('template');template.innerHTML=markup;const next=template.content.querySelector('a.nailaura-cart-link');if(next)document.querySelector('a.nailaura-cart-link')?.replaceWith(next);}
   }catch{/* Native cart stays usable if the optional badge refresh fails. */}
  },120);
 });
});
// Informational size helper; commerce options remain controlled by WooCommerce.
document.querySelector('#size-form')?.addEventListener('submit',event=>{
 event.preventDefault();
 const data=new FormData(event.target);
 const widths=['thumb','index','middle','ring','pinky'].map(key=>Number(data.get(key)));
 const rows={XS:[14,10,11,10,7],S:[15,11,12,11,8],M:[16,12,13,12,9],L:[17,13,14,13,10]};
 const match=Object.entries(rows).find(([,row])=>row.every((value,index)=>value===widths[index]));
 document.querySelector('#size-result').textContent=match?`This hand matches size ${match[0]}. Measure the other hand too and check the available sizes on the product page.`:'These measurements need a custom fit. Check whether custom sizing is available for your chosen product before ordering.';
});
