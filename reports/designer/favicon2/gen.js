// Задачи 23.12: улучшаем СТАРУЮ золотую иконку (владелец забраковал тёмный квадрат). Тот же логотип, золотой градиент, чёткий вектор под каждый размер.
// D = прозрачный фон (как сейчас, только крупнее и чётче); E = белая плашка; F = тёмный круг (только для ярлыка).
const { chromium } = require('playwright'); const fs = require('fs'); const D = __dirname + '/';
const LOGO = fs.readFileSync(D + '../favicon/logo-path.txt', 'utf8').trim();
const GRAD = '<defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFC84A"/><stop offset="1" stop-color="#E8890C"/></linearGradient></defs>';
const V = { d: { bg: 'none', r: 0 }, e: { bg: '#ffffff', r: 0.22 }, f: { bg: '#0b1430', r: 0.5 } };
function svg(v, size, share, stroke) { const k = size * share / 341, h = 230 * k, x = (size - size * share) / 2, y = (size - h) / 2;
  const bg = V[v].bg === 'none' ? '' : `<rect width="${size}" height="${size}" rx="${size * V[v].r}" fill="${V[v].bg}"/>`;
  return `<svg xmlns="http://www.w3.org/2000/svg" width="${size}" height="${size}" viewBox="0 0 ${size} ${size}">${GRAD}${bg}<g transform="translate(${x},${y}) scale(${k})"><path d="${LOGO}" fill="url(#g)" fill-rule="evenodd" stroke="url(#g)" stroke-width="${stroke}" stroke-linejoin="round"/></g></svg>`; }
const SETS = { d: [['16',16,1,16],['32',32,0.98,10],['48',48,0.96,6],['site-icon-512',512,0.96,0]],
  e: [['32',32,0.84,10],['apple-180',180,0.74,0],['site-icon-512',512,0.74,0]], f: [['32',32,0.76,10],['site-icon-512',512,0.66,0]] };
(async () => { const b = await chromium.launch(); const p = await b.newPage();
  for (const v in SETS) { fs.mkdirSync(D + v, { recursive: true }); for (const [n, s, sh, st] of SETS[v]) { const x = svg(v, s, sh, st); fs.writeFileSync(`${D}${v}/${n}.svg`, x);
    await p.setViewportSize({ width: s, height: s }); await p.setContent(`<html><body style="margin:0;background:transparent">${x}</body></html>`);
    await p.screenshot({ path: `${D}${v}/${n}.png`, omitBackground: true, clip: { x: 0, y: 0, width: s, height: s } }); } }
  // макет: вкладки светлая/тёмная (16 и 32 px, увеличено ×4 без сглаживания) + ярлыки на фоне телефона
  const img = f => 'data:image/png;base64,' + fs.readFileSync(f).toString('base64');
  const tab = (src, dark) => `<div style="display:flex;align-items:center;gap:8px;padding:8px 14px;border-radius:10px 10px 0 0;background:${dark ? '#35363a' : '#ffffff'};color:${dark ? '#eee' : '#222'};font:14px Arial;width:230px"><img src="${src}" width="16" height="16">Solid Sound — Ableton…</div>`;
  const col = (t, f16, tile) => `<div style="text-align:center;font:15px Arial;color:#222"><b>${t}</b><div style="background:#dee1e6;padding:10px 10px 0;margin:8px 0">${tab(f16, 0)}</div><div style="background:#202124;padding:10px 10px 0">${tab(f16, 1)}</div>
    <div style="margin-top:10px"><img src="${f16}" width="96" height="96" style="image-rendering:pixelated;background:#fff;border:1px solid #ccc"> <img src="${f16}" width="96" height="96" style="image-rendering:pixelated;background:#202124"></div>
    <div style="background:linear-gradient(#5b6b8c,#2b3550);padding:18px;margin-top:10px;border-radius:12px"><img src="${tile}" width="72" height="72" style="border-radius:50%;background:#e8eaed;object-fit:contain"><div style="color:#fff;font:12px Arial;margin-top:4px">Solid Sound</div></div></div>`;
  const html = `<html><body style="margin:0;padding:20px;background:#f3f3f3;display:flex;gap:26px">
    ${col('Сейчас', img(D + '../favicon/before-xfav.png'), img(D + '../favicon/before-xfav.png'))}
    ${col('D: тот же, крупнее и чётче', img(D + 'd/16.png'), img(D + 'd/site-icon-512.png'))}
    ${col('E: на белой плашке', img(D + 'e/32.png'), img(D + 'e/site-icon-512.png'))}
    ${col('F: тёмный круг', img(D + 'f/32.png'), img(D + 'f/site-icon-512.png'))}</body></html>`;
  await p.setViewportSize({ width: 1180, height: 520 }); await p.setContent(html); await p.screenshot({ path: D + 'sheet.png', fullPage: true }); await b.close(); })();
