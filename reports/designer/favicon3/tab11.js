// v11 (владелец 23.12): без фона, логотип максимально крупный, объёмный — золотой градиент, тёмная обводка, лёгкая тень.
const { chromium } = require('playwright'); const fs = require('fs'); const D = __dirname + '/';
const P = fs.readFileSync(D + 'logo-smooth.txt', 'utf8').trim();
const OUT = [['ss-icon11-32', 32, 7, 0], ['ss-icon11-192', 192, 7, 3], ['ss-icon11-512', 512, 7, 8], ['ss-icon11-apple-180', 180, 7, 3]];
(async () => { const b = await chromium.launch(); const p = await b.newPage(); fs.mkdirSync(D + 't11', { recursive: true });
  for (const [n, S, stroke, sh] of OUT) { const pad = stroke / 2 / 343 * S * 0.98 + sh * 0.6, k = (S - 2 * pad) / 343, ky = S <= 48 ? (S - 2 * pad) / 228 : k * 1.15, /* во вкладке — на весь квадрат, как старая */ h = 228 * ky, y = (S - h) / 2 - sh * 0.3;
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${S}" height="${S}"><defs>
      <linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFE08A"/><stop offset=".45" stop-color="#F7A928"/><stop offset="1" stop-color="#C96A06"/></linearGradient>
      <filter id="s" x="-10%" y="-10%" width="120%" height="130%"><feDropShadow dx="0" dy="${sh}" stdDeviation="${sh * 0.6}" flood-color="#000" flood-opacity=".45"/></filter></defs>
      <g filter="url(#s)" transform="translate(${pad},${y}) scale(${k},${ky})"><path d="${P}" fill="url(#g)" fill-rule="evenodd" stroke="#4a2c08" stroke-width="${stroke}" stroke-linejoin="round" paint-order="stroke"/></g></svg>`;
    await p.setViewportSize({ width: S, height: S }); await p.setContent(`<body style="margin:0;background:transparent">${svg}</body>`); await p.screenshot({ path: D + 't11/' + n + '.png', omitBackground: true }); }
  const img = f => 'data:image/png;base64,' + fs.readFileSync(D + f).toString('base64');
  const tab = (dark, src) => `<div style="display:inline-flex;align-items:center;gap:10px;padding:9px 16px;border-radius:10px 10px 0 0;background:${dark ? '#35363a' : '#fff'};color:${dark ? '#eee' : '#222'};font:14px Arial;width:220px"><img src="${src}" width="16" height="16">Solid Sound —</div>`;
  await p.setViewportSize({ width: 900, height: 330 });
  await p.setContent(`<body style="margin:0;padding:16px;background:#f3f3f3;font:14px Arial">
   <div style="background:#dee1e6;padding:8px 8px 0;display:flex;gap:6px">${tab(0, img('../favicon2/fav-orig.png'))}${tab(0, img('t11/ss-icon11-32.png'))}</div>
   <div style="background:#202124;padding:8px 8px 0;display:flex;gap:6px;margin-top:6px">${tab(1, img('../favicon2/fav-orig.png'))}${tab(1, img('t11/ss-icon11-32.png'))}</div>
   <div style="display:flex;gap:20px;margin-top:14px;align-items:center"><span>слева старый,<br>справа новый ↑</span>
    <img src="${img('../favicon2/fav-orig.png')}" width="110" style="image-rendering:pixelated;background:#fff;border:1px solid #ccc">
    <img src="${img('t11/ss-icon11-32.png')}" width="110" style="image-rendering:pixelated;background:#fff;border:1px solid #ccc">
    <div style="background:linear-gradient(#5b6b8c,#2b3550);padding:18px 26px;border-radius:14px;text-align:center"><img src="${img('t11/ss-icon11-192.png')}" width="80" style="background:#e8eaed;border-radius:50%"><div style="color:#fff;margin-top:4px">Solid Sound</div></div>
    <img src="${img('t11/ss-icon11-512.png')}" width="170" style="background:#fff;border:1px solid #ccc"></div></body>`);
  await p.screenshot({ path: D + 'sheet-v11.png' }); await b.close(); })();
