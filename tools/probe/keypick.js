// Probe (01.12, «Тестировщик»): home #top, Templates card — tap «Bm» in Key, log which Key chips are on and the card text
// (Designer: the match line kept «Am»). PC + A31 + iPhone. Read-only.
const { chromium, devices } = require('playwright'); const fs = require('fs');
const OUT = process.env.PROBE_OUT || 'probe-keypick'; fs.mkdirSync(OUT, { recursive: true });
const log = []; const L = (...a) => { const s = a.join(' '); log.push(s); console.log(s); };
const UA_A = 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36 SolidSoundQA/1.0';
const DEV = [
  { n: 'pc', o: { viewport: { width: 1366, height: 768 }, userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0' } },
  { n: 'a31', o: { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2.6, userAgent: UA_A } },
  { n: 'iphone', o: { ...devices['iPhone 15'], viewport: { width: 393, height: 660 }, userAgent: devices['iPhone 15'].userAgent + ' SolidSoundQA/1.0' } },
];
(async () => {
  const br = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  for (const d of DEV) {
    const ctx = await br.newContext({ ...d.o, locale: 'en-US' }); const p = await ctx.newPage(); const errs = []; p.on('pageerror', e => errs.push(e.message.split('\n')[0]));
    try {
      await p.goto('https://solid-sound.net/en/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(5000);
      await p.evaluate(() => { const cs = [...document.querySelectorAll('#ss-app .ssx .card')]; const i = cs.findIndex(c => [...c.querySelectorAll('.f b')].some(b => /^Key/i.test(b.textContent))); const b = document.querySelectorAll('#ss-app .ssx .tasks button')[i]; if (b) b.click(); window.__kc = i; }); await p.waitForTimeout(1200);
      const st = () => p.evaluate(() => { const card = document.querySelectorAll('#ss-app .ssx .card')[window.__kc]; if (!card) return 'no card';
        const row = [...card.querySelectorAll('.f')].find(f => /^Key/.test((f.querySelector('b') || {}).textContent || ''));
        return { keyOn: row ? [...row.querySelectorAll('.chips span.on')].map(s => s.textContent) : 'no row', one: row ? row.querySelector('.chips').className : '', text: (card.innerText || '').replace(/\s+/g, ' ').slice(0, 400) }; });
      L('## ' + d.n + ' before tap ' + JSON.stringify(await st()));
      await p.evaluate(() => { const card = document.querySelectorAll('#ss-app .ssx .card')[window.__kc]; const s = card && [...card.querySelectorAll('.chips span')].find(x => x.textContent.trim() === 'Bm'); if (s) s.click(); });
      await p.waitForTimeout(1200);
      L('## ' + d.n + ' after Bm ' + JSON.stringify(await st()));
      await p.screenshot({ path: `${OUT}/${d.n}_templates_bm.jpg`, type: 'jpeg', quality: 60 });
      L('## ' + d.n + ' js errors: ' + (errs.join(' | ') || 'none'));
    } catch (e) { L('error ' + d.n + ': ' + e.message.split('\n')[0]); }
    await ctx.close();
  }
  fs.writeFileSync(OUT + '/log.txt', log.join('\n') + '\n'); await br.close();
})();
