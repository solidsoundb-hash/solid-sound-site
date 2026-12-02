// Probe (02.12, «Тестировщик»): sign-up guard. /en/sell/ creator form on PC + A31: screenshot, hidden fields,
// and what WCFM's script POSTs on «Send application» — the request is INTERCEPTED and aborted (no account is made).
// Logs field NAMES only (values masked). Also a screenshot of the forum front page.
const { chromium } = require('playwright'); const fs = require('fs');
const OUT = process.env.PROBE_OUT || 'probe-regguard'; fs.mkdirSync(OUT, { recursive: true });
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
    const posts = [];
    await p.route('**/*', async (r) => {
      const q = r.request(); if (q.method() !== 'POST') return r.continue();
      const b = (q.postDataBuffer() || Buffer.from('')).toString('latin1');
      posts.push(q.url().replace(/\?.*/, '') + ' ' + (q.headers()['content-type'] || '').slice(0, 30) + ' ' + ((b.match(/(?:^|&|name=")(action|controller)(?:=|"\r\n\r\n)([\w-]+)/g) || []).join(',')));
      if (/wcfm-memberships-registration/.test(b)) {
        let raw = ''; const mm = b.match(/name="wcfm_membership_registration_form"\r\n\r\n([^\r]*)/); if (mm) raw = mm[1]; else raw = new URLSearchParams(b).get('wcfm_membership_registration_form') || '';
        const inner = new URLSearchParams(raw);
        sent = [...inner.keys()].map(k => /^ss_/.test(k) ? k + '=' + (inner.get(k) || '').replace(/^\d{6}(\d{4})\..*/, '…$1.sig').replace(/^ok-\d+/, 'ok-…') : k).join('&');
        return r.abort();
      }
      return r.continue();
    });
    try {
      await p.goto('https://solid-sound.net/en/sell/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(4000);
      await p.getByText('Accept all', { exact: true }).first().click({ timeout: 4000 }).catch(() => {});
      const f = p.locator('#wcfm_membership_registration_form').first();
      L(`## ${d.n} sell fields: ` + JSON.stringify(await f.evaluate(el => ({ names: [...el.querySelectorAll('[name]')].map(i => i.name).filter((v, i, a) => a.indexOf(v) === i), hpVisible: (() => { const h = el.querySelector('[name=ss_hp]'); if (!h) return null; const r = h.getBoundingClientRect(); return r.right > 0 && r.left < innerWidth && r.width > 2; })(), h: Math.round(el.getBoundingClientRect().height) }))));
      await f.scrollIntoViewIfNeeded(); await p.waitForTimeout(500);
      await f.screenshot({ path: `${OUT}/${d.n}_sell_form.jpg`, type: 'jpeg', quality: 70 });
      await p.screenshot({ path: `${OUT}/${d.n}_sell_view.jpg`, type: 'jpeg', quality: 70 });
      await p.waitForTimeout(3500);
      await f.evaluate(el => {
        for (const i of el.querySelectorAll('input:not([type=hidden]):not([type=checkbox]):not([type=radio]):not([type=file]):not([type=submit]), textarea')) {
          if (i.name === 'ss_hp' || i.name === 'ss_h' || i.offsetParent === null) continue;
          i.value = i.type === 'email' || /email/.test(i.name) ? 'qa-robot@example.com' : i.type === 'password' || /pass/.test(i.name) ? 'TestRobot!2026x' : /link|url/.test(i.name) ? 'https://example.com' : 'TEST robot';
          i.dispatchEvent(new Event('input', { bubbles: true })); i.dispatchEvent(new Event('change', { bubbles: true }));
        }
        for (const c of el.querySelectorAll('input[type=checkbox]')) if (/terms|agree|policy/i.test(c.name + c.id)) c.checked = true;
      });
      L(`## ${d.n} buttons: ` + JSON.stringify(await p.evaluate(() => [...document.querySelectorAll('#wcfm_membership_container [type=submit], #wcfm_membership_container button, #wcfm_membership_container input[type=button], [id*=register_button], [name=save-data]')].map(b => (b.tagName + '#' + b.id + '.' + b.className + ' ' + (b.value || b.textContent || '')).slice(0, 80)))));
      const btn = p.locator('[name=save-data], #wcfm_membership_register_button').first();
      if (await btn.count()) await btn.click({ force: true }).catch(e => L('click err ' + e.message.split('\n')[0])); else await p.getByText(/send application/i).first().click({ force: true }).catch(() => {});
      await p.waitForTimeout(5000);
      await p.screenshot({ path: `${OUT}/${d.n}_sell_after_click.jpg`, type: 'jpeg', quality: 70 });
      L(`## ${d.n} sell submit POST keys: ` + (sent || 'NONE CAUGHT'));
      L(`## ${d.n} POSTs: ` + posts.join(' | '));
      await p.goto('https://solid-sound.net/community/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(3000);
      await p.screenshot({ path: `${OUT}/${d.n}_forum.jpg`, type: 'jpeg', quality: 70 });
      L(`## ${d.n} js errors: ` + (errs.join(' | ') || 'none'));
    } catch (e) { L('error ' + d.n + ': ' + e.message.split('\n')[0]); }
    await ctx.close();
  }
  fs.writeFileSync(OUT + '/log.txt', log.join('\n') + '\n'); await br.close();
})();
