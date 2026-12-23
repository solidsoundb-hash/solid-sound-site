// Designer 23.12.2026 (2): the OLD gold SD logo, redrawn sharp per size. Tab: transparent bg, logo across the whole square,
// thicker strokes on 16 px, thin dark edge so it reads on light AND dark tabs. Shortcuts: same gold logo on t1 white / t2 soft cream / t3 dark navy.
const { chromium } = require('playwright'); const fs = require('fs'); const D = __dirname + '/';
const LOGO = fs.readFileSync(D + 'logo-path.txt', 'utf8').trim();
const GRAD = `<linearGradient id="g" x1="0" y1="0" x2="0.35" y2="1"><stop offset="0" stop-color="#ffe7a3"/><stop offset=".38" stop-color="#fcb912"/><stop offset=".75" stop-color="#e79a00"/><stop offset="1" stop-color="#b87800"/></linearGradient>`;
function svg(size, share, fat, edge, bg, round) { // old icon proportions: logo squeezed to a square (fills width AND height)
  const sx = size * share / 341, sy = size * share * 0.96 / 230, x = (size - size * share) / 2, y = (size - 230 * sy) / 2, k = sx + ',' + sy;
  const back = bg ? (round === 'circle' ? `<circle cx="${size / 2}" cy="${size / 2}" r="${size / 2}" fill="${bg}"/>` : `<rect width="${size}" height="${size}" fill="${bg}"/>`) : '';
  return `<svg xmlns="http://www.w3.org/2000/svg" width="${size}" height="${size}" viewBox="0 0 ${size} ${size}"><defs>${GRAD}</defs>${back}<g transform="translate(${x},${y}) scale(${k})">` +
    (edge ? `<path d="${LOGO}" fill="none" stroke="#7a4f00" stroke-width="${fat + edge}" stroke-linejoin="round"/>` : '') +
    `<path d="${LOGO}" fill="url(#g)" fill-rule="evenodd" stroke="url(#g)" stroke-width="${fat}" stroke-linejoin="round"/></g></svg>`; }
const TAB = [['16', 16, 1.0, 16, 10], ['32', 32, 1.0, 10, 7], ['48', 48, 0.98, 7, 5]];             // name, size, share, fat, dark edge
const BG = { t1: '#ffffff', t2: '#fff6e3', t3: '#0b1430' };
const TILE = [['apple-180', 180, 0.80, 0, null], ['pwa-192', 192, 0.80, 0, null], ['pwa-512', 512, 0.80, 0, null], ['maskable-512', 512, 0.62, 0, null], ['android-circle-192', 192, 0.66, 0, 'circle']];
(async () => { const b = await chromium.launch(); const p = await b.newPage();
  const shot = async (file, x, s, transparent) => { fs.writeFileSync(file.replace(/\.png$/, '.svg'), x); await p.setViewportSize({ width: s, height: s });
    await p.setContent(`<html><body style="margin:0;background:transparent">${x}</body></html>`); await p.screenshot({ path: file, omitBackground: !!transparent, clip: { x: 0, y: 0, width: s, height: s } }); };
  fs.mkdirSync(D + 'tab', { recursive: true });
  for (const [n, s, sh, fat, edge] of TAB) await shot(`${D}tab/${n}.png`, svg(s, sh, fat, edge, null), s, true);
  for (const [v, bg] of Object.entries(BG)) { fs.mkdirSync(D + v, { recursive: true });
    for (const [n, s, sh, fat, round] of TILE) await shot(`${D}${v}/${n}.png`, svg(s, sh, fat, 0, bg, round), s, round === 'circle'); }
  await b.close(); })();
