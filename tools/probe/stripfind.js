// Probe (02.12): find the framed layer right under the header on PC (pointer-events:none / pseudo-elements). Read-only.
const { chromium } = require('playwright'); const fs = require('fs'); const OUT = process.env.PROBE_OUT || 'probe-stripfind'; fs.mkdirSync(OUT, { recursive: true });
(async () => {
  const br = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  const ctx = await br.newContext({ viewport: { width: 1903, height: 880 }, userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0', locale: 'en-US' });
  const p = await ctx.newPage(); let out = '';
  try {
    await p.goto('https://solid-sound.net/en/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(5000);
    out = await p.evaluate(() => {
      const res = []; const nm = (e) => e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + (typeof e.className === 'string' && e.className.trim() ? '.' + e.className.trim().split(/\s+/).slice(0, 3).join('.') : '');
      const path = (e) => { const a = []; let x = e; for (let i = 0; i < 4 && x; i++) { a.push(nm(x)); x = x.parentElement; } return a.join(' < '); };
      for (const e of document.querySelectorAll('body *')) {
        const b = e.getBoundingClientRect(); if (b.width < 600 || b.top > 140 || b.bottom < 105) continue;
        for (const ps of [null, '::before', '::after']) {
          const c = getComputedStyle(e, ps); if (ps && (c.content === 'none' || c.content === 'normal')) continue;
          const bd = ['Top', 'Left'].map(s => c['border' + s + 'Width'] !== '0px' ? s + ':' + c['border' + s + 'Width'] + ' ' + c['border' + s + 'Color'] : '').filter(Boolean).join(' ');
          const sh = c.boxShadow !== 'none' ? 'sh=' + c.boxShadow.slice(0, 120) : ''; const ol = c.outlineStyle !== 'none' ? 'ol=' + c.outlineWidth + ' ' + c.outlineColor : '';
          const bg = c.backgroundImage !== 'none' ? 'img=' + c.backgroundImage.slice(0, 120) : (c.backgroundColor !== 'rgba(0, 0, 0, 0)' ? 'bg=' + c.backgroundColor : '');
          if (bd || sh || ol || (ps && bg)) res.push(`${path(e)}${ps || ''} [${Math.round(b.left)},${Math.round(b.top)} ${Math.round(b.width)}x${Math.round(b.height)}] pe=${c.pointerEvents} pos=${c.position} inset=${c.inset} ${bd} ${sh} ${ol} ${bg}`);
        }
      }
      return res.join('\n'); });
  } catch (e) { out = 'error ' + e.message; }
  fs.writeFileSync(OUT + '/log.txt', out + '\n'); await br.close();
})();
