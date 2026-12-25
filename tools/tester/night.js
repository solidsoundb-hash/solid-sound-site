// NIGHT TESTER (25.12.2026, «Задачи» → Тестировщик, after the owner: «Роботы вообще что делают… у нас куча багов!»).
// Old robots checked «does the page answer» and one purchase path. This one walks what clients really do:
//  1) CART from every place (home picker, Best products, catalog What's new, catalog list, product page, bottom player),
//     two quick adds in a row, /cart/ vs the server cart (Store API) vs the header badge vs «In cart» labels; remove, reload, «back»,
//     checkout opens (NEVER pays, never submits a form).
//  2) PHONE LOOK with the bottom player OPEN (iPhone 390×844, A31 412×780): home, catalog, product, cart, wiki — by element
//     coordinates: nothing wider than the screen, no gap between player and bottom bar, player not over the bar, the end of the
//     page not hidden under the player, product cards not falling apart.
//  3) SCROLL: after a page loads (and after reload at the top) scrollY must stay 0 (no #anchor).
// Writes reports/tester/night.md (bugs with steps first) and reports/tester/night-bugs.txt (one bug per line, for the digest/SYNC).
// Usage: node tools/tester/night.js [outdir=reports/tester]   PARTS=cart,look,scroll (default all). ~60 page views, run at night.
const { chromium } = require('playwright'); const fs = require('fs');
const S = 'https://solid-sound.net', OUT = process.argv[2] || 'reports/tester', PARTS = (process.env.PARTS || 'cart,look,scroll').split(',');
fs.mkdirSync(OUT + '/night', { recursive: true });
const V = { ip: [390, 844, true, 'iPhone 390×844'], a31: [412, 780, true, 'A31 412×780'], pc: [1366, 768, false, 'ПК 1366'] };
const UA = m => (m ? 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_1 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Safari/604.1' : 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/131.0 Safari/537.36') + ' SolidSound-robot';
const bugs = [], ok = [], notes = [];
let lastShot = ''; const bug = (vn, where, what, steps, shot) => { bugs.push({ vn, where, what, steps, shot: shot || lastShot }); console.log(`❌ ${V[vn][3]} · ${where}: ${what}`); };
const good = s => { ok.push(s); console.log('✅ ' + s); };
const W = ms => new Promise(r => setTimeout(r, ms));
async function ctx(b, vn) { const [w, h, m] = V[vn]; return b.newContext({ viewport: { width: w, height: h }, isMobile: m, hasTouch: m, userAgent: UA(m) }); }
async function go(p, u, wait = 1800) { const r = await p.goto(S + u, { waitUntil: 'load', timeout: 45000 }); await p.waitForTimeout(wait); return r; }
const truth = p => p.evaluate(() => fetch('/wp-json/wc/store/v1/cart', { credentials: 'include' }).then(r => r.json()).then(j => ({ n: j.items_count, ids: j.items.map(i => i.id), names: j.items.map(i => i.name), total: j.totals && j.totals.total_price })));
const nameOf = (p, id) => p.evaluate(id => fetch('/wp-json/wc/store/v1/products/' + id).then(r => r.json()).then(j => j.name).catch(() => '#' + id), id);
async function scrollAll(p) { for (let y = 0; y < 14000; y += 700) { await p.mouse.wheel(0, 700); await p.waitForTimeout(120); } await p.evaluate(() => scrollTo(0, 0)); await p.waitForTimeout(800); }
// first visible button whose product is not in the cart yet; pid from data-pid / data-product_id / the card around it
async function pick(p, sel, have) {
  const loc = p.locator(sel); const n = await loc.count();
  for (let i = 0; i < n; i++) { const e = loc.nth(i);
    const pid = await e.evaluate(x => +(x.dataset.pid || x.dataset.product_id || (x.closest('[data-pid]') || {}).dataset?.pid || (x.closest('[data-product_id]') || {}).dataset?.product_id || (x.closest('form.cart') && (x.value || (document.querySelector('[name=add-to-cart]') || {}).value)) || 0));
    if (pid && have.includes(pid)) continue;
    try { await e.scrollIntoViewIfNeeded({ timeout: 2500 }); } catch { }
    if (await e.isVisible()) return { e, pid };
  } return n ? { hidden: true } : null;
}
async function press(p, e) { try { await e.click({ timeout: 5000 }); } catch { await e.evaluate(x => x.click()); } }

async function cart(b, vn) {
  const c = await ctx(b, vn), p = await c.newPage(); const label = V[vn][3];
  let have = [];
  const places = [
    ['главная, подбор / карточки приложения', '/en/', '#ss-app .ss-realadd'],
    ['главная, Best products', '/en/', '.ssh-card .ssh-buy', true],
    ["каталог, What's new", '/en/all-products/', '.ssn-cart'],
    ['каталог, список товаров', '/en/all-products/', '.w-grid-item .add_to_cart_button'],
    ['страница товара (Kratos)', '/product/kratos/', 'form.cart .single_add_to_cart_button'],
  ];
  for (const [where, u, sel, deep] of places) {
    try {
      await go(p, u); if (deep) await scrollAll(p);
      const t0 = await truth(p); have = t0.ids;
      const k = await pick(p, sel, have);
      if (k && k.hidden) { notes.push(`${label}: ${where} — раздел на этом экране скрыт (кнопки есть, но не показаны), проверять нечего`); continue; }
      if (!k) { if (/Kratos/.test(where) && have.includes(61)) good(`${label}: ${where} — Kratos уже в корзине`); else bug(vn, where, `кнопки «в корзину» нет (${sel})`, `открыть ${u}`); continue; }
      const before = await k.e.evaluate(x => x.textContent.trim().replace(/\s+/g, ' ').slice(0, 30));
      const resp = []; const on = r => { if (/add-item|wc-ajax=add_to_cart|add-to-cart/.test(r.url())) resp.push(r.status()); }; p.on('response', on);
      await press(p, k.e); await p.waitForTimeout(4000); p.off('response', on);
      const after = await k.e.evaluate(x => x.isConnected ? x.textContent.trim().replace(/\s+/g, ' ').slice(0, 30) : '(кнопка заменена)').catch(() => '(страница сменилась)');
      const t = await truth(p); const nm = k.pid ? await nameOf(p, k.pid) : '?';
      const added = k.pid ? t.ids.includes(k.pid) : t.n > t0.n;
      if (!added) { lastShot = `${OUT}/night/${vn}-add-${where.replace(/[^a-zа-я]+/gi, '_').slice(0, 30)}.png`; await p.screenshot({ path: lastShot }); }
      if (!added) bug(vn, where, `нажал «${before}» у «${nm}» → кнопка «${after}», ответ сервера [${resp.join(',') || 'нет'}], а в корзине его НЕТ`, `чистые куки → ${u} → «${before}» у «${nm}» → открыть /en/cart/`);
      else if (/in cart|added|✓/i.test(before)) bug(vn, where, `«${nm}» до нажатия уже подписан «${before}»`, `чистые куки → ${u}`);
      else good(`${label}: ${where} — «${nm}» добавлен (кнопка «${after}»)`);
      have = t.ids;
    } catch (e) { notes.push(`${label}: ${where} — робот споткнулся: ${String(e.message).split('\n')[0].slice(0, 120)}`); }
  }
  // bottom player: is there a buy button at all?
  try { await go(p, '/product/kratos/'); const pl = p.locator('.ssw-btn:visible').first(); if (await pl.count()) { await press(p, pl); await p.waitForTimeout(2500);
      const bb = p.locator('#ssp .is-open, .ssp.is-open').locator('[class*=cart],[class*=buy],.ss-realadd'); const n = await bb.count();
      if (!n) notes.push(`${label}: в нижнем плеере кнопки «в корзину» нет — проверять нечего`);
      else { const t0 = await truth(p); await press(p, bb.first()); await p.waitForTimeout(3500); const t = await truth(p); if (t.n <= t0.n && !t0.ids.length) bug(vn, 'нижний плеер', 'кнопка «в корзину» в плеере ничего не добавила', '/product/kratos/ → ▶ → кнопка корзины в нижнем плеере'); else good(`${label}: нижний плеер — добавляет`); } } } catch (e) { notes.push(`${label}: нижний плеер — ${String(e.message).slice(0, 100)}`); }

  // /cart/ vs server, badge, «In cart» labels
  try {
    const t = await truth(p); await go(p, '/en/cart/', 1500);
    const page = await p.evaluate(() => [...document.querySelectorAll('.cart_item td.product-name, .wc-block-cart-item__product .wc-block-components-product-name')].map(td => (td.querySelector('a') || td).textContent.trim()));
    lastShot = `${OUT}/night/${vn}-cart.png`; await p.screenshot({ path: lastShot });
    const same = JSON.stringify(page.slice().sort()) === JSON.stringify(t.names.slice().sort());
    if (!same) bug(vn, '/en/cart/', `на странице [${page.join(', ')}], а в корзине сервера [${t.names.join(', ')}]`, 'добавить товары как выше → открыть /en/cart/');
    else good(`${label}: /en/cart/ = корзина сервера (${t.n} шт, €${t.total / 100})`);
    for (const u of ['/en/cart/', '/en/', '/en/all-products/', '/product/kratos/']) {
      await go(p, u, 2500);
      const bd = await p.evaluate(() => { const e = [...document.querySelectorAll('#ssg .g-cnt, #ssg-bar .g-barcnt')].filter(x => x.getBoundingClientRect().width > 0 && getComputedStyle(x).display !== 'none'); return e.length ? +e[0].textContent.trim() : 0; });
      if (bd !== t.n) bug(vn, `счётчик корзины на ${u}`, `показывает ${bd || 'ничего'}, а в корзине ${t.n}`, `добавить ${t.n} товара → открыть ${u}` + (u !== '/en/cart/' ? ' (после /en/cart/)' : ''));
    }
    await go(p, '/en/', 2500); await scrollAll(p);
    const lab = await p.evaluate(() => [...document.querySelectorAll('a,button')].filter(e => /in cart/i.test(e.textContent) && e.getBoundingClientRect().width > 0).map(e => +(e.dataset.pid || (e.closest('[data-pid]') || {}).dataset?.pid || 0)));
    const wrong = [...new Set(lab.filter(id => id && !t.ids.includes(id)))];
    if (wrong.length) bug(vn, 'главная, надписи «In cart»', `«In cart» у товаров, которых нет в корзине: ${(await Promise.all(wrong.map(id => nameOf(p, id)))).join(', ')}`, 'добавить товары → открыть /en/');
  } catch (e) { notes.push(`${label}: сверка корзины — ${String(e.message).slice(0, 120)}`); }

  // remove → total, reload, back, checkout (no payment)
  try {
    const t1 = await truth(p); await go(p, '/en/cart/', 1200);
    const rm = p.locator('a.remove, .wc-block-cart-item__remove-link').first();
    if (await rm.count()) { await press(p, rm); await p.waitForLoadState('load').catch(() => { }); await p.waitForTimeout(4500); const t2 = await truth(p);
      if (t2.n !== t1.n - 1) bug(vn, '/en/cart/, удаление', `было ${t1.n}, после «×» на сервере ${t2.n}`, '/en/cart/ → «×» у первого товара');
      await p.reload({ waitUntil: 'load' }); await p.waitForTimeout(1500);
      const pg = await p.evaluate(() => document.querySelectorAll('.cart_item, .wc-block-cart-item').length); const t2b = await truth(p); if (t2b.n !== t2.n) notes.push(`${label}: после удаления корзина сервера менялась ещё раз (${t2.n} → ${t2b.n}) — удаление доходит медленно`); t2.ids = t2b.ids; t2.n = t2b.n;
      if (pg !== t2.ids.length) bug(vn, '/en/cart/ после обновления', `строк ${pg}, а в корзине ${t2.ids.length}`, '/en/cart/ → «×» → обновить');
      await go(p, '/en/all-products/', 800); await p.goBack({ waitUntil: 'load' }); await p.waitForTimeout(1500);
      const bk = await p.evaluate(() => document.querySelectorAll('.cart_item, .wc-block-cart-item').length);
      if (bk !== t2.ids.length) bug(vn, '/en/cart/ после «назад»', `строк ${bk}, а в корзине ${t2.ids.length}`, '/en/cart/ → «×» → каталог → «назад»');
      else good(`${label}: удаление, обновление, «назад» — верно`);
    }
    const t3 = await truth(p); const r = await go(p, '/en/checkout/', 1500);
    const co = await p.evaluate(() => ({ form: !!document.querySelector('form.checkout,.wc-block-checkout'), n: document.querySelectorAll('.cart_item, .wc-block-components-order-summary-item').length, path: location.pathname }));
    if (t3.n && (r.status() !== 200 || !co.form || co.n !== t3.ids.length)) bug(vn, '/en/checkout/', `код ${r.status()} ${co.path}, форма ${co.form ? 'есть' : 'НЕТ'}, позиций ${co.n} из ${t3.ids.length}`, 'товары в корзине → /en/checkout/');
    else good(`${label}: оформление открывается, позиции совпадают (не платил)`);
  } catch (e) { notes.push(`${label}: удаление/оформление — ${String(e.message).slice(0, 120)}`); }
  await c.close();

  // two quick adds on home (the owner's case: «Infinity — In cart», but the cart has something else)
  try {
    const c2 = await ctx(b, vn), q = await c2.newPage(); await go(q, '/en/', 2000);
    const btn = q.locator('#ss-app .ss-realadd:visible'); if (await btn.count() >= 2) {
      const ids = await btn.evaluateAll(a => a.slice(0, 2).map(x => +x.dataset.pid));
      await press(q, btn.nth(0)); await q.waitForTimeout(700); await press(q, btn.nth(1)); await q.waitForTimeout(6000);
      lastShot = `${OUT}/night/${vn}-two-adds.png`; await q.screenshot({ path: lastShot }); const t = await truth(q); const nm = await Promise.all(ids.map(id => nameOf(q, id)));
      const lab = await q.evaluate(() => [...document.querySelectorAll('#ss-app .ss-realadd, #ss-app a, #ss-app button')].filter(e => /in cart/i.test(e.textContent)).length);
      const miss = ids.filter(id => !t.ids.includes(id)).map(id => nm[ids.indexOf(id)]);
      if (miss.length) bug(vn, 'главная, два «Add to cart» подряд', `нажал у «${nm[0]}», через 0,7 с у «${nm[1]}» → «In cart» у ${lab}, а в корзине нет: ${miss.join(', ')}`, `чистые куки → /en/ → «Add to cart» у «${nm[0]}» → сразу у «${nm[1]}» → /en/cart/`);
      else good(`${label}: два «Add to cart» подряд на главной — оба в корзине`);
    } await c2.close();
  } catch (e) { notes.push(`${label}: два подряд — ${String(e.message).slice(0, 120)}`); }
}

const LOOK = process.env.PAGES ? process.env.PAGES.split(',') : ['/en/', '/en/all-products/', '/product/kratos/', '/en/cart/', '/en/wiki/'];
async function look(b, vn) {
  const c = await ctx(b, vn), p = await c.newPage(); const label = V[vn][3];
  // guest pages come from the page cache (no PHP); a cart cookie would bypass it — so a product goes into the cart only right before /cart/, which is looked at last
  const pages = LOOK.filter(u => u !== '/en/cart/').concat(LOOK.includes('/en/cart/') ? ['/en/cart/'] : []);
  for (const u of pages) {
    try {
      if (u === '/en/cart/') { try { await go(p, '/product/kratos/'); const k = p.locator('form.cart .single_add_to_cart_button'); if (await k.count()) { await press(p, k.first()); await p.waitForTimeout(3000); } } catch { } }
      await go(p, u, 2000);
      // open the bottom player: first visible ▶ on the page, else start the last track via the API
      let opened = await p.evaluate(() => document.body.classList.contains('ssp-open'));
      if (!opened) { for (const sel of ['.ssw-btn', '.ss-top-play', 'span.mx', '.ssp-play']) { const e = p.locator(sel + ':visible').first(); if (await e.count()) { try { await e.scrollIntoViewIfNeeded({ timeout: 2000 }); await press(p, e); await p.waitForTimeout(2500); } catch { } } if (await p.evaluate(() => document.body.classList.contains('ssp-open'))) break; } }
      opened = await p.evaluate(() => document.body.classList.contains('ssp-open'));
      if (!opened) notes.push(`${label} ${u}: нижний плеер открыть не удалось (нет ▶ на странице) — осмотр без плеера`);
      await p.evaluate(() => scrollTo(0, 0)); await p.waitForTimeout(500);
      const r = await p.evaluate(() => {
        const iw = innerWidth, out = [], R = e => e.getBoundingClientRect();
        const clipped = e => { for (let a = e.parentElement; a && a !== document.body; a = a.parentElement) { const o = getComputedStyle(a).overflowX; if (o !== 'visible') return true; } return false; };
        const nm = e => (e.id ? '#' + e.id : e.tagName.toLowerCase() + (typeof e.className === 'string' && e.className.trim() ? '.' + e.className.trim().split(/\s+/)[0] : ''));
        const sw = document.documentElement.scrollWidth;
        for (const e of document.querySelectorAll('body *')) { const r = R(e); if (!r.width || !r.height || getComputedStyle(e).visibility === 'hidden') continue;
          if ((r.right > iw + 2 || r.left < -2) && !clipped(e) && getComputedStyle(e).position !== 'fixed') out.push(`${nm(e)} ${Math.round(r.left)}…${Math.round(r.right)}`); if (out.length > 6) break; }
        const pl = document.querySelector('.ssp.is-open'), bar = document.getElementById('ssg-bar');
        const pv = pl && R(pl), bv = bar && getComputedStyle(bar).display !== 'none' && R(bar).height ? R(bar) : null;
        // product cards that fall apart: a child sticking out of its card
        const cards = []; for (const cd of document.querySelectorAll('.w-grid-item, li.product, .ssh-card, .ssn-s, .ssw-card')) { const cr = R(cd); if (!cr.width) continue;
          for (const ch of cd.querySelectorAll('*')) { const r = R(ch); if (r.width && (r.right > cr.right + 3 || r.left < cr.left - 3) && !clipped(ch)) { cards.push(`${nm(cd)} → ${nm(ch)} вылезает на ${Math.round(Math.max(r.right - cr.right, cr.left - r.left))} px`); break; } } if (cards.length > 3) break; }
        // other fixed bars (sticky buy bar etc.) on top of the player
        const fx = []; if (pv) for (const e of document.querySelectorAll('body *')) { const cs = getComputedStyle(e); if (cs.position !== 'fixed' || e === pl || pl.contains(e) || e.contains(pl) || e === bar || (bar && (bar.contains(e) || e.contains(bar)))) continue; const r = R(e); if (r.width < 40 || r.height < 20 || cs.visibility === 'hidden' || +cs.opacity === 0) continue; if (r.top < pv.bottom - 2 && r.bottom > pv.top + 2 && r.left < pv.right && r.right > pv.left) fx.push(`${nm(e)} ${Math.round(r.top)}…${Math.round(r.bottom)}`); }
        return { sw, iw, out, pv: pv && [pv.top, pv.bottom], bv: bv && [bv.top, bv.bottom], cards, fx, ih: innerHeight };
      });
      lastShot = `${OUT}/night/${vn}-${u.replace(/\W+/g, '_')}.png`; await p.screenshot({ path: lastShot });
      if (r.sw > r.iw + 1) bug(vn, u, `страница шире экрана: ${r.sw} px при ${r.iw}${r.out.length ? ' — ' + r.out.slice(0, 3).join('; ') : ''}`, `${label} → ${u}, прокрутить вбок`);
      else if (r.out.length) bug(vn, u, `вылезает за экран: ${r.out.slice(0, 3).join('; ')}`, `${label} → ${u}`);
      if (r.pv && r.bv) { const gap = Math.round(r.bv[0] - r.pv[1]); if (gap > 1) bug(vn, u, `щель ${gap} px между нижним плеером и нижней панелью`, `${label} → ${u} → ▶ трек`); if (gap < -1) bug(vn, u, `нижний плеер заезжает на нижнюю панель на ${-gap} px`, `${label} → ${u} → ▶ трек`); }
      else if (r.pv && !r.bv && Math.round(r.ih - r.pv[1]) > 1) bug(vn, u, `щель ${Math.round(r.ih - r.pv[1])} px под нижним плеером`, `${label} → ${u} → ▶ трек`);
      if (r.cards.length) bug(vn, u, `карточка разваливается: ${r.cards.slice(0, 2).join('; ')}`, `${label} → ${u}`);
      if (r.fx.length) bug(vn, u, `поверх нижнего плеера лежит: ${r.fx.slice(0, 2).join('; ')}`, `${label} → ${u} → ▶ трек`);
      // the end of the page must not hide under the player / bottom bar
      await p.evaluate(() => scrollTo(0, document.documentElement.scrollHeight)); await p.waitForTimeout(900);
      const end = await p.evaluate(() => { const inFixed = e => { for (let a = e; a && a !== document.body; a = a.parentElement) { const cs = getComputedStyle(a); if (cs.position === 'fixed' || cs.position === 'sticky' || cs.display === 'none' || cs.visibility === 'hidden') return true; } return false; }; const pl = document.querySelector('.ssp.is-open'), bar = document.getElementById('ssg-bar');
        const top = Math.min(pl ? pl.getBoundingClientRect().top : innerHeight, bar && getComputedStyle(bar).display !== 'none' && bar.offsetHeight ? bar.getBoundingClientRect().top : innerHeight);
        const hid = [...document.querySelectorAll('footer a, footer button, .l-footer a, #page-footer a, main a, main button')].filter(e => { const r = e.getBoundingClientRect(); return r.width && r.height && r.top < innerHeight && r.bottom > top + 4 && !inFixed(e); });
        const last = [...document.querySelectorAll('body *')].filter(e => { const r = e.getBoundingClientRect(); return r.width > 50 && r.height > 8 && getComputedStyle(e).position === 'static' && !e.children.length && e.textContent.trim() && !inFixed(e); }).pop();
        const lb = last ? last.getBoundingClientRect().bottom : 0;
        return { hid: hid.slice(0, 3).map(e => e.textContent.trim().slice(0, 25)), cover: Math.round(lb - top) }; });
      if (end.cover > 4) bug(vn, u, `конец страницы спрятан под плеером/панелью на ${end.cover} px${end.hid.length ? ' (кнопки: ' + end.hid.join(', ') + ')' : ''}`, `${label} → ${u} → ▶ трек → прокрутить до конца`);
      await p.evaluate(() => scrollTo(0, 0)); await p.screenshot({ path: `${OUT}/night/${vn}-${u.replace(/\W+/g, '_')}.png` });
      if (!r.out.length && r.sw <= r.iw + 1 && !r.cards.length && !r.fx.length && end.cover <= 4) good(`${label} ${u}: с открытым плеером ровно`);
    } catch (e) { notes.push(`${label} ${u}: осмотр споткнулся — ${String(e.message).split('\n')[0].slice(0, 120)}`); }
  }
  await c.close();
}

async function scroll(b, vn) {
  const c = await ctx(b, vn), p = await c.newPage(); const label = V[vn][3];
  for (const u of LOOK) {
    try {
      await p.goto(S + u, { waitUntil: 'domcontentloaded', timeout: 45000 }); let mx = 0, at = '';
      let prev = 0; for (const t of [500, 1000, 2000, 3500, 5000]) { await p.waitForTimeout(t - prev); prev = t; const y = await p.evaluate(() => scrollY); if (y > mx) { mx = y; at = (t / 1000) + ' с'; } }
      lastShot = `${OUT}/night/${vn}-scroll-${u.replace(/\W+/g, '_')}.png`; if (mx > 2) await p.screenshot({ path: lastShot });
      if (mx > 2) bug(vn, u, `страница сама уехала вниз на ${mx} px через ${at} после открытия`, `${label} → открыть ${u}, ничего не трогать`);
      await p.evaluate(() => scrollTo(0, 0)); await p.waitForTimeout(300); await p.reload({ waitUntil: 'load' }); let my = 0;
      for (let i = 0; i < 5; i++) { await p.waitForTimeout(1000); my = Math.max(my, await p.evaluate(() => scrollY)); }
      if (my > 2) { await p.screenshot({ path: lastShot }); } if (my > 2) bug(vn, u, `после обновления страница прыгнула вниз на ${my} px (была наверху)`, `${label} → ${u} → обновить страницу`);
      if (mx <= 2 && my <= 2) good(`${label} ${u}: после загрузки и обновления остаётся наверху`);
    } catch (e) { notes.push(`${label} ${u}: прокрутка — ${String(e.message).slice(0, 100)}`); }
  }
  await c.close();
}

(async () => {
  const b = await chromium.launch(process.env.PW_CHANNEL ? { channel: process.env.PW_CHANNEL } : {}); const t0 = Date.now();
  if (PARTS.includes('cart')) for (const vn of (process.env.CART_VN || 'ip,a31,pc').split(',')) await cart(b, vn);
  if (PARTS.includes('look')) for (const vn of (process.env.LOOK_VN || 'ip,a31').split(',')) await look(b, vn);
  if (PARTS.includes('scroll')) for (const vn of (process.env.SCROLL_VN || 'ip,pc').split(',')) await scroll(b, vn);
  await b.close();
  // the same bug on several screens = one line
  const grp = new Map(); for (const x of bugs) { const k = x.where + '|' + x.what.replace(/\d+ px/g, 'N px'); if (!grp.has(k)) grp.set(k, { ...x, on: [] }); grp.get(k).on.push(V[x.vn][3]); }
  const G = [...grp.values()], d = new Date().toISOString().slice(0, 10);
  const md = [`# Ночной тестировщик · ${d}`, '', `**Нашли ${G.length} ${G.length === 1 ? 'баг' : G.length < 5 && G.length ? 'бага' : 'багов'}** (корзина из всех мест, телефоны с открытым плеером, прокрутка). ${Math.round((Date.now() - t0) / 60000)} мин. Не платили, формы не отправляли.`, ''];
  if (G.length) { md.push('## ❌ Баги (с шагами)'); G.forEach((x, i) => md.push(`${i + 1}. **${x.where}** — ${x.what}. _Где:_ ${x.on.join(', ')}. _Шаги:_ ${x.steps}.`)); md.push(''); }
  if (notes.length) { md.push('## ⚠️ Не проверено / робот споткнулся'); notes.forEach(n => md.push('- ' + n)); md.push(''); }
  md.push('## ✅ Работает'); ok.forEach(o => md.push('- ' + o)); md.push('', 'Снимки: reports/tester/night/. Робот: tools/tester/night.js (+ tools/tester/one-sound.js FAST=1 — «один звук»).');
  fs.writeFileSync(OUT + '/night.md', md.join('\n') + '\n');
  fs.writeFileSync(OUT + '/night-bugs.json', JSON.stringify(G.map(x => ({ key: (x.where + '|' + x.what.replace(/\d+([.,]\d+)?/g, 'N').replace(/«[^»]*»/g, '«…»')).slice(0, 160), where: x.where, what: x.what, steps: x.steps, on: x.on, shot: x.shot })), null, 1));
  fs.writeFileSync(OUT + '/night-bugs.txt', `${d}\t${G.length}\t` + G.map(x => `${x.where}: ${x.what} (${x.on.join(', ')})`).join(' ‖ ') + '\n');
  console.log(`\nНашли ${G.length} багов, заметок ${notes.length}, ок ${ok.length}`);
})();
