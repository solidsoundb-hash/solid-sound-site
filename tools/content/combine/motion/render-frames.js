// Renders a motion template (HTML with window.render(t) and window.TOTAL) to JPEG frames, 1080x1920.
//   node render-frames.js <template.html> <frames_dir> [fps=30] [only_seconds_list]
//   only_seconds_list: "2,5.2,22" -> just those stills (quick look / cover), named still_<t>.png
// Prints the duration in seconds (TOTAL) on stdout. Needs Playwright with Chromium.
const { chromium } = require('playwright');
const fs = require('fs'), path = require('path');
(async () => {
  const [html, dir, fpsArg, only] = process.argv.slice(2);
  if (!html || !dir) { console.error('usage: node render-frames.js <template.html> <frames_dir> [fps] [t1,t2]'); process.exit(2); }
  const fps = +(fpsArg || 30);
  fs.mkdirSync(dir, { recursive: true });
  const b = await chromium.launch();
  const p = await b.newPage({ viewport: { width: 1080, height: 1920 } });
  await p.goto('file://' + path.resolve(html));
  await p.evaluate(() => document.fonts.ready);
  const total = await p.evaluate(() => window.TOTAL);
  if (only) {
    for (const t of only.split(',').map(Number)) {
      await p.evaluate(x => window.render(x), t);
      await p.screenshot({ path: path.join(dir, `still_${t}.png`) });
    }
  } else {
    const n = Math.round(total * fps);
    for (let i = 0; i < n; i++) {
      await p.evaluate(x => window.render(x), i / fps);
      await p.screenshot({ path: path.join(dir, `${String(i).padStart(5, '0')}.jpg`), type: 'jpeg', quality: 92 });
    }
  }
  console.log(total);
  await b.close();
})();
