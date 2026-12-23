// Вариант 6 (владелец: «везде одинаковые отступы»): логотип вписан в квадрат с равными полями со всех сторон — растянут по высоте.
const { chromium } = require('playwright'); const fs = require('fs'); const D = __dirname + '/';
const P = fs.readFileSync(D + 'logo-smooth.txt', 'utf8').trim();
const OUT = [['ss-icon10-32', 32, 0.015, 0.1], ['ss-icon10-192', 192, 0.04, 0.16], ['ss-icon10-512', 512, 0.04, 0.16], ['ss-icon10-apple-180', 180, 0.05, 0]];
(async () => { const b = await chromium.launch(); const p = await b.newPage(); fs.mkdirSync(D + 't10', { recursive: true });
  for (const [n, S, pad, r] of OUT) { const m = S * pad, k = (S - 2 * m) / 343, kx = k, ky = k * 1.25, my = (S - 228 * ky) / 2;
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${S}" height="${S}"><rect width="${S}" height="${S}" rx="${S * r}" fill="#0b1430"/><g transform="translate(${m},${my}) scale(${kx},${ky})"><path d="${P}" fill="#F59E0B" fill-rule="evenodd"/></g></svg>`;
    await p.setViewportSize({ width: S, height: S }); await p.setContent(`<body style="margin:0">${svg}</body>`); await p.screenshot({ path: D + 't10/' + n + '.png', omitBackground: true }); }
  const img = f => 'data:image/png;base64,' + fs.readFileSync(D + f).toString('base64');
  const tab = (dark, src) => `<div style="display:inline-flex;align-items:center;gap:10px;padding:9px 16px;border-radius:10px 10px 0 0;background:${dark ? '#35363a' : '#fff'};color:${dark ? '#eee' : '#222'};font:14px Arial;width:220px"><img src="${src}" width="16" height="16">Solid Sound —</div>`;
  await p.setViewportSize({ width: 900, height: 330 });
  await p.setContent(`<body style="margin:0;padding:16px;background:#f3f3f3;font:14px Arial">
   <div style="background:#dee1e6;padding:8px 8px 0;display:flex;gap:6px">${tab(0, img('../favicon2/fav-orig.png'))}${tab(0, img('t10/ss-icon10-32.png'))}</div>
   <div style="background:#202124;padding:8px 8px 0;display:flex;gap:6px;margin-top:6px">${tab(1, img('../favicon2/fav-orig.png'))}${tab(1, img('t10/ss-icon10-32.png'))}</div>
   <div style="display:flex;gap:24px;margin-top:14px;align-items:center"><span>слева старый золотой, справа: максимум ↑</span>
    <img src="${img('t10/ss-icon10-32.png')}" width="128" style="image-rendering:pixelated">
    <div style="background:linear-gradient(#5b6b8c,#2b3550);padding:18px 28px;border-radius:14px;text-align:center"><img src="${img('t10/ss-icon10-192.png')}" width="80"><div style="color:#fff;margin-top:4px">Solid Sound</div></div>
    <img src="${img('t10/ss-icon10-512.png')}" width="150"></div></body>`);
  await p.screenshot({ path: D + 'sheet-v10.png' }); await b.close(); })();
