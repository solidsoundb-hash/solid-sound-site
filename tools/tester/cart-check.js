// Tester 25.12: full cart scenario (add from home picker, What's new, catalog list, product → /cart/ vs Store API truth → remove → reload → back → checkout opens, never pays). Usage: node tools/tester/cart-check.js ip|a31|pc [outdir]
const { chromium } = require('playwright');
const vn=process.argv[2]||'pc', out=process.argv[3]||'.';
const [w,h,m]={ip:[390,844,true],a31:[412,780,true],pc:[1366,768,false]}[vn];
const UA=(m?'Mozilla/5.0 (iPhone; CPU iPhone OS 18_1 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Safari/604.1':'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0 Safari/537.36')+' SolidSound-robot';
const S='https://solid-sound.net', log=[]; const L=s=>{console.log(vn+' '+s);log.push(s)};
async function truth(p){return p.evaluate(()=>fetch('/wp-json/wc/store/v1/cart',{credentials:'include'}).then(r=>r.json()).then(j=>({n:j.items_count,names:j.items.map(i=>i.name),total:j.totals&&j.totals.total_price})))}
async function cartPage(p){await p.goto(S+'/en/cart/',{waitUntil:'load'});await p.waitForTimeout(1500);
 return p.evaluate(()=>({names:[...document.querySelectorAll('.cart_item td.product-name')].map(td=>(td.querySelector('a')||td).textContent.trim()),
  total:((document.querySelector('.order-total .amount, .wc-block-components-totals-footer-item .wc-block-components-totals-item__value')||{}).textContent||'').trim(),
  badge:(localStorage.getItem('ss_cart_n')||'-')+' / виден: '+([...document.querySelectorAll('.ss-mh-n,.ssg-cn,.ss-cart-n,[class*=cart-count],[class*=cart] .count')].filter(e=>e.getBoundingClientRect().width>0).map(e=>e.textContent.trim()).join(',')||'-'),
  empty:!!document.querySelector('.cart-empty,.wc-block-cart__empty-cart__title')}))}
async function homeLabels(p){await p.goto(S+'/en/',{waitUntil:'load'});await p.waitForTimeout(2500);
 return p.evaluate(()=>[...document.querySelectorAll('a,button')].filter(e=>/in cart/i.test(e.textContent)&&e.getBoundingClientRect().width>0).map(e=>{const c=e.closest('article,.ssh-card,[class*=card]');const t=c?(c.querySelector('h2,h3,h4,[class*=title],[class*=name]')||c).textContent.trim().replace(/\s+/g,' ').slice(0,30):'?';return t}))}
async function add(p,url,sel,nth,label){
 if(url){await p.goto(S+url,{waitUntil:'load'});await p.waitForTimeout(1500);}
 const loc=p.locator(sel);const n=await loc.count();let k=0,el=null;for(let i=0;i<n;i++){const e=loc.nth(i);try{await e.scrollIntoViewIfNeeded({timeout:2000})}catch{} if(await e.isVisible()){if(k===nth){el=e;break}k++}}
 if(!el){L(`  ${label}: КНОПКИ НЕТ (${sel})`);return}
 const name=await el.evaluate(e=>{const c=e.closest('article,.ssn-s,.w-grid-item,.ssh-card,li.product,form.cart,.product,section');const t=c&&c.querySelector('h1,h2,h3,h4,[class*=title],[class*=name]');return (t?t.textContent:document.title).trim().replace(/\s+/g,' ').slice(0,40)});
 const resp=[];const on=r=>{const u=r.url();if(/add-item|wc-ajax=add_to_cart|add-to-cart=|\?wc-ajax=/.test(u))resp.push(r.status()+' '+u.replace(S,'').split('&')[0].slice(0,40))};p.on('response',on);
 try{await el.click({timeout:5000})}catch{await el.evaluate(e=>e.click())}
 await p.waitForTimeout(3500);p.off('response',on);
 const txt=await el.evaluate(e=>e.isConnected?e.textContent.trim().replace(/\s+/g,' ').slice(0,30):'(кнопка заменена)').catch(()=>'(страница сменилась)');
 const t=await truth(p);L(`  ${label} «${name}»: ответы [${resp.join(', ')||'нет'}] кнопка→«${txt}» | сервер: ${t.n} шт [${t.names.join(', ')}]`);
}
(async()=>{const b=await chromium.launch();const c=await b.newContext({viewport:{width:w,height:h},isMobile:m,hasTouch:m,userAgent:UA});
 const p=await c.newPage();
 L('1. Добавляю (чистые куки):');
 await add(p,'/en/','#ss-app .ss-realadd',0,'главная, подбор/карточка');
 await add(p,'/en/','.ssh-card .ssh-buy',0,'главная, Best products');
 await add(p,'/en/all-products/','.ssn-cart',1,"каталог, What's new");
 await add(p,null,'.w-grid-item .add_to_cart_button',3,'каталог, список');
 await add(p,'/product/kratos/','form.cart .single_add_to_cart_button',0,'товар Kratos');
 const t1=await truth(p);const c1=await cartPage(p);await p.screenshot({path:`${out}/${vn}-cart1.png`,fullPage:false});
 L(`2. /en/cart/: [${c1.names.join(', ')}] итог ${c1.total} значок ${c1.badge} | сервер ${t1.n} шт [${t1.names.join(', ')}] ${t1.total} ${JSON.stringify(c1.names.slice().sort())===JSON.stringify(t1.names.slice().sort())?'✅ совпадает':'❌ РАСХОДИТСЯ'}`);
 const hl=await homeLabels(p);L(`3. главная «In cart» у: [${hl.join(' | ')}]`);
 // remove first item on cart page
 await p.goto(S+'/en/cart/',{waitUntil:'load'});await p.waitForTimeout(1200);
 const rm=p.locator('a.remove, .wc-block-cart-item__remove-link').first();const rmName=(c1.names[0]||'?');
 if(await rm.count()){await rm.click().catch(()=>{});await p.waitForTimeout(3500);}
 const c2=await cartPage(p);const t2=await truth(p);L(`4. удалил «${rmName}» → /cart/ [${c2.names.join(', ')}] итог ${c2.total} значок ${c2.badge} | сервер ${t2.n} [${t2.names.join(', ')}]`);
 await p.reload({waitUntil:'load'});await p.waitForTimeout(1200);const c3=await cartPage(p);L(`5. обновил → [${c3.names.join(', ')}] итог ${c3.total}`);
 await p.goto(S+'/en/all-products/',{waitUntil:'load'});await p.goBack({waitUntil:'load'});await p.waitForTimeout(1500);
 const back=await p.evaluate(()=>[...document.querySelectorAll('.cart_item td.product-name')].map(td=>(td.querySelector('a')||td).textContent.trim()));L(`6. каталог → «назад» на /cart/ → [${back.join(', ')}]`);
 const hl2=await homeLabels(p);L(`7. главная после удаления «In cart» у: [${hl2.join(' | ')}]`);
 const r=await p.goto(S+'/en/checkout/',{waitUntil:'load'});await p.waitForTimeout(1500);
 const co=await p.evaluate(()=>({url:location.pathname,items:[...document.querySelectorAll('.cart_item .product-name, .wc-block-components-order-summary-item__description .wc-block-components-product-name')].map(e=>e.textContent.trim().split('\n')[0]),form:!!document.querySelector('form.checkout,.wc-block-checkout')}));
 await p.screenshot({path:`${out}/${vn}-checkout.png`});
 L(`8. оформление: ${r.status()} ${co.url} форма:${co.form?'есть':'НЕТ'} позиции [${co.items.join(', ')}] (не платил)`);
 require('fs').writeFileSync(`${out}/${vn}-cart.txt`,log.join('\n'));await b.close()})();
