// Designer 23.12.2026: site icon variants from the header logo path (viewBox 0 0 341 230). A = dark navy, B = black, C = orange tile.
// Sizes: 16/32/48 (favicon, thicker strokes, logo larger), 180 apple, 192/512 PWA, 512 maskable (logo in the 80% safe zone), 512 site_icon.
const { chromium } = require('playwright'); const fs = require('fs');
const D = __dirname + '/'; const LOGO = fs.readFileSync(D + 'logo-path.txt', 'utf8').trim();
const V = { a: { bg: '#0b1430', fg: '#F59E0B' }, b: { bg: '#000000', fg: '#F59E0B' }, c: { bg: '#F59E0B', fg: '#0b1430' } };
// share = logo width / icon width; r = corner radius share (0 = square: platforms round it themselves)
function svg(v, size, share, stroke, r) { const w = 341 * share * size / 341, k = (size * share) / 341, h = 230 * k, x = (size - size * share) / 2, y = (size - h) / 2;
  return `<svg xmlns="http://www.w3.org/2000/svg" width="${size}" height="${size}" viewBox="0 0 ${size} ${size}"><rect width="${size}" height="${size}" rx="${size * r}" fill="${V[v].bg}"/>` +
    `<g transform="translate(${x},${y}) scale(${k})"><path d="${LOGO}" fill="${V[v].fg}" fill-rule="evenodd" stroke="${V[v].fg}" stroke-width="${stroke}" stroke-linejoin="round"/></g></svg>`; }
const SETS = [ // name, size, share, stroke (in logo units → thickens small sizes), radius
  ['16', 16, 0.94, 14, 0.18], ['32', 32, 0.90, 9, 0.18], ['48', 48, 0.86, 6, 0.18], ['apple-180', 180, 0.78, 0, 0], ['pwa-192', 192, 0.78, 0, 0],
  ['pwa-512', 512, 0.78, 0, 0], ['maskable-512', 512, 0.62, 0, 0], ['site-icon-512', 512, 0.78, 0, 0]];
(async () => { const b = await chromium.launch(); const p = await b.newPage();
  for (const v of Object.keys(V)) { fs.mkdirSync(D + v, { recursive: true });
    for (const [n, s, sh, st, r] of SETS) { const x = svg(v, s, sh, st, r); fs.writeFileSync(`${D}${v}/${n}.svg`, x);
      await p.setViewportSize({ width: s, height: s }); await p.setContent(`<html><body style="margin:0;background:transparent">${x}</body></html>`);
      await p.screenshot({ path: `${D}${v}/${n}.png`, omitBackground: true, clip: { x: 0, y: 0, width: s, height: s } }); } }
  await b.close(); })();
