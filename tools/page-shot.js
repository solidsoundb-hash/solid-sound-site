// Before / after pictures of any pages of OUR site (owner 20.11: «всегда скринить до и после правок»).
// Pages = last line of .github/page-shot.txt after the date: «<date> <label> /path/ /path2/ …». Each page on a computer (1366×768)
// and a weak phone (Samsung A31 with browser bars, 412×700): first screen + full page, plus weight (KB), number of requests,
// YouTube requests, JS errors. Output: page-shot/<label>/ (label already on shots-ab → <label>-DDMM-HHMM, 29.11) + report.md, pushed to branch shots-ab.
const { chromium } = require('playwright'); const fs = require('fs');
const line = fs.readFileSync('.github/page-shot.txt', 'utf8').trim().split('\n').pop().trim().split(/\s+/);
const htmls = line.filter(x => x.startsWith('html=')).map(x => x.slice(5).replace(/_/g, ' ')); // «html=Examples»: save the section around that heading
const clicks = line.filter(x => x.startsWith('click=')).map(x => x.slice(6).replace(/_/g, ' ')); // «click=Film_·_Ads_·_Video»: click that text, then extra shot
const paths = line.filter(x => x.startsWith('/')); let label = (line.find(x => !x.startsWith('/') && !x.startsWith('click=') && !x.startsWith('html=') && !/^\d/.test(x)) || 'shot').replace(/[^\w-]/g, '');
/* 29.11 (Tester): a label already used on shots-ab gets «-DDMM-HHMM», so a reader never takes old pictures for new ones */
try { require('child_process').execSync('git fetch -q origin shots-ab', { stdio: 'ignore' }); require('child_process').execSync('git cat-file -e FETCH_HEAD:' + label, { stdio: 'ignore' });
  const t = new Date().toISOString(); label += '-' + t.slice(8, 10) + t.slice(5, 7) + '-' + t.slice(11, 13) + t.slice(14, 16); } catch (e) { /* label is free (or no branch yet) */ }
console.log('folder on shots-ab: ' + label);
const OUT = 'page-shot/' + label; fs.mkdirSync(OUT, { recursive: true });
const S = 'https://solid-sound.net';
const ai = require('./ai/vision'); const aiShots = []; // 18.12 «для всех ботов сделаем ИИ»: «глаза» смотрят уже снятые снимки, на сайт 0 запросов
const DEV = [['pc', { viewport: { width: 1366, height: 768 }, userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0' }], ['a31', { viewport: { width: 412, height: 700 }, isMobile: true, hasTouch: true, userAgent: 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36 SolidSoundQA/1.0' }]];
/* 15.12 («на A31 всё поплыло»): label a31x… = phone only, 3 variants — plain 412×780 (cookie banner left visible),
   html.ss-lite (weak-phone mode), system text ×1.3 (Samsung font size; Chrome applies it like text-size-adjust) — plus
   horizontal overflow (page wider than the screen) in the report */
const A31X = /^a31x/.test(label);
if (A31X) { const ua = DEV[1][1].userAgent; DEV.length = 0;
  DEV.push(['a31', { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true, userAgent: ua }], ['a31lite', { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true, userAgent: ua, ssv: 'lite' }], ['a31font', { viewport: { width: 412, height: 780 }, isMobile: true, hasTouch: true, userAgent: ua, ssv: 'font' }]); }
/* 24.12 («Задачи»: проверить на 412×700, 390×844 iPhone, 360×740): label containing «phones» adds those three sizes */
if (/phones/.test(label)) { const ua = 'Mozilla/5.0 (Linux; Android 12; SM-A315F) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Mobile Safari/537.36 SolidSoundQA/1.0';
  const iua = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1 SolidSoundQA/1.0';
  DEV.push(['a31s', { viewport: { width: 412, height: 700 }, isMobile: true, hasTouch: true, userAgent: ua }], ['iphone', { viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true, userAgent: iua }], ['small', { viewport: { width: 360, height: 740 }, isMobile: true, hasTouch: true, userAgent: ua }]); }
(async () => {
  const b = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  const md = ['# Страницы до/после — ' + label + ' — ' + new Date().toISOString(), '', '| Страница | Где | До действий: вес / запросов | Вес | Запросов | YouTube | Ошибки JS | Снимки |', '|---|---|---|---|---|---|---|---|'];
  for (const p0 of paths) for (const [dn, o] of DEV) {
    const { ssv, ...o2 } = o; const ctx = await b.newContext({ ...o2, locale: 'en-US', deviceScaleFactor: 1 });
    await ctx.addCookies([{ name: 'ss_cc', value: '1', domain: 'solid-sound.net', path: '/' }]);
    const p = await ctx.newPage(); let n = 0, yt = 0, kb = 0; const errs = [];
    const big = {}; p.on('response', async r => { n++; if (/youtube|ytimg|googlevideo/.test(r.url())) yt++; const l = +(r.headers()['content-length'] || 0); kb += l; if (l) big[r.url()] = (big[r.url()] || 0) + l; });
    p.on('pageerror', e => errs.push(e.message.slice(0, 120)));
    await p.goto(S + p0, { waitUntil: 'networkidle', timeout: 120000 }).catch(() => {});
    await p.waitForTimeout(2500);
    if (ssv === 'lite') await p.evaluate(() => document.documentElement.classList.add('ss-lite')).catch(() => {});
    if (ssv === 'font') await p.addStyleTag({ content: 'html{-webkit-text-size-adjust:130%!important;text-size-adjust:130%!important}' }).catch(() => {});
    if (A31X) { await p.waitForTimeout(600); const ov = await p.evaluate(() => { const w = innerWidth, wide = []; document.querySelectorAll('body *').forEach(z => { const r = z.getBoundingClientRect(); if (r.width > 0 && r.right > w + 2 && getComputedStyle(z).position !== 'fixed') wide.push((z.id ? '#' + z.id : z.tagName.toLowerCase() + (z.className && typeof z.className === 'string' ? '.' + z.className.trim().split(/\s+/)[0] : '')) + ' ' + Math.round(r.right - w) + 'px'); }); return { sw: document.documentElement.scrollWidth - w, wide: [...new Set(wide)].slice(0, 6) }; }).catch(() => ({ sw: -1, wide: [] })); if (ov.sw > 1 || ov.wide.length) errs.push('wider than the screen by ' + ov.sw + 'px: ' + ov.wide.join(', ')); }
    if (!A31X) await p.evaluate(() => document.querySelectorAll('body *').forEach(z => { const s = getComputedStyle(z); if (s.position === 'fixed' && /privacy|cookie/i.test((z.textContent || '').slice(0, 200)) && (z.textContent || '').length < 900) z.style.display = 'none'; })).catch(() => {});
    const n0 = n, kb0 = await p.evaluate(() => Math.round(performance.getEntriesByType('resource').reduce((a, e) => a + (e.transferSize || 0), 0) / 1024)).catch(() => 0); // before any action
    for (let y = 0; y < 12; y++) { await p.mouse.wheel(0, 900); await p.waitForTimeout(200); } await p.evaluate(() => scrollTo(0, 0)); await p.waitForTimeout(1200);
    const res = await p.evaluate(() => Math.round(performance.getEntriesByType('resource').reduce((a, e) => a + (e.transferSize || 0), 0) / 1024)).catch(() => 0);
    const slug = (p0.replace(/[^a-z0-9]+/gi, '_').replace(/^_|_$/g, '') || 'home') + '_' + dn;
    /* 16.12: the heaviest files (content-length; a media file counted once per range request) — to see what makes the weight */
    fs.writeFileSync(`${OUT}/${slug}_top.txt`, Object.entries(big).sort((x, y) => y[1] - x[1]).slice(0, 20).map(([u, l]) => Math.round(l / 1024) + ' KB  ' + u).join('\n') + '\n');
    await p.screenshot({ path: `${OUT}/${slug}.jpg`, type: 'jpeg', quality: 60 }).catch(() => {});
    await p.screenshot({ path: `${OUT}/${slug}_full.jpg`, type: 'jpeg', quality: 50, fullPage: true }).catch(() => {});
    aiShots.push({ f: `${OUT}/${slug}_full.jpg`, page: p0, dev: dn });
    for (let ci = 0; ci < clicks.length; ci++) {
      const el = p.getByText(clicks[ci], { exact: true }).first();
      try { await el.scrollIntoViewIfNeeded({ timeout: 8000 }); await el.click({ timeout: 8000 }); await p.waitForTimeout(1500); await p.evaluate(() => scrollBy(0, -120));
        await p.screenshot({ path: `${OUT}/${slug}_click${ci + 1}.jpg`, type: 'jpeg', quality: 70 }); } catch (e) { errs.push('click «' + clicks[ci] + '»: ' + e.message.slice(0, 60)); }
    }
    for (let hi = 0; hi < htmls.length; hi++) {
      const h = await p.evaluate(t => { const hs = [...document.querySelectorAll('h1,h2,h3')].filter(x => x.textContent.trim() === t); return hs.map(x => { let c = x; for (let i = 0; i < 4 && c.parentElement && c.parentElement !== document.body; i++) c = c.parentElement; return '<!-- path: ' + [...function* () { let e = x; while (e && e !== document.body) { yield e.tagName + (e.id ? '#' + e.id : '') + (e.className && typeof e.className === 'string' ? '.' + e.className.trim().split(/\s+/).join('.') : ''); e = e.parentElement; } }()].join(' < ') + ' -->\n' + c.outerHTML.slice(0, 20000); }).join('\n\n'); }, htmls[hi]).catch(e => 'error ' + e.message);
      fs.writeFileSync(`${OUT}/${slug}_html${hi + 1}.html`, h || 'not found');
      const scripts = await p.evaluate(() => JSON.stringify([...document.scripts].map(s => s.src ? { src: s.src } : { type: s.type || '', code: s.textContent }))).catch(() => '[]');
      fs.writeFileSync(`${OUT}/${slug}_scripts.json`, scripts);
    }
    md.push(`| ${p0} | ${dn === 'pc' ? 'ПК 1366' : ({ a31s: '412×700', iphone: 'iPhone 390×844', small: '360×740' }[dn] || (A31X ? dn + ' 412×780' : 'A31 412×700'))} | ${kb0} КБ / ${n0} | ${Math.max(res, Math.round(kb / 1024))} КБ | ${n} | ${yt} | ${errs.length ? errs.join(' / ') : '—'} | [экран](${slug}.jpg) · [целиком](${slug}_full.jpg) · [тяжёлые](${slug}_top.txt) |`);
    await ctx.close();
  }
  md.push('', '## 👁 ИИ — что заметил на снимках (только новые/изменившиеся, кэш по хэшу)');
  for (const x of aiShots) { const lm = x.page.match(/^\/(ua|de|fr|es|it|pt)\//); md.push(...ai.md(await ai.look(x.f, { page: x.page, lang: lm ? (lm[1] === 'ua' ? 'uk' : lm[1]) : 'en', device: x.dev === 'pc' ? 'desktop 1366' : 'phone 412' }), x.f.split('/').pop())); }
  { const st = ai.stats(); md.push(`- запросов к ИИ: ${st.used} (за сутки ${st.day})${st.stopped ? ' · ' + st.stopped : ''}`); ai.save(); }
  fs.writeFileSync(`${OUT}/report.md`, md.join('\n') + '\n'); console.log(md.join('\n')); await b.close();
})();
