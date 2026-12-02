// Probe (02.12): after «доводка 2» — measures as herofit + close-up of header bottom (shadow) on PC windows.
process.env.PROBE_OUT = process.env.PROBE_OUT || 'probe-herofit4';
const { chromium } = require('playwright'); const fs = require('fs'); const OUT = process.env.PROBE_OUT; fs.mkdirSync(OUT, { recursive: true });
const PC = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0';
(async () => {
  const br = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined }); const log = [];
  for (const [n, w, h] of [['zoom1903', 1903, 880], ['zoom1366', 1366, 768], ['zoom1600', 1600, 760]]) {
    const ctx = await br.newContext({ viewport: { width: w, height: h }, userAgent: PC, deviceScaleFactor: 2, locale: 'en-US' }); const p = await ctx.newPage();
    try {
      await p.goto('https://solid-sound.net/en/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(5000);
      await p.evaluate(() => { const b = document.querySelector('.ss-ck-all, .cky-btn-accept'); if (b) b.click(); }); await p.waitForTimeout(600);
      log.push(n + ' ' + JSON.stringify(await p.evaluate(() => { const hd = document.querySelector('#ssg') || document.querySelector('header'); const r = (s) => { const e = document.querySelector(s); if (!e) return null; const b = e.getBoundingClientRect(); return [Math.round(b.top), Math.round(b.bottom)]; };
        return { hdr: hd && [Math.round(hd.getBoundingClientRect().bottom), getComputedStyle(hd).boxShadow, getComputedStyle(hd).zIndex], hero: r('.ssw-hero'), slg: r('.ssw-hero .slg'), font: getComputedStyle(document.querySelector('.ssw-hero .slg')).fontSize, pill: r('.ssw-hero .k'), ssx: r('#top .ssx'), card: r('#top .ssx .card') }; })));
      await p.screenshot({ path: `${OUT}/${n}.jpg`, type: 'jpeg', quality: 80, clip: { x: 0, y: 60, width: w, height: 240 } });
      await p.screenshot({ path: `${OUT}/${n}_full.jpg`, type: 'jpeg', quality: 60 });
    } catch (e) { log.push('error ' + n + ' ' + e.message.split('\n')[0]); }
    await ctx.close();
  }
  fs.writeFileSync(OUT + '/log.txt', log.join('\n') + '\n'); console.log(log.join('\n')); await br.close();
})();
