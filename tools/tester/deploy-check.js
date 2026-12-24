// Tester 24.12: light check after every deploy — 5 pages × 5 screens (iPhone 390, A31 412×780/700, 360×740, PC 1366).
// HTTP status, load time, horizontal overflow, icons (.ssi) present + same size per parent, product player starts.
// ~25 page views, daytime OK. Usage: node tools/tester/deploy-check.js <outdir for screenshots>
const { chromium } = require('playwright');
const out = process.argv[2] || '.';
const UA_M = 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Mobile Safari/537.36 SolidSound-robot';
const UA_D = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36 SolidSound-robot';
const screens = [['ip390',390,844],['a31',412,780],['a31s',412,700],['s360',360,740],['pc',1366,768]];
const pages = [['home','/en/'],['catalog','/en/all-products/'],['product','/product/kratos/'],['services','/en/services-prices/'],['cart','/en/cart/']];
(async () => {
  const b = await chromium.launch();
  const res = [];
  for (const [sn,w,h] of screens) {
    const ctx = await b.newContext({ viewport:{width:w,height:h}, userAgent: w<800?UA_M:UA_D, isMobile:w<800, hasTouch:w<800 });
    for (const [pn,u] of pages) {
      const p = await ctx.newPage(); const errs=[];
      p.on('pageerror', e => errs.push(e.message.slice(0,80)));
      let st=0, t0=Date.now();
      try { const r = await p.goto('https://solid-sound.net'+u, {waitUntil:'load', timeout:45000}); st=r.status(); } catch(e){ st='ERR '+e.message.slice(0,40); }
      const ms=Date.now()-t0;
      await p.waitForTimeout(1500);
      const info = await p.evaluate(() => {
        const W=innerWidth, over=document.documentElement.scrollWidth-W;
        const wide=[...document.querySelectorAll('body *')].filter(e=>{const r=e.getBoundingClientRect();return r.width>0&&r.right>W+2&&getComputedStyle(e).position!=='fixed'}).slice(0,3).map(e=>e.tagName.toLowerCase()+'.'+[...e.classList].slice(0,2).join('.'));
        const ic=[...document.querySelectorAll('svg.ssi')].filter(s=>s.getBoundingClientRect().width>0);
        const sizes={}; ic.forEach(s=>{const r=s.getBoundingClientRect();const k=Math.round(r.width)+'x'+Math.round(r.height);const par=(s.parentElement.className||s.parentElement.tagName).toString().split(' ')[0];(sizes[par]=sizes[par]||new Set()).add(k)});
        const mixed=Object.entries(sizes).filter(([k,v])=>v.size>1).map(([k,v])=>k+':'+[...v].join('/'));
        const missing=[...document.querySelectorAll('svg.ssi use')].filter(u=>!document.querySelector(u.getAttribute('href'))).length;
        return {over,wide,icons:ic.length,mixed,missing};
      });
      let play='';
      if (pn==='product') { try { const btn=p.locator('.ssw-btn:visible').first(); const st8=()=>p.evaluate(()=>document.body.className+'|'+[...document.querySelectorAll('.ssw,.ssw *')].map(e=>e.className.baseVal??e.className).join(',')+'|'+document.querySelectorAll('[class*=mini],[class*=dock],[id*=mini]').length);
        const before=await st8(); await btn.click({timeout:5000}); await p.waitForTimeout(2500);
        play = (await st8())!==before ? 'играет (плеер сменил состояние)' : 'НЕ ИГРАЕТ (ничего не сменилось) — смотри снимок'; /* sound goes via Web Audio, not <audio> */ } catch(e){ play='кнопка: '+e.message.slice(0,50); } }
      await p.screenshot({path:`${out}/${pn}-${sn}.png`});
      res.push([sn,pn,st,ms,info.over,info.wide.join(' '),info.icons,info.missing,info.mixed.join(' '),play,errs.slice(0,2).join(' | ')]);
      console.log(res.at(-1).join(' ¦ '));
      await p.close(); await new Promise(r=>setTimeout(r,1500));
    }
    await ctx.close();
  }
  await b.close();
})();
