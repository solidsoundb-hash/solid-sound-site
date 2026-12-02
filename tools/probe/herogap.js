// Probe (02.12): what makes the dark strip between the header and the home hero (owner 1903×880). Read-only.
const { chromium } = require('playwright'); const fs = require('fs');
const OUT = process.env.PROBE_OUT || 'probe-herogap'; fs.mkdirSync(OUT, { recursive: true });
(async () => {
  const br = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined }); const p = await (await br.newContext({ viewport: { width: 1903, height: 880 }, userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0' })).newPage();
  await p.goto('https://solid-sound.net/en/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(4000);
  const out = await p.evaluate(() => {
    const d = (e) => { const b = e.getBoundingClientRect(), s = getComputedStyle(e); return `${e.tagName.toLowerCase()}${e.id ? '#' + e.id : ''}.${String(e.className).trim().split(/\s+/).slice(0, 4).join('.')} ${Math.round(b.top)}-${Math.round(b.bottom)} pt=${s.paddingTop} mt=${s.marginTop} bt=${s.borderTopWidth} bg=${s.backgroundColor}`; };
    const res = { at118: document.elementsFromPoint(950, 118).slice(0, 8).map(d) };
    const hero = document.querySelector('.ssw-hero'); const chain = []; for (let e = hero; e && e !== document.body; e = e.parentElement) chain.push(d(e)); res.chain = chain;
    const h = document.querySelector('header, #page-header, .l-header'); res.header = h && d(h); return res; });
  fs.writeFileSync(OUT + '/log.txt', JSON.stringify(out, null, 1)); console.log(JSON.stringify(out, null, 1)); await br.close();
})();
