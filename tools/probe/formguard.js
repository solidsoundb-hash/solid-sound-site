// Probe (02.12, «Тестировщик»): contact form guard. /en/contacts/ on PC + A31: screenshot of the form, are the hidden
// fields there, and what the theme's script POSTs on submit — the request is INTERCEPTED and aborted (no e-mail is sent).
const { chromium } = require('playwright'); const fs = require('fs');
const OUT = process.env.PROBE_OUT || 'probe-formguard'; fs.mkdirSync(OUT, { recursive: true });
const log = []; const L = (s) => { log.push(s); console.log(s); };
const DEV = [
  { n: 'pc', o: { viewport: { width: 1366, height: 768 }, userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0' } },
  { n: 'a31', o: { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2.6, userAgent: 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36 SolidSoundQA/1.0' } },
];
(async () => {
  const br = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  for (const d of DEV) {
    const ctx = await br.newContext({ ...d.o, locale: 'en-US' }); const p = await ctx.newPage();
    const errs = []; p.on('pageerror', e => errs.push(e.message.split('\n')[0]));
    let sent = null;
    await p.route('**/admin-ajax.php*', async (r) => { const b = r.request().postData() || ''; if (/us_ajax_cform/.test(b)) { sent = b.replace(/=[^&]*/g, (m) => /ss_ft|ss_hp/.test(m) ? m : '=…'); sent = b.split('&').map(kv => kv.split('=')[0] + (/^ss_/.test(kv) ? '=' + decodeURIComponent(kv.split('=')[1] || '').replace(/\d{6}(\d{4})\..*/, '…$1.sig') : '')).join('&'); return r.abort(); } return r.continue(); });
    try {
      await p.goto('https://solid-sound.net/en/contacts/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(4000);
      await p.evaluate(() => { const b = document.querySelector('.ss-ck-all, .cky-btn-accept'); if (b) b.click(); });
      const f = p.locator('form.for_cform').first();
      L(`## ${d.n} fields: ` + JSON.stringify(await f.evaluate(el => ({ names: [...el.querySelectorAll('[name]')].map(i => i.name), hpVisible: (() => { const h = el.querySelector('[name=ss_hp]'); if (!h) return null; const r = h.getBoundingClientRect(); return r.right > 0 && r.left < innerWidth && r.width > 2; })(), h: Math.round(el.getBoundingClientRect().height) }))));
      await f.scrollIntoViewIfNeeded(); await p.waitForTimeout(500);
      await f.screenshot({ path: `${OUT}/${d.n}_form.jpg`, type: 'jpeg', quality: 70 });
      if (process.env.FG_SUBMIT !== '0') {
        await p.waitForTimeout(3500);
        await f.locator('input[type=text]').first().fill('TEST robot');
        await f.locator('input[type=email]').first().fill('qa-robot@example.com');
        await f.locator('textarea').first().fill('TEST — form guard probe, request is intercepted, nothing is sent.');
        const ag = f.locator('input[type=checkbox]'); for (let i = 0; i < await ag.count(); i++) await ag.nth(i).check({ force: true }).catch(() => {});
        await f.locator('button[type=submit], .w-btn').first().click(); await p.waitForTimeout(3000);
        L(`## ${d.n} submit POST: ` + (sent || 'NONE CAUGHT'));
      }
      L(`## ${d.n} js errors: ` + (errs.join(' | ') || 'none'));
    } catch (e) { L('error ' + d.n + ': ' + e.message.split('\n')[0]); }
    await ctx.close();
  }
  fs.writeFileSync(OUT + '/log.txt', log.join('\n') + '\n'); await br.close();
})();
