// SEO-сторож (роль «SEO», 19.12.2026; план — docs/seo/watch-plan.md; «ок» «Задач» 19.12).
// Раз в неделю, ночью, через lane (в составе .github/workflows/seo-weekly.yml): ~30 GET к сайту, пауза 4 с.
//  1. Технический: 20 ключевых страниц — 200, title/description (и дубли), H1, canonical, hreflang EN↔UA, noindex
//     (meta и заголовок X-Robots-Tag), разметка (Product, FAQPage с числом вопросов, Organization, Article);
//     сайт целиком — robots.txt (боты поиска и ИИ не закрыты), карта сайта, /llms.txt и его ссылки, ключ IndexNow.
//  2. Видимость: визиты из Google / Bing / ChatGPT / Perplexity / Copilot / Gemini за 7 дней против прошлых 7 — из
//     reports/analyst/stats-daily.json (наш счётчик site-stats; к сайту запросов нет). Search Console / Bing WMT — когда
//     владелец даст доступ (секреты GSC_KEY / BING_WMT_KEY; пока строка «нет доступа»).
//  3. ИИ-сводка — tools/ai (Cloudflare), когда будет ключ; без ключа — список тревог по важности.
// Отчёт: reports/seo/watch.md, память: reports/seo/watch-memory.json (сравнение с прошлой неделей).
// Запуск по сайту: node tools/seo/watch.js --live (без флага — только подсказка). Экзамен без сайта: node tools/seo/watch.js --exam (файлы tools/seo/watch-exam/*.html — три подложенные ошибки).
'use strict';
const fs = require('fs');
const path = require('path');
const BASE = 'https://solid-sound.net';
const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundBots/1.0';
const OUT = 'reports/seo/watch.md', MEM = 'reports/seo/watch-memory.json', STATS = 'reports/analyst/stats-daily.json';
const sleep = ms => new Promise(r => setTimeout(r, ms));

// what each page must have: faq = minimal number of FAQPage questions; ua = the Ukrainian twin (hreflang must point to it)
const PAGES = [
  { p: '/en/', org: 1, ua: '/ua/' },
  { p: '/ua/' },
  { p: '/en/all-products/' },
  { p: '/en/templates/', faq: 5 },
  { p: '/en/presets/' },
  { p: '/en/music/' },
  { p: '/en/services-prices/', faq: 10 },
  { p: '/studio-calculator/', faq: 4 },
  { p: '/en/free/', faq: 4 },
  { p: '/en/free-demo-feedback/', faq: 5 },
  { p: '/en/sell/', faq: 9 },
  { p: '/en/get-heard/', faq: 4 },
  { p: '/en/faq/', faq: 17 },
  { p: '/en/about/' },
  { p: '/en/wiki/' },
  { p: '/en/wiki/how-loud-should-techno-master-be/', article: 1, faq: 4 },
  { p: '/en/wiki/how-much-does-mixing-and-mastering-cost/', article: 1, faq: 3 },
  { p: '/product/pitch/', product: 1, faq: 9 },
  { p: '/product/mutualism/', product: 1, faq: 9 },
  { p: '/product/time-goes-fast-documentary-piano/', product: 1, faq: 5 },
];
const BOTS = ['Googlebot', 'Bingbot', 'OAI-SearchBot', 'ChatGPT-User', 'PerplexityBot'];
const SOURCES = [['Google', /google/], ['Bing', /bing/], ['ChatGPT', /chatgpt|openai/], ['Perplexity', /perplexity/], ['Copilot', /copilot/], ['Gemini', /gemini/]];

const dec = s => String(s || '').replace(/<[^>]+>/g, '').replace(/&amp;/g, '&').replace(/&#0?39;|&#8217;|&rsquo;/g, "'").replace(/&quot;/g, '"')
  .replace(/&#8211;|&ndash;/g, '–').replace(/&#8212;|&mdash;/g, '—').replace(/&nbsp;/g, ' ').replace(/\s+/g, ' ').trim();
const all = (s, re) => [...s.matchAll(re)].map(m => m[1]);
const attr = (tag, a) => { const m = tag.match(new RegExp('\\b' + a + '\\s*=\\s*["\']([^"\']*)', 'i')); return m ? m[1] : ''; };

async function get(p, method) {
  for (let i = 0; i < 4; i++) {
    try {
      const r = await fetch(p.startsWith('http') ? p : BASE + p, { method: method || 'GET', redirect: 'follow', headers: { 'User-Agent': UA }, signal: AbortSignal.timeout(45000) });
      const t = method === 'HEAD' ? '' : await r.text();
      if (r.status === 429 || r.status === 503 || /Перевірка безпеки|Захищена сторінка/.test(t.slice(0, 3000))) { await sleep(10000 * (i + 1)); continue; }
      return { st: r.status, url: r.url, t, xr: r.headers.get('x-robots-tag') || '' };
    } catch (e) { await sleep(5000); }
  }
  return { st: 0, url: p, t: '', xr: '' };
}

// one page → facts + alarms (pure function: the exam feeds it local files)
function analyze(pg, res) {
  const t = res.t || '', head = t.split(/<\/head>/i)[0] || t, bad = [];
  const metas = all(head, /(<meta\b[^>]*>)/gi);
  const descs = metas.filter(m => /name=["']description["']/i.test(m)).map(m => dec(attr(m, 'content')));
  const robots = metas.filter(m => /name=["']robots["']/i.test(m)).map(m => attr(m, 'content')).join(' ') + ' ' + res.xr;
  const f = {
    st: res.st,
    title: dec((head.match(/<title[^>]*>([\s\S]*?)<\/title>/i) || [])[1]),
    desc: descs[0] || '', descN: descs.length,
    h1: all(t, /<h1\b[^>]*>([\s\S]*?)<\/h1>/gi).map(dec).filter(Boolean).length,
    canon: attr(all(head, /(<link\b[^>]*rel=["']canonical["'][^>]*>)/gi)[0] || '', 'href').replace(BASE, ''),
    hreflang: all(head, /(<link\b[^>]*hreflang=[^>]*>)/gi).map(l => [attr(l, 'hreflang'), attr(l, 'href').replace(BASE, '')]),
    noindex: /noindex/i.test(robots),
    ld: [], faq: 0,
  };
  for (const j of all(t, /<script[^>]+application\/ld\+json[^>]*>([\s\S]*?)<\/script>/gi)) {
    try {
      const d = JSON.parse(j); const items = Array.isArray(d) ? d : (d['@graph'] || [d]);
      for (const it of items) {
        const ty = [].concat(it['@type'] || []).join('/'); if (ty) f.ld.push(ty);
        if (ty === 'FAQPage') f.faq = Math.max(f.faq, [].concat(it.mainEntity || []).length);
      }
    } catch (e) { f.ld.push('ОШИБКА JSON'); }
  }
  f.ld = [...new Set(f.ld)];
  if (f.st !== 200) bad.push(['🔴', 'ответ ' + f.st]);
  if (f.noindex) bad.push(['🔴', 'noindex — страница закрыта от поиска']);
  if (!f.title) bad.push(['🔴', 'нет title']); else if (f.title.length > 70) bad.push(['🟡', 'title длинный: ' + f.title.length]);
  if (!f.desc) bad.push(['🟠', 'нет description']); else if (f.desc.length > 160) bad.push(['🟡', 'description длинный: ' + f.desc.length]);
  if (f.descN > 1) bad.push(['🟠', 'два description (' + f.descN + ')']);
  if (f.h1 !== 1 && f.st === 200) bad.push(['🟡', 'H1 в HTML: ' + f.h1]);
  const self = pg.p.replace(/\/$/, '');
  if (!f.canon) bad.push(['🟠', 'нет canonical']);
  else if (f.canon.replace(/\/$/, '') !== self && f.canon.replace(/\/$/, '').replace(/^\/en(?=\/product\/)/, '') !== self) bad.push(['🟠', 'canonical на другую страницу: ' + f.canon]);
  if (pg.ua && !f.hreflang.some(([l, h]) => /^(uk|ua)/i.test(l) && h.replace(/\/$/, '') === pg.ua.replace(/\/$/, ''))) bad.push(['🟡', 'нет hreflang на ' + pg.ua]);
  if (f.ld.includes('ОШИБКА JSON')) bad.push(['🔴', 'разметка: JSON не читается']);
  if (pg.product && !f.ld.some(x => /Product/.test(x))) bad.push(['🔴', 'пропала разметка Product']);
  if (pg.org && !f.ld.includes('Organization')) bad.push(['🟠', 'пропала разметка Organization']);
  if (pg.article && !f.ld.includes('Article')) bad.push(['🟠', 'пропала разметка Article']);
  if (pg.faq && f.faq < pg.faq) bad.push([f.faq ? '🟠' : '🔴', f.faq ? 'FAQPage: ' + f.faq + ' вопросов (ждали ' + pg.faq + ')' : 'нет FAQPage']);
  return { f, bad };
}

// visits from search / AI: stats-daily.json rows {d, src: "chatgpt.com 2, (direct) 1"} → last 7 days vs the 7 before
function visibility() {
  if (!fs.existsSync(STATS)) return null;
  const rows = (JSON.parse(fs.readFileSync(STATS, 'utf8')).rows || []).slice().sort((a, b) => b.d.localeCompare(a.d));
  const sum = list => { const o = {}; for (const r of list) for (const part of String(r.src || '').split(',')) {
    const m = part.trim().match(/^(.+?)\s+(\d+)$/); if (!m) continue;
    for (const [name, re] of SOURCES) if (re.test(m[1].toLowerCase())) o[name] = (o[name] || 0) + +m[2];
  } return o; };
  return { now: sum(rows.slice(0, 7)), prev: sum(rows.slice(7, 14)), from: (rows[6] || {}).d, to: (rows[0] || {}).d };
}

async function run() {
  const mem = fs.existsSync(MEM) ? JSON.parse(fs.readFileSync(MEM, 'utf8')) : { pages: {} };
  const now = { pages: {}, site: {} }, alarms = [], changes = [], rows = [];
  for (const pg of PAGES) {
    const { f, bad } = analyze(pg, await get(pg.p));
    now.pages[pg.p] = { st: f.st, title: f.title, desc: f.desc, canon: f.canon, ld: f.ld, faq: f.faq, noindex: f.noindex };
    const was = mem.pages[pg.p];
    if (was) for (const k of ['st', 'title', 'desc', 'canon', 'faq', 'noindex']) if (String(was[k]) !== String(now.pages[pg.p][k])) changes.push(`\`${pg.p}\` ${k}: «${String(was[k]).slice(0, 70)}» → «${String(now.pages[pg.p][k]).slice(0, 70)}»`);
    if (was) for (const x of was.ld || []) if (!f.ld.includes(x)) changes.push(`\`${pg.p}\` пропала разметка ${x}`);
    bad.forEach(b => alarms.push([b[0], pg.p, b[1]]));
    rows.push(`| \`${pg.p}\` | ${f.st} | ${f.title.length} | ${f.desc.length}${f.descN > 1 ? ' ×' + f.descN : ''} | ${f.canon ? '✅' : '—'} | ${f.ld.join(', ') || '—'} | ${f.faq || '—'} | ${bad.length ? bad.map(b => b[0]).join('') : '✅'} |`);
    await sleep(4000);
  }
  // robots.txt: our bots must not be blocked; sitemap must be listed
  const rb = await get('/robots.txt'); await sleep(4000);
  const groups = rb.t.split(/\n(?=user-agent:)/i);
  for (const b of BOTS) {
    const g = groups.find(x => new RegExp('user-agent:\\s*' + b + '\\b', 'i').test(x)) || groups.find(x => /user-agent:\s*\*/i.test(x)) || '';
    if (/disallow:\s*\/\s*$/im.test(g)) alarms.push(['🔴', 'robots.txt', b + ' закрыт (Disallow: /)']);
  }
  if (rb.st !== 200) alarms.push(['🔴', 'robots.txt', 'ответ ' + rb.st]);
  if (!/sitemap:/i.test(rb.t)) alarms.push(['🟡', 'robots.txt', 'нет строки Sitemap']);
  // sitemap: number of addresses, key pages inside
  const smi = await get('/wp-sitemap.xml'); await sleep(4000);
  let urls = [];
  for (const sm of all(smi.t, /<loc>([^<]+)<\/loc>/g).filter(u => /\/en\/|product/.test(u))) { const r = await get(sm); urls = urls.concat(all(r.t, /<loc>([^<]+)<\/loc>/g)); await sleep(4000); }
  now.site.sitemap = urls.length;
  if (!urls.length) alarms.push(['🔴', 'карта сайта', 'пусто или не открылась (' + smi.st + ')']);
  else for (const pg of PAGES) if (!/\/(ua|studio-calculator)\//.test(pg.p) && !urls.some(u => u.replace(BASE, '').replace(/\/$/, '') === pg.p.replace(/\/$/, ''))) alarms.push(['🟡', pg.p, 'нет в карте сайта']);
  if (mem.site && mem.site.sitemap && urls.length < mem.site.sitemap * 0.9) changes.push(`карта сайта: ${mem.site.sitemap} → ${urls.length} адресов`);
  // llms.txt and its links (HEAD), IndexNow key
  const ll = await get('/llms.txt'); await sleep(4000);
  const links = [...new Set(all(ll.t, /\]\((https:\/\/solid-sound\.net[^)\s]+)\)/g))];
  if (ll.st !== 200 || !/^# Solid Sound/m.test(ll.t)) alarms.push(['🟠', '/llms.txt', 'ответ ' + ll.st + (ll.st === 200 ? ', не тот текст' : '')]);
  let dead = 0;
  for (const u of links) { const r = await get(u, 'HEAD'); if (r.st !== 200) { dead++; alarms.push(['🟡', '/llms.txt', 'ссылка ' + r.st + ': ' + u.replace(BASE, '')]); } await sleep(1500); }
  const key = ((fs.readFileSync('plugin/solid-sound-custom/src/modules/seo.php', 'utf8').match(/SS_INDEXNOW_KEY', '([0-9a-f]{16,})'/) || [])[1]) || '';
  if (key) { const r = await get('/' + key + '.txt'); if (r.st !== 200 || r.t.trim() !== key) alarms.push(['🟠', 'IndexNow', 'ключ не отдаётся (' + r.st + ')']); }

  const vis = visibility();
  const order = { '🔴': 0, '🟠': 1, '🟡': 2 };
  alarms.sort((a, b) => order[a[0]] - order[b[0]]);
  const L = [`# SEO-сторож — ${new Date().toISOString().slice(0, 16).replace('T', ' ')} UTC`, '',
    'Раз в неделю, ночью. 🔴 выпали из поиска / сломано · 🟠 вредит сниппету или ИИ-ответу · 🟡 мелочь. План: `docs/seo/watch-plan.md`.', '',
    '## Итог', alarms.length ? `Тревог: ${alarms.length} (🔴 ${alarms.filter(a => a[0] === '🔴').length}, 🟠 ${alarms.filter(a => a[0] === '🟠').length}, 🟡 ${alarms.filter(a => a[0] === '🟡').length}).` : '✅ Тревог нет.'];
  try { const ai = require('../ai/text'); const s = await ai.summary({ alarms, changes, vis }); if (s) L.push('', '**ИИ:** ' + s); } catch (e) { /* no AI key yet — rules only */ }
  L.push('', '## Что изменилось за неделю', ...(changes.length ? changes.map(c => '- ' + c) : [Object.keys(mem.pages).length ? '- ничего' : '- первый прогон, сравнивать не с чем']));
  L.push('', '## Тревоги', ...(alarms.length ? alarms.map(a => `- ${a[0]} \`${a[1]}\` — ${a[2]}`) : ['- нет']));
  L.push('', '## Видимость (визиты из поиска и ИИ, наш счётчик)');
  if (vis) { L.push(`7 дней ${vis.from || ''}…${vis.to || ''} против прошлых 7:`, '', '| Откуда | Сейчас | Было |', '|---|---|---|');
    for (const [n] of SOURCES) L.push(`| ${n} | ${vis.now[n] || 0} | ${vis.prev[n] || 0} |`); }
  else L.push('- нет reports/analyst/stats-daily.json');
  L.push('', '- Search Console API: ' + (process.env.GSC_KEY ? 'ключ есть (подключение — следующий шаг)' : 'нет доступа (строка в docs/owner-tasks.md)'),
    '- Bing Webmaster API: ' + (process.env.BING_WMT_KEY ? 'ключ есть (подключение — следующий шаг)' : 'нет доступа (строка в docs/owner-tasks.md)'));
  L.push('', '## Страницы', '', '| Страница | Код | title | descr | canonical | Разметка | FAQ | |', '|---|---|---|---|---|---|---|---|', ...rows,
    '', `Сайт: карта ${urls.length} адресов · llms.txt ${ll.st}, ссылок ${links.length}, битых ${dead} · robots.txt ${rb.st}.`);
  fs.mkdirSync('reports/seo', { recursive: true });
  fs.writeFileSync(OUT, L.join('\n') + '\n');
  fs.writeFileSync(MEM, JSON.stringify(now, null, 1));
  console.log(L.slice(0, 12).join('\n'));
}

// exam without the site: three planted errors must be caught, the clean page must stay clean
function exam() {
  const dir = path.join(__dirname, 'watch-exam');
  const cases = [
    ['clean.html', null], ['no-canonical.html', 'нет canonical'], ['noindex.html', 'noindex'], ['no-faq.html', 'нет FAQPage'],
  ];
  let ok = 0;
  for (const [file, want] of cases) {
    const t = fs.readFileSync(path.join(dir, file), 'utf8');
    const { bad } = analyze({ p: '/en/exam/', faq: 2 }, { st: 200, t, xr: '' });
    const hit = want ? bad.some(b => b[1].includes(want)) : bad.length === 0;
    console.log((hit ? '✅' : '❌') + ' ' + file + (want ? ' → ждём «' + want + '»' : ' → без тревог') + ' | нашёл: ' + (bad.map(b => b[1]).join('; ') || '—'));
    if (hit) ok++;
  }
  console.log(`Экзамен: ${ok}/${cases.length}`);
  process.exit(ok === cases.length ? 0 : 1);
}

// 19.12 (Tester): it goes to the site ONLY with an explicit --live — a bare run just prints help (no accidental daytime crawl)
if (require.main === module) {
  if (process.argv.includes('--exam')) exam();
  else if (process.argv.includes('--live')) run().catch(e => { console.error(e); process.exit(1); });
  else { console.log('SEO-сторож: node tools/seo/watch.js --exam (без сайта) | --live (ходит по сайту, ~30 GET — только ночью, через lane)'); }
}
module.exports = { analyze };
