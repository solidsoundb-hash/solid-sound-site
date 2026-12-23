// Задачи 23.12: чистая перерисовка логотипа SD. Старый путь — грубая трассировка многоугольником (S «покорёжена», кончик треугольника срезан).
// S — настоящая буква шрифта с засечками, вписана в ту же рамку; треугольник — точная геометрия с острым кончиком.
const { chromium } = require('playwright'); const fs = require('fs'); const D = __dirname + '/';
const OLD = fs.readFileSync(D + '../favicon/logo-path.txt', 'utf8').trim();
const FONTS = { lib: '/usr/share/fonts/truetype/liberation/LiberationSerif-Bold.ttf', free: '/usr/share/fonts/truetype/freefont/FreeSerifBold.ttf', dejavu: '/usr/share/fonts/truetype/dejavu/DejaVuSerif-Bold.ttf' };
const ff = Object.entries(FONTS).map(([k, f]) => `@font-face{font-family:${k};src:url(data:font/ttf;base64,${fs.readFileSync(f).toString('base64')})}`).join('');
(async () => { const b = await chromium.launch(); const p = await b.newPage(); await p.setViewportSize({ width: 1400, height: 520 });
  await p.setContent(`<style>${ff}</style><body style="margin:0;background:#f3f3f3;display:flex;gap:14px;padding:14px;font:14px Arial" id=b></body>`);
  await p.evaluate(async ({ OLD, keys }) => { await document.fonts.ready;
    const NS = 'http://www.w3.org/2000/svg';
    // треугольник: внешний контур и отверстие, острый кончик
    const TRI = 'M168 2 L346 114 L168 226 Z M200 60 L290 114 L200 168 Z';
    const G = '<defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFD15C"/><stop offset=".55" stop-color="#F5A623"/><stop offset="1" stop-color="#D9780A"/></linearGradient></defs>';
    function card(title, inner) { const d = document.createElement('div'); d.style.textAlign = 'center';
      d.innerHTML = `<b>${title}</b><br><svg xmlns="${NS}" width="300" height="300" viewBox="0 0 512 512" style="margin-top:6px">${G}<circle cx="256" cy="256" r="256" fill="#0b1430"/><g transform="translate(${(512-341*0.66*512/341)/2+512*0.03},${(512-230*0.66*512/341)/2}) scale(${0.66*512/341})">${inner}</g></svg>`;
      document.getElementById('b').appendChild(d); return d; }
    card('Сейчас (трассировка)', `<path d="${OLD}" fill="url(#g)" fill-rule="evenodd"/>`);
    for (const k of keys) { const d = card(k, `<text x="0" y="0" font-family="${k}" font-size="300" fill="url(#g)">S</text><path d="${TRI}" fill="url(#g)" fill-rule="evenodd"/>`);
      const t = d.querySelector('text'); const c = document.createElement('canvas').getContext('2d'); c.font = `300px ${k}`; const m = c.measureText('S');
      const w = m.actualBoundingBoxLeft + m.actualBoundingBoxRight, h = m.actualBoundingBoxAscent + m.actualBoundingBoxDescent, s = 226 / h; // по высоте, пропорции буквы сохраняем
      const x0 = 1 + (163 - w * s) / 2; t.setAttribute('transform', `translate(${x0 + m.actualBoundingBoxLeft * s},${1 + m.actualBoundingBoxAscent * s}) scale(${s})`); }
  }, { OLD, keys: Object.keys(FONTS) });
  await p.screenshot({ path: D + 'compare.png', fullPage: true }); await b.close(); })();
