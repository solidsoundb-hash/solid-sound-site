// Probe (02.12): ES «Main menu» / Black Month banner stay English (Copywriter robot 28.11) — which elements, when, in es vs de.
const { chromium } = require('playwright'); const fs = require('fs');
const OUT = process.env.PROBE_OUT || 'probe-esm'; fs.mkdirSync(OUT, { recursive: true });
const log = []; const L = (...a) => { const s = a.join(' '); log.push(s); console.log(s); };
(async () => {
  const b = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  for (const u of ['/es/faq/', '/es/services-prices/', '/de/faq/']) for (const dev of ['phone', 'pc']) {
    const ctx = await b.newContext({ ...(dev === 'phone' ? { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true } : { viewport: { width: 1366, height: 768 } }), locale: 'es-ES', timezoneId: 'Europe/Madrid', userAgent: dev === 'phone' ? 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36' : 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36' });
    const p = await ctx.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message));
    await p.goto('https://solid-sound.net' + u, { waitUntil: 'load', timeout: 90000 }).catch(e => L('goto', e.message));
    await p.waitForTimeout(4000);
    const r = await p.evaluate(() => {
      const en = [...document.querySelectorAll('[aria-label]')].filter(e => /^(Main menu|Quick menu|Search|Close menu|Language|Favorites|Cart)$/.test(e.getAttribute('aria-label'))).map(e => e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + '.' + String(e.className).split(' ')[0] + '=' + e.getAttribute('aria-label'));
      const promo = document.getElementById('ssg-promo');
      const scripts = [...document.scripts].map(s => s.id || (s.src || '').replace(/^.*\//, '').slice(0, 40)).filter(x => /ss-vp|ss-global/.test(x));
      const sc = document.getElementById('ss-vp-js'); const tx = sc ? sc.textContent : ''; const d = document.createElement('div'); d.textContent = 'Main menu'; document.body.appendChild(d);
      return { t1: window.ssVPT ? ssVPT('Main menu') : '-', t2: window.ssVPT ? ssVPT('on all Ableton templates & Serum presets · ends in') : '-', len: tx.length, hasMM: tx.indexOf('Main menu'), head: tx.slice(0, 160), around: (i => i < 0 ? 'no Close search' : tx.slice(i - 20, i + 260))(tx.indexOf('Close search')), nkeys: (tx.match(/":"/g) || []).length, en, promo: promo ? promo.innerText.replace(/\s+/g, ' ').slice(0, 140) : 'none', vp: typeof window.ssVPT, order: scripts, lang: document.documentElement.lang };
    });
    await p.waitForTimeout(500); r.added = await p.evaluate(() => document.body.lastElementChild.textContent);
    L(`\n== ${u} ${dev} ==`, JSON.stringify(r), 'errors:', JSON.stringify(errs.slice(0, 3)));
    await p.screenshot({ path: `${OUT}/${u.replace(/\W+/g, '_')}${dev}.png` });
    await ctx.close();
  }
  fs.writeFileSync(`${OUT}/report.txt`, log.join('\n')); await b.close();
})();
