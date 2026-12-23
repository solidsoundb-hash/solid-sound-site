// v11 (владелец 23.12): без фона, логотип максимально крупный, объёмный — золотой градиент, тёмная обводка, лёгкая тень.
const { chromium } = require('playwright'); const fs = require('fs'); const D = __dirname + '/';
const P = fs.readFileSync(D + 'logo-smooth.txt', 'utf8').trim();
const OUT = [['ss-icon12-32', 32, 0, 1.2], ['ss-icon12-192', 192, 0, 4], ['ss-icon12-512', 512, 0, 10], ['ss-icon12-apple-180', 180, 0, 4]];
(async () => { const b = await chromium.launch(); const p = await b.newPage(); fs.mkdirSync(D + 't12', { recursive: true });
  for (const [n, S, stroke, sh] of OUT) { const pad = stroke / 2 / 343 * S * 0.98 + sh * 0.6, k = (S - 2 * pad) / 343, ky = S <= 48 ? (S - 2 * pad) / 228 : k * 1.15, /* во вкладке — на весь квадрат, как старая */ h = 228 * ky, y = (S - h) / 2 - sh * 0.3;
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${S}" height="${S}"><defs>
      <linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFC94D"/><stop offset=".45" stop-color="#F7A928"/><stop offset="1" stop-color="#E07F06"/></linearGradient>
      <filter id="s" x="-10%" y="-10%" width="120%" height="130%"><feDropShadow dx="0" dy="${sh}" stdDeviation="${S <= 48 ? 0.35 : sh * 0.6}" flood-color="${S <= 48 ? "#5a3200" : "#000"}" flood-opacity="${S <= 48 ? 0.8 : 0.45}"/></filter></defs>
      <g filter="url(#s)" transform="translate(${pad},${y}) scale(${k},${ky})"><path d="${P}" fill="url(#g)" fill-rule="evenodd"/></g></svg>`;
    await p.setViewportSize({ width: S, height: S }); await p.setContent(`<body style="margin:0;background:transparent">${svg}</body>`); await p.screenshot({ path: D + 't12/' + n + '.png', omitBackground: true }); }
  const img = f => 'data:image/png;base64,' + fs.readFileSync(D + f).toString('base64');
  const tab = (dark, src) => `<div style="display:inline-flex;align-items:center;gap:10px;padding:9px 16px;border-radius:10px 10px 0 0;background:${dark ? '#35363a' : '#fff'};color:${dark ? '#eee' : '#222'};font:14px Arial;width:220px"><img src="${src}" width="16" height="16">Solid Sound —</div>`;
  await p.setViewportSize({ width: 900, height: 330 });
  await p.setContent(`<body style="margin:0;padding:16px;background:#f3f3f3;font:14px Arial">
   <div style="background:#dee1e6;padding:8px 8px 0;display:flex;gap:6px">${tab(0, img('../favicon2/fav-orig.png'))}${tab(0, img('t12/ss-icon12-32.png'))}</div>
   <div style="background:#202124;padding:8px 8px 0;display:flex;gap:6px;margin-top:6px">${tab(1, img('../favicon2/fav-orig.png'))}${tab(1, img('t12/ss-icon12-32.png'))}</div>
   <div style="display:flex;gap:20px;margin-top:14px;align-items:center"><span>слева старый,<br>справа новый ↑</span>
    <img src="${img('../favicon2/fav-orig.png')}" width="110" style="image-rendering:pixelated;background:#fff;border:1px solid #ccc">
    <img src="${img('t12/ss-icon12-32.png')}" width="110" style="image-rendering:pixelated;background:#fff;border:1px solid #ccc">
    <div style="background:linear-gradient(#5b6b8c,#2b3550);padding:18px 26px;border-radius:14px;text-align:center"><img src="${img('t12/ss-icon12-192.png')}" width="80" style="background:#e8eaed;border-radius:50%"><div style="color:#fff;margin-top:4px">Solid Sound</div></div>
    <img src="${img('t12/ss-icon12-512.png')}" width="170" style="background:#fff;border:1px solid #ccc"></div></body>`);
  await p.screenshot({ path: D + 'sheet-v12.png' }); await b.close(); })();
