// Probe (02.12): what sits in the first px under the header on PC (owner still sees a thin strip). Read-only.
const { chromium } = require('playwright'); const fs = require('fs'); const OUT = process.env.PROBE_OUT || 'probe-stripzoom'; fs.mkdirSync(OUT, { recursive: true });
const PC = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0';
(async () => {
  const br = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined }); const log = [];
  for (const [n, w, h] of [['s1903', 1903, 880], ['s1366', 1366, 768]]) {
    const ctx = await br.newContext({ viewport: { width: w, height: h }, userAgent: PC, deviceScaleFactor: 4, locale: 'en-US' }); const p = await ctx.newPage();
    try {
      await p.goto('https://solid-sound.net/en/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(5000);
      await p.evaluate(() => { const b = document.querySelector('.ss-ck-all, .cky-btn-accept'); if (b) b.click(); }); await p.waitForTimeout(600);
      const info = await p.evaluate(() => {
        const out = []; const d = (e) => { if (!e || !e.tagName) return '-'; const c = getComputedStyle(e), b = e.getBoundingClientRect();
          return e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + (typeof e.className === 'string' && e.className ? '.' + e.className.trim().split(/\s+/).slice(0, 3).join('.') : '') + ` [${Math.round(b.top * 10) / 10}-${Math.round(b.bottom * 10) / 10}] bg=${c.backgroundColor}${c.backgroundImage !== 'none' ? ' img=' + c.backgroundImage.slice(0, 80) : ''} bt=${c.borderTopWidth} ${c.borderTopColor} bb=${c.borderBottomWidth} ${c.borderBottomColor} pt=${c.paddingTop} mt=${c.marginTop} sh=${c.boxShadow.slice(0, 60)}`; };
        for (const y of [107, 108, 109, 110, 111, 112, 114, 116, 118, 120]) { const st = document.elementsFromPoint(innerWidth / 2 - 500, y).slice(0, 6).map(d); out.push('y=' + y + ' :: ' + st.join(' || ')); }
        let e = document.querySelector('section#top'); const chain = []; while (e && e !== document.body) { chain.push(d(e)); e = e.parentElement; } out.push('CHAIN ' + chain.join('\n   '));
        return out.join('\n'); });
      log.push('## ' + n + '\n' + info);
      await p.screenshot({ path: `${OUT}/${n}.png`, clip: { x: 0, y: 95, width: 400, height: 40 } });
    } catch (e) { log.push('error ' + n + ' ' + e.message.split('\n')[0]); }
    await ctx.close();
  }
  fs.writeFileSync(OUT + '/log.txt', log.join('\n') + '\n'); await br.close();
})();
