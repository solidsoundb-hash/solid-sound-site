// OPTIMIZER · live part (owner via «Задачи» 19.12). ~10 pages × computer 1366 + Samsung A31 (412×780, CPU ×4 slower):
// Chrome Coverage — how many KB of JS/CSS each page downloads and never runs; render-blocking files in <head>; images
// over 150 KB; fonts; inline <script>/<style> weight. One visit per page, 6 s pause, health check first, stops on 508/429/503.
// Night only, one robot at a time (lane.sh). Never submits forms, never pays. Report only — nothing on the site changes.
//   node tools/optimize/coverage.js            → reports/optimize/coverage.json
//   BASE=http://127.0.0.1:8099 node tools/optimize/coverage.js   (offline test on saved pages)
'use strict';
const fs = require('fs'); const path = require('path');
const BASE = process.env.BASE || 'https://solid-sound.net';
const OUT = 'reports/optimize';
const PAGES = (process.env.PAGES || '/en/,/en/all-products/,/en/product/__first__/,/en/cart/,/en/checkout/,/en/my-account/,/en/mixing-mastering/,/en/community/,/en/wiki/how-much-does-mixing-and-mastering-cost/,/en/about/').split(',');
const PAUSE = +process.env.PAUSE_MS || 6000;
const DEV = [
  { key: 'pc', name: 'ПК 1366', viewport: { width: 1366, height: 900 }, isMobile: false, cpu: 1 },
  { key: 'a31', name: 'A31 412×780', viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2.6, cpu: 4,
    ua: 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36 SolidSoundQA/1.0' },
];
const sleep = ms => new Promise(r => setTimeout(r, ms));
const short = u => { try { const x = new URL(u); return (x.host === new URL(BASE).host ? '' : x.host) + x.pathname.replace(/\/wp-content\//, '/…/'); } catch (e) { return u.slice(0, 90); } };

// bytes of a JS file that ran at least once (V8 block coverage: nested ranges come after their parent, so later wins)
function jsUsed(e) {
  const n = e.source ? e.source.length : 0; if (!n) return { total: 0, used: 0 };
  const m = new Uint8Array(n);
  for (const f of e.functions) for (const r of f.ranges) m.fill(r.count > 0 ? 1 : 0, r.startOffset, Math.min(n, r.endOffset));
  let u = 0; for (let i = 0; i < n; i++) u += m[i];
  return { total: n, used: u };
}
const cssUsed = e => ({ total: e.text ? e.text.length : 0, used: e.ranges.reduce((a, r) => a + (r.end - r.start), 0) });

async function healthy() {
  for (let a = 0; a < 2; a++) {
    try { const r = await fetch(BASE + '/robots.txt', { signal: AbortSignal.timeout(20000) }); if (r.ok) return true; if (![429, 503, 508].includes(r.status)) return true; } catch (e) {}
    await sleep(30000);
  }
  return false;
}

async function visit(browser, dev, url) {
  const ctx = await browser.newContext({ viewport: dev.viewport, isMobile: dev.isMobile, hasTouch: dev.hasTouch, deviceScaleFactor: dev.deviceScaleFactor, userAgent: dev.ua });
  await ctx.addCookies([{ name: 'ss_cc', value: '1', url: BASE }]).catch(() => {}); // cookie banner already answered
  const p = await ctx.newPage();
  const cdp = await ctx.newCDPSession(p); if (dev.cpu > 1) await cdp.send('Emulation.setCPUThrottlingRate', { rate: dev.cpu });
  const res = []; let status = 0;
  p.on('response', async r => { try { const h = r.headers(); const t = r.request().resourceType();
    let len = +h['content-length'] || 0; if (!len && /image|font|script|stylesheet/.test(t)) len = (await r.body().catch(() => Buffer.alloc(0))).length;
    res.push({ url: r.url(), type: t, len, enc: h['content-encoding'] || '', cache: h['cache-control'] || '' }); } catch (e) {} });
  await p.coverage.startJSCoverage({ resetOnNavigation: false }); await p.coverage.startCSSCoverage({ resetOnNavigation: false });
  const t0 = Date.now(); let err = '';
  try { const r = await p.goto(url, { waitUntil: 'load', timeout: 90000 }); status = r ? r.status() : 0; await p.waitForTimeout(2500); }
  catch (e) { err = e.message.split('\n')[0].slice(0, 140); }
  const loadMs = Date.now() - t0;
  const blocked = /Перевірка безпеки|Security check|captcha/i.test(await p.title().catch(() => '') + (await p.locator('body').innerText({ timeout: 2000 }).catch(() => '')).slice(0, 400));
  // let the person «use» the page a little: scroll to the bottom (lazy parts load) — no clicks, no forms
  if (!err && !blocked) { for (let y = 0; y < 6; y++) { await p.mouse.wheel(0, 900).catch(() => {}); await p.waitForTimeout(250); } }
  const js = await p.coverage.stopJSCoverage().catch(() => []); const css = await p.coverage.stopCSSCoverage().catch(() => []);
  const dom = await p.evaluate(() => {
    const head = [...document.head.querySelectorAll('script[src]:not([async]):not([defer]):not([type=module]), link[rel=stylesheet]:not([media=print])')].map(e => e.src || e.href);
    const inl = [...document.querySelectorAll('script:not([src]), style')].reduce((a, e) => { a[e.tagName === 'STYLE' ? 'css' : 'js'] += e.textContent.length; return a; }, { js: 0, css: 0 });
    const imgs = [...document.images].filter(i => i.currentSrc).map(i => ({ src: i.currentSrc, nw: i.naturalWidth, w: i.getBoundingClientRect().width, lazy: i.loading === 'lazy', above: i.getBoundingClientRect().top < innerHeight }));
    return { head, inl, imgs, html: document.documentElement.outerHTML.length };
  }).catch(() => ({ head: [], inl: { js: 0, css: 0 }, imgs: [], html: 0 }));
  await ctx.close();
  const files = [];
  for (const e of js) { if (!e.url || e.url.startsWith('chrome') ) continue; const u = jsUsed(e); if (u.total) files.push({ url: e.url, kind: 'js', ...u }); }
  for (const e of css) { if (!e.url) continue; const u = cssUsed(e); if (u.total) files.push({ url: e.url, kind: 'css', ...u }); }
  const imgs = res.filter(r => r.type === 'image' && r.len > 150 * 1024).map(r => { const d = dom.imgs.find(i => i.src === r.url) || {}; return { url: r.url, kb: Math.round(r.len / 1024), nw: d.nw, w: Math.round(d.w || 0), lazy: d.lazy, above: d.above }; });
  const fonts = res.filter(r => r.type === 'font').map(r => ({ url: r.url, kb: Math.round(r.len / 1024) }));
  const noGzip = res.filter(r => /script|stylesheet|document/.test(r.type) && r.len > 20 * 1024 && !r.enc).map(r => ({ url: r.url, kb: Math.round(r.len / 1024) }));
  const kb = Math.round(res.reduce((a, r) => a + r.len, 0) / 1024);
  return { url, dev: dev.key, status, err, blocked, loadMs, kb, requests: res.length, files, head: dom.head, inline: dom.inl, html: dom.html, imgs, fonts, noGzip };
}

async function firstProduct() { // a real product page without a browser: one GET of the catalog
  try { const t = await (await fetch(BASE + '/en/all-products/', { signal: AbortSignal.timeout(30000) })).text(); const m = t.match(/href="(https?:\/\/[^"]+\/product\/[^"\/]+\/)"/); return m ? new URL(m[1]).pathname : null; } catch (e) { return null; }
}

async function main() {
  fs.mkdirSync(OUT, { recursive: true });
  const out = { at: new Date().toISOString(), base: BASE, pages: [], stopped: '' };
  if (!(await healthy())) { out.stopped = 'сайт не ответил на robots.txt (508/503/429) — робот не начинал'; fs.writeFileSync(path.join(OUT, 'coverage.json'), JSON.stringify(out, null, 1)); console.log(out.stopped); return out; }
  const pages = []; for (const pg of PAGES) { if (pg.includes('__first__')) { const fp = await firstProduct(); if (fp) pages.push(fp); } else pages.push(pg); }
  const { chromium } = require('playwright');
  const browser = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  let bad = 0;
  try {
    for (const dev of DEV) for (const pg of pages) {
      const r = await visit(browser, dev, BASE + pg); r.page = pg; out.pages.push(r);
      console.log(`${dev.key} ${pg} → ${r.status || r.err} ${r.blocked ? '(капча)' : ''} ${r.kb} КБ, ${r.loadMs} мс`);
      if ([429, 503, 508].includes(r.status) || r.blocked) bad++; else bad = 0;
      if (bad >= 2) { out.stopped = `два ответа подряд ${r.blocked ? 'капча хостинга' : r.status} — робот остановился, чтобы не нагружать сайт`; break; }
      await sleep(PAUSE);
    }
  } finally { await browser.close(); }
  fs.writeFileSync(path.join(OUT, 'coverage.json'), JSON.stringify(out, null, 1));
  return out;
}

// sum up: unused KB per file over all pages (the same file on 10 pages = the visitor pays on each first visit, cache helps after)
function summarize(cov) {
  const ok = (cov.pages || []).filter(p => !p.err && !p.blocked && p.status < 400);
  const per = {};
  for (const p of ok) for (const f of p.files) { const k = f.url.split('?')[0]; const x = per[k] = per[k] || { url: k, kind: f.kind, total: 0, unused: 0, pages: new Set(), devs: new Set() };
    x.total = Math.max(x.total, f.total); x.unused += f.total - f.used; x.pages.add(p.page); x.devs.add(p.dev); }
  const files = Object.values(per).map(x => ({ ...x, n: x.pages.size, avgUnusedKB: Math.round(x.unused / Math.max(1, [...ok].filter(p => x.pages.has(p.page)).length) / 102.4) / 10, totalKB: Math.round(x.total / 102.4) / 10, pages: [...x.pages], devs: [...x.devs] }))
    .filter(x => x.avgUnusedKB >= 5).sort((a, b) => b.avgUnusedKB * b.n - a.avgUnusedKB * a.n);
  const pages = ok.map(p => { const t = p.files.reduce((a, f) => a + f.total, 0), u = p.files.reduce((a, f) => a + f.used, 0);
    return { page: p.page, dev: p.dev, kb: p.kb, loadMs: p.loadMs, codeKB: Math.round(t / 1024), unusedKB: Math.round((t - u) / 1024), unusedPct: t ? Math.round((t - u) / t * 100) : 0, block: p.head.length, inlineKB: Math.round((p.inline.js + p.inline.css) / 1024), htmlKB: Math.round(p.html / 1024) }; });
  const blocking = {}; for (const p of ok) for (const u of p.head) { const k = u.split('?')[0]; blocking[k] = (blocking[k] || 0) + 1; }
  const imgs = {}; for (const p of ok) for (const i of p.imgs) { const k = i.url.split('?')[0]; if (!imgs[k] || imgs[k].kb < i.kb) imgs[k] = { ...i, page: p.page, dev: p.dev }; }
  const fonts = {}; for (const p of ok) for (const f of p.fonts) fonts[f.url.split('?')[0]] = f.kb;
  const noGzip = {}; for (const p of ok) for (const f of p.noGzip) noGzip[f.url.split('?')[0]] = f.kb;
  return { files, pages, blocking: Object.entries(blocking).sort((a, b) => b[1] - a[1]), imgs: Object.values(imgs).sort((a, b) => b.kb - a.kb), fonts: Object.entries(fonts).sort((a, b) => b[1] - a[1]), noGzip: Object.entries(noGzip), bad: (cov.pages || []).filter(p => p.err || p.blocked || p.status >= 400).map(p => `${p.dev} ${p.page}: ${p.blocked ? 'капча хостинга' : p.err || p.status}`), stopped: cov.stopped };
}

module.exports = { main, summarize, short };
if (require.main === module) main().then(c => { const s = summarize(c); console.log(JSON.stringify({ files: s.files.slice(0, 5).map(f => [short(f.url), f.avgUnusedKB, f.n]), bad: s.bad }, null, 1)); }).catch(e => { console.error('робот упал: ' + e.message); process.exit(1); });
