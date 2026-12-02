// Probe (02.12, «Тестировщик»): try CSS candidates on live home (owner window 1903×880) — no change to the site.
// Measures card/left/acts/match after each candidate; screenshot each.
const { chromium } = require('playwright'); const fs = require('fs');
const OUT = process.env.PROBE_OUT || 'probe-herotry'; fs.mkdirSync(OUT, { recursive: true }); const log = []; const L = s => { log.push(s); console.log(s); };
const P = 'body.ss-wow #ss-app .ssx .card .left:has(>.ssw-match)';
const HERO = '@media(min-width:1001px){html body #top#top#top .ssw-hero .slg{font-size:44px!important;margin-bottom:8px!important}html body #top#top#top .ssw-hero{padding-bottom:14px!important;margin-bottom:0!important}}';
const C = {
  d: 'body.ss-wow #ss-app .ssx .vp .card{align-self:flex-start!important}',
  e: 'body.ss-wow #ss-app .ssx .vp .card{align-self:flex-start!important;height:auto!important;min-height:0!important}body.ss-wow #ss-app .ssx .vp{align-items:flex-start!important}',
  base: '',
  // a: `${P}>.acts{grid-row:6 / span 2!important;align-self:end!important}`,
  // b: `${P}>.ssw-match{grid-row:1 / span 5!important}${P}>.acts{grid-row:6 / span 2!important;align-self:start!important}`,
  // c: `${P}{grid-auto-rows:min-content!important}${P}>.acts{align-self:start!important}`,
};
(async () => {
  const br = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  for (const [n, css] of Object.entries(C)) {
    const ctx = await br.newContext({ viewport: { width: 1903, height: 880 }, userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0' });
    const p = await ctx.newPage();
    try {
      await p.goto('https://solid-sound.net/en/', { waitUntil: 'load', timeout: 120000 }); await p.waitForTimeout(4000);
      await p.evaluate(() => { const b = document.querySelector('.ss-ck-all, .cky-btn-accept'); if (b) b.click(); });
      await p.addStyleTag({ content: css + HERO }); await p.setViewportSize({ width: 1900, height: 880 }); await p.waitForTimeout(800); await p.setViewportSize({ width: 1903, height: 880 }); await p.waitForTimeout(1500);
      L(n + ' ' + JSON.stringify(await p.evaluate(() => { const r = s => { const e = document.querySelector(s); if (!e) return null; const b = e.getBoundingClientRect(); return Math.round(b.top) + '-' + Math.round(b.bottom); };
        const l = document.querySelector('#top .ssx .card .left'); return { hero: r('.ssw-hero'), pill: r('.ssw-hero .k'), ssx: r('#top .ssx'), card: r('#top .ssx .card'), left: r('#top .ssx .card .left'), match: r('#top .ssx .card .left>.ssw-match'), acts: r('#top .ssx .card .left>.acts'), rows: l && getComputedStyle(l).gridTemplateRows, vp: r('#top .ssx .vp'), cards: [...document.querySelectorAll('#top .ssx .card')].map(c => Math.round(c.getBoundingClientRect().height)), vpCss: (v => v && getComputedStyle(v).display + '/' + getComputedStyle(v).alignItems)(document.querySelector('#top .ssx .vp')), trackCss: (t => t && t.className + ' ' + getComputedStyle(t).display + '/' + getComputedStyle(t).alignItems)(document.querySelector('#top .ssx .card').parentElement) }; })));
      await p.screenshot({ path: `${OUT}/${n}.jpg`, type: 'jpeg', quality: 65 });
    } catch (e) { L('error ' + n + ': ' + e.message.split('\n')[0]); }
    await ctx.close();
  }
  fs.writeFileSync(OUT + '/log.txt', log.join('\n') + '\n'); await br.close();
})();
