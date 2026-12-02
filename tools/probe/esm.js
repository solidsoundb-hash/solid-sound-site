// Probe (02.12): ES «Main menu» / Black Month banner stay English (Copywriter robot 28.11) — which elements, when, in es vs de.
const { chromium } = require('playwright'); const fs = require('fs');
const OUT = process.env.PROBE_OUT || 'probe-esm'; fs.mkdirSync(OUT, { recursive: true });
const log = []; const L = (...a) => { const s = a.join(' '); log.push(s); console.log(s); };
(async () => {
  const b = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  for (const u of ['/es/faq/', '/de/faq/', '/es/all-products/', '/es/services-prices/']) for (const dev of ['phone', 'pc']) {
    const ctx = await b.newContext({ ...(dev === 'phone' ? { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true } : { viewport: { width: 1366, height: 768 } }), locale: 'es-ES', timezoneId: 'Europe/Madrid', userAgent: dev === 'phone' ? 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36' : 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36' });
    const p = await ctx.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message));
    await p.goto('https://solid-sound.net' + u, { waitUntil: 'load', timeout: 90000 }).catch(e => L('goto', e.message));
    await p.waitForTimeout(4000);
    const r = await p.evaluate(() => {
      const en = [...document.querySelectorAll('[aria-label]')].filter(e => /^(Main menu|Quick menu|Search|Close menu|Language|Favorites|Cart)$/.test(e.getAttribute('aria-label'))).map(e => e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + '.' + String(e.className).split(' ')[0] + '=' + e.getAttribute('aria-label'));
      const promo = document.getElementById('ssg-promo');
      const scripts = [...document.scripts].map(s => s.id || (s.src || '').replace(/^.*\//, '').slice(0, 40)).filter(x => /ss-vp|ss-global/.test(x));
      return { en, promo: promo ? promo.innerText.replace(/\s+/g, ' ').slice(0, 140) : 'none', vp: typeof window.ssVPT, order: scripts, lang: document.documentElement.lang };
    });
    L(`\n== ${u} ${dev} ==`, JSON.stringify(r), 'errors:', JSON.stringify(errs.slice(0, 3)));
    await p.screenshot({ path: `${OUT}/${u.replace(/\W+/g, '_')}${dev}.png` });
    await ctx.close();
  }
  fs.writeFileSync(`${OUT}/report.txt`, log.join('\n')); await b.close();
})();
