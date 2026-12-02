// Probe (02.12): wide blocks on home (PC) that draw vertical side edges (border / box-shadow / outline, incl. pseudo). Read-only.
const { chromium } = require('playwright'); const fs = require('fs'); const OUT = process.env.PROBE_OUT || 'probe-sideedges'; fs.mkdirSync(OUT, { recursive: true });
(async () => {
  const br = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  const ctx = await br.newContext({ viewport: { width: 1903, height: 880 }, userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0', locale: 'en-US' });
  const p = await ctx.newPage(); let out = '';
  try {
    await p.goto('https://solid-sound.net/en/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(5000);
    await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 600) { scrollTo(0, y); await new Promise(r => setTimeout(r, 150)); } scrollTo(0, 0); });
    await p.waitForTimeout(1000);
    out = await p.evaluate(() => {
      const res = []; const nm = (e) => e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + (typeof e.className === 'string' && e.className.trim() ? '.' + e.className.trim().split(/\s+/).slice(0, 3).join('.') : '');
      const path = (e) => { const a = []; let x = e; for (let i = 0; i < 3 && x; i++) { a.push(nm(x)); x = x.parentElement; } return a.join(' < '); };
      for (const e of document.querySelectorAll('body *')) {
        const b = e.getBoundingClientRect(); if (b.width < 1300 || b.height < 40) continue;
        for (const ps of [null, '::before', '::after']) {
          const c = getComputedStyle(e, ps); if (ps && (c.content === 'none' || c.content === 'normal')) continue;
          const side = ['Left', 'Right'].some(s => c['border' + s + 'Width'] !== '0px' && c['border' + s + 'Style'] !== 'none' && !/rgba\([^)]*, 0\)/.test(c['border' + s + 'Color']));
          const sh = c.boxShadow !== 'none' && /inset|0px 0px [1-9]/.test(c.boxShadow);
          if (side || sh || c.outlineStyle !== 'none') res.push(`${path(e)}${ps || ''} [x${Math.round(b.left)}-${Math.round(b.right)} y${Math.round(b.top + scrollY)}+${Math.round(b.height)}] L=${c.borderLeftWidth} ${c.borderLeftColor} T=${c.borderTopWidth} ${c.borderTopColor} B=${c.borderBottomWidth} r=${c.borderRadius} sh=${c.boxShadow.slice(0, 90)} ol=${c.outlineStyle}`);
        }
      }
      return res.join('\n'); });
    await p.screenshot({ path: `${OUT}/full.jpg`, type: 'jpeg', quality: 50, fullPage: true });
  } catch (e) { out = 'error ' + e.message; }
  fs.writeFileSync(OUT + '/log.txt', out + '\n'); await br.close();
})();
