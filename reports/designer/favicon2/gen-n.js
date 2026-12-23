// N: тёмно-синий круг + тот же золотой логотип (владелец 23.12: «на темносинем круге»). Только ярлык (180/192/512); вкладка 16/32 остаётся старой.
// apple-180 — полный квадрат (iOS сам скругляет углы, прозрачные углы залил бы чёрным); 192/512 — круг с прозрачными углами.
const { chromium } = require('playwright'); const fs = require('fs'); const D = __dirname + '/';
const LOGO = fs.readFileSync(D + '../favicon/logo-path.txt', 'utf8').trim(); const NAVY = '#0b1430';
const G = '<defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFD15C"/><stop offset=".55" stop-color="#F5A623"/><stop offset="1" stop-color="#D9780A"/></linearGradient></defs>';
function svg(s, share, circle) { const k = s * share / 341, h = 230 * k, x = (s - s * share) / 2 + s * 0.03, y = (s - h) / 2; /* +3% вправо: S тяжелее треугольника, оптический центр (владелец: «значок по центру») */
  const bg = circle ? `<circle cx="${s/2}" cy="${s/2}" r="${s/2}" fill="${NAVY}"/>` : `<rect width="${s}" height="${s}" fill="${NAVY}"/>`;
  return `<svg xmlns="http://www.w3.org/2000/svg" width="${s}" height="${s}" viewBox="0 0 ${s} ${s}">${G}${bg}<g transform="translate(${x},${y}) scale(${k})"><path d="${LOGO}" fill="url(#g)" fill-rule="evenodd"/></g></svg>`; }
const OUT = [['ss-icon-navy-512', 512, 0.66, 1], ['ss-icon-navy-192', 192, 0.66, 1], ['ss-icon-navy-apple-180', 180, 0.70, 0]];
(async () => { const b = await chromium.launch(); const p = await b.newPage(); fs.mkdirSync(D + 'n', { recursive: true });
  for (const [n, s, sh, c] of OUT) { const x = svg(s, sh, c); await p.setViewportSize({ width: s, height: s }); await p.setContent(`<body style="margin:0">${x}</body>`); await p.screenshot({ path: D + 'n/' + n + '.png', omitBackground: true }); }
  const img = f => 'data:image/png;base64,' + fs.readFileSync(D + f).toString('base64');
  await p.setViewportSize({ width: 620, height: 300 });
  await p.setContent(`<body style="margin:0;padding:20px;background:#f3f3f3;display:flex;gap:24px;font:14px Arial;text-align:center">
   <div><b>Android</b><div style="background:linear-gradient(#5b6b8c,#2b3550);padding:24px 34px;margin-top:8px;border-radius:14px"><img src="${img('n/ss-icon-navy-192.png')}" width="96"><div style="color:#fff;margin-top:6px">Solid Sound</div></div></div>
   <div><b>iPhone</b><div style="background:linear-gradient(#c9a0dc,#6a7fd0);padding:24px 34px;margin-top:8px;border-radius:14px"><img src="${img('n/ss-icon-navy-apple-180.png')}" width="96" style="border-radius:22px"><div style="color:#fff;margin-top:6px">Solid Sound</div></div></div>
   <div><b>Крупно</b><br><img src="${img('n/ss-icon-navy-512.png')}" width="200" style="margin-top:8px"></div></body>`);
  await p.screenshot({ path: D + 'sheet-navy.png' }); await b.close(); })();
