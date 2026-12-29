/* (20.11 owner, phone: «размеры разные, скачет») on phones / tablets the slider window keeps ONE height — the tallest card — so
   nothing below it jumps when the tabs change; on a computer it follows the open card (owner 19.11 «компактно») */
window.ssxH=function(r,i){ var cs=r.querySelectorAll('.card'); if(innerWidth<1001){ var m=0; cs.forEach(function(c){ m=Math.max(m,c.offsetHeight); }); return m; } return cs[i]?cs[i].offsetHeight:0; };
/* other languages: translated label -> English (window.SS_EN comes with home-app-<lang>.js), so text matchers keep working */
window.ssT=function(s){var m=window.SS_TR||{};return m[s]||s;};
window.ssEN=function(s){s=String(s||'').trim();var m=window.SS_EN||{};return m[s]||s;};
(function(){
  /* arrived via the player's no-reload navigation: the theme header / site footer of the previous page are hidden by CSS
     (body.ss-newhome) instead of reloading, so the music keeps playing (owner 12.11.2026) */
  document.body.classList.add('ss-newhome');
  /* play icon = the triangle from the SD logo, same on every page */
  window.SS_TRI='M6.87 3.80L6.80 20.23L6.95 20.30L19.40 12.49L19.47 11.98L19.32 11.83L7.09 3.80ZM9.23 8.07L15.57 11.98L15.57 12.27L15.57 12.57L15.34 12.71L9.16 16.32L9.08 15.73L9.08 8.22Z';
  window.ssTri=function(sz){ sz=sz||18; return '<svg width="'+sz+'" height="'+sz+'" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="'+window.SS_TRI+'"></path></svg>'; };
  /* one shared DOM watcher instead of timers: runs fixes once per frame, only when the page changes */
  if(!window.ssOnDom){ var ssQ=[], ssP=0; window.ssOnDom=function(f){ ssQ.push(f); try{ f(); }catch(x){} }; new MutationObserver(function(){ if(ssP) return; ssP=1; requestAnimationFrame(function(){ ssP=0; ssQ.forEach(function(f){ try{ f(); }catch(x){} }); }); }).observe(document.documentElement,{childList:true,subtree:true}); }
  window.ssOnDom(function(){ document.querySelectorAll('path[d="M8 5v14l11-7z"],path[d="M7 4l13 8-13 8z"]').forEach(function(p){ p.setAttribute('d',window.SS_TRI); p.setAttribute('fill-rule','evenodd'); }); });
  /* account links (Sign in, Favorites, Saved, Account) → My account: login with 3 tabs for guests,
     the client dashboard for clients, the Producer space for vendors (server decides) */
  window.ssOnDom(function(){ document.querySelectorAll('#ss-app a[href="#top"], #ss-app a[href="#shop"]').forEach(function(a){ var t=(ssEN(a.textContent)+' '+(a.getAttribute('aria-label')||'')).trim(); if(/Sign in|Favorites|Saved/i.test(t)) a.setAttribute('href','https://solid-sound.net/en/my-account/'+(/Favorites|Saved/i.test(t)?'#favourites':'')); }); });
  /* open dropdowns in the header close on any click outside them */
  document.addEventListener('click',function(e){
    var t=e.target; document.querySelectorAll('#ss-app header button[aria-expanded="true"]').forEach(function(b){
      if(b.getAttribute('aria-label')==='Main menu') return;
      var w=b.parentElement; if(w ? !w.contains(t) : false){ b.click(); }
    });
  },true);
  /* (12.11.2026) links from home now switch pages WITHOUT reload (music keeps playing); other pages build their own header */
  /* chat bubble above the bottom app bar on phones; normal position when the chat is open */
  function tdFix(f){ var up=(f.offsetHeight < 300) ? window.innerWidth < 761 : false; var v=up ? 'translateY(-84px)' : 'none'; if(f.style.transform!==v){ f.style.setProperty('transform',v,'important'); } }
  window.ssOnDom(function(){ var f=document.getElementById('tidio-chat-iframe'); if(!f ? true : f.ssRo) return; f.ssRo=1; tdFix(f); if(window.ResizeObserver) new ResizeObserver(function(){ tdFix(f); }).observe(f); });
  /* back-to-top arrow above the chat bubble */
  (function(){
    var t=document.createElement('button'); t.type='button'; t.id='ss-top'; t.setAttribute('aria-label','Back to top');
    t.innerHTML='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"></path></svg>';
    t.style.cssText='position:fixed;right:18px;z-index:2147483000;width:48px;height:48px;border-radius:50%;border:1px solid rgba(255,255,255,0.14);background:#1E2630;color:#F59E0B;display:none;align-items:center;justify-content:center;padding:0;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,0.45)';
    t.addEventListener('click',function(){ try{ window.scrollTo({top:0,behavior:'smooth'}); }catch(x){} setTimeout(function(){ if(window.scrollY > 0) window.scrollTo(0,0); },700); });
    document.body.appendChild(t);
    function place(){
      var f=document.getElementById('ssb') || document.getElementById('tidio-chat-iframe'), base;
      if(f){ var r=f.getBoundingClientRect(); base=(window.innerHeight-r.top)+6; } else { base=(window.innerWidth < 761) ? 96 : 24; }
      if(base > window.innerHeight*0.6) base=(window.innerWidth < 761) ? 180 : 110;
      t.style.bottom=base+'px';
      /* phones: no floating back-to-top (it covered text next to the chat bubble; Home is in the bottom bar) */
      t.style.display=(window.scrollY > 500 && window.innerWidth > 760) ? 'flex' : 'none';
    }
    var plP=0; function plQ(){ if(plP) return; plP=1; requestAnimationFrame(function(){ plP=0; place(); }); }
    window.addEventListener('scroll',plQ,{passive:true}); window.addEventListener('resize',plQ,{passive:true}); plQ();
  })();
  /* real search + voice dictation in the header search */
  function ssSearch(q){ q=(q||'').trim(); if(!q) return; if(window.ssAI ? (window.ssAIon ? window.ssAIon() : true) : false){ window.ssAI(q); return; } try{if(window.gtag)gtag('event','search',{search_term:q});}catch(x){} location.href='https://solid-sound.net/?post_type=product'+String.fromCharCode(38)+'s='+encodeURIComponent(q); }
  document.addEventListener('keydown',function(e){ if(e.key==='Enter' ? (e.target.id==='top-q'||e.target.id==='ss-app-q') : false){ e.preventDefault(); ssSearch(e.target.value); } },true);
  document.addEventListener('click',function(e){
    if(!e.target.closest) return;
    var f=e.target.closest('#ss-app header form button'); if(!f) return;
    if(/^\s*Find\s*$/.test(ssEN(f.textContent))){ e.preventDefault(); ssSearch(((document.getElementById('top-q')||document.getElementById('ss-app-q'))||{}).value); return; }
    if(!f.classList.contains('ss-mic')) return;
    e.preventDefault(); e.stopPropagation(); e.stopImmediatePropagation();
    var inp=(document.getElementById('top-q')||document.getElementById('ss-app-q')); var SR=window.SpeechRecognition || window.webkitSpeechRecognition;
    if(!SR){ if(window.ssMic) window.ssMic(false,'Voice not supported here, type instead'); if(inp){ inp.focus(); } return; }
    if(window.ssRec){ try{window.ssRec.stop();}catch(x){} window.ssRec=null; if(window.ssMic) window.ssMic(false); return; }
    var r=new SR(); window.ssRec=r; r.lang=(navigator.language||'en-US'); r.interimResults=true; r.maxAlternatives=1;
    if(window.ssMic) window.ssMic(true);
    r.onresult=function(ev){ var txt=''; for(var i=0;i<ev.results.length;i++){ txt+=ev.results[i][0].transcript; } if(inp){ var set=Object.getOwnPropertyDescriptor(HTMLInputElement.prototype,'value').set; set.call(inp,txt); inp.dispatchEvent(new Event('input',{bubbles:true})); } if(ev.results[ev.results.length-1].isFinal){ try{ r.stop(); }catch(x){} ssSearch(txt); } };
    r.onend=function(){ if(window.ssRec===r) window.ssRec=null; if(window.ssMic) window.ssMic(false); };
    r.onerror=function(ev){ if(window.ssRec===r) window.ssRec=null; if(window.ssMic) window.ssMic(false, (ev ? ev.error==='no-speech' : false) ? 'Didn’t catch that, tap the mic again' : 'Mic blocked, allow microphone or type'); };
    try{ r.start(); }catch(x){ window.ssRec=null; if(window.ssMic) window.ssMic(false); }
  },true);
  var AU=new Audio(); AU.preload='none'; var CUR='';
  document.addEventListener('click',function(e){
    if(!e.target.closest) return;
    var b=e.target.closest('#ss-app button'); if(!b) return;
    if(b.closest('header')) return; var lab=b.getAttribute('aria-label')||''; if(!/^(Play|Pause|Stop)/i.test(lab)) return;
    if(b.closest('.ss-ab,.ssx')) return; /* examples and the first screen have their own players */
    var art=b.closest('article'); if(art && art.querySelector('.ss-pw .ssw-btn')) return; /* product cards play through the site player */
    /* the product cover must be in the same card: stop as soon as a parent holds more than one cover (= a list of cards) */
    var n=b, cov=null, lv=0; while(n && lv++<8){ if(n.querySelectorAll){ var cs=n.querySelectorAll('.ss-cov'); if(cs.length>1) break; if(cs.length===1){ cov=cs[0]; break; } } n=n.parentElement; }
    var name=cov?(cov.getAttribute('aria-label')||'').replace(/^Open /,''):'';
    if(!name){ if(/Pause|Stop/i.test(lab)){AU.pause();CUR='';} return; }
    /* demos of ranked products (window.SS_CATALOG, printed by the server); added here because the app data loads later */
    if(window.SS_CATALOG){ window.SS_MP3=window.SS_MP3||{}; window.SS_CATALOG.forEach(function(c){ if(!c.mp3) return; var hit=0; for(var k in window.SS_MP3){ if(String(c.name||'').indexOf(k)===0){ window.SS_MP3[k]=c.mp3; hit=1; } } if(!hit && !window.SS_MP3[c.name]) window.SS_MP3[c.name]=c.mp3; }); } /* 18.12: the current demo from the server wins over the names in patches.js (-norm files) */
    var key=null; for(var k in window.SS_MP3){ if(name.indexOf(k)===0) key=k; }
    if(!key) return;
    if(CUR===key){ AU.pause(); CUR=''; return; }
    var f=window.SS_MP3[key]; AU.src=/^https?:/.test(f) ? f : 'https://solid-sound.net/wp-content/uploads/'+f; AU.play(); CUR=key;
    try{if(window.gtag)gtag('event','play_demo',{item_name:key,source:'new_home'});}catch(x){}
  },true);
  var FREE='https://solid-sound.net/en/free/';
  document.addEventListener('click',function(e){
    if(!e.target.closest) return;
    var b=e.target.closest('#ss-app button,#ss-app a'); if(!b) return;
    var t=ssEN(b.textContent), form=b.closest('form'), mail=form?form.querySelector('input[type=email]'):null;
    if(mail?/pack|coupon|starter|demo|send|download/i.test(t):false){
      e.preventDefault(); var v=(mail.value||'').trim();
      if(!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v)){mail.focus();mail.style.outline='2px solid #F59E0B';return;}
      try{if(window.gtag)gtag('event','generate_lead',{method:'new_home',cta:t});}catch(x){}
      location.href=FREE+'?email='+encodeURIComponent(v)+String.fromCharCode(38)+'src=new-home'; return;
    }
    if(/Upload demo|Drop or choose|Send for free feedback/i.test(t)){e.preventDefault();location.href=FREE;}
  },true);
})();
/* Account menu on the home app: "Sign in" (guest) / "My account" (logged in) opens a small menu */
(function(){
  var MYA='https://solid-sound.net/en/my-account/', VND='https://solid-sound.net/en/store-manager/';
  var R=window.ssRole||'guest', OUT=window.ssLogout||MYA+'customer-logout/';
  var P={user:'M16 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM4 21c1.5-4 4.5-6 8-6s6.5 2 8 6',sell:'M12 15V3m0 0L8 7m4-4l4 4M4 14v5a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-5',
    bag:'M6 7h12l1 14H5zM9 7a3 3 0 0 1 6 0',dl:'M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2',doc:'M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9zM14 3v6h6',out:'M10 17l5-5-5-5M15 12H3M14 3h6v18h-6'};
  var client=[['My account','user',MYA],['Purchases','bag',MYA+'orders/'],['Downloads','dl',MYA+'downloads/'],['Settings','doc',MYA+'edit-account/']];
  var items=R==='guest' ? [['Log in','user',MYA+'?ss_tab=login'],['Create account','user',MYA+'?ss_tab=reg'],['Become a vendor','sell',MYA+'?ss_tab=sell']]
    : client.concat(R==='vendor' || R==='admin' ? [['Producer space','sell',VND]] : [['Start selling','sell','https://solid-sound.net/sell/']],[['Log out','out',OUT]]);
  var st=document.createElement('style');
  st.textContent='.ss-pop{position:fixed;z-index:2147483001;min-width:220px;padding:6px;background:#131B2E;border:1px solid rgba(255,255,255,.08);border-radius:14px;box-shadow:0 18px 40px rgba(0,0,0,.6);font-family:"Exo 2",system-ui,sans-serif}.ss-pop a{display:flex;align-items:center;gap:10px;padding:10px;border-radius:10px;color:#E5E7EB;font-weight:600;font-size:14px;text-decoration:none}.ss-pop a:hover{background:#1A2540;color:#fff}.ss-pop svg{color:#F59E0B;flex:none}';
  document.head.appendChild(st);
  var box=null;
  function close(){ if(box){ box.remove(); box=null; } }
  function open(a){
    close(); box=document.createElement('div'); box.id='ss-acc'; box.className='ss-pop'; box.setAttribute('role','menu');
    box.innerHTML=items.map(function(i){ return '<a role="menuitem" href="'+i[2]+'"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'+P[i[1]]+'"></path></svg>'+ssT(i[0])+'</a>'; }).join('');
    document.body.appendChild(box);
    var r=a.getBoundingClientRect(), w=box.offsetWidth, h=box.offsetHeight;
    var left=Math.min(Math.max(8,r.right-w), innerWidth-w-8), top=r.bottom+6;
    if(top+h>innerHeight-8) top=Math.max(8,r.top-h-6); /* bottom bar on phones: open upwards */
    box.style.left=left+'px'; box.style.top=top+'px';
  }
  document.addEventListener('click',function(e){
    var a=e.target.closest ? e.target.closest('#ss-app a[href="#account"]') : null;
    if(a){ e.preventDefault(); e.stopPropagation(); box ? close() : open(a); return; }
    if(box && !box.contains(e.target)) close();
  },true);
  addEventListener('scroll',close,{passive:true}); addEventListener('resize',close,{passive:true});
  document.addEventListener('keydown',function(e){ if(e.key==='Escape') close(); });
})();
/* Language menu on the home app: the "EN" button lists every language of this page (Polylang hreflang links), as text */
(function(){
  var N={en:'English',uk:'Українська',de:'Deutsch',fr:'Français',es:'Español',it:'Italiano',pt:'Português',pl:'Polski',ru:'Русский'};
  function code(c){ c=(c||'').toLowerCase().slice(0,2); return c==='uk' ? 'UA' : c.toUpperCase(); }
  var L=[]; document.querySelectorAll('link[rel="alternate"][hreflang]').forEach(function(l){ var k=(l.getAttribute('hreflang')||'').toLowerCase().slice(0,2); if(!k||k==='x-'||L.some(function(x){ return x.k===k; })) return; L.push({k:k,h:l.href}); });
  var cur=code(document.documentElement.lang||'en');
  window.ssOnDom && ssOnDom(function(){ var b=document.querySelector('#ss-app button[aria-label^="Language"]'); if(b && b.textContent!==cur) b.textContent=cur; });
  if(L.length<2) return;
  var box=null;
  function close(){ if(box){ box.remove(); box=null; } }
  document.addEventListener('click',function(e){
    var b=e.target.closest ? e.target.closest('#ss-app button[aria-label^="Language"]') : null;
    if(b){
      e.preventDefault(); e.stopPropagation(); if(box){ close(); return; }
      box=document.createElement('div'); box.className='ss-pop'; box.setAttribute('role','menu');
      box.innerHTML=L.map(function(l){ var c=code(l.k); return '<a role="menuitem" hreflang="'+l.k+'" href="'+l.h+'"'+(c===cur?' style="background:#1A2540"':'')+'><b style="min-width:28px;color:#F59E0B;font-weight:800">'+c+'</b>'+(N[l.k]||c)+'</a>'; }).join('');
      document.body.appendChild(box);
      var r=b.getBoundingClientRect(), w=box.offsetWidth;
      box.style.left=Math.min(Math.max(8,r.right-w),innerWidth-w-8)+'px'; box.style.top=(r.bottom+6)+'px';
      return;
    }
    if(box && !box.contains(e.target)) close();
  },true);
  addEventListener('scroll',close,{passive:true}); addEventListener('resize',close,{passive:true});
})();
/* Precise scroll to a home section: its heading lands just under the sticky header, so the whole block fits */
function ssGoTo(sec){
  var h=sec.querySelector('h2') || sec, hdr=document.querySelector('#ss-app header'), bar=document.getElementById('wpadminbar');
  var off=(hdr ? hdr.getBoundingClientRect().height : 90) + (bar ? bar.offsetHeight : 0) + 14;
  var y=window.scrollY + h.getBoundingClientRect().top - off;
  try{ window.scrollTo({top:Math.max(0,y),behavior:'smooth'}); }catch(x){ window.scrollTo(0,Math.max(0,y)); }
}
window.ssGoTo=ssGoTo;
/* Home menu (desktop with a mouse): hover opens the dropdown; a click on "Products" / "Services" itself scrolls
   to that section of the home page; the dropdown items lead to the full pages. Touch screens keep tap = open. */
(function(){
  if(!(window.matchMedia && matchMedia('(hover:hover) and (pointer:fine)').matches)) return;
  var TARGET={Products:'shop',Services:'services'};
  function label(b){ var s=b.querySelector('span'); return s ? (s.textContent||'').trim() : ''; }
  function menuBtn(el){ return el && el.closest ? el.closest('#ss-app header nav[aria-label="Main"] button[aria-expanded]') : null; }
  /* real clicks on Products/Services: scroll instead of toggling (synthetic clicks from hover still toggle) */
  document.addEventListener('click',function(e){
    var b=menuBtn(e.target); if(!b || !e.isTrusted) return;
    var id=TARGET[label(b)]; if(!id) return;
    var sec=document.getElementById(id); if(!sec) return;
    e.preventDefault(); e.stopPropagation();
    if(b.getAttribute('aria-expanded')==='true') b.click();
    ssGoTo(sec);
  },true);
  /* hover opens / leaving closes (small delay so the pointer can travel into the dropdown) */
  var timer=null;
  document.addEventListener('mouseover',function(e){
    var nav=e.target.closest ? e.target.closest('#ss-app header nav[aria-label="Main"]') : null; if(!nav) return;
    /* the top-level item under the pointer (a link like Home/Wiki, or a dropdown wrapper) */
    var item=e.target; while(item && item.parentElement && !item.parentElement.matches('nav[aria-label="Main"], nav[aria-label="Main"] > sc-for, nav[aria-label="Main"] > div:not([style*="position: relative"])')) item=item.parentElement;
    var btn=item && item.querySelector ? item.querySelector('button[aria-expanded]') : null;
    if(btn && btn.closest('[role="menu"], div[style*="position: absolute"]')) btn=null;
    clearTimeout(timer);
    nav.querySelectorAll('button[aria-expanded="true"]').forEach(function(o){ if(o!==btn) o.click(); });
    if(btn && btn.getAttribute('aria-expanded')!=='true') btn.click();
  });
  document.addEventListener('mouseout',function(e){
    var nav=e.target.closest ? e.target.closest('#ss-app header nav[aria-label="Main"]') : null; if(!nav) return;
    if(e.relatedTarget && nav.contains(e.relatedTarget)) return;
    clearTimeout(timer);
    timer=setTimeout(function(){ nav.querySelectorAll('button[aria-expanded="true"]').forEach(function(o){ o.click(); }); },250);
  });
})();
/* Scroll-spy: while the products / services section is on screen, its menu item lights up (and Home dims).
   IntersectionObserver only — no scroll polling. */
(function(){
  if(!window.IntersectionObserver) return;
  var MAP={shop:'Products',services:'Services'}, cur='';
  var st=document.createElement('style');
  st.textContent='#ss-app header .ss-spy{color:#F59E0B!important}#ss-app header .ss-spy-off{color:#94A3B8!important}';
  document.head.appendChild(st);
  function paint(){
    var nav=document.querySelector('#ss-app header nav[aria-label="Main"]'); if(!nav) return;
    nav.querySelectorAll('button[aria-expanded]').forEach(function(b){ var s=b.querySelector('span'); var on=!!cur && s && ssEN(s.textContent)===MAP[cur]; b.classList.toggle('ss-spy',on); });
    var home=nav.querySelector('a[href$="/en/"],a[href$="/ua/"],a[href$="/de/"],a[href$="/fr/"],a[href$="/es/"],a[href$="/it/"],a[href$="/pt/"]'); if(home) home.classList.toggle('ss-spy-off',!!cur);
  }
  var seen={};
  var io=new IntersectionObserver(function(es){
    es.forEach(function(e){ seen[e.target.id]=e.isIntersecting; });
    var n=''; ['shop','services'].forEach(function(id){ if(seen[id]) n=n||id; });
    if(n!==cur){ cur=n; paint(); }
  },{rootMargin:'-40% 0px -50% 0px'});
  var watched={};
  (window.ssOnDom||function(f){f();})(function(){
    ['shop','services'].forEach(function(id){ var el=document.getElementById(id); if(el && watched[id]!==el){ watched[id]=el; io.observe(el); } });
    paint();
  });
})();
/* Logo = Home button with a press effect (same as on the other pages) */
(function(){
  var st=document.createElement('style');
  st.textContent='#ss-app header a[aria-label^="Solid Sound"]{-webkit-tap-highlight-color:transparent;cursor:pointer}#ss-app header a[aria-label^="Solid Sound"] svg{transform-origin:50% 60%;transition:transform .34s cubic-bezier(.34,1.8,.5,1),filter .22s}#ss-app header a.ss-press[aria-label^="Solid Sound"] svg{transform:scale(.86) translateY(1px);filter:brightness(.75);transition:transform .07s ease-out,filter .07s}';
  document.head.appendChild(st);
  function lg(t){ return t && t.closest ? t.closest('#ss-app header a[aria-label^="Solid Sound"]') : null; }
  document.addEventListener('pointerdown',function(e){ var a=lg(e.target); if(a) a.classList.add('ss-press'); },true);
  ['pointerup','pointercancel','pointerleave'].forEach(function(n){ document.addEventListener(n,function(e){ var a=lg(e.target); if(a) setTimeout(function(){ a.classList.remove('ss-press'); },60); },true); });
  document.addEventListener('click',function(e){
    var a=lg(e.target); if(!a || e.metaKey || e.ctrlKey) return;
    e.preventDefault(); a.classList.add('ss-press'); setTimeout(function(){ a.classList.remove('ss-press'); },110);
    setTimeout(function(){ try{ window.scrollTo({top:0,behavior:'smooth'}); }catch(x){ window.scrollTo(0,0); } },120);
  },true);
})();
/* Same precise scroll for in-page links to the products / services blocks (bottom bar Shop/Studio, buttons) */
document.addEventListener('click',function(e){
  var a=e.target.closest ? e.target.closest('#ss-app a[href="#shop"], #ss-app a[href="#services"], #ss-app a[href="#examples"], #ss-app a[href="#reviews"], #ss-app a[href="#dashboard"]') : null; if(!a || e.defaultPrevented) return;
  var sec=document.getElementById(a.getAttribute('href').slice(1)); if(!sec || !window.ssGoTo) return;
  e.preventDefault();
  /* close an open dropdown / menu sheet first, then scroll */
  document.querySelectorAll('#ss-app header button[aria-expanded="true"]').forEach(function(b){ b.click(); });
  window.ssGoTo(sec);
});
/* Arriving from another page with /en/#examples etc.: scroll once the block has rendered */
(function(){
  var id=(location.hash||'').slice(1); if(!/^(shop|services|examples|reviews|dashboard)$/.test(id)) return;
  var done=0;
  window.ssOnDom(function(){ if(done) return; var s=document.getElementById(id); if(!s || !s.offsetHeight || !window.ssGoTo) return; done=1; setTimeout(function(){ window.ssGoTo(s); },300); });
})();
/* Shopping assistant on the first screen: task list → the slider moves to that task's card.
   Event delegation (the block is rendered by the home app), choice remembered, swipe on phones. */
(function(){
  function el(){ return document.querySelector('#ss-app .ssx'); }
  function idx(b){ return +(b.getAttribute('data-i')||0); }
  function go(i, quiet){
    var r=el(); if(!r) return;
    var tabs=r.querySelectorAll('.tasks button'), cards=r.querySelectorAll('.card'), dots=r.querySelectorAll('.dots i');
    i=Math.max(0,Math.min(cards.length-1,i));
    r.querySelector('.track').style.transform='translateX('+(-100*i)+'%)';
    /* (owner 19.11: «подгони, чтобы всё было компактно») the window is as tall as the OPEN card (no empty space under short
       ones); the height change is animated in CSS (.ssx .vp transition), so the block below glides instead of jumping */
    r.querySelector('.vp').style.height=window.ssxH(r,i)+'px';
    tabs.forEach(function(t,k){ t.classList.toggle('on',k===i); });
    dots.forEach(function(d,k){ d.classList.toggle('on',k===i); });
    r.setAttribute('data-cur',i);
    if(!quiet){ try{ localStorage.setItem('ss_task',i); }catch(e){} var tl=r.querySelector('.tasks'); if(tabs[i] && tl){ var L=tabs[i].offsetLeft-tl.offsetLeft, R=L+tabs[i].offsetWidth; if(L<tl.scrollLeft || R>tl.scrollLeft+tl.clientWidth) tl.scrollTo({left:Math.max(0,L-12),behavior:'smooth'}); }
      try{ if(window.gtag) gtag('event','select_task',{task:(tabs[i]||{}).textContent}); }catch(x){} }
  }
  /* (owner 19.11: «сделай его интерактивным, пускай листается сам») the slider turns by itself every 7 s, looping, with a
     progress line under the active task. It waits while the pointer is over it, while it is off screen or the tab is
     hidden, and stops for good as soon as the visitor touches it (tap, click, key, swipe). Off with reduced motion. */
  (function(){
    var T=9000, /* owner 20.11: «автопрокрутку чуть дольше» (was 7 s) */ timer=0, stopped=false, seen=true, hold=false, cur=null;
    function rm(){ try{ return matchMedia('(prefers-reduced-motion: reduce)').matches; }catch(e){ return false; } }
    function clear(){ clearTimeout(timer); timer=0; }
    function bar(r){ r.classList.remove('ss-auto'); void r.offsetWidth; r.classList.add('ss-auto'); }
    function arm(){ clear(); var r=el(); if(!r || stopped || hold || !seen || document.hidden || rm()) return; if(r.querySelectorAll('.card').length<2) return;
      r.style.setProperty('--ssx-t',T+'ms'); bar(r); timer=setTimeout(function(){ var r2=el(); if(!r2 || stopped) return; var n=r2.querySelectorAll('.card').length; go(((+(r2.getAttribute('data-cur')||0))+1)%n, true); arm(); }, T); }
    function stop(){ if(stopped) return; stopped=true; clear(); var r=el(); if(r){ r.classList.remove('ss-auto'); r.classList.remove('ss-hold'); } }
    window.ssxStop=stop; /* a sideways swipe of the cards (handler below) stops it too */
    function wire(r){ if(r===cur) return; cur=r;
      /* (owner 19.11: «листался до тех пор, пока человек не клацнет на какую-то кнопку или меню»; «отключи остановку слайдера
         при прокрутке сайта») only a real click / tap / key press stops it — scrolling (wheel, finger swipe on the page) does not */
      if('IntersectionObserver' in window) new IntersectionObserver(function(es){ seen=es[0].isIntersecting; if(seen) arm(); else clear(); },{threshold:0.35}).observe(r);
      setTimeout(arm, 1500); }
    document.addEventListener('visibilitychange',function(){ if(document.hidden) clear(); else arm(); });
    document.addEventListener('click',function(e){ if(e.isTrusted && !(e.target.closest && e.target.closest('#ss-cc'))) stop(); },{capture:true,passive:true}); /* clicks made by our own code do not count */ /* the cookie banner does not count */
    document.addEventListener('keydown',function(e){ if(!/^(Arrow|Page|Home|End| $|Spacebar)/.test(e.key) || (e.target.closest && e.target.closest('input,textarea,select,button,a,[role=tab]'))) stop(); },{capture:true,passive:true});
    (window.ssOnDom||function(f){f();})(function(){ var r=el(); if(r && r!==cur) wire(r); });
  })();
  document.addEventListener('click',function(e){
    var r=el(); if(!r || !r.contains(e.target)) return;
    var t=e.target.closest('.tasks button'); if(t){ e.preventDefault(); go(idx(t)); return; }
    var d=e.target.closest('.dots i'); if(d){ go([].indexOf.call(d.parentNode.children,d)); return; }
    var c=e.target.closest('.chips span'); if(!c || c.parentNode.classList.contains('fixed')) return;
    if(!c.parentNode.classList.contains('one')){ c.classList.toggle('on'); return; }
    [].forEach.call(c.parentNode.children,function(x){ x.classList.toggle('on',x===c); });
    var k=c.closest('.card'), h=c.getAttribute('data-h'); if(!k||!h) return;
    k.querySelectorAll('[data-link]').forEach(function(a){ a.href=h; });
    var ti=k.querySelector('[data-ti]'), pr=k.querySelector('[data-pr]');
    if(ti) ti.textContent=c.getAttribute('data-t'); if(pr) pr.textContent=c.getAttribute('data-p');
  });
  /* swipe (14.11.2026, Samsung A31 / iPhone): only a clearly sideways swipe changes the card — scrolling the page with a
     slightly diagonal finger used to flip it. Direction is decided on the first ~10 px of movement and then locked. */
  /* (17.11.2026 owner: «слайдер туго листается») the card follows the finger / mouse while dragging; a short quick
     flick or a drag of 15% of the width turns the page; the edges spring back. Vertical scrolling stays free. */
  var x0=null, y0=0, t0=0, dir='', dxNow=0, raf=0, drag=null, mouse=false;
  function start(x,y,target){ var r=el(); x0=null; dir=''; dxNow=0; /* 10.12 fix (owner, Samsung: «после того, как пролистнулся и назад вернулся, ползунок плохо работает»): dir stayed 'x' after a swipe, so hold() kept blocking touchmove on the BPM range */ if(!r || !target.closest || !target.closest('#ss-app .ssx .track') || target.closest('input,select,textarea')) return false;
    var ch=target.closest('.chips'); if(ch && ch.scrollWidth>ch.clientWidth+2) return false; /* a chip row that scrolls sideways keeps its own swipe */
    x0=x; y0=y; t0=Date.now(); dir=''; dxNow=0; drag=r; return true; }
  function paint(){ raf=0; if(!drag) return; var tr=drag.querySelector('.track'), n=drag.querySelectorAll('.card').length, cur=+(drag.getAttribute('data-cur')||0);
    var d=dxNow; if((cur===0 && d>0) || (cur===n-1 && d<0)) d=d/3; /* springy edges */
    tr.style.transition='none'; tr.style.transform='translateX(calc('+(-100*cur)+'% + '+d+'px))'; }
  function move(x,y){ if(x0===null) return false; var dx=x-x0, dy=y-y0;
    if(!dir){ if(Math.abs(dx)<7 && Math.abs(dy)<7) return false; dir = Math.abs(dx)>Math.abs(dy)*0.9 ? 'x' : 'y'; } /* (20.11 owner, A31: «очень тяжело листается») a thumb swipe is an arc — up to ~48° still counts as sideways */
    if(dir!=='x') return false; if(!dxNow) document.documentElement.classList.add('ss-xdrag'); try{ var sel=getSelection(); if(sel && sel.rangeCount) sel.removeAllRanges(); }catch(e){} dxNow=dx; if(!raf) raf=requestAnimationFrame(paint); return true; }
  function end(x){ if(x0===null) return; var r=drag, dx=x-x0, dt=Math.max(1,Date.now()-t0), was=dir; x0=null; drag=null; dir=''; if(!r) return;
    var tr=r.querySelector('.track'); tr.style.transition=''; if(raf){ cancelAnimationFrame(raf); raf=0; }
    var cur=+(r.getAttribute('data-cur')||0), w=r.querySelector('.vp').offsetWidth||360, n=r.querySelectorAll('.card').length;
    document.documentElement.classList.remove('ss-xdrag');
    /* (17.11 «тугой»; 20.11 owner again «туго листается») 8% of the width (60 px max) or a quick 12 px flick turns the page */
    var to=cur; if(was==='x' && (Math.abs(dx)>Math.min(w*0.08,60) || (Math.abs(dx)>12 && Math.abs(dx)/dt>0.15))) to=Math.max(0,Math.min(n-1,cur+(dx<0?1:-1)));
    tr.style.transform='translateX('+(-100*to)+'%)'; /* no leftover offset after a short drag */
    if(was==='x' && window.ssxStop) window.ssxStop();
    if(to!==cur) go(to); else go(cur,true); }
  document.addEventListener('touchstart',function(e){ if(e.touches.length===1) start(e.touches[0].clientX,e.touches[0].clientY,e.target); },{passive:true});
  document.addEventListener('touchmove',function(e){ if(x0!==null) move(e.touches[0].clientX,e.touches[0].clientY); },{passive:true});
  /* (20.11 A31) once the swipe is sideways the page must not crawl up/down under the finger — only the slider's own box
     listens non-passively, the rest of the page keeps fast passive scrolling */
  function hold(e){ if(x0===null || dir!=='x' || !e.cancelable) return; if(e.target.closest && e.target.closest('input,select,textarea')) return; e.preventDefault(); } /* only during our own sideways swipe, never on a form control */
  document.addEventListener('touchend',function(e){ end(e.changedTouches[0].clientX); },{passive:true});
  document.addEventListener('touchcancel',function(){ if(x0!==null) end(x0); },{passive:true});
  /* (owner 20.11 «туго листается») links and covers fill the cards; dragging them with the mouse started the browser's own
     «drag the link/picture» instead of turning the slide — that native drag is off inside the slider */
  document.addEventListener('dragstart',function(e){ if(e.target && e.target.closest && e.target.closest('#ss-app .ssx .track')) e.preventDefault(); },true);
  /* mouse on a computer: drag the card the same way (a click without dragging still works as before) */
  document.addEventListener('mousedown',function(e){ if(e.button===0 && start(e.clientX,e.clientY,e.target)){ mouse=true; } });
  document.addEventListener('mousemove',function(e){ if(mouse && x0!==null && move(e.clientX,e.clientY)) e.preventDefault(); });
  document.addEventListener('mouseup',function(e){ if(!mouse) return; mouse=false; var moved=dir==='x'; end(e.clientX);
    if(moved){ var stop=function(ev){ ev.stopPropagation(); ev.preventDefault(); document.removeEventListener('click',stop,true); }; document.addEventListener('click',stop,true); setTimeout(function(){ document.removeEventListener('click',stop,true); },0); } });
  var done=null;
  (window.ssOnDom||function(f){f();})(function(){ var r=el(); if(!r || r===done) return; done=r; var vp=r.querySelector('.vp'); if(vp) vp.addEventListener('touchmove',hold,{passive:false}); var s=0; try{ s=+localStorage.getItem('ss_task')||0; }catch(e){} go(s,true); });
  var lastW=innerWidth; addEventListener('resize',function(){ if(innerWidth===lastW) return; lastW=innerWidth; var r=el(); if(r) go(+(r.getAttribute('data-cur')||0),true); },{passive:true});
  if('ResizeObserver' in window){ var ro=new ResizeObserver(function(){ var r=el(); if(!r) return; var vp=r.querySelector('.vp'), c=r.querySelectorAll('.card')[+(r.getAttribute('data-cur')||0)], h=c?window.ssxH(r,+(r.getAttribute('data-cur')||0)):0; if(vp && h && Math.abs(vp.offsetHeight-h)>2) vp.style.height=h+'px'; }); /* open card, like go() */
    (window.ssOnDom||function(f){f();})(function(){ var r=el(); if(r && !r.__ro){ r.__ro=1; r.querySelectorAll('.card').forEach(function(c){ ro.observe(c); }); } }); }
})();

/* (12.11.2026) mixing examples: one audio file = BEFORE (0–7.5 s) + AFTER (7.5–15 s), drawn as a waveform.
   The switch jumps to the same moment in the other half; playback loops inside the chosen half. One shared <audio>. */
(function(){
  var CUT=7.5, au=null, cur=null, AFT={};
  function A(){ if(!au){ au=document.createElement('audio'); au.className='ss-abx'; au.preload='none'; document.body.appendChild(au);
    au.addEventListener('timeupdate',tick); au.addEventListener('play',ui); au.addEventListener('pause',ui); } return au; }
  function aft(b){ return b.classList.contains('aft'); }
  function svg(p,c){ var b=''; for(var i=0;i<p.length;i++){ var h=Math.max(2,(p.charCodeAt(i)-48)); b+='<rect x="'+(i*5)+'" y="'+((44-h)/2)+'" width="3" height="'+h+'" rx="1.5"/>'; }
    return 'url("data:image/svg+xml,'+encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '+(p.length*5)+' 44" preserveAspectRatio="none" fill="'+c+'">'+b+'</svg>')+'")'; }
  function paint(){ document.querySelectorAll('#ss-app .ss-ab').forEach(function(b){ var src=b.getAttribute('data-src'), sa=!!AFT[src];
    if(b.classList.contains('aft')!==sa) b.classList.toggle('aft',sa); var on=!!(au && !au.paused && au.getAttribute('src')===src); if(b.classList.contains('on')!==on) b.classList.toggle('on',on);
    var w=b.querySelector('.ss-abw'); if(!w || w.getAttribute('data-k')===b.getAttribute('data-src')) return;
    w.setAttribute('data-k',b.getAttribute('data-src'));
    [['b','pb'],['a','pa']].forEach(function(k){ var p=b.getAttribute('data-'+k[1])||''; var l=w.querySelectorAll('i.'+k[0]); if(l[0]) l[0].style.backgroundImage=svg(p,'#3A4766'); if(l[1]) l[1].style.backgroundImage=svg(p,'#F59E0B'); }); }); }
  (window.ssOnDom||function(f){f();})(paint);
  function ui(){ document.querySelectorAll('#ss-app .ss-ab').forEach(function(b){ var on=!!(au && !au.paused && au.getAttribute('src')===b.getAttribute('data-src')); b.classList.toggle('on', on); var btn=b.querySelector('.ss-abb'); if(btn){ var t=b.getAttribute('data-title')||'this example'; btn.setAttribute('aria-label',(on?'Pause ':'Play ')+t); btn.setAttribute('aria-pressed',on?'true':'false'); } }); }
  function tick(){ if(!cur||!cur.isConnected||cur.getAttribute('data-src')!==au.getAttribute('src')){ if(au&&!au.paused) au.pause(); return; } var t=au.currentTime, d=au.duration||CUT*2, a=aft(cur);
    if(a){ if(t<CUT-0.05) au.currentTime=t=CUT; else if(t>=d-0.25) au.currentTime=t=CUT; }
    else if(t>=CUT-0.1) au.currentTime=t=0;
    var p=Math.max(0,Math.min(100,((a?t-CUT:t)/CUT)*100)); var w=cur.querySelector('.ss-abw'); if(w){ w.style.setProperty('--p',p+'%'); w.setAttribute('aria-valuenow',Math.round(p)); } }
  function start(b,pos){ var x=A(), src=b.getAttribute('data-src');
    if(cur!==b){ if(cur){ var ow=cur.querySelector('.ss-abw'); if(ow) ow.style.setProperty('--p','0%'); } cur=b; }
    if(x.getAttribute('src')!==src){ x.src=src; } /* (18.11.2026) the phone carousel reuses one card for every example: always switch the file */
    var go=function(){ x.currentTime=(aft(b)?CUT:0)+(pos||0); };
    if(x.readyState>=1) go(); else x.addEventListener('loadedmetadata',go,{once:true});
    var p=x.play(); if(p&&p.catch) p.catch(function(){}); }
  document.addEventListener('click',function(e){
    var t=e.target.closest && e.target.closest('#ss-app .ss-ab .ss-abb, #ss-app .ss-ab .ss-abs, #ss-app .ss-ab .ss-abw'); if(!t) return;
    var b=t.closest('.ss-ab'), x=A();
    var same=cur===b && x.getAttribute('src')===b.getAttribute('data-src');
    if(t.classList.contains('ss-abb')){ if(same && !x.paused){ x.pause(); return; } var keep=same ? ((x.currentTime||0)%CUT) : 0; start(b,keep); return; }
    if(t.classList.contains('ss-abw')){ var r=t.getBoundingClientRect(); start(b, Math.max(0,Math.min(CUT-0.2,(e.clientX-r.left)/r.width*CUT))); return; }
    var a=!aft(b); AFT[b.getAttribute('data-src')]=a; b.classList.toggle('aft',a); t.setAttribute('aria-checked',a?'true':'false');
    if(same && !x.paused){ var pos=(x.currentTime||0)%CUT; x.currentTime=(a?CUT:0)+pos; } else start(b,0);
  });
  /* when the home app re-renders and the card disappears, stop */
  document.addEventListener('ssp:navigated',function(){ if(au) au.pause(); });
})();
/* (12.11.2026) assistant BPM: slider and number box move together; type any BPM */
document.addEventListener('input',function(e){
  var r=e.target; if(!r.closest || !r.closest('#ss-app .ssx .rng')) return;
  var box=r.closest('.rng'), rg=box.querySelector('input[type=range]'), nb=box.querySelector('input[type=number]');
  if(r===rg && nb) nb.value=rg.value; else if(r===nb && rg && nb.value!=='') rg.value=Math.max(60,Math.min(200,+nb.value));
});
document.addEventListener('change',function(e){ var r=e.target; if(r.type!=='number' || !r.closest || !r.closest('#ss-app .ssx .rng')) return; if(r.value==='') return; r.value=Math.max(60,Math.min(200,Math.round(+r.value)||128)); });
(window.ssOnDom||function(f){f();})(function(){
  document.querySelectorAll('#ss-app .ssx .rng input[data-v]').forEach(function(r){ if(r.getAttribute('data-i')) return; r.setAttribute('data-i','1'); r.value=r.getAttribute('data-v'); });
});

/* (12.11.2026 owner) Best products: waveform players in the cards (site player, keeps playing across pages).
   The cover play button plays the same track through the site player. */
(function(){
  function rt(pid){ var R=window.SS_RT&&window.SS_RT.p; return R&&R[pid]; }
  function mount(){
    if(!window.SSP||!window.SSP.wave) return;
    document.querySelectorAll('#ss-app .ss-pw[data-pid]').forEach(function(h){
      var pid=h.getAttribute('data-pid'), d=rt(pid); if(!d||!d.s) { h.innerHTML=''; return; }
      var a=h.querySelector('audio');
      if(a && a.getAttribute('data-pid')!==pid){ h.innerHTML=''; a=null; }
      if(!a){ a=document.createElement('audio'); a.className='ss-cardau'; a.preload='none'; a.setAttribute('data-pid',pid); a.src=d.s; h.appendChild(a); }
      window.SSP.wave(a);
    });
  }
  (window.ssOnDom||function(f){f();})(mount);
  document.addEventListener('click',function(e){
    var b=e.target.closest && e.target.closest('#ss-app article button[aria-label^="Play "], #ss-app article button[aria-label^="Pause "]'); if(!b) return;
    var card=b.closest('article'), w=card && card.querySelector('.ss-pw .ssw-btn'); if(!w) return;
    e.preventDefault(); e.stopImmediatePropagation(); w.click();
  },true);
})();

/* (13.11.2026) Black Month −50% (until 30.11, see modules/sale.php): sale price on the first-screen offer */
(window.ssOnDom||function(f){f();})(function(){
  if(Date.now()>new Date('2026-12-06T23:59:59+01:00').getTime()) return;
  document.querySelectorAll('#ss-app .ssx [data-bm]').forEach(function(b){ if(b.textContent===b.getAttribute('data-bm')) return; b.textContent=b.getAttribute('data-bm'); var o=b.parentNode.querySelector('[data-bms]'); if(o) o.hidden=false; });
});

/* (13.11.2026, QA bot) Best products cover ▶ shows ⏸ while its track plays in the site player */
(function(){
  /* (20.11 swarm: «после паузы ▶ остаётся ⏸», «прежняя кнопка всё ещё ⏸») the state comes from the player's own event — playing or not
     and WHICH file — instead of classes that the player updates a moment later */
  var last={playing:false,src:''};
  function same(a,b){ if(!a||!b) return false; try{ return new URL(a,location.href).pathname===new URL(b,location.href).pathname; }catch(e){ return a===b; } }
  function upd(e){
    if(e && e.detail) last={playing:!!e.detail.playing,src:e.detail.src||''};
    document.querySelectorAll('#ss-app article').forEach(function(card){
      var w=card.querySelector('.ss-pw .ssw'), b=card.querySelector('button[aria-label^="Play "],button[aria-label^="Pause "]'); if(!w||!b) return;
      var me=last.playing && same(w.getAttribute('data-src'),last.src); if(b.classList.contains('ss-on')===me) return;
      b.classList.toggle('ss-on',me); b.setAttribute('aria-pressed',me?'true':'false');
      b.setAttribute('aria-label',b.getAttribute('aria-label').replace(/^(Play|Pause) /,me?'Pause ':'Play '));
    });
  }
  document.addEventListener('ssp:state',function(e){ upd(e); });
  (window.ssOnDom||function(f){f();})(upd);
})();

/* (13.11.2026 owner: "у нас покупают и услуги") the home "Add to cart" really adds the product to the WooCommerce cart
   (it used to only change the on-screen state). If "add mixing" is ticked, we send them to the studio calculator to order
   the service (mixing is not a shop product — it is quoted in the calculator). */
(function(){
  /* 25.12 (owner: «Корзина должна быть ajax, я добавил продукт, а его нету в корзине»): one add path for the home cards —
     the Store API answers with the real cart; only then the card shows «In cart» and the badge the real count.
     The real cart is synced into the app when it opens, after «back» (bfcache) and after site navigation:
     no cart cookie = empty (no request); same cart hash as the last check = saved ids (no request); otherwise one Store API read. */
  var S='https://solid-sound.net', nonce=null, adding=false; try{ nonce=sessionStorage.getItem('ss_sn')||null; }catch(e){}
  function keepN(n){ if(n){ nonce=n; try{ sessionStorage.setItem('ss_sn',n); }catch(e){} } }
  function ids(j){ var m={}; (j&&j.items||[]).forEach(function(it){ if(it&&it.id) m[String(it.id)]=true; if(it&&it.parent) m[String(it.parent)]=true; }); return m; }
  function hash(){ var m=document.cookie.match(/(?:^|;\s*)woocommerce_cart_hash=([^;]*)/); return m?m[1]:''; }
  function save(j){ if(window.ssCartKnown) ssCartKnown(j); try{ var n=j.items_count||0; localStorage.setItem('ss_cart_n',String(n)); localStorage.setItem('ss_cart_h',hash()); sessionStorage.setItem('ss_cart_ids',JSON.stringify({h:hash(),m:ids(j),n:n})); if(window.ssCartPaint) ssCartPaint(n); }catch(e){} }
  function apply(m,n){ if(window.ssCartSync) window.ssCartSync(m,n); }
  function getNonce(){ return fetch(S+'/wp-json/wc/store/v1/cart',{credentials:'include',cache:'no-store',headers:{'Accept':'application/json'}}).then(function(r){ keepN(r.headers.get('Nonce')||r.headers.get('X-WC-Store-API-Nonce')); return r.json(); }); }
  function addItem(pid){ return fetch(S+'/wp-json/wc/store/v1/cart/add-item',{method:'POST',credentials:'include',cache:'no-store',headers:{'Content-Type':'application/json','Accept':'application/json','Nonce':nonce||''},body:JSON.stringify({id:+pid,quantity:1})}).then(function(r){ keepN(r.headers.get('Nonce')); return r.json(); }); }
  function inCartAlready(j,pid){ return !!(j&&j.items&&j.items.some(function(it){ return String(it.id)===String(pid); })); }
  /* 25.12 (tester: a second «Add to cart» while the first was still running was silently dropped) adds go one after another in a queue */
  var Q=Promise.resolve();
  window.ssRealAdd=function(pid,ok,wantMix){ var b=document.querySelector('#ss-app .ss-realadd[data-pid="'+pid+'"]'); if(b){ b.disabled=true; b.setAttribute('aria-busy','true'); } Q=Q.then(function(){ return new Promise(function(res){ addOne(pid,function(n,m){ if(b){ b.disabled=false; b.removeAttribute('aria-busy'); } ok(n,m); res(); },wantMix,function(){ if(b){ b.disabled=false; b.removeAttribute('aria-busy'); } res(); }); }); }); };
  function addOne(pid,ok,wantMix,onFail){
    adding=true;
    var done=function(j){ adding=false; save(j); ok(j.items_count, ids(j)); if(wantMix){ var cu=S+'/studio-calculator/?s=mixing'; setTimeout(function(){ if(!(window.sspGo&&window.sspGo(cu))) location.href=cu; },300); } };
    var fail=function(){ adding=false; if(onFail) onFail(); var b=document.querySelector('#ss-app .ss-realadd[data-pid="'+pid+'"]'); if(b){ var t=b.textContent; var NA={uk:'Не додано — натисніть ще раз',de:'Nicht hinzugefügt – tippe erneut',fr:'Non ajouté — touchez à nouveau',es:'No se añadió — toca de nuevo',it:'Non aggiunto — tocca di nuovo',pt:'Não adicionado — toque novamente'},hl=(document.documentElement.lang||'en').slice(0,2).toLowerCase(); b.textContent=NA[hl==='ua'?'uk':hl]||'Not added — tap again'; setTimeout(function(){ b.textContent=t; },2500); } };
    (nonce?Promise.resolve(null):getNonce()).then(function(cart){ if(cart&&inCartAlready(cart,pid)) return cart; return addItem(pid); }).then(function(j){
      if(j&&j.items) return done(j);
      /* a refused nonce (session changed) — read the cart again and retry once */
      return getNonce().then(function(cart){ return inCartAlready(cart,pid)?cart:addItem(pid); }).then(function(j2){ if(j2&&j2.items) done(j2); else fail(); });
    }).catch(fail);
  };
  window.ssCartInit=function(){
    if(!/(?:^|;\s*)woocommerce_items_in_cart=1/.test(document.cookie)){ apply({},0); try{ sessionStorage.removeItem('ss_cart_ids'); }catch(e){} return; }
    try{ var c=JSON.parse(sessionStorage.getItem('ss_cart_ids')||'null'); if(c&&c.h&&c.h===hash()){ apply(c.m,c.n); return; } }catch(e){}
    fetch(S+'/wp-json/wc/store/v1/cart',{credentials:'include',cache:'no-store',headers:{'Accept':'application/json'}}).then(function(r){ return r.ok?r.json():null; }).then(function(j){ if(j&&j.items){ save(j); apply(ids(j),j.items_count||0); } }).catch(function(){});
  };
  addEventListener('pageshow',function(e){ if(e.persisted) window.ssCartInit(); });
  document.addEventListener('ssp:navigated',function(){ setTimeout(window.ssCartInit,50); });
})();

/* (13.11.2026 owner: cart in the top-right on phones) on the home app, show the cart in the header (next to Sign in)
   and take it out of the bottom bar — same as the shop pages. */
(function(){
  var CART='https://solid-sound.net/en/cart/';
  function count(){ try{ return +localStorage.getItem('ss_cart_n')||0; }catch(e){ return 0; } }
  function sync(){
    if(innerWidth>=760) return;
    var signin=document.querySelector('#ss-app a[href="#account"], #ss-app a[aria-label="Account"], #ss-app a[aria-label="Sign in"], #ss-app a[aria-label="My account"]');
    var head=signin&&signin.parentNode;
    /* logged in: the orange "sign in" arrow becomes a person icon ("My account") */
    if(signin && window.ssRole && window.ssRole!=='guest' && !signin.ssMe){ signin.ssMe=1; signin.setAttribute('aria-label','My account'); signin.title='My account';
      signin.innerHTML='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"></circle><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"></path></svg>'; }
    if(head && !head.querySelector('.ss-mh-cart')){
      var a=document.createElement('a'); a.href=CART; a.className='ss-mh-cart'; a.setAttribute('aria-label','Cart');
      a.style.cssText='position:relative;flex:none;order:3;width:40px;height:40px;border-radius:10px;border:1px solid rgba(255,255,255,0.12);background:#131B2E;color:#fff;display:flex;align-items:center;justify-content:center';
      a.innerHTML='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"></path></svg><span class="ss-mh-n" style="position:absolute;top:-5px;right:-5px;min-width:16px;height:16px;padding:0 4px;border-radius:8px;background:#F59E0B;color:#111;font-size:10px;font-weight:800;line-height:16px;text-align:center;display:none"></span>';
      head.insertBefore(a,signin);
    }
    var n=count(), badge=head&&head.querySelector('.ss-mh-cart .ss-mh-n');
    if(badge){ if(n>0){ badge.textContent=String(n); badge.style.display=''; } else badge.style.display='none'; }
    /* take Cart out of the bottom bar on phones — only if the header cart is in place, so the cart never disappears */
    if(head && head.querySelector('.ss-mh-cart')){
      document.querySelectorAll('#ss-app nav a[href*="/cart/"]').forEach(function(x){
        var nav=x.closest('nav'); if(!nav) return; var r=nav.getBoundingClientRect();
        if(r.bottom>innerHeight-90 && /cart/i.test(ssEN(x.textContent))){ x.style.display='none'; }
      });
    }
  }
  (window.ssOnDom||function(f){f();})(sync);
  addEventListener('resize',sync,{passive:true});
  /* refresh the count from the real cart once */
  /* (08.12.2026) only when there is a cart and it changed (ss-global.js does the same) — not on every home view */
  try{ var ck=document.cookie, hm=ck.match(/(?:^|;\s*)woocommerce_cart_hash=([^;]*)/); if(window.fetch && !window.__ssCartF && /(?:^|;\s*)woocommerce_items_in_cart=1/.test(ck) && localStorage.getItem('ss_cart_h')!==(hm?hm[1]:'')){ fetch('https://solid-sound.net/wp-json/wc/store/v1/cart',{credentials:'include'}).then(function(r){return r.json();}).then(function(j){ if(j&&j.items_count!=null){ try{localStorage.setItem('ss_cart_n',String(j.items_count));}catch(e){} sync(); } }).catch(function(){}); } }catch(e){}
})();

/* (14.11.2026 owner: "search as a button, main things on the right, like Rozetka") phone header on the home app:
   the search field hides behind a search button next to cart / account / menu; tapping it opens the full search
   panel under the header (AI, voice, reference — everything as before), the field gets focus; ✕ / Esc / outside tap closes. */
(function(){
  var ICON='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>';
  var CLOSE='<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';
  function parts(){
    var h=document.querySelector('#ss-app header'); if(!h) return null;
    var inp=h.querySelector('input[placeholder^="Ask"], input[type="search"], input[placeholder^="Search"]'); if(!inp) return null;
    var w=inp, v=h.querySelector('button[aria-label="Voice search"]');
    while(w.parentElement && w.parentElement!==h && !(v && w.contains(v))) w=w.parentElement;
    /* the search group = the child of the header row that holds the field */
    while(w.parentElement && w.parentElement!==h && w.parentElement.children.length<3) w=w.parentElement;
    return { h:h, w:w, inp:inp };
  }
  function setOpen(on){
    var p=parts(); if(!p) return; document.documentElement.classList.toggle('ss-msearch',on);
    var b=p.h.querySelector('.ss-mh-btn'); if(b){ b.setAttribute('aria-expanded',on?'true':'false'); b.innerHTML=on?CLOSE:ICON; b.setAttribute('aria-label',on?'Close search':'Search'); }
    if(on){ var r=p.h.getBoundingClientRect(); document.documentElement.style.setProperty('--ss-msrch-top',Math.max(8,Math.round(r.bottom)+6)+'px'); setTimeout(function(){ try{ p.inp.focus(); }catch(e){} },30); }
  }
  function sync(){
    var p=parts(); if(!p) return;
    if(innerWidth>=760){ p.w.classList.remove('ss-msrch-wrap'); var ob=p.h.querySelector('.ss-mh-btn'); if(ob) ob.remove(); document.documentElement.classList.remove('ss-msearch'); return; }
    if(!p.w.classList.contains('ss-msrch-wrap')) p.w.classList.add('ss-msrch-wrap');
    if(!p.h.querySelector('.ss-mh-btn')){
      var anchor=p.h.querySelector('.ss-mh-cart, a[aria-label="Account"], a[aria-label="Sign in"], a[aria-label="My account"], button[aria-label="Main menu"]');
      if(!anchor) return;
      var b=document.createElement('button'); b.type='button'; b.className='ss-mh-btn'; b.setAttribute('aria-label','Search'); b.setAttribute('aria-expanded','false'); b.innerHTML=ICON;
      b.addEventListener('click',function(e){ e.preventDefault(); setOpen(!document.documentElement.classList.contains('ss-msearch')); });
      anchor.parentNode.insertBefore(b,anchor);
    }
  }
  document.addEventListener('keydown',function(e){ if(e.key==='Escape' && document.documentElement.classList.contains('ss-msearch')) setOpen(false); });
  document.addEventListener('click',function(e){ if(!document.documentElement.classList.contains('ss-msearch')) return; var p=parts(); if(!p) return; if(p.w.contains(e.target) || e.target.closest('.ss-mh-btn')) return; setOpen(false); },true);
  (window.ssOnDom||function(f){f();})(sync);
  addEventListener('resize',sync,{passive:true});
})();

/* (14.11.2026 owner, Samsung A31 with a bigger system font) the shopping assistant must fit the phone screen above the
   bottom bar — for the tallest card. Real phones differ (browser bars, font size), so measure and tighten step by step. */
(function(){
  var LV=['fit1','fit2','fit3','fit4'];
  function fit(){
    var r=document.querySelector('#ss-app .ssx'); if(!r) return;
    LV.forEach(function(c){ r.classList.remove(c); });
    if(innerWidth>=760) return;
    var nav=document.querySelector('#ss-app nav[aria-label="App"]'); if(!nav || !nav.offsetHeight) nav=document.getElementById('ssg-bar'); var navH=nav && nav.offsetHeight ? nav.getBoundingClientRect().height : 64; /* (20.11) the shared bottom bar when the home uses the shared header */
    var avail=innerHeight-navH-10;
    function need(){ var vp=r.querySelector('.vp'), cards=r.querySelectorAll('.card'); if(!vp||!cards.length) return 0; var max=0; cards.forEach(function(c){ max=Math.max(max,c.offsetHeight); });
      var top=r.getBoundingClientRect().top+scrollY; return top+r.offsetHeight-vp.offsetHeight+max; }
    for(var i=0;i<LV.length && need()>avail;i++) r.classList.add(LV[i]);
    /* keep the open card's height right after the change */
    var cur=+(r.getAttribute('data-cur')||0), c=r.querySelectorAll('.card')[cur], vp=r.querySelector('.vp'); if(c&&vp) vp.style.height=window.ssxH(r,cur)+'px';
  }
  var last=null; (window.ssOnDom||function(f){f();})(function(){ var r=document.querySelector('#ss-app .ssx'); if(r && r!==last){ last=r; fit(); setTimeout(fit,600); } });
  var lw=innerWidth, lh=innerHeight; addEventListener('resize',function(){ if(innerWidth!==lw || Math.abs(innerHeight-lh)>120){ lw=innerWidth; lh=innerHeight; fit(); } },{passive:true});
  if(document.fonts && document.fonts.ready) document.fonts.ready.then(fit);
  addEventListener('load',fit);
})();
/* 01.12.2026 #top: chip lists that do NOT fit one row (phones: genres, «What do you need?») show 3 + selected + «+N»; PC/Key/Ableton untouched.
   «+N» is a <button>, the site's click handler only reacts to «.chips span» → matching works exactly as before. Rollback: delete this block + CSS block in home.css */
(function(){
  function vp(ch){ var r=ch.closest('.ssx'); if(!r||!window.ssxH) return; var v=r.querySelector('.vp'), cs=r.querySelectorAll('.card'), cur=[].indexOf.call(cs, ch.closest('.card')); if(v&&cur>=0) v.style.height=window.ssxH(r,cur)+'px'; }
  function fold(ch){
    if(ch.querySelector('.dw-more')||ch.querySelector('.ss-more')) return;
    var items=[].filter.call(ch.children,function(x){ return x.tagName==='SPAN'; }); if(items.length<=3) return;
    var vis=items.filter(function(x){ return x.offsetParent; }); if(!vis.length||vis[vis.length-1].offsetTop===vis[0].offsetTop) return;
    ch.classList.add('dw-fold');
    var b=document.createElement('button'); b.type='button'; b.className='dw-more';
    function upd(){ var o=ch.classList.contains('dw-open'), hid=items.filter(function(x,i){ return i>=3&&!x.classList.contains('on'); }).length;
      b.textContent=o?'−':'+'+hid; b.style.display=hid||o?'':'none'; b.setAttribute('aria-expanded',o); b.setAttribute('aria-label',o?'Show less':'Show '+hid+' more'); }
    b.addEventListener('click',function(e){ e.stopPropagation(); ch.classList.toggle('dw-open'); upd(); requestAnimationFrame(function(){ vp(ch); }); });
    ch.addEventListener('click',function(){ requestAnimationFrame(upd); });
    ch.appendChild(b); upd(); requestAnimationFrame(function(){ vp(ch); });
  }
  (window.ssOnDom||function(f){f();})(function(){ [].forEach.call(document.querySelectorAll('#top .ssx .chips:not(.fixed):not(.dw-fold)'),fold); });
})();
/* 01.12.2026 (2) #top PC: covers of the «templates match» box sit in ONE row; when they overflow (3+ matches) arrows ‹ › appear.
   Also tells CSS the exact covers-box height (--dw-mh) so the buttons sit right under it. No interval timers: MutationObserver + rAF.
   Arrows stop the click so the box itself (role=button) and the slider swipe do not react. Rollback: delete this block + CSS «01.12.2026 (2)». */
(function () {
  if (!matchMedia('(min-width: 1001px)').matches) return;
  function setup(cv) {
    if (cv.dwDone) return; cv.dwDone = 1;
    var box = cv.closest('.ssw-match'), left = box && box.parentElement; if (!box || !left) return;
    var p = document.createElement('button'), n = document.createElement('button');
    p.type = n.type = 'button'; p.className = 'dw-arr p'; n.className = 'dw-arr n'; p.textContent = '‹'; n.textContent = '›';
    p.setAttribute('aria-label', 'Previous templates'); n.setAttribute('aria-label', 'Next templates');
    function step(d) { var m = cv.querySelector('.mx'); cv.scrollBy({ left: d * ((m ? m.offsetWidth : 120) + 10), behavior: 'smooth' }); }
    [p, n].forEach(function (b, i) {
      ['pointerdown', 'mousedown', 'touchstart'].forEach(function (t) { b.addEventListener(t, function (e) { e.stopPropagation(); }, { passive: true }); });
      b.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); step(i ? 1 : -1); });
      box.appendChild(b);
    });
    var raf = 0;
    function upd() { raf = 0;
      var over = cv.scrollWidth > cv.clientWidth + 2, top = cv.offsetTop + cv.offsetHeight / 2 - 15;
      [p, n].forEach(function (b) { b.style.display = over ? '' : 'none'; b.style.top = top + 'px'; });
      p.disabled = cv.scrollLeft < 4; n.disabled = cv.scrollLeft + cv.clientWidth > cv.scrollWidth - 4;
      left.style.setProperty('--dw-mh', (box.offsetHeight + 10) + 'px');
    }
    function later() { if (!raf) raf = requestAnimationFrame(upd); }
    cv.addEventListener('scroll', later, { passive: true });
    new MutationObserver(function () { cv.scrollLeft = 0; later(); }).observe(box, { childList: true, subtree: true, characterData: true });
    addEventListener('resize', later); later();
  }
  (window.ssOnDom || function (f) { f(); })(function () { [].forEach.call(document.querySelectorAll('#top .ssx .ssw-match .cv'), setup); });
})();
