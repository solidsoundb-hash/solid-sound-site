const {chromium}=require('playwright');const fs=require('fs');
const BASE=`
.ssw .wpath{background:#131B2E!important;border-color:#1A2540!important}
.ssw .st{background:#090E17!important;border-color:#1A2540!important}
.ssw .hero .toc{position:sticky;top:var(--ssw-top,0px);z-index:40;display:flex;gap:8px;flex-wrap:nowrap;overflow-x:auto;scroll-snap-type:x proximity;-webkit-overflow-scrolling:touch;scrollbar-width:none;margin:0 -16px;padding:10px 16px;background:#090E17;border-bottom:1px solid #1A2540}
.ssw .hero .toc::-webkit-scrollbar{display:none}
.ssw .hero .toc a{flex:none;scroll-snap-align:start;white-space:nowrap}
.ssw .hero .toc a.on{background:#F59E0B!important;color:#090E17!important;border-color:#F59E0B!important}
.ssw section{scroll-margin-top:calc(var(--ssw-top,0px) + 64px)}
@media(max-width:767px){.ssw .hero .toc{padding:8px 16px}.ssw .hero .toc a{padding:6px 12px!important;font-size:13px!important}.ssw .wp-s{display:flex!important;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none}.ssw .wp-s .st{flex:0 0 64%;scroll-snap-align:start}}`;
const B=`
.ssw .grid{display:flex!important;gap:12px;overflow-x:auto;scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch;scrollbar-width:thin;padding-bottom:8px;grid-template-columns:none!important}
.ssw .grid .card.wc{flex:0 0 280px;scroll-snap-align:start;min-height:0;background:#131B2E;border-color:#1A2540}
.ssw .grid .card .ws{display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden}
@media(max-width:767px){.ssw .grid .card.wc{flex-basis:78%}.ssw .sh h2{font-size:22px}.ssw section{margin-top:22px!important}}`;
const JS=`(()=>{const nav=document.querySelector('.ssw .toc');if(!nav)return;
const H=document.getElementById('ssg');const hb=H?H.offsetHeight:0;document.querySelector('.ssw').style.setProperty('--ssw-top',hb+'px');
// перенос меню из .hero, чтобы sticky работал на всю страницу
const ssw=document.querySelector('.ssw');ssw.insertBefore(nav,ssw.children[1]);nav.parentNode===ssw;
const L=[...nav.querySelectorAll('a')],m={};L.forEach(a=>m[a.hash.slice(1)]=a);let raf=0,cur;
const io=new IntersectionObserver(es=>{es.forEach(e=>{if(e.isIntersecting)cur=e.target.id});cancelAnimationFrame(raf);raf=requestAnimationFrame(()=>{L.forEach(a=>a.classList.toggle('on',a===m[cur]));const a=m[cur];if(a)nav.scrollTo({left:a.offsetLeft-16})})},{rootMargin:'-'+(hb+70)+'px 0px -60% 0px'});
document.querySelectorAll('.ssw section[id]').forEach(s=>io.observe(s));})()`;
(async()=>{const b=await chromium.launch();
for(const v of ['A','B']){
 for(const [n,w,h,m] of [['pc',1366,800,0],['m412x780',412,780,1]]){
  const ctx=await b.newContext({viewport:{width:w,height:h},isMobile:!!m,hasTouch:!!m,deviceScaleFactor:m?2:1,userAgent:m?'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36':'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36'});
  const p=await ctx.newPage();await p.goto('https://solid-sound.net/en/wiki/',{waitUntil:'networkidle',timeout:60000}).catch(()=>{});
  await p.getByText('Reject non-essential').click({timeout:3000}).catch(()=>{});
  await p.addStyleTag({content:BASE.replace(/\.ssw \.hero \.toc/g,'.ssw > .toc')+(v=='B'?B:'')});await p.evaluate(JS);await p.waitForTimeout(600);
  const f=`wiki-${v}-${n}`;await p.screenshot({path:f+'-1top.png'});
  await p.evaluate(()=>document.querySelector('#gear').scrollIntoView());await p.waitForTimeout(700);
  await p.screenshot({path:f+'-2scroll.png'});
  await p.evaluate(()=>scrollTo(0,0));await p.waitForTimeout(300);
  await p.screenshot({path:f+'-3full.png',fullPage:true});
  console.log(f,await p.evaluate(()=>[getComputedStyle(document.querySelector('.ssw')).getPropertyValue('--ssw-top'),document.documentElement.scrollHeight]));
  await ctx.close();}}
await b.close();})();
