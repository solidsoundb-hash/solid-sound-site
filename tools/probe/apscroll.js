// Probe (09.12, owner: «на компе добавить продукт глючит, скачет страница при прокрутке и панель верхняя не липнет»).
// Logs in as the test admin, opens Add Product on a computer (1366×800), scrolls down in small steps and records:
// scrollY before/after a pause (a «jump» = the page moved by itself), the sticky bar's box and class, the placeholder,
// what covers the top of the screen. Read-only: never touches the form's Send button.
const fs = require('fs');
const { chromium } = require('playwright');
const S = 'https://solid-sound.net', OUT = process.env.PROBE_OUT || 'probe-apscroll';
fs.mkdirSync(OUT, { recursive: true });
(async () => {
  const b = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  const ctx = await b.newContext({ viewport: { width: 1366, height: 800 }, locale: 'en-US', userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0' });
  const p = await ctx.newPage(); const L = [];
  const log = (s) => { L.push(s); console.log(s); };
  p.on('console', (m) => { if (m.type() === 'error') log('console error: ' + m.text().slice(0, 200)); });
  await p.goto(S + '/en/my-account/?ss_tab=login', { waitUntil: 'domcontentloaded', timeout: 120000 });
  const f = p.locator('form.login').filter({ has: p.locator('#username:visible') }).first();
  await f.locator('#username').fill(process.env.TEST_ADMIN_USER || ''); await f.locator('#password').fill(process.env.TEST_ADMIN_PASS || '');
  await Promise.all([p.waitForNavigation({ timeout: 120000 }).catch(() => {}), f.locator('button[name=login]').click()]);
  await p.goto(S + '/en/store-manager/ss-add-product/', { waitUntil: 'load', timeout: 120000 });
  await p.waitForTimeout(4000);
  const st = () => p.evaluate(() => {
    const n = document.querySelector('#solid-sound-upload-form .ss-ff-steps'), ph = document.querySelector('.ss-ff-ph');
    const r = n && n.getBoundingClientRect(), pr = ph && ph.getBoundingClientRect();
    const top = (document.elementsFromPoint(683, 2) || []).slice(0, 3).map((e) => e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + (e.className && typeof e.className === 'string' ? '.' + e.className.split(' ').slice(0, 2).join('.') : '')).join(' > ');
    let clip = ''; for (let e = n && n.parentElement; e && e !== document.body; e = e.parentElement) { const cs = getComputedStyle(e); if (/(hidden|auto|scroll|clip)/.test(cs.overflow + cs.overflowY)) { clip = e.tagName + '.' + String(e.className).split(' ')[0] + ' ' + cs.overflowY; break; } }
    return { y: Math.round(scrollY), h: document.documentElement.scrollHeight, nav: n ? { top: Math.round(r.top), h: Math.round(r.height), fix: n.classList.contains('fix'), styleTop: n.style.top, pos: getComputedStyle(n).position } : null, ph: ph ? { top: Math.round(pr.top), h: ph.style.height } : null, top, clip };
  });
  log('start ' + JSON.stringify(await st()));
  let prev = null;
  for (let i = 1; i <= 30; i++) {
    await p.mouse.wheel(0, 120); await p.waitForTimeout(120);
    const a = await st(); await p.waitForTimeout(600); const c = await st();
    const jump = a.y !== c.y ? ` ⚠ JUMP ${a.y}→${c.y}` : '';
    const hjump = prev && Math.abs(c.h - prev.h) > 5 ? ` ⚠ height ${prev.h}→${c.h}` : '';
    log(`#${i} ${JSON.stringify(c)}${jump}${hjump}`);
    if (i === 6 || i === 15 || i === 28) await p.screenshot({ path: `${OUT}/scroll-${i}.png` });
    prev = c;
  }
  fs.writeFileSync(OUT + '/report.md', '# Add Product scroll probe (1366×800)\n\n```\n' + L.join('\n') + '\n```\n');
  await b.close();
})().catch((e) => { console.error(e); fs.writeFileSync(OUT + '/report.md', 'error: ' + e.message); process.exit(1); });
