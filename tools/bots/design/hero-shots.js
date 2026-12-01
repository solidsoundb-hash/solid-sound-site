// HERO-SHOTS (Designer, 01.12.2026, owner: «не нравится дизайн главного слайдера; сравни с другими сайтами»).
// First screen of strong niche sites on PC 1366×768 and A31 412×780 + a few DOM numbers of the hero block.
// Polite like design-watch: public home pages only, robots.txt (UA SolidSoundQA), no clicks/forms/login, cookie and
// e-mail popups hidden with CSS/JS (never clicked). Output: shots-design/hero/*.jpg + hero.md. Run: MODE=hero (design-watch.yml).
'use strict';
const fs = require('fs');
const { robotsAllowed } = require('../design-watch.js');
const SITES = [
  ['Splice', 'https://splice.com/sounds'], ['Loopmasters', 'https://www.loopmasters.com/'], ['ADSR Sounds', 'https://www.adsrsounds.com/'],
  ['Production Music Live', 'https://productionmusiclive.com/'], ['Cymatics', 'https://cymatics.fm/'], ['Scraps Audio', 'https://scrapsaudio.com/'],
  ['We Make Dance Music', 'https://www.wemakedancemusic.com/en/'], ['Ghosthack', 'https://www.ghosthack.de/'], ['Solid Sound', 'https://solid-sound.net/en/']
];
const DEV = [['pc', { viewport: { width: 1366, height: 768 }, userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0' }],
  ['a31', { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true, deviceScaleFactor: 1, userAgent: 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36 SolidSoundQA/1.0' }]];
const OUT = (process.env.OUT || 'shots-design') + '/hero';
const slug = (s) => s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
const hide = () => { const vw = innerWidth, vh = innerHeight;
  document.querySelectorAll('body *').forEach((e, i) => { if (i > 6000) return; const s = getComputedStyle(e); if (s.position !== 'fixed') return; if (e.closest('header')) return;
    const r = e.getBoundingClientRect(), t = (e.innerText || '').slice(0, 400);
    if (/cookie|consent|privacy|gdpr/i.test(t + ' ' + e.id + ' ' + e.className) && r.height < vh * 0.7 || r.width * r.height > vw * vh * 0.25 && /off|discount|subscribe|newsletter|sign up|join|e-?mail/i.test(t)) e.style.setProperty('display', 'none', 'important'); }); };
// hero numbers: biggest heading on screen 1, buttons on screen 1, pictures on screen 1, how much of screen 1 is products
const measure = () => { const vh = innerHeight, vw = innerWidth, st = getComputedStyle;
  const vis = (e) => { const r = e.getBoundingClientRect(), s = st(e); return r.width > 3 && r.height > 3 && r.top < vh && r.bottom > 0 && s.visibility !== 'hidden' && +s.opacity > 0.05; };
  const hs = [...document.querySelectorAll('h1,h2,[class*=title],[class*=heading]')].filter(e => vis(e) && (e.innerText || '').trim().length > 2 && !e.closest('header,nav')).map(e => ({ t: e.innerText.trim().replace(/\s+/g, ' ').slice(0, 70), px: parseFloat(st(e).fontSize), f: st(e).fontFamily.split(',')[0].replace(/["']/g, '') })).sort((a, z) => z.px - a.px);
  const btn = [...document.querySelectorAll('a,button')].filter(e => vis(e) && !e.closest('header,nav,footer') && e.getBoundingClientRect().height >= 32 && (e.innerText || '').trim().length > 1 && (e.innerText || '').trim().length < 30);
  const solid = btn.filter(e => { const c = st(e).backgroundColor; return c && !/rgba\(.*,\s*0\)|transparent/.test(c); });
  const imgs = [...document.querySelectorAll('img,video,picture')].filter(e => vis(e) && e.getBoundingClientRect().width >= 80);
  const area = imgs.reduce((a, e) => { const r = e.getBoundingClientRect(); return a + Math.max(0, Math.min(r.right, vw) - Math.max(r.left, 0)) * Math.max(0, Math.min(r.bottom, vh) - Math.max(r.top, 0)); }, 0);
  const inputs = [...document.querySelectorAll('input[type=search],input[type=text],select,[role=tab],[role=slider],input[type=range]')].filter(vis).length;
  return { h: hs[0] || null, buttons: btn.length, solidButtons: solid.length, cta: solid.slice(0, 3).map(e => (e.innerText || '').trim().replace(/\s+/g, ' ')), radius: solid[0] ? parseFloat(st(solid[0]).borderTopLeftRadius) : null,
    pictures: imgs.length, picArea: Math.round(Math.min(1, area / (vw * vh)) * 100), controls: inputs, words: (document.body.innerText || '').split(/\s+/).length };
};
(async () => {
  const { chromium } = require('playwright'); fs.mkdirSync(OUT, { recursive: true });
  const b = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined }); const rows = [];
  for (const [name, url] of SITES) {
    const o = new URL(url); let rb = ''; try { const r = await fetch(o.origin + '/robots.txt', { headers: { 'User-Agent': DEV[0][1].userAgent }, signal: AbortSignal.timeout(20000) }); rb = r.status === 200 ? await r.text() : ''; } catch (e) {}
    if (!robotsAllowed(rb, o.pathname)) { rows.push(`| ${name} | robots.txt запрещает | | | | |`); continue; }
    for (const [d, opt] of DEV) {
      const ctx = await b.newContext({ ...opt, locale: 'en-US' }); const p = await ctx.newPage(); let st = 0;
      try { const r = await p.goto(url, { waitUntil: 'load', timeout: 60000 }); st = r ? r.status() : 0; } catch (e) {}
      await p.waitForTimeout(5000); const txt = await p.evaluate(() => document.body ? document.body.innerText.slice(0, 2000) : '').catch(() => '');
      if (st >= 400 || /cf-chl|captcha|verify you are human|access denied/i.test(txt)) { rows.push(`| ${name} | ${d} | закрыто (HTTP ${st}), не обходим | | | |`); await ctx.close(); continue; }
      await p.evaluate(hide).catch(() => {}); await p.waitForTimeout(600);
      const f = `${slug(name)}-${d}.jpg`; await p.screenshot({ path: `${OUT}/${f}`, type: 'jpeg', quality: 70 }).catch(() => {});
      const m = await p.evaluate(measure).catch(() => ({}));
      rows.push(`| ${name} | ${d} | ${m.h ? `«${m.h.t}» ${Math.round(m.h.px)} px ${m.h.f}` : '—'} | ${m.solidButtons}/${m.buttons} (${(m.cta || []).join(' · ')}) r=${m.radius} | ${m.pictures} шт, ${m.picArea} % экрана | ${m.controls} | ${f} |`);
      console.log(name, d, JSON.stringify(m).slice(0, 200)); await ctx.close(); await new Promise(r => setTimeout(r, 4000));
    }
  }
  await b.close();
  const md = ['# Первые экраны сильных сайтов ниши (hero-shots)', '', new Date().toISOString().slice(0, 16).replace('T', ' ') + ' UTC · ПК 1366×768 и A31 412×780 · только публичные главные, без кликов.', '',
    '| Сайт | Устр. | Главный заголовок (размер, шрифт) | Кнопки: заливка/всего (тексты) · скругление | Картинки на 1-м экране | Вкладки/поля/ползунки | Снимок |', '|---|---|---|---|---|---|---|', ...rows].join('\n') + '\n';
  fs.writeFileSync(`${OUT}/hero.md`, md); fs.mkdirSync('reports/designer', { recursive: true }); fs.writeFileSync('reports/designer/hero-shots.md', md); console.log(md);
})();
