// DEVICES WE NEVER CHECKED (27.12.2026, «Задачи» → Тестировщик, owner «да»). One PROFILE per run (round-the-clock portions, one at a time):
//  in-app browsers FIRST — Instagram / Facebook / TikTok / Telegram by their User-Agent, iOS (WebKit) and Android (Chromium WebView);
//  iPad 768×1024 / 1024×1366 portrait + landscape; phone in landscape (844×390, 780×412); Samsung Internet 412×780;
//  Firefox and WebKit (Safari) on a PC; Slow 4G on A31; accessibility (icon buttons have a name, keyboard focus is visible).
// GUEST part (pages from the page cache, no PHP): /en/, catalog, product — page wider than the screen, demo plays on a tap
//  (play() called and not refused, or really sounding), player + bars do not cover the screen, load time (slow network).
// CART part (CART=1, PHP — only in the cart hours): product → Add to cart → server cart (Store API) has it → catalog: still there,
//  badge → header cart → the cart panel #ss-mc opens on screen with the item → /en/checkout/ opens with the form. NEVER pays/submits.
// Usage: node tools/tester/devices.js <profile> [outdir=reports/tester]   (profiles: node tools/tester/devices.js list)
// Output: <outdir>/night-bugs.json (same format as night.js → tools/tester/file-bugs.js), <outdir>/devices.md, snapshots <outdir>/night/.
const pw = require('playwright'), fs = require('fs');
const S = 'https://solid-sound.net', OUT = process.argv[3] || 'reports/tester'; fs.mkdirSync(OUT + '/night', { recursive: true });
const IOS = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/22B83';
const AND = 'Mozilla/5.0 (Linux; Android 14; SM-A315F Build/UP1A.231005.007; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/131.0.6778.135 Mobile Safari/537.36';
const IPAD = 'Mozilla/5.0 (iPad; CPU OS 18_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.1 Mobile/15E148 Safari/604.1';
// [label, engine, w, h, mobile, UA, extra]
const P = {
  'ig-ios': ['Instagram (iPhone, встроенный браузер)', 'webkit', 390, 700, 1, IOS + ' Instagram 361.0.0.35.82 (iPhone14,5; iOS 18_1; en_US; en; scale=3.00; 1170x2532; 675094012)'],
  'ig-and': ['Instagram (Android, встроенный браузер)', 'chromium', 412, 690, 1, AND + ' Instagram 361.0.0.46.88 Android (34/14; 450dpi; 1080x2220; samsung; SM-A315F; a31; mt6768; en_US; 674675155)'],
  'fb-ios': ['Facebook (iPhone, встроенный браузер)', 'webkit', 390, 700, 1, IOS + ' [FBAN/FBIOS;FBAV/490.0.0.38.109;FBBV/680000000;FBDV/iPhone14,5;FBMD/iPhone;FBSN/iOS;FBSV/18.1;FBSS/3;FBID/phone;FBLC/en_US;FBOP/5;FBRV/0]'],
  'fb-and': ['Facebook (Android, встроенный браузер)', 'chromium', 412, 690, 1, AND + ' [FB_IAB/FB4A;FBAV/490.0.0.52.109;]'],
  'tt-ios': ['TikTok (iPhone, встроенный браузер)', 'webkit', 390, 700, 1, IOS + ' musical_ly_37.5.0 JsSdk/2.0 NetType/WIFI Channel/App Store ByteLocale/en Region/US RevealType/Dialog isDarkMode/1 WKWebView/1 BytedanceWebview/d8a21c6'],
  'tt-and': ['TikTok (Android, встроенный браузер)', 'chromium', 412, 690, 1, AND + ' trill_370504 JsSdk/1.0 NetType/WIFI Channel/googleplay AppName/musical_ly app_version/37.5.4 ByteLocale/en Region/US isDarkMode/1 BytedanceWebview/d8a21c6'],
  'tg-ios': ['Telegram (iPhone, встроенный браузер)', 'webkit', 390, 720, 1, IOS.replace('Mobile/22B83', 'Version/18.1 Mobile/15E148 Safari/604.1')],
  'tg-and': ['Telegram (Android, встроенный браузер)', 'chromium', 412, 700, 1, AND + ' Telegram-Android/11.5.3 (Samsung SM-A315F; Android 14; SDK 34; AVERAGE)'],
  'ipad-p': ['iPad 768×1024 (портрет)', 'webkit', 768, 1024, 1, IPAD], 'ipad-l': ['iPad 1024×768 (альбом)', 'webkit', 1024, 768, 1, IPAD],
  'ipadpro-p': ['iPad Pro 1024×1366 (портрет)', 'webkit', 1024, 1366, 1, IPAD], 'ipadpro-l': ['iPad Pro 1366×1024 (альбом)', 'webkit', 1366, 1024, 1, IPAD],
  'land-ios': ['iPhone лёжа 844×390', 'webkit', 844, 390, 1, IOS.replace('Mobile/22B83', 'Version/18.1 Mobile/15E148 Safari/604.1')],
  'land-a31': ['A31 лёжа 780×412', 'chromium', 780, 412, 1, AND.replace('; wv', '').replace('Version/4.0 ', '')],
  'sam': ['Samsung Internet 412×780', 'chromium', 412, 780, 1, 'Mozilla/5.0 (Linux; Android 14; SAMSUNG SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) SamsungBrowser/26.0 Chrome/122.0.0.0 Mobile Safari/537.36'],
  'ff-pc': ['Firefox ПК 1366', 'firefox', 1366, 768, 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:133.0) Gecko/20100101 Firefox/133.0'],
  'wk-pc': ['Safari ПК 1366 (WebKit)', 'webkit', 1366, 768, 0, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.1 Safari/605.1.15'],
  'slow-a31': ['A31 412×780 + медленная сеть (Slow 4G)', 'chromium', 412, 780, 1, AND.replace('; wv', '').replace('Version/4.0 ', ''), { slow: 1 }],
  'a11y-pc': ['Доступность ПК 1366 (клавиатура, подписи)', 'chromium', 1366, 768, 0, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36', { a11y: 1 }],
  'a11y-ip': ['Доступность iPhone 390×844 (подписи кнопок)', 'webkit', 390, 844, 1, IOS.replace('Mobile/22B83', 'Version/18.1 Mobile/15E148 Safari/604.1'), { a11y: 1 }],
};
if (process.argv[2] === 'engine') { console.log((P[process.argv[3]] || [])[1] || ''); process.exit(0); }
const id = process.argv[2]; if (!P[id]) { console.log(Object.keys(P).join(' ')); process.exit(id === 'list' ? 0 : 2); }
const [LABEL, ENG, W, H, MOB, UA0, X = {}] = P[id]; const UA = UA0 + ' SolidSound-robot';
const PAGES = [['/en/', '.ssw-btn,.ss-abb'], ['/en/all-products/', '.ss-top-play,.ssn-wv .ssw-btn'], ['/product/kratos/', '.ssw-btn']];
const bugs = [], ok = [], notes = []; let n = 0;
const bug = (where, what, steps, shot, should) => { bugs.push({ key: (LABEL + '|' + where + '|' + what.replace(/\d+([.,]\d+)?/g, 'N')).slice(0, 160), where, what, steps, on: [LABEL], shot: shot || '', should, tool: 'tools/tester/devices.js ' + id }); console.log(`❌ ${where}: ${what}`); };
const good = s => { ok.push(s); console.log('✅ ' + s); };
const shot = async (p, tag) => { const f = `${OUT}/night/dev-${id}-${tag}-${++n}.png`; try { await p.screenshot({ path: f }); return f; } catch { return ''; } };
// hook: what really sounds + was play() called / refused (headless WebKit may have no sound card — then «called and not refused» counts)
const HOOK = `(()=>{const M=new Set(),R=[];let C=0;const op=HTMLMediaElement.prototype.play;HTMLMediaElement.prototype.play=function(){M.add(this);C++;const r=op.apply(this,arguments);if(r&&r.catch)r.catch(e=>R.push(String(e&&e.name||e)));return r};
window.__snd=()=>{const m=[...M,...document.querySelectorAll('audio,video')].filter((x,i,a)=>a.indexOf(x)===i&&!x.paused&&!x.ended);return{calls:C,refused:R.slice(0,3),playing:m.length,time:m.map(x=>+x.currentTime.toFixed(1))}}})();`;

async function open(b) {
  const o = { viewport: { width: W, height: H }, userAgent: UA, locale: 'en-US' };
  if (ENG !== 'firefox') { o.isMobile = !!MOB; o.hasTouch = !!MOB; } else if (MOB) o.hasTouch = true;
  const c = await b.newContext(o); await c.addInitScript({ content: HOOK }); const p = await c.newPage();
  if (X.slow) { const s = await c.newCDPSession(p); await s.send('Network.enable'); await s.send('Network.emulateNetworkConditions', { offline: false, latency: 150, downloadThroughput: 1.6e6 / 8, uploadThroughput: 750e3 / 8 }); await s.send('Emulation.setCPUThrottlingRate', { rate: 4 }); }
  return { c, p };
}
async function go(p, u) { const t = Date.now(); const r = await p.goto(S + u, { waitUntil: 'load', timeout: X.slow ? 90000 : 45000 }); const ms = Date.now() - t; await p.waitForTimeout(X.slow ? 3000 : 1500); return { st: r ? r.status() : 0, ms }; }
async function visible(p, sel) { const l = p.locator(sel); const k = await l.count(); for (let i = 0; i < Math.min(k, 12); i++) { const e = l.nth(i); try { await e.scrollIntoViewIfNeeded({ timeout: 2500 }); } catch { } if (await e.isVisible()) return e; } return null; }
async function tap(e) { try { if (MOB && ENG !== 'firefox') await e.tap({ timeout: 5000 }); else await e.click({ timeout: 5000 }); } catch { await e.evaluate(x => x.click()); } }
// fixed/sticky bars wider than half the screen: how much of the screen height they take
const covered = p => p.evaluate(() => { const H = innerHeight, W = innerWidth, seg = [], who = [];
  for (const e of document.querySelectorAll('body *')) { const cs = getComputedStyle(e); if (cs.position !== 'fixed' && cs.position !== 'sticky') continue; if (e.id === 'ss-cc') continue; // one-time cookie banner — not counted if (cs.display === 'none' || cs.visibility === 'hidden' || +cs.opacity === 0) continue;
    const r = e.getBoundingClientRect(); if (r.width < W * 0.5 || r.height < 8 || r.bottom <= 0 || r.top >= H || r.height > H * 0.95) continue;
    if (e.parentElement && e.parentElement.closest && [...seg].some(s => s.el.contains(e))) continue; seg.push({ el: e, a: Math.max(0, r.top), b: Math.min(H, r.bottom) }); who.push((e.id ? '#' + e.id : '.' + String(e.className.baseVal ?? e.className).split(' ')[0]) + ' ' + Math.round(r.height)); }
  seg.sort((x, y) => x.a - y.a); let sum = 0, end = -1; for (const s of seg) { const a = Math.max(s.a, end); if (s.b > a) { sum += s.b - a; end = s.b; } }
  return { pct: Math.round(sum / H * 100), who: who.slice(0, 6).join(', ') }; });
const wide = p => p.evaluate(() => { const W = innerWidth, sw = document.documentElement.scrollWidth; if (sw <= W + 2) return null; let best = null;
  for (const e of document.querySelectorAll('body *')) { const r = e.getBoundingClientRect(); if (r.right > W + 2 && r.width > 0 && getComputedStyle(e).position !== 'fixed') { let q = e.parentElement, cut = false; while (q && q !== document.body) { const o = getComputedStyle(q).overflowX; if (o === 'hidden' || o === 'clip' || o === 'auto' || o === 'scroll') { cut = true; break; } q = q.parentElement; } if (!cut && (!best || r.right > best.r)) best = { r: Math.round(r.right), d: e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + '.' + String(e.className.baseVal ?? e.className).split(' ')[0] }; } }
  return { sw, W, el: best ? best.d : '?' }; });

async function guest(b) {
  const { c, p } = await open(b);
  for (const [u, sel] of PAGES) {
    try {
      const { st, ms } = await go(p, u); if (st >= 400 || !st) { bug(u, `страница ответила ${st}`, `${LABEL} → ${u}`, await shot(p, 'st')); continue; }
      if (X.slow) { const t = Date.now(); const e = await p.waitForFunction(q => [...document.querySelectorAll(q)].some(x => { const r = x.getBoundingClientRect(); return r.width > 0 && r.height > 0; }), sel, { timeout: 30000, polling: 200 }).then(() => 1, () => 0); const s = ms + 3000 + (Date.now() - t);
        (ms > 25000 ? bug(u, `при медленной сети страница грузится ${(ms / 1000).toFixed(1)} с (дольше 25 с)`, `A31 + Slow 4G → ${u}`, await shot(p, 'slow'), 'страница готова за 10–15 с даже на медленной сети') : good(`${u}: Slow 4G — загрузка ${(ms / 1000).toFixed(1)} с, кнопка ▶ ${e ? 'видна не позже ' + (s / 1000).toFixed(1) + ' с' : 'не найдена'}`)); }
      const w = await wide(p); w ? bug(u, `страница шире экрана: ${w.sw} px при экране ${w.W} px (вылезает ${w.el})`, `${LABEL} → ${u}, провести пальцем влево`, await shot(p, 'wide'), 'страница по ширине экрана, ничего не уезжает вбок') : good(`${u}: по ширине экрана`);
      if (X.a11y) { await a11y(p, u); continue; }
      const e = await visible(p, sel);
      if (!e) { notes.push(`${u}: кнопки ▶ (${sel}) не видно — звук не проверен`); continue; }
      await tap(e); await p.waitForTimeout(X.slow ? 6000 : 3500); const s = await p.evaluate(() => window.__snd());
      if (s.playing || (s.calls && !s.refused.length)) good(`${u}: демо по нажатию — ${s.playing ? 'играет (' + s.time.join(',') + ' с)' : 'запуск принят браузером'}`);
      else bug(u, s.calls ? `демо не играет: браузер отказал (${s.refused.join(', ')})` : 'демо не запускается по нажатию ▶ (звук даже не пробовал начаться)', `${LABEL} → ${u} → нажать первую ▶`, await shot(p, 'play'), 'по нажатию ▶ играет демо');
      await p.waitForTimeout(800); const cv = await covered(p);
      cv.pct > (H < 500 ? 45 : 35) ? bug(u, `шапка, плеер и нижняя панель закрывают ${cv.pct}% экрана (${cv.who})`, `${LABEL} → ${u} → нажать ▶ (открывается нижний плеер)`, await shot(p, 'cover'), H < 500 ? 'лёжа видно хотя бы половину экрана: панели тоньше или прячутся при прокрутке' : 'панели занимают не больше трети экрана') : good(`${u}: панели с плеером занимают ${cv.pct}% экрана`);
    } catch (er) { notes.push(`${u}: робот споткнулся — ${String(er.message).split('\n')[0].slice(0, 120)}`); }
  }
  await c.close();
}

async function a11y(p, u) {
  const r = await p.evaluate(() => { const vis = e => { const q = e.getBoundingClientRect(); const cs = getComputedStyle(e); return q.width > 4 && q.height > 4 && cs.visibility !== 'hidden' && cs.display !== 'none'; };
    const nm = e => (e.getAttribute('aria-label') || e.getAttribute('title') || (e.getAttribute('aria-labelledby') && (document.getElementById(e.getAttribute('aria-labelledby')) || {}).textContent) || e.textContent || [...e.querySelectorAll('img[alt]')].map(i => i.alt).join('') || [...e.querySelectorAll('svg title')].map(t => t.textContent).join('') || '').trim();
    const bad = []; for (const e of document.querySelectorAll('button,a[href],[role=button],input[type=button],input[type=submit]')) { if (!vis(e) || e.closest('[aria-hidden=true]')) continue; if (!nm(e) && !(e.value || '').trim()) bad.push((e.id ? '#' + e.id : e.tagName.toLowerCase() + '.' + String(e.className.baseVal ?? e.className).trim().split(/\s+/)[0])); }
    const c = {}; bad.forEach(x => c[x] = (c[x] || 0) + 1); return { n: bad.length, list: Object.entries(c).slice(0, 8).map(([k, v]) => v > 1 ? `${k} ×${v}` : k).join(', ') }; });
  r.n ? bug(u, `${r.n} кнопок/ссылок-значков без подписи для экранного диктора (aria-label): ${r.list}`, `${LABEL} → ${u}; у кнопки нет текста, aria-label и title`, '', 'у каждой кнопки-значка есть aria-label («Play», «Add to cart», «Open cart»…)') : good(`${u}: у всех кнопок есть подписи`);
  if (MOB) return;
  await p.evaluate(() => { scrollTo(0, 0); document.activeElement && document.activeElement.blur(); }); await p.mouse.click(2, 2).catch(() => { });
  let seen = 0, shown = 0, hid = 0; const noRing = [];
  for (let i = 0; i < 14; i++) { await p.keyboard.press('Tab'); await p.waitForTimeout(120);
    const f = await p.evaluate(() => { const e = document.activeElement; if (!e || e === document.body) return null; const q = e.getBoundingClientRect(), cs = getComputedStyle(e);
      const ring = (cs.outlineStyle !== 'none' && parseFloat(cs.outlineWidth) > 0) || (cs.boxShadow && cs.boxShadow !== 'none') || e.matches(':focus-visible') && cs.outlineStyle !== 'none';
      return { vis: q.width > 2 && q.height > 2 && q.bottom > 0 && q.top < innerHeight && q.right > 0 && q.left < innerWidth, ring, d: (e.id ? '#' + e.id : e.tagName.toLowerCase() + '.' + String(e.className.baseVal ?? e.className).trim().split(/\s+/)[0]) }; });
    if (!f) continue; seen++; if (!f.vis) hid++; else if (f.ring) shown++; else noRing.push(f.d); }
  if (!seen) bug(u, 'клавиша Tab никуда не переводит фокус', `${LABEL} → ${u} → нажимать Tab`, '', 'Tab по очереди проходит меню, поиск, кнопки');
  else if (hid > seen / 2) bug(u, `фокус клавиатуры уходит на невидимые элементы (${hid} из ${seen} нажатий Tab)`, `${LABEL} → ${u} → 14 раз Tab`, await shot(p, 'tab'), 'фокус только на видимых кнопках и ссылках');
  else if (shown < (seen - hid) / 2) bug(u, `не видно, где фокус клавиатуры (нет рамки у ${noRing.length} из ${seen - hid}: ${[...new Set(noRing)].slice(0, 5).join(', ')})`, `${LABEL} → ${u} → нажимать Tab`, await shot(p, 'ring'), 'у кнопки/ссылки в фокусе видна рамка (:focus-visible)');
  else good(`${u}: Tab — ${seen} шагов, рамка фокуса видна`);
}

async function cart(b) {
  const { c, p } = await open(b); const truth = () => p.evaluate(() => fetch('/wp-json/wc/store/v1/cart', { credentials: 'include' }).then(r => r.json()).then(j => j.items_count).catch(() => -1));
  const u = '/product/kratos/';
  try {
    await go(p, u); const e = await visible(p, 'form.cart .single_add_to_cart_button, .single_add_to_cart_button');
    if (!e) { notes.push(`${u}: кнопки Add to cart не видно — корзина не проверена`); await c.close(); return; }
    await tap(e); await p.waitForTimeout(4500); let k = await truth();
    if (k < 1) { bug(u, 'после «Add to cart» товара нет в корзине (корзина сервера пуста)', `${LABEL} → ${u} → Add to cart`, await shot(p, 'add'), 'товар в корзине'); await c.close(); return; }
    good(`товар: «Add to cart» → в корзине ${k}`);
    await go(p, '/en/all-products/'); k = await truth(); const badge = await p.evaluate(() => { const e = document.querySelector('#ssg .g-cnt, #ssg-bar .g-barcnt'); return e ? e.textContent.trim() : ''; });
    k < 1 ? bug('/en/all-products/', 'после перехода в каталог корзина опустела', `${LABEL} → ${u} → Add to cart → открыть каталог`, await shot(p, 'keep'), 'товар остаётся в корзине') : good(`после перехода в каталог в корзине ${k}, значок «${badge || '—'}»`);
    if (k >= 1 && badge !== String(k)) bug('/en/all-products/ (значок корзины)', `значок показывает «${badge || 'ничего'}», а в корзине ${k}`, `${LABEL} → ${u} → Add to cart → каталог`, await shot(p, 'badge'), 'число на значке = товаров в корзине');
    const link = await visible(p, '#ssg a[href*="/cart"], #ssg-bar a[href*="/cart"], header a[href*="/cart"]');
    if (link) { await tap(link); await p.waitForTimeout(3500);
      const pn = await p.evaluate(() => { const e = document.getElementById('ss-mc'); if (!e) return { url: location.pathname }; const r = e.getBoundingClientRect(); return { on: e.classList.contains('on') && r.height > 20, out: r.top < -2 || r.left < -2 || r.right > innerWidth + 2, items: e.querySelectorAll('[data-k]').length, url: location.pathname }; });
      if (pn.on) { pn.out ? bug('панель корзины', 'панель корзины вылезает за край экрана', `${LABEL} → добавить товар → нажать корзину в шапке`, await shot(p, 'panel'), 'панель целиком на экране') : good(`панель корзины открылась, товаров в ней ${pn.items}`);
        if (pn.items < 1) bug('панель корзины', 'панель открылась, но товара в ней нет', `${LABEL} → добавить товар → нажать корзину в шапке`, await shot(p, 'panel0'), 'в панели видны товары корзины'); }
      else if (/\/cart/.test(pn.url)) good('нажатие на корзину открыло страницу корзины (панели нет)');
      else bug('панель корзины', 'нажатие на значок корзины ничего не открыло', `${LABEL} → добавить товар → нажать корзину в шапке`, await shot(p, 'panelx'), 'открывается панель или страница корзины');
    } else notes.push('значка корзины в шапке не видно — панель не проверена');
    const r = await go(p, '/en/checkout/'); const form = await p.evaluate(() => !!document.querySelector('form.checkout, form.woocommerce-checkout, .wc-block-checkout'));
    (r.st === 200 && form) ? good('оформление открылось, форма есть (не платили)') : bug('/en/checkout/', `оформление: ответ ${r.st}, форма ${form ? 'есть' : 'НЕТ'}`, `${LABEL} → товар в корзине → /en/checkout/`, await shot(p, 'co'), 'открывается форма оформления');
  } catch (er) { notes.push(`корзина: робот споткнулся — ${String(er.message).split('\n')[0].slice(0, 120)}`); }
  await c.close();
}

(async () => {
  const t0 = Date.now(); let b;
  try { b = await pw[ENG].launch(ENG === 'chromium' && process.env.PW_CHANNEL && !X.slow ? { channel: process.env.PW_CHANNEL } : {}); }
  catch (e) { console.log(`⚠️ браузер ${ENG} не запустился: ${String(e.message).split('\n')[0]}`); fs.writeFileSync(OUT + '/night-bugs.json', '[]'); process.exit(4); }
  if (process.env.CART) await cart(b); else await guest(b);
  await b.close();
  const md = [`# Устройства · ${LABEL} · ${new Date().toISOString().slice(0, 16)}Z`, '', `${process.env.CART ? 'Корзина (не платили)' : 'Гостевые страницы из кэша'}, ${Math.round((Date.now() - t0) / 1000)} с. Багов: ${bugs.length}.`, ''];
  bugs.forEach(x => md.push(`- ❌ **${x.where}** — ${x.what}. _Шаги:_ ${x.steps}`)); notes.forEach(x => md.push('- ⚠️ ' + x)); ok.forEach(x => md.push('- ✅ ' + x));
  fs.writeFileSync(OUT + '/devices.md', md.join('\n') + '\n'); fs.writeFileSync(OUT + '/night-bugs.json', JSON.stringify(bugs, null, 1));
  console.log(`\n${LABEL}: багов ${bugs.length}, заметок ${notes.length}, ок ${ok.length}`);
})();
