// PULSE — «Пульс рынка» (owner 30.12.2026: «хочу быть в курсе всех событий по нашей теме, нужна колоссальная аналитика ежедневно»).
// Every morning ~07:20 Paris in GitHub Actions (not our server). One short Russian page reports/pulse/YYYY-MM-DD.md:
//  1) industry news for the last ~30 h (public RSS, read in parallel); 2) competitors (intel robot, latest run);
//  3) trends (genre-watch, content-watch); 4) what people look for (lead radar + client scout, no names);
//  5) us (stats-daily: visits, cart, orders); 6) «что сделать сегодня» — 3 points built from the above.
// Rules (owner 30.12): no brand in requests (neutral User-Agent, no Referer), no logins, public sources only, no personal data.
// News titles stay in the original language (free, no paid translation); everything else is Russian.
'use strict';
const fs = require('fs');
const path = require('path');
const ROOT = path.join(__dirname, '../..');
const OUT = path.join(ROOT, 'reports/pulse');
const UA = 'Mozilla/5.0 (compatible; FeedReader/1.0)';
const rd = (p) => { try { return fs.readFileSync(path.join(ROOT, p), 'utf8'); } catch { return ''; } };
const strip = (s) => String(s || '').replace(/<!\[CDATA\[|\]\]>/g, '').replace(/<[^>]+>/g, ' ').replace(/&quot;/g, '"').replace(/&#0?39;|&apos;|&#8217;|&#x27;/g, "'").replace(/&#8211;|&#8212;/g, '—').replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&#\d+;/g, '').replace(/\s+/g, ' ').trim();

// ---------- 1. News: public RSS of music-tech media ----------
const FEEDS = [
  ['Ableton', 'https://www.ableton.com/en/blog/feeds/latest/'],
  ['CDM', 'https://cdm.link/feed/'],
  ['Attack Magazine', 'https://www.attackmagazine.com/feed/'],
  ['Gearnews', 'https://www.gearnews.com/feed/'],
  ['MusicRadar', 'https://www.musicradar.com/feeds/all'],
  ['Synthtopia', 'https://www.synthtopia.com/feed/'],
  ['Rekkerd', 'https://rekkerd.org/feed/'],
  ['Bedroom Producers Blog', 'https://bedroomproducersblog.com/feed/'],
  ['KVR News', 'https://www.kvraudio.com/rss/kvr_news.rss'],
  ['Music Business Worldwide', 'https://www.musicbusinessworldwide.com/feed/'],
  ['Mixmag', 'https://mixmag.net/rss.xml'],
  ['DJ Mag', 'https://djmag.com/rss.xml'],
  ['Resident Advisor', 'https://ra.co/xml/news.xml'],
];
const TOPICS = [
  ['🎛 Ableton / Max for Live', /\b(ableton|live 1[2-9]|max for live|m4l|push 3|move\b|note app)\b/i],
  ['🏷 Распродажи и бесплатное', /\b(sale|deal|discount|% off|free|freebie|giveaway|black friday|bundle|price drop|giveaway)\b/i],
  ['🤖 ИИ в музыке', /\b(ai|a\.i\.|artificial intelligence|suno|udio|generative|machine learning|stem separation)\b/i],
  ['💿 Стриминг и артисты', /\b(beatport|spotify|soundcloud|bandcamp|apple music|tidal|deezer|royalt|streaming|distribut|label)\b/i],
  ['🔌 Плагины и синты', /\b(plugin|plug-in|vst|synth|serum|vital|diva|sampler|reverb|compressor|eq\b|splice|loopmasters|plugin boutique|native instruments|arturia|fabfilter|izotope|u-he|xfer)\b/i],
];
function parseFeed(name, xml) {
  const items = [...xml.matchAll(/<(item|entry)[\s>]([\s\S]*?)<\/\1>/g)].map((m) => m[2]);
  return items.map((e) => {
    const g = (re) => ((e.match(re) || [])[1] || '');
    const link = strip(g(/<link>([^<]+)<\/link>/)) || g(/<link[^>]*href="([^"]+)"/);
    const date = Date.parse(strip(g(/<pubDate>([\s\S]*?)<\/pubDate>/)) || strip(g(/<updated>([\s\S]*?)<\/updated>/)) || strip(g(/<dc:date>([\s\S]*?)<\/dc:date>/)) || strip(g(/<published>([\s\S]*?)<\/published>/)));
    return { src: name, title: strip(g(/<title[^>]*>([\s\S]*?)<\/title>/)), link, date };
  }).filter((x) => x.title && x.link);
}
async function news() {
  const since = Date.now() - 30 * 3600e3; const health = [];
  const res = await Promise.all(FEEDS.map(async ([name, url]) => {
    try {
      const r = await fetch(url, { headers: { 'User-Agent': UA, Accept: 'application/rss+xml,application/atom+xml,text/xml,*/*' }, signal: AbortSignal.timeout(25000) });
      if (!r.ok) throw new Error('HTTP ' + r.status);
      const all = parseFeed(name, await r.text()); const fresh = all.filter((x) => x.date && x.date >= since);
      health.push(`${name} ${fresh.length}`); return fresh;
    } catch (e) { health.push(`${name} ❌`); return []; }
  }));
  const seen = new Set(); const list = res.flat().filter((x) => { const k = x.title.toLowerCase().slice(0, 70); if (seen.has(k)) return false; seen.add(k); return true; });
  const by = {}; for (const x of list) { const t = TOPICS.find(([, re]) => re.test(x.title)); if (t) (by[t[0]] = by[t[0]] || []).push(x); }
  return { by, total: list.length, health };
}

// ---------- 2–5. Our robots' latest files ----------
function lastSection(md, maxLines) { return md.split('\n').filter((l) => /^\s*- /.test(l)).slice(0, maxLines); }
function competitors() {
  const dir = path.join(ROOT, 'reports/intel/history');
  let files = []; try { files = fs.readdirSync(dir).filter((f) => /^\d{4}-\d\d-\d\d\.md$/.test(f)).sort(); } catch {}
  const last = files[files.length - 1] || ''; const md = last ? fs.readFileSync(path.join(dir, last), 'utf8') : rd('reports/intel/competitors.md');
  const lines = md.split('\n'); const out = [];
  for (let i = 0; i < lines.length && out.length < 8; i++) {
    const l = lines[i];
    if (/^- \*\*/.test(l)) {
      const sub = []; for (let j = i + 1; j < lines.length && /^\s{2,}- /.test(lines[j]); j++) sub.push(lines[j].trim().replace(/^- /, ''));
      const news = sub.filter((s) => !/без изменений|^главная: $/i.test(s));
      out.push(l.slice(0, 200) + (news.length ? ' — ' + news.slice(0, 2).join('; ').slice(0, 220) : (/без изменений|не прочитал/.test(l) ? '' : ' — без изменений')));
    }
  }
  return { date: last.replace('.md', ''), out };
}
function trends() {
  const g = rd('reports/analyst/genres.md'); const c = rd('reports/analyst/content.md');
  const gDate = (g.match(/— (\d{4}-\d\d-\d\d)/) || [])[1] || '';
  const newG = g.split('\n').filter((l) => /^- /.test(l) && /🆕/.test(l)).slice(0, 4).map((l) => l.replace(/^- #\d+ /, '- '));
  const cDate = (c.match(/— (\d{4}-\d\d-\d\d)/) || [])[1] || '';
  return { gDate, newG, cDate };
}
function demand() {
  const r = rd('reports/radar/latest.md'); const cs = rd('reports/clients/latest.md');
  const found = (r.match(/Найдено сегодня: (\d+)/) || [])[1];
  const sent = (r.match(/В CRM: новых (\d+)/) || [])[1];
  const pains = (cs.match(/## 😣 Что болит \((\d+)\)/) || [])[1];
  const ex = cs.split('## 😣 Что болит')[1] || '';
  const examples = ex.split('\n').filter((l) => /^- \[/.test(l) && !/\b(our|we|free|verschenkt|giveaway|sale|kostenlos|download)\b/i.test(l)).slice(0, 3).map((l) => '- «' + l.replace(/^- \[/, '').replace(/\]\(.*$/, '').slice(0, 110) + '»');
  return { found, sent, pains, examples, held: /не отправлено/.test(r) };
}
function us() {
  let d; try { d = JSON.parse(rd('reports/analyst/stats-daily.json')); } catch { return null; }
  const today = new Date(Date.now() + 3600e3).toISOString().slice(0, 10);
  const rows = (d.rows || []).filter((x) => !x.dirty && x.d < today).sort((a, b) => a.d.localeCompare(b.d));
  const last = rows[rows.length - 1]; if (!last) return null;
  const week = rows.slice(-8, -1); const avg = (k) => week.length ? Math.round(week.reduce((s, x) => s + (Number(x[k]) || 0), 0) / week.length * 10) / 10 : 0;
  return { last, avgPeople: avg('people'), avgCart: avg('cart') };
}

// ---------- 6. «Что сделать сегодня» ----------
function todo(n, dm, u, comp) {
  const t = [];
  if (dm.found && Number(dm.found) > 0) t.push(`Ответить вручную на ${dm.found} заявок радара (Solid CRM → Potential): сначала польза, потом предложение.`);
  const sales = (n.by['🏷 Распродажи и бесплатное'] || []).filter((x) => /ableton|serum|vital|push|max for live/i.test(x.title));
  if (sales.length) t.push(`Распродажа по нашей теме («${sales[0].title.slice(0, 70)}») — пост или письмо: «наши шаблоны работают с этим», без скидок от нас (цены не меняем).`);
  const ai = n.by['🤖 ИИ в музыке'] || []; if (ai.length && t.length < 3) t.push(`ИИ в новостях (${ai.length}): идея для поста/статьи «что ИИ не сделает за продюсера — сведение под клуб».`);
  if (u && u.last && u.last.cart > 0 && !u.last.orders && t.length < 3) t.push(`Вчера ${u.last.cart} заходов в корзину и 0 заказов — проверить корзину на телефоне (Тестировщик).`);
  if (comp.out.some((l) => /новы|new|скидк|sale/i.test(l)) && t.length < 3) t.push('У конкурентов движение (новинки/скидки) — Маркетологу глянуть раздел 2 и решить, отвечаем ли.');
  if (t.length < 3) t.push('Опубликовать или запланировать 1 короткий ролик/пост из списка тем (Маркетолог).');
  if (t.length < 3) t.push('Проверить owner-tasks: что из «дня задач» можно закрыть сегодня (ключ Reddit — главный для радара).');
  return t.slice(0, 3);
}

async function main() {
  const n = await news(); const comp = competitors(); const tr = trends(); const dm = demand(); const u = us();
  const today = new Date(Date.now() + 3600e3).toISOString().slice(0, 10); // Paris date
  const L = [`# Пульс рынка — ${today}`, '', '_Каждое утро. Роботы Аналитика на GitHub (не наш сервер), только публичные источники. Заголовки новостей — на языке оригинала._', ''];
  L.push('## 1. Новости за сутки', `_Всего свежих материалов: ${n.total}._`, '');
  const order = TOPICS.map(([k]) => k).filter((k) => n.by[k]);
  if (!order.length) L.push('- по нашим темам за сутки ничего заметного');
  for (const k of order) { L.push(`**${k}** (${n.by[k].length})`); for (const x of n.by[k].slice(0, 5)) L.push(`- [${x.title.replace(/[\[\]]/g, ' ').slice(0, 120)}](${x.link}) — ${x.src}`); L.push(''); }
  L.push('## 2. Конкуренты', comp.date ? `_По последнему обходу робота Intel (${comp.date}); обход 2 раза в неделю._` : '_Нет данных робота Intel._', '', ...(comp.out.length ? comp.out : ['- нет данных']), '');
  L.push('## 3. Тренды', `- Жанры у магазинов-конкурентов (${tr.gDate || 'нет даты'}): ` + (tr.newG.length ? 'новое в топах:' : 'новых позиций в топах нет'), ...tr.newG.map((l) => '  ' + l.trim()), `- Темы роликов и статей у конкурентов — последний разбор ${tr.cDate || '—'} (reports/analyst/content.md).`, '');
  L.push('## 4. Что ищут люди', `- Радар заявок: найдено ${dm.found ?? '—'}` + (dm.held ? ' (ждут приёма в CRM — нужен RADAR_TOKEN)' : `, в CRM новых ${dm.sent ?? 0}`) + '.', `- Боли продюсеров за последний обход: ${dm.pains ?? '—'}. Примеры:`, ...(dm.examples.length ? dm.examples.map((x) => '  ' + x) : ['  - нет']), '');
  L.push('## 5. Мы');
  if (u) { const x = u.last; L.push(`- ${x.d}: людей ${x.people} (среднее за неделю ${u.avgPeople}), в корзину ${x.cart} (среднее ${u.avgCart}), оформление ${x.co}, заказов ${x.orders}, оплачено ${x.paid}.`, `- Источники: ${x.src || '—'}; страны: ${x.ctry || '—'}.`); }
  else L.push('- нет данных статистики');
  L.push('', '## 6. Что сделать сегодня', ...todo(n, dm, u, comp).map((s, i) => `${i + 1}. ${s}`), '', `_Источники новостей: ${n.health.join(' · ')}._`);
  fs.mkdirSync(OUT, { recursive: true });
  fs.writeFileSync(path.join(OUT, today + '.md'), L.join('\n') + '\n');
  fs.writeFileSync(path.join(OUT, 'latest.md'), L.join('\n') + '\n');
  console.log(L.join('\n'));
  // Telegram to the owner (optional): secrets TG_BOT_TOKEN + TG_CHAT_ID; plain short text, link to the full page
  if (process.env.TG_BOT_TOKEN && process.env.TG_CHAT_ID) {
    const top = order.flatMap((k) => n.by[k].slice(0, 1).map((x) => `• ${x.title.slice(0, 90)}`)).slice(0, 5);
    const msg = [`Пульс рынка — ${today}`, '', 'Новости:', ...(top.length ? top : ['• тихо']), '', `Радар: найдено ${dm.found ?? '—'}.`, u ? `Мы вчера: людей ${u.last.people}, корзина ${u.last.cart}, заказов ${u.last.orders}.` : '', '', 'Сегодня:', ...todo(n, dm, u, comp).map((x, i) => `${i + 1}. ${x}`), '', `Полностью: https://github.com/${process.env.GITHUB_REPOSITORY || 'solidsoundb-hash/solid-sound-site'}/blob/main/reports/pulse/${today}.md`].filter((x) => x !== '').join('\n');
    const r = await fetch(`https://api.telegram.org/bot${process.env.TG_BOT_TOKEN}/sendMessage`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ chat_id: process.env.TG_CHAT_ID, text: msg.slice(0, 4000), disable_web_page_preview: true }) }).catch((e) => ({ ok: false, status: e.message }));
    console.log('Telegram: ' + (r.ok ? 'отправлено' : 'не отправлено ' + r.status));
  }
}
main().catch((e) => { console.error(e); process.exit(1); });
