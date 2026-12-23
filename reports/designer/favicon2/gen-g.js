// G: как СЕЙЧАС (золотой градиент + тёмная обводка), но в векторе — чёткий на любом размере. Вкладку 16/32 оставляем старую (она хорошая), меняем только ярлык (сейчас растянут из 40×40).
const { chromium } = require('playwright'); const fs = require('fs'); const D = __dirname + '/';
const LOGO = fs.readFileSync(D + '../favicon/logo-path.txt', 'utf8').trim();
const G = '<defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFD15C"/><stop offset=".55" stop-color="#F5A623"/><stop offset="1" stop-color="#D9780A"/></linearGradient></defs>';
function svg(size, share, bg, r) { const k = size * share / 341, h = 230 * k, x = (size - size * share) / 2, y = (size - h) / 2;
  return `<svg xmlns="http://www.w3.org/2000/svg" width="${size}" height="${size}" viewBox="0 0 ${size} ${size}">${G}${bg ? `<rect width="${size}" height="${size}" rx="${size * r}" fill="${bg}"/>` : ''}<g transform="translate(${x},${y}) scale(${k})"><path d="${LOGO}" fill="url(#g)" fill-rule="evenodd" stroke="#3a2a10" stroke-width="7" stroke-linejoin="round" paint-order="stroke"/></g></svg>`; }
const OUT = [['g/site-icon-512', 512, 0.80, '', 0], ['g/apple-180', 180, 0.80, '', 0], ['h/site-icon-512', 512, 0.70, '#ffffff', 0.5]];
(async () => { const b = await chromium.launch(); const p = await b.newPage();
  for (const [n, s, sh, bg, r] of OUT) { fs.mkdirSync(D + n.split('/')[0], { recursive: true }); const x = svg(s, sh, bg, r); fs.writeFileSync(D + n + '.svg', x);
    await p.setViewportSize({ width: s, height: s }); await p.setContent(`<body style="margin:0">${x}</body>`); await p.screenshot({ path: D + n + '.png', omitBackground: true }); }
  const img = f => 'data:image/png;base64,' + fs.readFileSync(D + f).toString('base64');
  const tile = (t, src, bg) => `<div style="text-align:center;font:15px Arial"><b>${t}</b><div style="background:linear-gradient(#5b6b8c,#2b3550);padding:22px 30px;margin-top:8px;border-radius:14px"><img src="${src}" width="96" height="96" style="border-radius:50%;background:${bg};object-fit:contain"><div style="color:#fff;font:13px Arial;margin-top:6px">Solid Sound</div></div><img src="${src}" width="200" height="200" style="margin-top:10px;background:#fff;border:1px solid #ccc;border-radius:12px;object-fit:contain"></div>`;
  await p.setViewportSize({ width: 820, height: 420 });
  await p.setContent(`<body style="margin:0;padding:20px;background:#f3f3f3;display:flex;gap:30px">${tile('Сейчас (растянут из 40 px)', img('fav-orig.png'), '#e8eaed')}${tile('G: тот же, чёткий', img('g/site-icon-512.png'), '#e8eaed')}${tile('H: тот же на белом круге', img('h/site-icon-512.png'), 'transparent')}</body>`);
  await p.screenshot({ path: D + 'sheet-tile.png', fullPage: true }); await b.close(); })();
