// Probe (02.12, «Тестировщик», owner screenshot 1920×1080 Chrome): home #top on the owner's window —
// heading size, gap between «LEARN · CREATE · RELEASE» pill and the slider card, card height vs its content.
// Screens: owner PC 1903×880, PC 1366×768, A31 412×780. Read-only.
const { chromium } = require('playwright'); const fs = require('fs');
const OUT = process.env.PROBE_OUT || 'probe-herofit'; fs.mkdirSync(OUT, { recursive: true });
const S = 'https://solid-sound.net/en/'; const log = []; const L = (...a) => { const s = a.join(' '); log.push(s); console.log(s); };
const PC = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0';
const DEV = [
  { n: 'owner1903', o: { viewport: { width: 1903, height: 880 }, userAgent: PC } },
  { n: 'pc1366', o: { viewport: { width: 1366, height: 768 }, userAgent: PC } },
  { n: 'a31', o: { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2.6, userAgent: 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36 SolidSoundQA/1.0' } },
];
const measure = () => {
  const r = (e) => e ? (({ top, bottom, height, width }) => ({ t: Math.round(top), b: Math.round(bottom), h: Math.round(height), w: Math.round(width) }))(e.getBoundingClientRect()) : null;
  const q = (s) => document.querySelector(s);
  const card = q('#top .ssx .card'), left = card && card.querySelector('.left'), slg = q('.ssw-hero .slg');
  let inner = 0; if (card) for (const c of card.children) { const b = c.getBoundingClientRect(); if (b.height) inner = Math.max(inner, Math.round(b.bottom - card.getBoundingClientRect().top)); }
  return { vh: innerHeight, hero: r(q('.ssw-hero')), slg: r(slg), slgFont: slg && getComputedStyle(slg).fontSize, pill: r(q('.ssw-hero .k')), ssx: r(q('#top .ssx')), card: r(card), cardMinH: card && getComputedStyle(card).minHeight, cardH: card && getComputedStyle(card).height, contentBottom: inner, left: r(left), kids: left ? [...left.children].map(c => (c.className || c.tagName).toString().slice(0, 40) + ':' + Math.round(c.getBoundingClientRect().top) + '+' + Math.round(c.getBoundingClientRect().height) + (getComputedStyle(c).display === 'none' ? ':none' : '')) : null, leftCss: left && (({ display, gridTemplateRows, alignContent, minHeight, height }) => ({ display, gridTemplateRows, alignContent, minHeight, height }))(getComputedStyle(left)), dots: r(q('#top .ssx .dots')) };
};
(async () => {
  const br = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  for (const d of DEV) {
    const ctx = await br.newContext({ ...d.o, locale: 'en-US' }); const p = await ctx.newPage();
    const errs = []; p.on('pageerror', e => errs.push(e.message.split('\n')[0]));
    try {
      await p.goto(S, { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(5000);
      await p.evaluate(() => { const b = document.querySelector('.ss-ck-all, .cky-btn-accept'); if (b) b.click(); }); await p.waitForTimeout(600);
      L('## ' + d.n + ' ' + JSON.stringify(await p.evaluate(measure)));
      await p.screenshot({ path: `${OUT}/${d.n}.jpg`, type: 'jpeg', quality: 70 });
      L('## ' + d.n + ' js errors: ' + (errs.join(' | ') || 'none'));
    } catch (e) { L('error ' + d.n + ': ' + e.message.split('\n')[0]); }
    await ctx.close();
  }
  fs.writeFileSync(OUT + '/log.txt', log.join('\n') + '\n'); await br.close();
})();
