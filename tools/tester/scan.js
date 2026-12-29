// FULL SCAN (29.12.2026, owner: «Пускай роботы весь сайт, абсолютно все страницы анализируют, тестируют и отдают инфу „Задачам“»;
// «Задачи» → Тестировщик: one night robot, all sitemap addresses + everything linked from them, in portions, only at night).
// Every page: answer code, time (from cache or not), JS errors, broken links / images / files, wider than the screen on
// A31 412×780 and PC 1366, English left on /ua /de /fr /pt /es /it, empty blocks, requests to the server at load (CPU limit).
// Light: one page load every SCAN_GAP s (default 7); the A31 pass reuses the HTML the PC pass got (one server hit per page), only 01:00–06:00 Paris,
// stops at once on 5xx/508/429. Never clicks buy/send, never fills forms. Server requests at load (admin-ajax, wp-json,
// wc-ajax) are blocked and listed; sound files and other people's trackers are not loaded.
// State between nights: reports/scan/state.json (queue + results). Report: reports/scan/<pass start date>.md, worst first.
//   node tools/tester/scan.js                 — continue / start the pass (night window enforced)
//   SCAN_PAGES=/en/,/de/ SCAN_OUT=/tmp/x SCAN_ANYTIME=1 SCAN_GAP=2 node tools/tester/scan.js   — local try on a few pages
const { chromium } = require('playwright');
const fs = require('fs');
const BASE = 'https://solid-sound.net';
const OUT = process.env.SCAN_OUT || 'reports/scan';
const GAP = (+process.env.SCAN_GAP || 7) * 1000;
const MAX_PAGES = +process.env.SCAN_MAX || 600;
const FORUM_MAX = 60;
const ROBOT = ' SolidSound-robot';
const DEV = {
  pc: { viewport: { width: 1366, height: 768 }, userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36' + ROBOT },
  a31: { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2.6, userAgent: 'Mozilla/5.0 (Linux; Android 13; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36' + ROBOT },
};
const DEV_RU = { pc: 'ПК 1366', a31: 'A31 412×780' };
const EXTRA = ['/en/links/', '/en/cart/', '/en/checkout/', '/en/my-account/', '/en/client-dashboard/', '/ua/', '/de/', '/fr/', '/pt/', '/es/', '/it/'];
const OK_HOST = /(^|\.)(ytimg\.com|solid-sound\.net|jsdelivr\.net|fonts\.googleapis\.com|fonts\.gstatic\.com|cdnjs\.cloudflare\.com|unpkg\.com)$/;
const SERVER_CALL = /admin-ajax\.php|\/wp-json\/|[?&]wc-ajax=/;
const SKIP_URL = /\/wp-(admin|login|json|content|includes)|xmlrpc|\/feed\/?$|\/comments\/feed|add-to-cart|remove_item|logout|customer-logout|\/order-(received|pay)|\.(zip|rar|pdf|mp3|wav|ogg|flac|als|alp|jpe?g|png|webp|gif|svg|xml|txt|mp4)$/i;
const LANGS = { ua: 'uk', de: 'de', fr: 'fr', pt: 'pt', es: 'es', it: 'it' };
// same stop-word lists as tools/lang/lang.js — enough to tell a sentence's language
const SW = {
  en: 'the and you your for with this that are from our all get what how can will more have was not into about free track mix',
  uk: 'та і й що як для це ви ваш ваша на з до від не але або ще все ми наш треку трек вашого',
  de: 'und der die das ist mit für sie ihr ihre nicht auf ein eine wir den dem zu von auch',
  fr: 'et le la les des une est pour avec vous votre nous dans sur pas qui que du au en',
  pt: 'e o a os as de do da para com você seu sua não uma um em no na que mais',
  es: 'y el la los las de del para con tu su no una un en es que más por al',
  it: 'e il la i le di del della per con tu tuo tua non una un in che è più al',
};
const sleep = (ms) => new Promise(r => setTimeout(r, ms));
const today = () => new Date().toISOString().slice(0, 10);
const parisHour = () => +new Intl.DateTimeFormat('en-GB', { timeZone: 'Europe/Paris', hour: '2-digit', hour12: false }).format(new Date());
const night = () => process.env.SCAN_ANYTIME === '1' || (parisHour() >= 1 && parisHour() < 6);
const norm = (u) => { try { const x = new URL(u, BASE); if (x.origin !== BASE) return null; if (x.search || SKIP_URL.test(x.pathname)) return null; let p = x.pathname.replace(/\/{2,}/g, '/'); if (!/\.[a-z0-9]{2,4}$/i.test(p) && !p.endsWith('/')) p += '/'; return p; } catch (e) { return null; } };
const langOf = (p) => (p.match(/^\/(ua|de|fr|pt|es|it)\//) || [])[1] || '';
const isForum = (p) => /\/(forum|community)\//.test(p) && !/^\/(en|ua|de|fr|pt|es|it)?\/?(forum|community)\/$/.test(p);

const stFile = OUT + '/state.json';
let S = fs.existsSync(stFile) ? JSON.parse(fs.readFileSync(stFile, 'utf8')) : null;
const save = () => { fs.mkdirSync(OUT, { recursive: true }); if (!process.env.SCAN_PAGES) fs.writeFileSync(stFile, JSON.stringify(S)); };

async function sitemap(req) {
  const out = [];
  const get = async (u) => { for (let i = 0; i < 3; i++) { const r = await req.get(u, { timeout: 60000, headers: { 'User-Agent': DEV.pc.userAgent } }).catch(() => null); if (r && r.status() === 200) return await r.text(); await sleep(8000 * (i + 1)); } return ''; };
  const idx = await get(BASE + '/wp-sitemap.xml');
  for (const sm of (idx.match(/<loc>[^<]+/g) || []).map(s => s.slice(5))) { (await get(sm)).match(/<loc>[^<]+/g)?.forEach(s => out.push(norm(s.slice(5)))); await sleep(4000); }
  return out.filter(Boolean);
}

// everything measured inside the page (one function, both devices)
const INSIDE = (a) => {
  const { lang, sw } = a; a.ok = new RegExp(a.ok); const W = innerWidth, out = {};
  const vis = (e) => { const r = e.getBoundingClientRect(), s = getComputedStyle(e); return r.width > 0 && r.height > 0 && s.visibility !== 'hidden' && s.display !== 'none' && +s.opacity !== 0; };
  const name = (e) => (e.id ? '#' + e.id : e.tagName.toLowerCase() + (typeof e.className === 'string' && e.className.trim() ? '.' + e.className.trim().split(/\s+/).slice(0, 2).join('.') : ''));
  const clipped = (e) => { for (let p = e.parentElement; p && p !== document.body; p = p.parentElement) { const o = getComputedStyle(p).overflowX; if (o !== 'visible') return true; } return false; };
  // wider than the screen
  const sw0 = document.documentElement.scrollWidth;
  out.wide = sw0 > W + 1 ? sw0 : 0; out.wideEls = [];
  if (out.wide) for (const e of document.body.querySelectorAll('*')) { const r = e.getBoundingClientRect(); if (r.right > W + 1 && r.width > 0 && vis(e) && !clipped(e) && getComputedStyle(e).position !== 'fixed' && !out.wideEls.some(x => e.closest(x.sel))) { out.wideEls.push({ sel: name(e), right: Math.round(r.right) }); if (out.wideEls.length >= 3) break; } }
  out.wideEls = out.wideEls.map(x => x.sel + ' до ' + x.right + ' px');
  // broken images (loaded and still empty)
  out.badImg = [...document.images].filter(i => i.complete && i.naturalWidth === 0 && (i.currentSrc || i.src) && !/^data:/.test(i.src) && a.ok.test(new URL(i.currentSrc || i.src, location.href).hostname) && vis(i)).map(i => (i.currentSrc || i.src).replace(location.origin, '')).slice(0, 5);
  // links
  out.links = [...new Set([...document.querySelectorAll('a[href]')].map(x => x.href).filter(h => /^https?:/.test(h)).map(h => h.split('#')[0]))];
  out.emptyHref = [...document.querySelectorAll('a')].filter(x => vis(x) && (!x.getAttribute('href') || x.getAttribute('href') === '#') && !x.onclick && !x.getAttribute('role') && (x.innerText || '').trim()).map(x => (x.innerText || '').trim().slice(0, 30)).slice(0, 5);
  // empty blocks: a large visible box with nothing inside
  out.empty = [];
  const media = 'img,svg,video,canvas,iframe,picture,input,select,textarea,button,audio,object,embed';
  for (const e of document.querySelectorAll('main section, main [class*="section"], main [class*="block"], main [class*="grid"], main [class*="list"], main [class*="cards"], section, [class*="section"], [class*="-grid"], [class*="-list"]')) {
    if (e.closest('header,footer,nav,#ssg,#ssg-bar,#ss-mc,#ssp,#ss-cc,[aria-hidden="true"]')) continue;
    const r = e.getBoundingClientRect(); if (r.height < 120 || r.width < 200 || !vis(e)) continue;
    if ((e.innerText || '').trim() || e.querySelector(media)) continue;
    if ([e, ...e.querySelectorAll('*')].slice(0, 60).some(x => { const s = getComputedStyle(x); return s.backgroundImage !== 'none' || (s.content && s.content !== 'none' && s.content !== 'normal'); })) continue;
    if (out.empty.some(x => e.contains(x.el) || x.el.contains(e))) continue;
    out.empty.push({ el: e, t: name(e) + ' ' + Math.round(r.width) + '×' + Math.round(r.height) }); if (out.empty.length >= 3) break;
  }
  out.empty = out.empty.map(x => x.t);
  // English left on a translated page
  out.en = [];
  if (lang) {
    const EN = new Set(sw.en.split(' ')), ME = new Set(sw[lang].split(' '));
    const seen = new Set();
    for (const e of document.querySelectorAll('h1,h2,h3,h4,p,li,button,label,summary,figcaption,td,th,a,[class*="title"],[class*="desc"]')) {
      if (e.closest('[lang="en"],[translate="no"],code,pre,script,style,.notranslate') || !vis(e)) continue;
      if ([...e.children].some(c => /^(P|LI|DIV|UL|H\d)$/.test(c.tagName))) continue;
      const t = (e.innerText || '').replace(/\s+/g, ' ').trim(); if (t.length < 18 || seen.has(t)) continue; seen.add(t);
      const w = t.toLowerCase().match(/\p{L}+/gu) || []; let en = 0, me = 0; for (const x of w) { if (EN.has(x)) en++; if (ME.has(x)) me++; }
      if (w.length >= 4 && en >= 2 && me === 0) { out.en.push(t.slice(0, 80)); if (out.en.length >= 6) break; }
    }
  }
  const nav = performance.getEntriesByType('navigation')[0] || {};
  out.ttfb = Math.round(nav.responseStart || 0); out.load = Math.round(nav.loadEventEnd || nav.domContentLoadedEventEnd || 0);
  out.h1 = (document.querySelector('h1') || {}).innerText?.trim().slice(0, 60) || '';
  out.textLen = (document.body.innerText || '').trim().length;
  return out;
};

let lastHit = 0, sick = 0;
// the A31 pass gets the page HTML the PC pass already downloaded: one PHP hit per page, not two (CPU limit)
const DOC = new Map();
async function visit(ctx, path, dev) {
  const page = await ctx.newPage();
  const r = { dev, js: [], res: [] };
  page.on('pageerror', e => r.js.length < 5 && r.js.push(String(e.message || e).split('\n')[0].slice(0, 160)));
  page.on('console', m => { if (m.type() === 'error' && r.js.length < 5) { const t = m.text(); if (!/Failed to load resource|net::ERR_(FAILED|BLOCKED|ABORTED)|ERR_BLOCKED_BY_CLIENT/.test(t)) r.js.push('console: ' + t.split('\n')[0].slice(0, 150)); } });
  page.on('response', x => { const u = x.url(); if (x.status() >= 400 && u.startsWith(BASE) && !SERVER_CALL.test(u) && x.request().resourceType() !== 'document') r.res.push(x.status() + ' ' + u.replace(BASE, '').slice(0, 120)); });
  if (!DOC.has(BASE + path) || dev === 'pc') { const wait = GAP - (Date.now() - lastHit); if (wait > 0) await sleep(wait); lastHit = Date.now(); }
  const t0 = Date.now();
  const resp = await page.goto(BASE + path, { waitUntil: 'load', timeout: 45000 }).catch(e => (r.err = String(e.message).split('\n')[0].slice(0, 120), null));
  r.code = resp ? resp.status() : 0; r.ms = Date.now() - t0;
  const html = resp ? await resp.text().catch(() => '') : '';
  if (resp && dev === 'pc' && resp.status() === 200 && html) DOC.set(BASE + path, { status: 200, contentType: resp.headers()['content-type'] || 'text/html; charset=UTF-8', body: html });
  if (resp) { const tail = html.slice(-400); r.cached = /WP-Super-Cache|super cache/i.test(tail) ? 1 : /Dynamic page generated/i.test(tail) ? 0 : -1; }
  r.final = norm(page.url()) || page.url().replace(BASE, '');
  if (resp && r.code < 400) {
    await page.waitForTimeout(2500);
    await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight / 2)).catch(() => {});
    await page.waitForTimeout(1200);
    await page.evaluate(() => window.scrollTo(0, 0)).catch(() => {});
    Object.assign(r, await page.evaluate(INSIDE, { lang: LANGS[langOf(path)] || '', sw: SW, ok: OK_HOST.source }).catch(e => ({ err: 'проверка не прошла: ' + String(e.message).slice(0, 80) })));
  }
  r.serverCalls = [...new Set(page.__calls || [])].slice(0, 5);
  await page.close();
  if ([429, 500, 502, 503, 504, 508].includes(r.code)) sick++; else sick = 0;
  return r;
}

async function checkExternal(links) {
  const bad = {};
  for (const [u, src] of links) {
    let code = 0;
    for (const m of ['HEAD', 'GET']) { try { const x = await fetch(u, { method: m, redirect: 'follow', headers: { 'User-Agent': DEV.pc.userAgent.replace(ROBOT, '') }, signal: AbortSignal.timeout(20000) }); code = x.status; if (code < 400 || code === 404 || code === 410) break; } catch (e) { code = -1; } }
    if (code === 404 || code === 410 || code === -1) bad[u] = { code, src: [...src].slice(0, 5) };
    await sleep(400);
  }
  return bad;
}

function report() {
  const P = S.pages, items = { 1: [], 2: [], 3: [] };
  const add = (sev, kind, path, detail) => { let g = items[sev].find(x => x.kind === kind); if (!g) items[sev].push(g = { kind, rows: [] }); g.rows.push([path, detail]); };
  const linkSrc = S.linkSrc || {};
  for (const [p, d] of Object.entries(P)) {
    for (const r of [d.pc, d.a31].filter(Boolean)) {
      const on = DEV_RU[r.dev];
      if (r.dev === 'pc' || !d.pc) {
        if (!r.code || r.code >= 400) add(1, 'Страница не открывается', p, (r.code || 'нет ответа') + (r.err ? ' · ' + r.err : '') + ((linkSrc[p] || []).length ? ' · ссылка есть на: ' + linkSrc[p].slice(0, 3).join(', ') : ''));
        if (r.final && r.final !== p && r.code < 400) add(3, 'Ссылки ведут через переадресацию (лишний переход)', p, '→ ' + r.final + ((linkSrc[p] || []).length ? ' · ссылка есть на: ' + linkSrc[p].slice(0, 3).join(', ') : ''));
        if (r.ttfb > 2500) add(r.ttfb > 6000 ? 2 : 3, 'Медленный ответ сервера (не из кэша?)', p, 'первый байт ' + (r.ttfb / 1000).toFixed(1) + ' с' + (r.cached === 0 ? ', страница собрана заново (не кэш)' : ''));
        if (r.badImg?.length) add(1, 'Битые картинки', p, r.badImg.join(', '));
        if (r.res?.length) add(1, 'Файлы сайта не загружаются (404/5xx)', p, [...new Set(r.res)].slice(0, 4).join(', '));
        if (r.en?.length) add(2, 'Не переведено (осталось по-английски)', p, r.en.slice(0, 3).map(x => '«' + x + '»').join(' · ') + (r.en.length > 3 ? ` (+${r.en.length - 3})` : ''));
        if (r.empty?.length) add(3, 'Пустой блок (большая пустая область)', p, r.empty.join(', ') + ' · ' + on);
        if (r.emptyHref?.length) add(3, 'Ссылка-пустышка (href пустой или «#»)', p, r.emptyHref.map(x => '«' + x + '»').join(', '));
        if (r.textLen !== undefined && r.textLen < 200) add(2, 'Почти пустая страница', p, 'текста ' + r.textLen + ' знаков');
      }
      if (r.js?.length) add(r.js.some(x => !x.startsWith('console:')) ? 1 : 3, r.js.some(x => !x.startsWith('console:')) ? 'Ошибка JavaScript на странице' : 'Ошибки в консоли', p, on + ': ' + [...new Set(r.js)].slice(0, 2).join(' | '));
      if (r.wide) add(2, 'Шире экрана (листается вбок)', p, on + ': ширина ' + r.wide + ' px' + (r.wideEls?.length ? ' · ' + r.wideEls.join(', ') : ''));
      if (r.serverCalls?.length && r.dev === 'pc') add(3, 'Запрос к серверу при загрузке (расход лимита CPU; робот их не пускал)', p, [...new Set(r.serverCalls)].slice(0, 3).join(', '));
    }
  }
  for (const [u, x] of Object.entries(S.extBad || {})) add(2, 'Битые внешние ссылки', u, (x.code === -1 ? 'сайт не отвечает' : x.code) + ' · на: ' + x.src.join(', '));
  for (const [u, src] of Object.entries(S.intBad || {})) add(1, 'Битые внутренние ссылки', u, 'на: ' + src.slice(0, 5).join(', '));
  const done = Object.keys(P).length, left = S.queue.length;
  const L = [`# Полный обход сайта — проход с ${S.start}`, '',
    `Робот \`tools/tester/scan.js\` (ночной робот Тестировщика): все адреса карты сайта + всё, на что они ссылаются (${MAX_PAGES} max, форум до ${FORUM_MAX}), гостем, ПК 1366 и A31 412×780. Ночей: ${S.nights.length} (${S.nights.join(', ')}). Страниц пройдено: **${done}**${left ? `, осталось ${left} — продолжу следующей ночью` : ' — проход закончен ' + (S.completedAt || '').slice(0, 16).replace('T', ' ') + ' UTC'}.${S.stopped ? ' ⚠️ Последняя ночь остановлена: ' + S.stopped : ''}`,
    `Из кэша: ${Object.values(P).filter(d => d.pc?.cached === 1).length}, собраны сервером заново: ${Object.values(P).filter(d => d.pc?.cached === 0).length}. Не чиню — данные для «Задач».`, ''];
  const T = { 1: '🔴 Сломано', 2: '🟠 Некрасиво', 3: '🟡 Мелочь' };
  let n = { 1: 0, 2: 0, 3: 0 };
  for (const s of [1, 2, 3]) {
    items[s].sort((a, b) => b.rows.length - a.rows.length);
    n[s] = items[s].reduce((k, g) => k + g.rows.length, 0);
    L.push(`## ${T[s]} — ${n[s]}`, '');
    if (!items[s].length) L.push('Ничего.', '');
    for (const g of items[s]) { L.push(`### ${g.kind} — ${g.rows.length}`, ''); for (const [p, d] of g.rows.slice(0, 40)) L.push(`- \`${p}\` — ${d}`); if (g.rows.length > 40) L.push(`- …и ещё ${g.rows.length - 40}`); L.push(''); }
  }
  L.push('## ✅ Пройденные страницы', '', '<details><summary>список</summary>', '', ...Object.entries(P).map(([p, d]) => `- \`${p}\` ${d.pc?.code || '—'}${d.pc?.ttfb ? ' · ' + (d.pc.ttfb / 1000).toFixed(1) + ' с' : ''}${d.pc?.cached === 1 ? ' · кэш' : d.pc?.cached === 0 ? ' · не кэш' : ''}`), '', '</details>', '');
  fs.writeFileSync(`${OUT}/${S.start}.md`, L.join('\n'));
  const top = [1, 2].flatMap(s => items[s].slice(0, 3).map(g => `${g.kind.toLowerCase()} — ${g.rows.length}`)).slice(0, 4).join('; ');
  fs.writeFileSync(OUT + '/sync-line.txt', `Полный обход сайта (робот Тестировщика, ночь ${today()}): ${done} стр.${left ? `, осталось ${left} — продолжу следующей ночью` : ', проход закончен'}. 🔴 сломано ${n[1]} · 🟠 некрасиво ${n[2]} · 🟡 мелочь ${n[3]}${top ? ' (' + top + ')' : ''}. Отчёт: reports/scan/${S.start}.md${S.stopped ? '. ⚠️ ' + S.stopped : ''}`);
  return n;
}

(async () => {
  if (!night()) { console.log('не ночь по Парижу (' + parisHour() + ':xx) — выходим, сайт не трогаем'); return; }
  if (S && S.completedAt && !process.env.SCAN_PAGES && Date.now() - Date.parse(S.completedAt) < 6 * 864e5) { console.log('полный проход уже был ' + S.completedAt + ' — следующий через неделю'); fs.writeFileSync(OUT + '/sync-line.txt', ''); return; }
  const browser = await chromium.launch(process.env.PW_CHANNEL ? { channel: process.env.PW_CHANNEL } : {});
  const ctx = {};
  for (const k of Object.keys(DEV)) {
    ctx[k] = await browser.newContext({ ...DEV[k], serviceWorkers: 'block' });
    await ctx[k].route('**/*', (route) => {
      const q = route.request(), u = q.url(); let h = ''; try { h = new URL(u).hostname; } catch (e) {}
      if (k !== 'pc' && q.resourceType() === 'document' && q.isNavigationRequest() && DOC.has(u)) return route.fulfill(DOC.get(u));
      if (SERVER_CALL.test(u) && q.resourceType() !== 'document') { let pg = null; try { pg = q.frame().page(); } catch (e) {} if (pg) (pg.__calls = pg.__calls || []).push(u.replace(BASE, '').replace(/([?&](_wpnonce|nonce|_)=)[^&]+/g, '$1…').slice(0, 90)); return route.abort('blockedbyclient'); }
      if (!OK_HOST.test(h) || q.resourceType() === 'media' || /\.(mp3|wav|ogg|flac|m4a)(\?|$)/i.test(u)) return route.abort('blockedbyclient');
      return route.continue();
    });
  }
  if (!S || S.completedAt || process.env.SCAN_PAGES) {
    const seeds = process.env.SCAN_PAGES ? process.env.SCAN_PAGES.split(',') : [...(await sitemap(ctx.pc.request)), ...EXTRA];
    S = { start: today(), nights: [], queue: [...new Set(seeds.map(norm).filter(Boolean))], pages: {}, linkSrc: {}, ext: {}, forum: 0 };
  }
  if (!S.nights.includes(today())) S.nights.push(today());
  delete S.stopped;
  const known = new Set([...S.queue, ...Object.keys(S.pages)]);
  let n = 0;
  while (S.queue.length) {
    if (!night()) { S.stopped = 'утро (06:00 Париж) — продолжу следующей ночью'; break; }
    if (sick >= 2) { S.stopped = 'сайт ответил ошибкой два раза подряд — робот остановился, чтобы не нагружать'; break; }
    const p = S.queue.shift();
    const d = S.pages[p] = {};
    for (const k of Object.keys(DEV)) {
      const r = await visit(ctx[k], p, k);
      d[k] = r;
      if ((r.code >= 400 || !r.code) && k === 'pc') break;
    }
    for (const h of (d.pc?.links || [])) {
      const q = norm(h);
      if (q) { (S.linkSrc[q] = S.linkSrc[q] || []).length < 5 && !S.linkSrc[q].includes(p) && S.linkSrc[q].push(p);
        if (!known.has(q) && known.size < MAX_PAGES && !process.env.SCAN_PAGES) { if (isForum(q)) { if (S.forum >= FORUM_MAX) continue; S.forum++; } known.add(q); S.queue.push(q); } }
      else if (!h.startsWith(BASE) && /^https?:\/\//.test(h)) { const e = S.ext[h] = S.ext[h] || []; if (e.length < 5 && !e.includes(p)) e.push(p); }
    }
    if (process.env.SCAN_DEBUG) console.log(p, JSON.stringify({ pc: d.pc && { code: d.pc.code, ttfb: d.pc.ttfb, wide: d.pc.wide }, a31: d.a31 && { code: d.a31.code, ttfb: d.a31.ttfb, wide: d.a31.wide, cached: d.a31.cached, text: d.a31.textLen } }));
    DOC.clear();
    if (d.pc) delete d.pc.links; if (d.a31) delete d.a31.links;
    if (++n % 10 === 0) { save(); console.log(`${n} стр., в очереди ${S.queue.length}`); }
  }
  // links inside the site that end on an error page
  S.intBad = {};
  for (const [q, src] of Object.entries(S.linkSrc)) { const d = S.pages[q]; if (d && d.pc && (d.pc.code >= 400 || !d.pc.code)) S.intBad[q] = src; }
  if (!S.queue.length && !S.stopped) {
    const ext = Object.entries(S.ext).filter(([u]) => !/instagram\.com|facebook\.com|tiktok\.com|linkedin\.com|x\.com|twitter\.com|wa\.me|t\.me\/|mailto:|google\.com\/maps/.test(u)).slice(0, 150).map(([u, s]) => [u, new Set(s)]);
    S.extBad = await checkExternal(ext);
    S.completedAt = new Date().toISOString();
  }
  await browser.close();
  save();
  const c = report();
  console.log(`за эту ночь: ${n} стр.; 🔴 ${c[1]} 🟠 ${c[2]} 🟡 ${c[3]}${S.stopped ? ' · остановлен: ' + S.stopped : ''}`);
})();
