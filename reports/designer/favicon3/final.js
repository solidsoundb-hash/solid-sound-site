// Финальная иконка ярлыка: S из Liberation Serif Bold (чистый вектор), треугольник с острым кончиком, тёмно-синий круг. Центровка — по пикселям (середина между рамкой и центром масс).
const { chromium } = require('playwright'); const fs = require('fs'); const D = __dirname + '/';
const FONT = fs.readFileSync('/usr/share/fonts/truetype/liberation/LiberationSerif-Bold.ttf').toString('base64');
const OUT = [['ss-icon-navy3-512', 512, 0.66, 1], ['ss-icon-navy3-192', 192, 0.66, 1], ['ss-icon-navy3-apple-180', 180, 0.70, 0]];
(async () => { const b = await chromium.launch(); const p = await b.newPage(); fs.mkdirSync(D + 'n', { recursive: true });
  for (const [n, S, share, circle] of OUT) { await p.setViewportSize({ width: S, height: S });
    await p.setContent(`<style>@font-face{font-family:L;src:url(data:font/ttf;base64,${FONT})}body{margin:0}</style><body></body>`);
    await p.evaluate(async ({ S, share, circle }) => { await document.fonts.ready;
      const c = document.createElement('canvas').getContext('2d'); c.font = '300px L'; const m = c.measureText('S');
      const w = m.actualBoundingBoxLeft + m.actualBoundingBoxRight, h = m.actualBoundingBoxAscent + m.actualBoundingBoxDescent, s = 226 / h;
      const tx = 1 + (163 - w * s) / 2 + m.actualBoundingBoxLeft * s, ty = 1 + m.actualBoundingBoxAscent * s;
      const inner = `<text font-family="L" font-size="300" fill="url(#g)" transform="translate(${tx},${ty}) scale(${s})">S</text><path d="M168 2 L346 114 L168 226 Z M200 60 L290 114 L200 168 Z" fill="url(#g)" fill-rule="evenodd"/>`;
      const k = S * share / 346, H = 228 * k, bg = circle ? `<circle cx="${S/2}" cy="${S/2}" r="${S/2}" fill="#0b1430"/>` : `<rect width="${S}" height="${S}" fill="#0b1430"/>`;
      document.body.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="${S}" height="${S}"><defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFD15C"/><stop offset=".55" stop-color="#F5A623"/><stop offset="1" stop-color="#D9780A"/></linearGradient></defs>${bg}<g id="L" transform="translate(${(S - 346*k)/2},${(S - H)/2}) scale(${k})">${inner}</g></svg>`;
      // центровка по пикселям
      const svg = document.querySelector('svg'); const img = new Image(); const blob = new Blob([new XMLSerializer().serializeToString(svg)], { type: 'image/svg+xml' });
    }, { S, share, circle });
    // измеряем и подправляем сдвиг
    const buf = await p.screenshot({ omitBackground: true }); fs.writeFileSync('/tmp/_m.png', buf);
    const [dx, dy] = JSON.parse(require('child_process').execSync(`python3 -c "
from PIL import Image
im=Image.open('/tmp/_m.png').convert('RGB');w,h=im.size;xs=[];ys=[];sx=0;n=0
for y in range(h):
  for x in range(w):
    r,g,b=im.getpixel((x,y))
    if r>120 and g>60 and b<90: xs.append(x);ys.append(y);sx+=x;n+=1
bx=(min(xs)+max(xs))/2;by=(min(ys)+max(ys))/2;cx=sx/n
print([w/2-(bx+cx)/2, h/2-by])"`).toString());
    await p.evaluate(({ dx, dy }) => { const g = document.getElementById('L'); const t = g.getAttribute('transform').replace(/translate\(([-\d.]+),([-\d.]+)\)/, (_, a, b) => `translate(${+a + dx},${+b + dy})`); g.setAttribute('transform', t); }, { dx, dy });
    await p.screenshot({ path: D + 'n/' + n + '.png', omitBackground: true }); console.log(n, dx.toFixed(1), dy.toFixed(1)); }
  const img = f => 'data:image/png;base64,' + fs.readFileSync(D + f).toString('base64');
  await p.setViewportSize({ width: 640, height: 300 });
  await p.setContent(`<body style="margin:0;padding:20px;background:#f3f3f3;display:flex;gap:24px;font:14px Arial;text-align:center">
   <div><b>Android</b><div style="background:linear-gradient(#5b6b8c,#2b3550);padding:24px 34px;margin-top:8px;border-radius:14px"><img src="${img('n/ss-icon-navy3-192.png')}" width="96"><div style="color:#fff;margin-top:6px">Solid Sound</div></div></div>
   <div><b>iPhone</b><div style="background:linear-gradient(#c9a0dc,#6a7fd0);padding:24px 34px;margin-top:8px;border-radius:14px"><img src="${img('n/ss-icon-navy3-apple-180.png')}" width="96" style="border-radius:22px"><div style="color:#fff;margin-top:6px">Solid Sound</div></div></div>
   <div><b>Крупно</b><br><img src="${img('n/ss-icon-navy3-512.png')}" width="220" style="margin-top:8px"></div></body>`);
  await p.screenshot({ path: D + 'sheet.png' }); await b.close(); })();
