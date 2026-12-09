// Probe (09.12, owner: «в вики липкая панель глючит»): /en/wiki/ on PC 1366×800 and phone 412×780, as a guest and as the
// test admin (admin bar). Scrolls in steps and records the topic menu (nav.toc) box vs the site header (#ssg) and admin bar,
// page jumps (scrollY moving by itself) and which parent clips overflow (that kills position:sticky). Read-only.
const fs = require('fs'); const { chromium } = require('playwright');
const S = 'https://solid-sound.net', OUT = process.env.PROBE_OUT || 'probe-wikiscroll'; fs.mkdirSync(OUT, { recursive: true });
const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0';
const L = []; const log = (s) => { L.push(s); console.log(s); };
async function run(b, name, vp, admin) {
  const ctx = await b.newContext({ viewport: vp, userAgent: UA, locale: 'en-US' }); const p = await ctx.newPage();
  if (admin) { await p.goto(S + '/en/my-account/?ss_tab=login', { waitUntil: 'domcontentloaded', timeout: 120000 }); const f = p.locator('form.login').filter({ has: p.locator('#username:visible') }).first();
    await f.locator('#username').fill(process.env.TEST_ADMIN_USER || ''); await f.locator('#password').fill(process.env.TEST_ADMIN_PASS || ''); await Promise.all([p.waitForNavigation({ timeout: 120000 }).catch(() => {}), f.locator('button[name=login]').click()]); }
  await p.goto(S + '/en/wiki/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(3000);
  const st = () => p.evaluate(() => { const n = document.querySelector('.ssw>nav.toc'), H = document.getElementById('ssg'), A = document.getElementById('wpadminbar');
    const r = n && n.getBoundingClientRect(), hr = H && H.getBoundingClientRect(), ar = A && A.getBoundingClientRect();
    let clip = ''; for (let e = n && n.parentElement; e && e !== document.body; e = e.parentElement) { const cs = getComputedStyle(e); if (/(hidden|auto|scroll|clip)/.test(cs.overflow + ' ' + cs.overflowY)) { clip = e.tagName + '.' + String(e.className).split(' ')[0] + ' ' + cs.overflow; break; } }
    const top = [...new Set((document.elementsFromPoint(innerWidth / 2, (n ? r.top + 5 : 50)) || []).slice(0, 2).map((e) => e.tagName.toLowerCase() + (e.id ? '#' + e.id : '')))].join('>');
    return { y: Math.round(scrollY), h: document.documentElement.scrollHeight, nav: n ? { top: Math.round(r.top), bot: Math.round(r.bottom), css: getComputedStyle(n).top, pos: getComputedStyle(n).position } : null, hdr: hr ? { top: Math.round(hr.top), bot: Math.round(hr.bottom), pos: getComputedStyle(H).position } : null, adm: ar ? Math.round(ar.bottom) : 0, atNav: top, clip }; });
  log(`\n## ${name}\nstart ${JSON.stringify(await st())}`); let prev = null;
  for (let i = 1; i <= 24; i++) { await p.mouse.wheel(0, 250); await p.waitForTimeout(120); const a = await st(); await p.waitForTimeout(500); const c = await st();
    const flags = (a.y !== c.y ? ` ⚠JUMP ${a.y}→${c.y}` : '') + (prev && Math.abs(c.h - prev.h) > 5 ? ` ⚠H ${prev.h}→${c.h}` : '') + (c.nav && c.hdr && c.nav.top < c.hdr.bot - 2 && c.nav.top >= 0 ? ' ⚠UNDER-HEADER' : '') + (c.nav && c.nav.top < -5 ? ' ⚠SCROLLED-AWAY' : '');
    log(`#${i} ${JSON.stringify(c)}${flags}`); if (i === 4 || i === 12) await p.screenshot({ path: `${OUT}/${name}-${i}.png` }); prev = c; }
  await ctx.close(); }
(async () => { const b = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  await run(b, 'pc-guest', { width: 1366, height: 800 }, false); await run(b, 'phone-guest', { width: 412, height: 780 }, false); await run(b, 'pc-admin', { width: 1366, height: 800 }, true);
  fs.writeFileSync(OUT + '/report.md', '# Wiki sticky menu probe\n```\n' + L.join('\n') + '\n```\n'); await b.close(); })().catch((e) => { console.error(e); fs.writeFileSync(OUT + '/report.md', 'error ' + e.message); process.exit(1); });
