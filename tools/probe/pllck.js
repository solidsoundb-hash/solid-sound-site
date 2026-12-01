// Probe (01.12, «Тестировщик»): п.22 шаг 3 — pll_language cookie off for guests on cacheable pages.
// Guest opens /de/ and a DE product, adds to cart (no order, no form), opens /de/cart/ and /de/checkout/, switches to /fr/.
// Logs cookies after each step + page <html lang> + cart count; screenshots PC and A31. Read-only for the shop.
const { chromium } = require('playwright'); const fs = require('fs');
const OUT = process.env.PROBE_OUT || 'probe-pllck'; fs.mkdirSync(OUT, { recursive: true });
const S = 'https://solid-sound.net'; const log = []; const L = (...a) => { const s = a.join(' '); log.push(s); console.log(s); };
const UA_A = 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36 SolidSoundQA/1.0';
const DEV = [
  { n: 'pc', o: { viewport: { width: 1366, height: 768 }, userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0' } },
  { n: 'a31', o: { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2.6, userAgent: UA_A } },
];
(async () => {
  const br = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  for (const d of DEV) {
    const ctx = await br.newContext({ ...d.o, locale: 'de-DE' }); const p = await ctx.newPage();
    const errs = []; p.on('pageerror', e => errs.push(e.message.split('\n')[0]));
    const ck = async () => (await ctx.cookies()).map(c => c.name).filter(n => /pll|_fb|woocommerce|wp_woo/.test(n)).sort().join(',') || '-';
    const info = () => p.evaluate(() => ({ lang: document.documentElement.lang, h1: (document.querySelector('h1') || {}).textContent?.trim().slice(0, 60), cart: (document.querySelector('.ssg-cart-count, .cart-count, .w-cart-quantity') || {}).textContent }));
    const step = async (name, url, wait = 4000) => {
      const r = await p.goto(S + url, { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(wait);
      L('## ' + d.n + ' ' + name + ' status=' + (r && r.status()) + ' url=' + p.url().replace(S, '') + ' cookies=' + await ck() + ' ' + JSON.stringify(await info()));
      await p.screenshot({ path: `${OUT}/${d.n}_${name}.jpg`, type: 'jpeg', quality: 60 });
    };
    try {
      await step('de_home', '/de/');
      await step('de_product', '/de/product/infinity/');
      await step('de_addcart', '/de/product/infinity/?add-to-cart=338');
      await step('de_cart', '/de/cart/');
      await step('de_checkout', '/de/checkout/', 6000);
      await step('fr_home', '/fr/');
      await step('root', '/');
      L('## ' + d.n + ' js errors: ' + (errs.join(' | ') || 'none'));
    } catch (e) { L('error ' + d.n + ': ' + e.message.split('\n')[0]); }
    await ctx.close();
  }
  fs.writeFileSync(OUT + '/log.txt', log.join('\n') + '\n'); await br.close();
})();
