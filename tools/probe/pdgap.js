// Probe (01.12, «Тестировщик»): product page layout between the genre chips and the player (Klarna gap, ПК + A31),
// and for п.18 — where «Add to cart / Buy» and the description sit, what the phone bottom bar shows. Read-only.
const { chromium } = require('playwright'); const fs = require('fs');
const OUT = process.env.PROBE_OUT || 'probe-pdgap'; fs.mkdirSync(OUT, { recursive: true });
const S = 'https://solid-sound.net'; const log = []; const L = (...a) => { const s = a.join(' '); log.push(s); console.log(s); };
const DEV = [
  { n: 'pc', o: { viewport: { width: 1366, height: 768 } } },
  { n: 'a31', o: { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true, deviceScaleFactor: 2.6 } },
];
(async () => {
  const b = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  for (const d of DEV) for (const path of ['/product/infinity/', '/product/kratos/']) {
    const ctx = await b.newContext({ ...d.o, locale: 'en-US', userAgent: (d.n === 'pc' ? 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36' : 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36') + ' SolidSoundQA/1.0' });
    const p = await ctx.newPage();
    try {
      await p.goto(S + path, { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(5000);
      const r = await p.evaluate(() => {
        const R = (e) => { if (!e) return null; const b = e.getBoundingClientRect(), s = getComputedStyle(e); return { top: Math.round(b.top + scrollY), h: Math.round(b.height), mt: s.marginTop, mb: s.marginBottom, pt: s.paddingTop, pb: s.paddingBottom, d: s.display }; };
        const desc = (e) => e ? e.tagName.toLowerCase() + (e.id ? '#' + e.id : '') + (typeof e.className === 'string' && e.className.trim() ? '.' + e.className.trim().split(/\s+/).slice(0, 3).join('.') : '') : '-';
        const k = document.getElementById('payment-method-message');
        const out = { klarna: R(k), chain: [] };
        // siblings around the Klarna block (its parent chain up to 3 levels, each level's children)
        let e = k; for (let i = 0; e && i < 3; i++, e = e.parentElement) out.chain.push({ el: desc(e), r: R(e), kids: [...(e.parentElement ? e.parentElement.children : [])].slice(0, 14).map(c => desc(c) + ' ' + JSON.stringify(R(c))) });
        if (k) out.klarnaKids = [...k.querySelectorAll('*')].slice(0, 8).map(c => desc(c) + ' ' + JSON.stringify(R(c)));
        const q = (s) => { const x = document.querySelector(s); return x ? desc(x) + ' ' + JSON.stringify(R(x)) + ' «' + (x.innerText || '').trim().slice(0, 40) + '»' : '-'; };
        out.buy = q('form.cart button[type=submit], .single_add_to_cart_button');
        out.desc = q('.ss-desc3') ; out.player = q('.ss-wf, .ss-player, audio');
        out.fixedBottom = [...document.querySelectorAll('body *')].filter(x => { const s = getComputedStyle(x); if (s.position !== 'fixed' && s.position !== 'sticky') return false; const b = x.getBoundingClientRect(); return b.bottom >= innerHeight - 2 && b.height > 20 && b.height < 200 && b.width > 200; }).slice(0, 6).map(x => desc(x) + ' h' + Math.round(x.getBoundingClientRect().height) + ' «' + (x.innerText || '').replace(/\s+/g, ' ').trim().slice(0, 60) + '»');
        out.vh = innerHeight; return out;
      });
      L('## ' + d.n + ' ' + path); L(JSON.stringify(r, null, 1));
      await p.screenshot({ path: `${OUT}/${d.n}_${path.replace(/\W+/g, '_')}.jpg`, type: 'jpeg', quality: 60 });
    } catch (e) { L('error ' + d.n + ' ' + path + ': ' + e.message.split('\n')[0]); }
    await ctx.close();
  }
  fs.writeFileSync(OUT + '/log.txt', log.join('\n') + '\n'); await b.close();
})();
