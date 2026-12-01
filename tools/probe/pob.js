// Probe (01.12, «Тестировщик»): п.18 checkout bar «Place order · €…» on phones + Klarna gap on the product page.
// Adds Infinity to the cart (no order is placed, no form is sent), opens checkout on PC / A31 / iPhone, screenshots
// top and middle of the form, logs the bar (#ss-pob) state. Read-only for the shop: the cart lives only in this robot's cookies.
const { chromium, devices } = require('playwright'); const fs = require('fs');
const OUT = process.env.PROBE_OUT || 'probe-pob'; fs.mkdirSync(OUT, { recursive: true });
const S = 'https://solid-sound.net'; const log = []; const L = (...a) => { const s = a.join(' '); log.push(s); console.log(s); };
const UA_A = 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36 SolidSoundQA/1.0';
const DEV = [
  { n: 'pc', o: { viewport: { width: 1366, height: 768 }, userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0' } },
  { n: 'a31', o: { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2.6, userAgent: UA_A } },
  { n: 'a31s', o: { viewport: { width: 412, height: 700 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2.6, userAgent: UA_A } },
  { n: 'iphone', o: { ...devices['iPhone 15'], viewport: { width: 393, height: 660 }, userAgent: devices['iPhone 15'].userAgent + ' SolidSoundQA/1.0' } },
];
const state = () => { const b = document.getElementById('ss-pob'), p = document.getElementById('place_order'); const r = (e) => e ? (({ top, bottom, height }) => ({ top: Math.round(top), bottom: Math.round(bottom), h: Math.round(height) }))(e.getBoundingClientRect()) : null;
  return { bar: b ? { hidden: b.hidden, shown: getComputedStyle(b).display !== 'none', text: b.textContent, r: r(b) } : 'none', place: r(p), nav: r(document.getElementById('ssg-bar')), vh: innerHeight, y: Math.round(scrollY) }; };
(async () => {
  const br = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  for (const d of DEV) {
    const ctx = await br.newContext({ ...d.o, locale: 'en-US' }); const p = await ctx.newPage();
    const errs = []; p.on('pageerror', e => errs.push(e.message.split('\n')[0]));
    try {
      await p.goto(S + '/en/product/infinity/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(4000);
      await p.screenshot({ path: `${OUT}/${d.n}_product.jpg`, type: 'jpeg', quality: 60 });
      L('## ' + d.n + ' product klarna ' + JSON.stringify(await p.evaluate(() => { const k = document.getElementById('payment-method-message'), m = document.querySelector('.ss-bm'); if (!k) return null; const a = k.getBoundingClientRect(), s = getComputedStyle(k); return { h: Math.round(a.height), pt: s.paddingTop, gapToBM: m ? Math.round(m.getBoundingClientRect().top - a.bottom) : null }; })));
      await p.goto(S + '/en/product/infinity/?add-to-cart=338', { waitUntil: 'load', timeout: 120000 });
      await p.goto(S + '/en/checkout/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(6000);
      const ck = await p.evaluate(() => { const b = document.querySelector('.cky-btn-accept, #cookie_action_close_header, .ss-ck-all'); if (b) b.click(); return !!b; });
      await p.waitForTimeout(800);
      L('## ' + d.n + ' checkout top ' + JSON.stringify(await p.evaluate(state)) + ' consentBtn=' + ck);
      await p.screenshot({ path: `${OUT}/${d.n}_checkout_top.jpg`, type: 'jpeg', quality: 60 });
      await p.evaluate(() => scrollTo(0, Math.max(0, document.body.scrollHeight * 0.35))); await p.waitForTimeout(1200);
      L('## ' + d.n + ' checkout mid ' + JSON.stringify(await p.evaluate(state)));
      await p.screenshot({ path: `${OUT}/${d.n}_checkout_mid.jpg`, type: 'jpeg', quality: 60 });
      await p.evaluate(() => { const x = document.getElementById('place_order'); if (x) x.scrollIntoView({ block: 'center' }); }); await p.waitForTimeout(1200);
      L('## ' + d.n + ' checkout at button ' + JSON.stringify(await p.evaluate(state)));
      await p.screenshot({ path: `${OUT}/${d.n}_checkout_btn.jpg`, type: 'jpeg', quality: 60 });
      const f = await p.$('#billing_email'); if (f) { await p.evaluate(() => scrollTo(0, 0)); await f.focus(); await p.waitForTimeout(500); L('## ' + d.n + ' typing ' + JSON.stringify(await p.evaluate(state))); }
      L('## ' + d.n + ' js errors: ' + (errs.join(' | ') || 'none'));
    } catch (e) { L('error ' + d.n + ': ' + e.message.split('\n')[0]); }
    await ctx.close();
  }
  fs.writeFileSync(OUT + '/log.txt', log.join('\n') + '\n'); await br.close();
})();
