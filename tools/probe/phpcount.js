// How many requests of one page view reach PHP (the page itself, admin-ajax, wc-ajax, wp-json, other non-static URLs).
// Guest by default; TEST_ADMIN_USER/PASS in env → also the creator space. Read-only. Stops at the first 5xx.
const { chromium } = require('playwright'); const fs = require('fs');
const S = 'https://solid-sound.net', OUT = process.env.PROBE_OUT || 'probe-phpcount'; fs.mkdirSync(OUT, { recursive: true });
const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';
const STATIC = /\.(js|css|png|jpe?g|webp|gif|svg|woff2?|ttf|mp3|mp4|ico|txt|json)(\?|$)/i;
(async () => {
  const b = await chromium.launch(); const ctx = await b.newContext({ userAgent: UA, viewport: { width: 1366, height: 800 } });
  await ctx.addCookies([{ name: 'ss_cc', value: '1', domain: 'solid-sound.net', path: '/' }]);
  const p = await ctx.newPage(); const out = ['# PHP requests per page view ' + new Date().toISOString(), ''];
  const pages = ['/en/', '/en/all-products/', '/product/pitch/', '/en/cart/'];
  for (const u of pages) {
    const hit = []; const on = r => { const x = r.url(); if (x.startsWith(S) && !STATIC.test(x)) hit.push(r.method() + ' ' + x.slice(S.length, S.length + 90)); };
    p.on('request', on); const r = await p.goto(S + u, { waitUntil: 'load', timeout: 90000 }).catch(() => null);
    await p.waitForTimeout(15000); p.off('request', on);
    const st = r ? r.status() : 0; out.push(`- ${u} → HTTP ${st}, PHP requests in 15 s: **${hit.length}**`); hit.forEach(h => out.push('    - ' + h));
    if (st >= 500) { out.push('- ⛔ 5xx — stopped'); break; }
  }
  fs.writeFileSync(OUT + '/report.md', out.join('\n') + '\n'); console.log(out.join('\n')); await b.close();
})();
