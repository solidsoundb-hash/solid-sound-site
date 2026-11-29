// Probe (29.11, «Тестировщик»): ALL small tap targets on A31 (412×700) per page, same rule as tools/qa/kb.js (<24×24, not in text/footer,
// label/::after hit area counts), with the element's outerHTML start and parent — the swarm report only shows the first one per page.
// Plus duplicate ids with where they sit. Report to shots-ab probe-taps/.
const { chromium } = require('playwright'); const fs = require('fs');
const OUT = process.env.PROBE_OUT || 'probe-taps'; fs.mkdirSync(OUT, { recursive: true });
const S = 'https://solid-sound.net';
const PAGES = ['/en/', '/en/all-products/', '/en/sitemap/', '/en/wiki/record-clean-vocals-at-home/', '/en/about/', '/en/templates/', '/product/infinity/', '/en/my-account/', '/de/'];
(async () => {
  const b = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  const ctx = await b.newContext({ viewport: { width: 412, height: 700 }, isMobile: true, hasTouch: true, userAgent: 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36 SolidSoundQA/1.0' });
  await ctx.addCookies([{ name: 'ss_cc', value: '1', domain: 'solid-sound.net', path: '/' }]);
  const p = await ctx.newPage(); const md = ['# Мелкие кнопки A31 и одинаковые id — ' + new Date().toISOString(), ''];
  for (const u of PAGES) {
    await p.goto(S + u + (u.includes('?') ? '&' : '?') + 'nc=' + Date.now(), { waitUntil: 'networkidle', timeout: 120000 }).catch(() => null);
    await p.waitForTimeout(2500);
    const d = await p.evaluate(() => {
      const vh = innerHeight, vis = e => { const r = e.getBoundingClientRect(), s = getComputedStyle(e); return r.width > 0 && r.height > 0 && s.visibility !== 'hidden' && s.display !== 'none' && +s.opacity > 0; };
      const html = e => e.outerHTML.replace(/\s+/g, ' ').slice(0, 160), par = e => { const q = e.parentElement; return q ? q.tagName.toLowerCase() + (q.id ? '#' + q.id : '') + (q.className && typeof q.className === 'string' ? '.' + q.className.trim().split(/\s+/).slice(0, 3).join('.') : '') : ''; };
      const small = [];
      document.querySelectorAll('a[href], button, [role=button], input[type=checkbox], input[type=radio], select').forEach(e => {
        if (!vis(e) || e.closest('p, li p, .woocommerce-product-details__short-description, article p')) return;
        const r = e.getBoundingClientRect(); if (r.width >= 24 && r.height >= 24) return;
        { const a = getComputedStyle(e, '::after'); if (a.content !== 'none' && a.position === 'absolute') { const w = r.width - (parseFloat(a.left) || 0) - (parseFloat(a.right) || 0), h = r.height - (parseFloat(a.top) || 0) - (parseFloat(a.bottom) || 0); if (w >= 24 && h >= 24) return; } }
        { const lb = e.matches('input') && e.closest('label'); if (lb) { const q = lb.getBoundingClientRect(); if (q.width >= 24 && q.height >= 24) return; } }
        if (r.width >= 120 || r.width < 4 || r.height < 4 || e.closest('footer, .ssf, .l-footer') || r.top > vh * 6) return;
        small.push(`${Math.round(r.width)}×${Math.round(r.height)} y=${Math.round(r.top + scrollY)} · в ${par(e)} · \`${html(e)}\``);
      });
      const ids = {}; document.querySelectorAll('[id]').forEach(e => { if (e.id) (ids[e.id] = ids[e.id] || []).push(e); });
      const dup = Object.keys(ids).filter(k => ids[k].length > 1 && !/^(svg|path|clip|mask|grad|lg|rg)/i.test(k)).map(k => k + ': ' + ids[k].map(e => '`' + html(e).slice(0, 110) + '` в ' + par(e)).join(' | '));
      return { small, dup };
    }).catch(e => ({ small: ['ошибка ' + e.message], dup: [] }));
    md.push('## ' + u, '', '**Мелкие (' + d.small.length + '):**', ...d.small.map(x => '- ' + x.replace(/\|/g, '/')), '', '**Одинаковые id:**', ...(d.dup.length ? d.dup.map(x => '- ' + x) : ['- нет']), '');
  }
  fs.writeFileSync(OUT + '/report.md', md.join('\n')); console.log(md.join('\n')); await b.close();
})();
