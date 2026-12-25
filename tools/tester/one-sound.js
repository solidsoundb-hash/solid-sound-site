// Tester 25.12: «one sound» check — 8 scenarios (+7 fast with FAST=1) on home, catalog, product. Counts what is really sounding
// (every <audio>/new Audio() + Web Audio, via one-sound-hook.js) and which buttons show ⏸ after each tap.
// Usage: node tools/tester/one-sound.js ip|a31|pc   (TAP=1 — finger taps, FAST=1 — taps 0.3 s apart). ~8 page views.
const { chromium } = require('playwright'); const fs=require('fs');
const vn=process.argv[2]||'ip'; const V={ip:[390,844,true],a31:[412,780,true],pc:[1366,768,false]}[vn];
async function tap(p,sel,nth=0){const loc=p.locator(sel);const n=await loc.count();let k=0;
 for(let i=0;i<n;i++){const e=loc.nth(i);try{await e.scrollIntoViewIfNeeded({timeout:2000})}catch{} if(await e.isVisible()){if(k===nth){try{if(process.env.TAP){await e.tap({timeout:4000})}else{await e.click({timeout:4000})};return 'ok'}catch{await e.evaluate(x=>x.click());return 'js'}}k++}} return 'НЕТ КНОПКИ'}
const st=async (p,ms)=>{await p.waitForTimeout(ms??2800);return p.evaluate(()=>{const r=window.__playing();
 const ui=[...document.querySelectorAll('.ssw-btn,.ssp-play,.ss-abb,.ss-top-play,.sstb-play,span.mx')].filter(b=>b.getBoundingClientRect().width>0&&/Pause|Stop/i.test(b.getAttribute('aria-label')||'')).map(b=>(b.className.baseVal??b.className).split(' ')[0]);
 return r.media+' звук ['+r.src.map(s=>s.split(/[_-]/)[0]).join(',')+'] кнопок ⏸: '+(ui.join(',')||'0')})};
const S=process.env.FAST?[
 ['R1 быстро: ▶ мини 1, через 0,3 с ▶ мини 2','/en/',[['.ssw-btn',0,300],['.ssw-btn',1,3500]]],
 ['R2 быстро: ▶ мини 1 и сразу ⏸ (0,3 с)','/en/',[['.ssw-btn',0,300],['.ssw-btn',0,3500]]],
 ['R3 быстро: ▶ пример, через 0,3 с ▶ мини','/en/',[['.ss-abb',0,300],['.ssw-btn',0,3500]]],
 ['R4 быстро: ▶ мини, через 0,3 с ▶ пример','/en/',[['.ssw-btn',0,300],['.ss-abb',0,3500]]],
 ['R5 быстро каталог: ▶ трек 1, 0,3 с ▶ трек 2, 0,3 с ▶ трек 3','/en/all-products/',[['.ss-top-play',0,300],['.ss-top-play',1,300],['.ss-top-play',2,3500]]],
 ['R6 быстро каталог: ▶ What\'s new, 0,3 с ▶ трек списка','/en/all-products/',[['.ssn-wv .ssw-btn',0,300],['.ss-top-play',0,3500]]],
 ['R7 быстро товар: ▶ ⏸ ▶ по 0,3 с','/product/kratos/',[['.ssw-btn',0,300],['.ssw-btn',0,300],['.ssw-btn',0,3500]]],
]:[
 ['A пример «до/после» ▶, затем ▶ мини-плеер', '/en/', [['.ss-abb'],['.ssw-btn']]],
 ['B мини-плеер ▶, затем пример ▶, затем ⏸ нижний', '/en/', [['.ssw-btn'],['.ss-abb'],['.ssp-play']]],
 ['C пример ▶, тот же пример ещё раз', '/en/', [['.ss-abb'],['.ss-abb']]],
 ['D карточка «Play Kratos» ▶, затем пример ▶', '/en/', [['span.mx'],['.ss-abb']]],
 ['E каталог: Play all ▶, Play all ещё раз, затем ⏸ нижний', '/en/all-products/', [['.sstb-play'],['.sstb-play'],['.ssp-play']]],
 ['F каталог: ▶ трек, переход в меню на главную (без перезагрузки), ▶ пример', '/en/all-products/', [['.ss-top-play'],['NAV'],['.ss-abb'],['.ssp-play']]],
 ['G товар: ▶ мини-плеер, ⏸ нижний, ▶ мини-плеер, ⏸ мини-плеер', '/product/kratos/', [['.ssw-btn'],['.ssp-play'],['.ssw-btn'],['.ssw-btn']]],
 ['H главная: ▶ What\'s new / мини-плеер 1, ▶ мини-плеер 2, ▶ мини-плеер 3', '/en/', [['.ssw-btn',0],['.ssw-btn',1],['.ssw-btn',2]]],
];
(async()=>{const b=await chromium.launch({args:['--autoplay-policy=no-user-gesture-required'],...(process.env.PW_CHANNEL?{channel:process.env.PW_CHANNEL}:{})});
 const [w,h,m]=V; const c=await b.newContext({viewport:{width:w,height:h},isMobile:m,hasTouch:m,userAgent:(m?'Mozilla/5.0 (iPhone; CPU iPhone OS 18_1 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Safari/604.1':'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0 Safari/537.36')+' SolidSound-robot'});
 await c.addInitScript({content:fs.readFileSync(__dirname+'/one-sound-hook.js','utf8')});
 for(const [name,u,steps] of S){const p=await c.newPage();await p.goto('https://solid-sound.net'+u,{waitUntil:'load',timeout:45000});await p.waitForTimeout(1200);
  const out=[];for(const [sel,n,ms] of steps){let t;
   if(sel==='NAV'){t=await p.evaluate(()=>{const a=[...document.querySelectorAll('a[href]')].find(a=>/\/en\/?$/.test(new URL(a.href).pathname)&&a.getBoundingClientRect().width>0);if(!a)return 'нет ссылки';a.click();return 'ok'});await p.waitForTimeout(3000);
     const still=await p.evaluate(()=>!!window.__M); t+=still?' (без перезагрузки)':' (страница перезагрузилась)';}
   else t=await tap(p,sel,n||0);
   out.push(`${sel==='NAV'?'→главная':sel}${n?'#'+(n+1):''}[${t}] ⇒ ${await st(p,ms)}`)}
  console.log(`${vn}${process.env.TAP?' касание':''} ${name}\n   `+out.join('\n   '));await p.close()}
 await b.close()})();
