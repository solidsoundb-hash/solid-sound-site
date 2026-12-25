// Tester 25.12: header cart badge vs real cart across pages. Usage: node tools/tester/cart-badge.js
const { chromium } = require('playwright');const S='https://solid-sound.net';
const rd=p=>p.evaluate(()=>({ls:localStorage.getItem('ss_cart_n'),hdr:[...document.querySelectorAll('#ssg .g-cnt,#ssg-bar .g-barcnt,.ss-mh-cart .ss-mh-n,.ss-mh-n')].filter(e=>e.getBoundingClientRect().width>0).map(e=>e.className.split(' ')[0]+'='+e.textContent.trim()).join(' ')||'не виден'}));
(async()=>{const b=await chromium.launch();for(const [vn,w,h,m] of [['ip',390,844,true],['pc',1366,768,false]]){
const c=await b.newContext({viewport:{width:w,height:h},isMobile:m,hasTouch:m,userAgent:'Mozilla/5.0 '+(m?'(iPhone) Mobile Safari/604.1':'Chrome/131.0')+' SolidSound-robot'});const p=await c.newPage();
await p.goto(S+'/en/all-products/',{waitUntil:'load'});await p.waitForTimeout(1500);
const a=p.locator('.w-grid-item .add_to_cart_button');await a.nth(0).scrollIntoViewIfNeeded();await a.nth(0).click();await p.waitForTimeout(3500);
console.log(vn,'каталог +1:',JSON.stringify(await rd(p)));
await a.nth(2).scrollIntoViewIfNeeded();await a.nth(2).click();await p.waitForTimeout(3500);console.log(vn,'каталог +2:',JSON.stringify(await rd(p)));
for(const u of ['/en/','/product/kratos/','/en/cart/','/en/','/en/all-products/','/product/kratos/']){await p.goto(S+u,{waitUntil:'load'});await p.waitForTimeout(2500);console.log(vn,u,JSON.stringify(await rd(p)))}
await c.close()}await b.close()})();
