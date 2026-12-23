// v13 (владелец 23.12): как оригинал — без фона, тиснение (объём: свет сверху-слева, тёмные края снизу-справа), логотип на весь квадрат, лёгкая тень.
const { chromium } = require('playwright'); const fs = require('fs'); const D = __dirname + '/';
const P = fs.readFileSync(D + 'logo-smooth.txt', 'utf8').trim();
const OUT = [['ss-icon14-32', 32], ['ss-icon14-48', 48], ['ss-icon14-192', 192], ['ss-icon14-512', 512], ['ss-icon14-apple-180', 180]];
(async () => { const b = await chromium.launch(); const p = await b.newPage(); fs.mkdirSync(D + 't14', { recursive: true });
  for (const [n, S] of OUT) { const small = S <= 48, pad = S * (small ? 0.01 : 0.03), kx = (S - 2 * pad) / 343, ky = (S - 2 * pad) * 0.97 / 228, y = (S - 228 * ky) / 2 - S * 0.01;
    const bl = S * (small ? 0.035 : 0.022), ss = small ? 2.2 : 3, sh = S * 0.015;
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="${S}" height="${S}"><defs>
      <linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFC000"/><stop offset=".6" stop-color="#F5B000"/><stop offset="1" stop-color="#E8A000"/></linearGradient>
      <filter id="e" x="-5%" y="-5%" width="110%" height="115%" color-interpolation-filters="sRGB">
        <feGaussianBlur in="SourceAlpha" stdDeviation="${bl}" result="bl"/>
        <feDiffuseLighting in="bl" surfaceScale="${ss}" diffuseConstant="1" lighting-color="#fff6e0" result="lt"><feDistantLight azimuth="225" elevation="55"/></feDiffuseLighting>
        <feComponentTransfer in="lt" result="lt2"><feFuncR type="linear" slope="1.35" intercept="-.1"/><feFuncG type="linear" slope="1.35" intercept="-.1"/><feFuncB type="linear" slope="1.35" intercept="-.1"/></feComponentTransfer>
        <feComposite in="lt2" in2="SourceAlpha" operator="in" result="lt3"/>
        <feBlend in="SourceGraphic" in2="lt3" mode="multiply" result="emb"/>
        <feSpecularLighting in="bl" surfaceScale="${ss}" specularConstant=".6" specularExponent="18" lighting-color="#fff" result="sp"><feDistantLight azimuth="225" elevation="50"/></feSpecularLighting>
        <feComposite in="sp" in2="SourceAlpha" operator="in" result="sp2"/>
        <feComposite in="emb" in2="sp2" operator="arithmetic" k2="1" k3=".7" result="lit"/>
        <feDropShadow in="lit" dx="${sh * 0.5}" dy="${sh}" stdDeviation="${sh * 0.7}" flood-color="#000" flood-opacity="${small ? 0.3 : 0.35}"/>
      </filter></defs>
      <g filter="url(#e)"><g transform="translate(${pad},${y}) scale(${kx},${ky})"><path d="${P}" fill="url(#g)" fill-rule="evenodd" stroke="#8a6400" stroke-width="${small ? 5 : 3}" stroke-linejoin="round" paint-order="stroke"/></g></g></svg>`;
    await p.setViewportSize({ width: S, height: S }); await p.setContent(`<body style="margin:0;background:transparent">${svg}</body>`); await p.screenshot({ path: D + 't14/' + n + '.png', omitBackground: true }); }
  const img = f => 'data:image/png;base64,' + fs.readFileSync(D + f).toString('base64');
  const tab = (dark, src) => `<div style="display:inline-flex;align-items:center;gap:10px;padding:9px 16px;border-radius:10px 10px 0 0;background:${dark ? '#35363a' : '#fff'};color:${dark ? '#eee' : '#222'};font:14px Arial;width:220px"><img src="${src}" width="16" height="16">Solid Sound —</div>`;
  await p.setViewportSize({ width: 900, height: 330 });
  await p.setContent(`<body style="margin:0;padding:16px;background:#f3f3f3;font:14px Arial">
   <div style="background:#dee1e6;padding:8px 8px 0;display:flex;gap:6px">${tab(0, img('../favicon2/fav-orig.png'))}${tab(0, img('t14/ss-icon14-32.png'))}</div>
   <div style="background:#202124;padding:8px 8px 0;display:flex;gap:6px;margin-top:6px">${tab(1, img('../favicon2/fav-orig.png'))}${tab(1, img('t14/ss-icon14-32.png'))}</div>
   <div style="display:flex;gap:20px;margin-top:14px;align-items:center"><span>слева старый,<br>справа новый ↑</span>
    <img src="${img('../favicon2/fav-orig.png')}" width="110" style="image-rendering:pixelated;background:#fff;border:1px solid #ccc">
    <img src="${img('t14/ss-icon14-32.png')}" width="110" style="image-rendering:pixelated;background:#fff;border:1px solid #ccc">
    <div style="background:linear-gradient(#5b6b8c,#2b3550);padding:18px 26px;border-radius:14px;text-align:center"><img src="${img('t14/ss-icon14-192.png')}" width="80" style="background:#e8eaed;border-radius:50%"><div style="color:#fff;margin-top:4px">Solid Sound</div></div>
    <img src="${img('t14/ss-icon14-512.png')}" width="170" style="background:#fff;border:1px solid #ccc"></div></body>`);
  await p.screenshot({ path: D + 'sheet-v14.png' }); await b.close(); })();
