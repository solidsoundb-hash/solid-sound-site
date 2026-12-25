// Tester 25.12: cart races — 2 quick adds on home, remove on /cart/ + back, header badge. Usage: node tools/tester/cart-race.js
const { chromium } = require('playwright');
const S='https://solid-sound.net';
const truth=p=>p.evaluate(()=>fetch('/wp-json/wc/store/v1/cart',{credentials:'include'}).then(r=>r.json()).then(j=>j.items.map(i=>i.name)));
const labels=p=>p.evaluate(()=>[...document.querySelectorAll('#ss-app article')].filter(a=>/in cart/i.test(a.textContent)).map(a=>((a.querySelector('[aria-label^="Open "]')||{}).getAttribute?.('aria-label')||'?').replace('Open ','')));
const badge=p=>p.evaluate(()=>localStorage.getItem('ss_cart_n'));
(async()=>{const b=await chromium.launch();
for(const [vn,w,h,m] of [['ip',390,844,true],['pc',1366,768,false]]){
 const mk=async()=>{const c=await b.newContext({viewport:{width:w,height:h},isMobile:m,hasTouch:m,userAgent:'Mozilla/5.0 '+(m?'(iPhone) Mobile Safari/604.1':'Chrome/131.0')+' SolidSound-robot'});const p=await c.newPage();await p.goto(S+'/en/',{waitUntil:'load'});await p.waitForTimeout(2000);return [c,p]};
 // (a) two adds quickly
 let [c,p]=await mk();
 await p.locator('#ss-app .ss-realadd[data-pid="338"]').click();await p.waitForTimeout(150);
 await p.locator('#ss-app .ss-realadd[data-pid="60"]').click();await p.waitForTimeout(4000);
 console.log(`${vn} (а) Infinity и через 0,15 с Protos: на главной «In cart» у [${(await labels(p)).join(', ')}] | в корзине [${(await truth(p)).join(', ')}] | счётчик ${await badge(p)}`);
 await c.close();
 // (a2) two adds 1 s apart
 [c,p]=await mk();
 await p.locator('#ss-app .ss-realadd[data-pid="338"]').click();await p.waitForTimeout(1000);
 await p.locator('#ss-app .ss-realadd[data-pid="60"]').click();await p.waitForTimeout(4000);
 console.log(`${vn} (а2) Infinity и через 1 с Protos: «In cart» у [${(await labels(p)).join(', ')}] | в корзине [${(await truth(p)).join(', ')}] | счётчик ${await badge(p)}`);
 // (b) remove in cart, back
 await p.goto(S+'/en/cart/',{waitUntil:'load'});await p.waitForTimeout(1200);
 const row=p.locator('.cart_item',{hasText:'Infinity'}).locator('a.remove');if(await row.count()){await row.click();await p.waitForTimeout(3500);}
 console.log(`${vn} (б) удалил Infinity на /cart/: в корзине [${(await truth(p)).join(', ')}]`);
 await p.goBack({waitUntil:'load'}).catch(()=>{});await p.waitForTimeout(1500);
 let u=p.url().replace(S,'');if(/cart/.test(u)){await p.goBack({waitUntil:'load'}).catch(()=>{});await p.waitForTimeout(1500);u=p.url().replace(S,'')}
 console.log(`${vn} (б) «назад» → ${u}: «In cart» у [${(await labels(p)).join(', ')}] | счётчик ${await badge(p)}`);
 await p.screenshot({path:`${vn}-back.png`});
 // (c) open home from menu link (no reload)
 await p.goto(S+'/en/all-products/',{waitUntil:'load'});await p.waitForTimeout(1000);
 await p.evaluate(()=>{const a=[...document.querySelectorAll('a[href]')].find(a=>/\/en\/?$/.test(new URL(a.href).pathname)&&a.getBoundingClientRect().width>0);a&&a.click()});await p.waitForTimeout(3000);
 console.log(`${vn} (в) каталог → меню на главную: «In cart» у [${(await labels(p)).join(', ')}] | в корзине [${(await truth(p)).join(', ')}]`);
 await c.close();
}await b.close()})();
