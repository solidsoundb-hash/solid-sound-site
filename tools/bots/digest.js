// DIGEST (Аналитик, 01.12.2026; «Задачи», владелец утвердил цепочку: чужой ролик → выжимка → наша тема → наш рилс).
// Каждое утро — выжимки 3–5 самых сильных свежих роликов ниши (музыка, продакшн, диджеинг; RU + EN) -> раздел «## Выжимки» в reports/analyst/ig-daily.md.
// Шаблон выжимки: хук 0–3 с (дословно + приём) · структура по секундам · приём подачи · чем цепляет · длина. Затем «перевод в нашу тему»:
// 1 тема для артистов/диджеев в формате эталона «Why labels ignore your demo — 3 mistakes» (заголовок, 3 пункта, FOLLOW • LIKE • SAVE, хук по приёму оригинала).
// Ничего не копируем — только структуру и приём.
// Источники: 1) ссылки владельца из .github/refs.txt — первыми (Instagram, который API не отдаёт, разбирает Комбайн на ПК → docs/marketing/refs/<id>.md —
// подхватываем как готовую выжимку); 2) YouTube Shorts (YouTube Data API, YOUTUBE_KEY); 3) Instagram — сильные ролики из ig-watch (Graph API, IG_TOKEN).
// Текст и кадры: tools/bots/digest/transcribe.py — речь (субтитры или faster-whisper), кадры ffmpeg 1 в 2 с + текст на экране (tesseract), склейки.
// Кадры в репо не кладём (tmp/). Если YouTube не пустил сервер GitHub — НЕ обходим: выжимка по названию, описанию и цифрам.
// По пятницам (или MODE=week) — 5 лучших тем недели -> reports/analyst/topics-week.md, для выбора владельцем. Без платных API.
// Шаги: `node digest.js collect` -> tmp/digest-queue.json; `python3 tools/bots/digest/transcribe.py`; `node digest.js render`.
'use strict';
const fs = require('fs');
const path = require('path');
const { BANK } = require('./ig-watch.js');
const { classify, TOPICS } = require('./question-watch.js');

const DAY = 864e5;
const YT_Q = [
  ['music producer tips', 'en'], ['techno production', 'en'], ['ableton tips', 'en'], ['dj tips', 'en'],
  ['record label demo', 'en'], ['music industry advice', 'en'], ['битмейкинг', 'ru'], ['диджей советы', 'ru'],
];
// Ролик без темы артистов (обычно совет по звуку) -> ближайшие наши темы по очереди.
const TOPIC_ORDER = ['first', 'mixhire', 'promo', 'release', 'djset', 'label'];
// Хуки «по приёму оригинала» для наших тем (свои слова, по-английски — для клиентов).
const HOOKS = {
  label:   { q: 'Label never answered your demo?', ab: 'Demo A got signed. Demo B got deleted.', stop: 'Stop sending demos like this.', noun: 'demos' },
  release: { q: 'Your release got 200 streams?', ab: 'Same track. 200 vs 20 000 streams.', stop: 'Stop releasing on a random day.', noun: 'releases' },
  promo:   { q: 'Your reels stuck at 300 views?', ab: 'Same track. 300 vs 30 000 views.', stop: 'Stop posting your cover art.', noun: 'music promo' },
  booking: { q: 'Promoters never call you back?', ab: 'Booked DJ vs ignored DJ — the difference.', stop: 'Stop asking promoters for gigs.', noun: 'bookings' },
  first:   { q: 'Your tracks never get finished?', ab: 'Loop vs finished track — one habit.', stop: 'Stop looping 8 bars all night.', noun: 'your first track' },
  money:   { q: 'Streams don’t pay your rent?', ab: '1 000 000 streams vs 1 gig — who earns more?', stop: 'Stop waiting for streaming money.', noun: 'music money' },
  scam:    { q: 'Got a “label deal” in your DMs?', ab: 'Real label vs fake label — spot it.', stop: 'Stop paying to release.', noun: 'label contracts' },
  djprod:  { q: 'DJ but no tracks of your own?', ab: 'DJ with own tracks vs without — who gets booked?', stop: 'Stop playing only other people’s tracks.', noun: 'DJs who produce' },
  djset:   { q: 'Your mixes sound amateur?', ab: 'Amateur blend vs pro blend.', stop: 'Stop blending two full tracks.', noun: 'DJ mixes' },
  mixhire: { q: 'Label said “not ready”?', ab: 'Rough mix vs label-ready mix.', stop: 'Stop sending unmixed tracks.', noun: 'label-ready mixes' },
};

// --- чистые функции (экзамен: tools/bots/digest/exam.js) ---
const isoDur = (s) => { const m = String(s || '').match(/^PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?$/); return m ? (+m[1] || 0) * 3600 + (+m[2] || 0) * 60 + (+m[3] || 0) : 0; };
const ytId = (u) => (String(u || '').match(/(?:youtube\.com\/(?:shorts\/|watch\?v=|embed\/)|youtu\.be\/)([\w-]{11})/) || [])[1] || null;
const igLinkOf = (u) => (String(u || '').match(/^https:\/\/(?:www\.)?instagram\.com\/(?:reel|p|tv)\/[\w-]+\/?/) || [])[0] || null;
function parseRefs(text) {
  return String(text || '').split('\n').map(l => l.trim()).filter(l => l && !l.startsWith('#'))
    .map(l => (l.match(/https?:\/\/\S+/) || [])[0]).filter(Boolean)
    .map(u => ytId(u) ? { kind: 'yt', id: ytId(u), url: u } : igLinkOf(u) ? { kind: 'ig', url: igLinkOf(u) } : null).filter(Boolean);
}
// Сила ролика YouTube: просмотры в сутки с момента публикации (не меньше 6 часов, чтобы свежие не взлетали случайно).
const perDay = (views, published, now = Date.now()) => Math.round((views || 0) / Math.max((now - Date.parse(published)) / DAY, 0.25));
function parseVtt(vtt) {
  const out = []; const ts = (t) => { const p = t.split(':').map(Number); return p.length === 3 ? p[0] * 3600 + p[1] * 60 + p[2] : p[0] * 60 + p[1]; };
  for (const block of String(vtt || '').split(/\r?\n\r?\n/)) {
    const m = block.match(/(\d[\d:.]+)\s+-->\s+(\d[\d:.]+)[^\n]*\n([\s\S]+)/);
    if (!m) continue;
    const t = m[3].replace(/<[^>]+>/g, '').replace(/\s+/g, ' ').trim();
    if (!t) continue;
    const prev = out[out.length - 1];
    if (prev && (t === prev.t || prev.t.endsWith(t))) continue; // авто-субтитры YouTube повторяют строки
    if (prev && t.startsWith(prev.t)) { prev.t = t; prev.e = ts(m[2]); continue; }
    out.push({ s: ts(m[1]), e: ts(m[2]), t });
  }
  return out;
}
const words = (s, n) => String(s || '').replace(/\s+/g, ' ').trim().split(' ').slice(0, n).join(' ');
// Структура по секундам: 0–3 с (хук), дальше окна по 5 с: речь + текст на экране (кадр раз в 2 с).
function structure(segs, frames, dur) {
  segs = segs || []; frames = frames || [];
  const end = Math.max(dur || 0, ...segs.map(s => s.e || 0), ...frames.map(f => f.s || 0));
  if (!end) return [];
  const wins = [[0, 3]]; for (let a = 3; a < end; a += 5) wins.push([a, Math.min(a + 5, Math.ceil(end))]);
  return wins.map(([a, b]) => ({ a, b,
    say: words(segs.filter(s => s.s >= a && s.s < b).map(s => s.t).join(' '), 12),
    screen: words([...new Set(frames.filter(f => f.s >= a && f.s < b && f.text).map(f => f.text))].join(' / '), 10) })).filter(w => w.say || w.screen);
}
const hookWords = (segs, frames) => ({ say: words((segs || []).filter(s => s.s < 3).map(s => s.t).join(' '), 14) || null,
  screen: words([...new Set((frames || []).filter(f => f.s < 3 && f.text).map(f => f.text))].join(' / '), 10) || null });
// Приём крючка — по названию / первым словам.
function hookType(text) {
  const t = String(text || '');
  const out = [];
  if (/\bvs\.?\b|против|\$\d+.{0,12}\$\d+|cheap.{0,15}expensive|before.{0,10}after|до и после/i.test(t)) out.push('сравнение A/B');
  if (/(^|\s)\d{1,2}\s+(tips?|mistakes?|rules?|ways?|things?|steps?|tricks?|signs?|reasons?|ошиб|совет|правил|способ|шаг)/i.test(t)) out.push('число в заголовке');
  if (/\?/.test(t)) out.push('вопрос о боли');
  if (/\b(stop|don'?t|never|avoid|wrong|mistake)|не делай|хватит|ошибк/i.test(t)) out.push('запрет / ошибка');
  if (/\bpov\b/i.test(t)) out.push('POV');
  if (/\bhow (to|i)\b|как сделать|как я/i.test(t)) out.push('«как сделать»');
  if (/\b(like|style of|in the style)\b|-style\b|в стиле/i.test(t)) out.push('стиль известного артиста');
  if (/\bsecret|nobody tells|никто не|секрет/i.test(t)) out.push('«секрет»');
  return out.length ? out : ['показ результата без слов'];
}
// Приём подачи: голос / текст на экране / темп склеек / без слов.
function delivery(c) {
  const r = [];
  const speech = (c.segs || []).length > 0, screen = (c.frames || []).some(f => f.text);
  if (speech && screen) r.push('голос + текст на экране'); else if (speech) r.push('только голос'); else if (screen) r.push('текст на экране, без голоса');
  else if (c.frames && c.frames.length) r.push('без слов: картинка и звук');
  if (speech && c.dur) { const w = c.segs.map(x => x.t).join(' ').split(/\s+/).filter(Boolean).length; r.push(`темп речи ${(w / c.dur).toFixed(1)} слов/с`); }
  if (c.cuts != null && c.dur) r.push(c.cuts ? `склейка в среднем каждые ${(c.dur / (c.cuts + 1)).toFixed(1)} с` : 'один план без склеек');
  return r.length ? r.join('; ') : 'нет кадров — по названию и описанию';
}
function why(c) {
  const r = [`крючок: ${hookType(c.title + ' ' + (c.hookText || '')).join(', ')}`];
  if (c.dur && c.dur <= 30) r.push('короткий — досматривают до конца');
  if (c.likes && c.comments / c.likes >= 0.05) r.push('много комментариев на лайк — зовёт спорить или ответить');
  if (c.perDay) r.push(`${c.perDay.toLocaleString('ru-RU')} просмотров в сутки`);
  if (c.power) r.push(`×${c.power} к обычным роликам автора`);
  return r.join('; ');
}
// Хук для нас по приёму оригинала.
function ourHook(type, id, title) {
  const h = HOOKS[id] || HOOKS.first;
  if (type === 'сравнение A/B') return h.ab;
  if (type === 'запрет / ошибка') return h.stop;
  if (type === 'число в заголовке') return `${title.split(' — ')[1] || '3 rules'} behind ${h.noun}.`;
  if (type === 'POV') return `POV: ${h.q.replace(/\?$/, '')}.`;
  if (type === '«секрет»') return `Nobody tells you this about ${h.noun}.`;
  return h.q;
}
// «Перевод в нашу тему»: тема ролика -> наша тема из банка (формат эталона), хук — по приёму оригинала, слова — наши.
function ours(c, used = {}, i = 0) {
  const ids = classify(`${c.title} ${c.text || ''}`).filter(id => BANK[id]);
  const id = ids[0] || TOPIC_ORDER[i % TOPIC_ORDER.length];
  const pick = BANK[id].find(x => !used[x.t]) || BANK[id][0];
  used[pick.t] = 1;
  const type = hookType(c.title + ' ' + (c.hookText || ''))[0];
  return { id, name: (TOPICS.find(x => x[0] === id) || [])[1] || id, t: pick.t, p: pick.p, type, hook: ourHook(type, id, pick.t) };
}
// Ответ локальной модели (tools/bots/digest/llm.py) — проверяем строго; плохой ответ -> правила.
const TECH_RU = { question: 'вопрос о боли', number: 'число в заголовке', comparison: 'сравнение A/B', warning: 'запрет / ошибка', pov: 'POV', secret: '«секрет»', how_to: '«как сделать»', result_first: 'сначала результат', artist_style: 'стиль известного артиста' };
const WHY_RU = { short: 'короткий', fast_cuts: 'быстрые склейки', text_on_screen: 'текст на экране — понятно без звука', pain_point: 'бьёт в боль зрителя', curiosity_gap: 'интрига — хочется досмотреть', before_after: 'видно «до/после»', practical_value: 'практическая польза — сохраняют', controversy: 'спорно — пишут комментарии', big_numbers: 'большие цифры' };
function llmReject(j, c) {
  if (!j) return 'нет ответа';
  if (j.error) return 'ошибка: ' + j.error;
  const str = (x, a, b) => typeof x === 'string' && x.trim().length >= a && x.trim().length <= b;
  if (j.topic_id && !BANK[j.topic_id]) return 'тема не из нашего списка';
  if (!str(j.title, 10, 120)) return 'заголовок пустой или длинный';
  if (!str(j.hook, 5, 120)) return 'хук пустой или длинный';
  if (!Array.isArray(j.points) || j.points.length !== 3 || !j.points.every(x => str(x, 3, 80))) return 'не 3 коротких пункта';
  const all = [j.title, j.hook, ...j.points].join(' ');
  if (/template|шаблон/i.test(all)) return 'слово template';
  if (/[$€£]\s?\d|\d\s?[$€£]/.test(all)) return 'цена';
  if (/[а-яё]/i.test(all)) return 'тема не по-английски';
  const w = (x) => new Set(String(x || '').toLowerCase().match(/[a-zа-яё0-9']{3,}/g) || []);
  const a = w(j.title), b = w(c.title); const same = [...a].filter(x => b.has(x)).length;
  if (a.size && same / a.size > 0.6) return 'копия заголовка оригинала';
  const orig = w(`${c.title} ${c.desc || ''} ${c.text || ''}`);
  const STOP = new Set(['the', 'your', 'you', 'and', 'for', 'with', 'this', 'that', 'not', 'too', 'are', 'why', 'how', 'mistakes', 'mistake', 'track', 'tracks', 'music']);
  if (j.points.some(x => { const pw = [...w(x)].filter(y => !STOP.has(y)); return pw.length && pw.filter(y => orig.has(y)).length / pw.length >= 0.5; })) return 'пункты похожи на оригинал';
  return null;
}
function fromLlm(j, c) {
  if (llmReject(j, c)) return null;
  const why = (Array.isArray(j.why) ? j.why : []).map(x => WHY_RU[x]).filter(Boolean);
  // Приём: правила по тексту надёжнее модели; модель — только если правила ничего не нашли. Причины — только подтверждённые фактами.
  const rule = hookType(`${c.title} ${c.hookText || ''}`)[0];
  const screen = (c.frames || []).some(f => f.text);
  const ok = (x) => !((x === 'text_on_screen' && !screen) || (x === 'fast_cuts' && !(c.cuts && c.dur && c.dur / (c.cuts + 1) <= 3)) || (x === 'short' && !(c.dur && c.dur <= 30)) || (x === 'big_numbers' && !/\d/.test(c.title || '')));
  const why2 = (Array.isArray(j.why) ? j.why : []).filter(ok).map(x => WHY_RU[x]).filter(Boolean);
  return { id: j.topic_id, t: j.title.trim(), p: j.points.map(x => x.trim()), hook: j.hook.trim(),
    technique: rule !== 'показ результата без слов' ? rule : (TECH_RU[j.technique] || null), why: why2.length ? why2.join(', ') : null };
}
const strong = (c) => (c.perDay || 0) >= 100000 || (c.power || 0) >= 5;
// Очки темы для списка недели: ссылка владельца > сила ролика.
const topicScore = (c) => (c.ref ? 100 : 0) + (c.perDay ? Math.log10(c.perDay + 1) * 10 : 0) + (c.power ? c.power * 5 : 0);
function weekTop(list, today, n = 5) {
  const seen = new Set();
  return (list || []).filter(x => Date.parse(today) - Date.parse(x.date) < 7 * DAY).sort((a, b) => b.score - a.score)
    .filter(x => !seen.has(x.t) && seen.add(x.t)).slice(0, n);
}

if (require.main !== module) { module.exports = { isoDur, ytId, parseRefs, perDay, parseVtt, structure, hookWords, hookType, delivery, why, ourHook, ours, strong, topicScore, weekTop, fromLlm, llmReject, HOOKS }; return; }

// --- запуск ---
const ROOT = path.join(__dirname, '..', '..');
const TMP = path.join(ROOT, 'tmp');
const MODE = process.env.MODE || 'run';
const TEST = MODE === 'probe' || MODE === 'llmtest'; // llmtest: проверка цепочки с локальной моделью на одном учебном ролике, итог в ig-probe.md
const OUT = path.join(ROOT, 'reports', 'analyst', TEST ? 'ig-probe.md' : 'ig-daily.md');
const HIST = path.join(ROOT, 'reports', 'analyst', 'digest-history.json');
const REFS_DIR = path.join(ROOT, 'docs', 'marketing', 'refs');
const step = process.argv[2] || 'collect';
const K = process.env.YOUTUBE_KEY;
const rd = (f, d) => { try { return JSON.parse(fs.readFileSync(f, 'utf8')); } catch { return d; } };
const today = new Date().toISOString().slice(0, 10);
let calls = 0;
async function yt(url) { calls++; const r = await fetch(url + `&key=${K}`); const j = await r.json().catch(() => ({})); if (j.error) throw new Error(`${j.error.code}: ${String(j.error.message || '').slice(0, 100)}`); return j; }

async function collect() {
  fs.mkdirSync(TMP, { recursive: true });
  const hist = rd(HIST, { done: {} });
  const refs = parseRefs(fs.existsSync(path.join(ROOT, '.github', 'refs.txt')) ? fs.readFileSync(path.join(ROOT, '.github', 'refs.txt'), 'utf8') : '')
    .filter(r => !hist.done[r.id || r.url]);
  const notes = []; const cands = [];
  // YouTube: ссылки владельца + поиск Shorts за 3 дня.
  if (K) {
    try {
      const ids = new Set(refs.filter(r => r.kind === 'yt').map(r => r.id));
      const after = new Date(Date.now() - 3 * DAY).toISOString();
      for (const [q, lang] of process.env.MODE === 'probe' ? YT_Q.slice(0, 1) : YT_Q) {
        const s = await yt(`https://www.googleapis.com/youtube/v3/search?part=id&type=video&videoDuration=short&maxResults=10&order=viewCount&publishedAfter=${after}&relevanceLanguage=${lang}&q=${encodeURIComponent(q)}`);
        (s.items || []).forEach(x => x.id && x.id.videoId && ids.add(x.id.videoId));
      }
      const all = [...ids];
      for (let i = 0; i < all.length; i += 50) {
        const v = await yt(`https://www.googleapis.com/youtube/v3/videos?part=snippet,statistics,contentDetails&id=${all.slice(i, i + 50).join(',')}`);
        for (const x of v.items || []) {
          const st = x.statistics || {}, dur = isoDur(x.contentDetails && x.contentDetails.duration);
          const ref = refs.some(r => r.id === x.id);
          if (!ref && (dur > 180 || hist.done[x.id])) continue;
          cands.push({ kind: 'yt', id: x.id, ref, url: `https://www.youtube.com/shorts/${x.id}`, title: x.snippet.title, desc: String(x.snippet.description || '').slice(0, 300),
            author: x.snippet.channelTitle, published: x.snippet.publishedAt, dur, views: +st.viewCount || 0, likes: +st.likeCount || 0, comments: +st.commentCount || 0,
            perDay: perDay(+st.viewCount, x.snippet.publishedAt) });
        }
      }
    } catch (e) { notes.push(`YouTube: ${e.message}`); }
  } else notes.push('YouTube: ⏸ ждёт ключ YOUTUBE_KEY');
  // Instagram: сильные ролики из ig-watch (официальный Graph API отдаёт media_url).
  const ig = rd(path.join(TMP, 'ig-strong.json'), null);
  if (ig === null) notes.push('Instagram: ⏸ ждёт ключ IG_TOKEN (или ig-watch не запускался)');
  for (const m of ig || []) {
    if (!m.link || hist.done[m.link]) continue;
    cands.push({ kind: 'ig', id: m.link.split('/').filter(Boolean).pop(), ref: refs.some(r => r.url === m.link), url: m.link, media_url: m.media_url, title: String(m.caption || '').split('\n')[0].slice(0, 120),
      desc: String(m.caption || '').slice(0, 300), author: m.nick, published: m.date, likes: m.likes || 0, comments: m.comments || 0, power: m.power });
  }
  for (const r of refs.filter(r => r.kind === 'ig' && !cands.some(c => c.url === r.url))) notes.push(`Ссылка владельца ${r.url}: API Instagram её не отдаёт — разбирает Комбайн на ПК → docs/marketing/refs/${r.url.split('/').filter(Boolean).pop()}.md, подхватим автоматически`);
  // 3–5: ссылки владельца первыми, затем 3 лучших YouTube (по просмотрам в сутки) и 2 лучших Instagram (по силе).
  const pick = [
    ...cands.filter(c => c.ref),
    ...cands.filter(c => !c.ref && c.kind === 'yt').sort((a, b) => b.perDay - a.perDay).slice(0, 3),
    ...cands.filter(c => !c.ref && c.kind === 'ig').sort((a, b) => (b.power || 0) - (a.power || 0)).slice(0, 2),
  ].slice(0, 5);
  if (MODE === 'llmtest') pick.splice(0, pick.length, { kind: 'yt', id: 'llmtest0001', ref: false, url: 'https://www.youtube.com/shorts/llmtest0001', title: '3 mistakes that kill your techno drop', desc: 'Stop doing this in your drop. Mistake 1: no tension. Mistake 2: too long. Mistake 3: weak kick.', author: 'учебный пример', published: today, dur: 24, views: 120000, likes: 6000, comments: 400, perDay: 120000 });
  // Нашу тему выбирает робот (тема ролика из вопросов артистов или по очереди) — модель только пишет ролик на неё, так она не копирует оригинал.
  const day = Math.floor(Date.now() / DAY);
  pick.forEach((c, i) => { c.topic = classify(`${c.title} ${c.desc || ''}`).filter(id => BANK[id])[0] || TOPIC_ORDER[(day + i) % TOPIC_ORDER.length]; });
  fs.writeFileSync(path.join(TMP, 'digest-queue.json'), JSON.stringify(pick, null, 1));
  fs.writeFileSync(path.join(TMP, 'digest-notes.json'), JSON.stringify(notes));
  console.log(`digest collect: кандидатов ${cands.length}, в выжимку ${pick.length}, запросов YouTube ${calls}`);
}

function render() {
  const pick = rd(path.join(TMP, 'digest-queue.json'), []);
  const text = rd(path.join(TMP, 'digest-text.json'), {});
  const llm = rd(path.join(TMP, 'digest-llm.json'), {});
  let llmOk = 0;
  const notes = rd(path.join(TMP, 'digest-notes.json'), []);
  const hist = rd(HIST, {});
  hist.done = hist.done || {}; hist.refs = hist.refs || {}; hist.topics = hist.topics || [];
  const used = {}; const L = [];
  const n = (x) => (Number.isFinite(x) ? x.toLocaleString('ru-RU') : '—');
  const hot = [];
  const translate = (o) => [
    `- **Перевод в нашу тему** (${o.name}): **${o.t}**`,
    `  - хук 0–2 с (приём «${o.type}», наши слова): «${o.hook}»`,
    ...o.p.map((x, k) => `  - ${k + 1}) ${x}`),
    '  - концовка: FOLLOW • LIKE • SAVE',
  ];
  L.push('## Выжимки', '', 'Самые сильные свежие ролики ниши, по одному шаблону. Цифры — на дату сбора. Ничего не копируем: берём структуру и приём, тема и слова — наши. Ссылки владельца (`.github/refs.txt`) — первыми.', '');
  // 1) Готовые разборы Комбайна (ролики Instagram, которые API не отдаёт): docs/marketing/refs/<id>.md.
  const refFiles = fs.existsSync(REFS_DIR) ? fs.readdirSync(REFS_DIR).filter(f => /^[\w-]+\.md$/.test(f) && !hist.refs[f]) : [];
  refFiles.forEach((f) => {
    const body = fs.readFileSync(path.join(REFS_DIR, f), 'utf8').replace(/^# .*\n/, '').trim();
    const c = { title: (body.match(/^.*\S.*$/m) || [''])[0], text: body, ref: true };
    const o = ours(c, used, 0);
    L.push(`### 📌 Разбор Комбайна: ${f.replace(/\.md$/, '')} (docs/marketing/refs/${f})`, '', body.split('\n').slice(0, 40).join('\n'), '', ...translate(o), '');
    hist.refs[f] = today;
    hist.topics.push({ date: today, t: o.t, p: o.p, hook: o.hook, src: `разбор Комбайна ${f}`, score: topicScore(c) });
  });
  if (!pick.length && !refFiles.length) L.push('Сегодня роликов для выжимки нет.', '');
  // 2) Ролики YouTube и Instagram, по шаблону.
  pick.forEach((c, i) => {
    const tx = text[c.id] || {};
    c.segs = tx.vtt ? parseVtt(fs.existsSync(tx.vtt) ? fs.readFileSync(tx.vtt, 'utf8') : '') : (tx.segments || []);
    c.frames = tx.frames || []; c.cuts = tx.cuts; c.dur = c.dur || tx.dur;
    c.text = c.segs.map(s => s.t).join(' ') + ' ' + c.frames.map(f => f.text || '').join(' ');
    const hw = hookWords(c.segs, c.frames);
    c.hookText = [hw.say, hw.screen].filter(Boolean).join(' ');
    let o = ours(c, used, i);
    const m = fromLlm(llm[c.id], c);
    if (m) { llmOk++; m.id = c.topic || m.id; o = { ...o, id: m.id, t: m.t, p: m.p, hook: m.hook, type: m.technique || o.type, name: ((TOPICS.find(x => x[0] === m.id) || [])[1] || m.id) + ', локальная модель' }; }
    if (strong(c)) hot.push(c);
    L.push(`### ${i + 1}. ${c.ref ? '📌 ссылка владельца · ' : ''}${strong(c) ? '🔥 ' : ''}[${String(c.title || 'ролик').replace(/[[\]]/g, '')}](${c.url})`);
    L.push(`- **Где / кто / цифры на ${today}:** ${c.kind === 'yt' ? 'YouTube Shorts' : 'Instagram'} · ${c.author || '—'} · опубликован ${String(c.published || '').slice(0, 10)} · ${c.kind === 'yt' ? `просмотры ${n(c.views)} (${n(c.perDay)} в сутки) · ` : ''}лайки ${n(c.likes)} · комментарии ${n(c.comments)}${c.power ? ` · ×${c.power} к обычным роликам автора` : ''}`);
    const hk = hw.say || hw.screen ? [hw.say && `говорит «${hw.say}»`, hw.screen && `на экране «${hw.screen}»`].filter(Boolean).join(', ') : `нет текста — по названию «${words(c.title, 14)}»`;
    L.push(`- **Хук (0–3 с):** ${hk}. Приём: ${m && m.technique ? m.technique : hookType(c.title + ' ' + c.hookText).join(', ')}.`);
    const st = structure(c.segs, c.frames, c.dur);
    if (st.length) { L.push('- **Структура по секундам:**'); st.forEach(w => L.push(`  - ${w.a}–${w.b} с: ${[w.say && `«${w.say}…»`, w.screen && `экран: «${w.screen}»`].filter(Boolean).join(' · ')}`)); }
    else L.push(`- **Структура по секундам:** нет текста и кадров (${tx.note || 'распознавание не запускалось'}) — по описанию: ${words(c.desc || '—', 25)}`);
    L.push(`- **Приём подачи:** ${delivery(c)}.`);
    L.push(`- **Чем цепляет:** ${m && m.why ? `${m.why.replace(/\.$/, '')} (факты: ${why(c)})` : why(c)}.`);
    L.push(`- **Длина:** ${c.dur ? `${Math.round(c.dur)} с` : 'нет данных'}.`);
    L.push(...translate(o));
    if (!m && llm[c.id]) L.push(`  - _ответ локальной модели не прошёл проверку (${llmReject(llm[c.id], c)}) — тема по правилам_`);
    if (TEST && llm[c.id]) L.push('  - ответ модели (проверка): `' + JSON.stringify(llm[c.id]).replace(/`/g, "'").slice(0, 900) + '`');
    L.push('');
    hist.done[c.kind === 'yt' ? c.id : c.url] = today;
    hist.topics.push({ date: today, t: o.t, p: o.p, hook: o.hook, src: c.url, score: topicScore(c) });
  });
  if (hot.length) L.push(`**Для владельца (очень сильная тема):** ${hot.map(c => c.title).join('; ')}. Иначе — только в субботней сводке.`, '');
  if (pick.length) L.push(`_Смысл (приём, чем цепляет, наша тема): локальная модель Qwen2.5-3B в GitHub Actions — ${llmOk} из ${pick.length}; остальное — правила робота. Claude не тратится._`, '');
  if (notes.length) L.push('_Источники: ' + notes.join(' · ') + '._', '');
  for (const [k, d] of Object.entries(hist.done)) if (Date.parse(today) - Date.parse(d) > 60 * DAY) delete hist.done[k];
  hist.topics = hist.topics.filter(x => Date.parse(today) - Date.parse(x.date) < 30 * DAY);
  if (!TEST) fs.writeFileSync(HIST, JSON.stringify(hist, null, 1));
  const prev = fs.existsSync(OUT) ? fs.readFileSync(OUT, 'utf8') : `# Instagram и YouTube: сильные ролики — ${today}\n\n`;
  const bodyAll = prev.replace(/\n## Выжимки[\s\S]*?(?=\n## |\n_Запросов|$)/, '\n');
  const at = bodyAll.indexOf('\n## Новые сильные ролики') >= 0 ? bodyAll.indexOf('\n## Новые сильные ролики') : bodyAll.indexOf('\n## Ролики блогеров');
  const block = '\n' + L.join('\n');
  fs.writeFileSync(OUT, at >= 0 ? bodyAll.slice(0, at) + block + bodyAll.slice(at) : bodyAll.trimEnd() + '\n' + block + '\n');
  // 3) Пятница (или MODE=week): 5 лучших тем недели — для выбора владельцем.
  if (new Date().getUTCDay() === 5 || MODE === 'week') {
    const top = weekTop(hist.topics, today);
    const W = [`# 5 тем недели для наших рилсов — ${today}`, '', 'Аналитик, автоматически из выжимок недели (чужой ролик → выжимка → наша тема). Владельцу — выбрать 1–2: дальше экспликация → раскадровка → сценарий → Комбайн (docs/team/content-pipeline.md).', ''];
    if (!top.length) W.push('На этой неделе выжимок не было (ждут ключи YOUTUBE_KEY и IG_TOKEN или ссылки в .github/refs.txt).');
    top.forEach((x, k) => W.push(`${k + 1}. **${x.t}**`, `   - хук: «${x.hook}»`, `   - ${x.p.join(' · ')} · FOLLOW • LIKE • SAVE`, `   - откуда: ${x.src} (${x.date})`, ''));
    fs.writeFileSync(path.join(ROOT, 'reports', 'analyst', 'topics-week.md'), W.join('\n') + '\n');
  }
  console.log(`digest render: выжимок ${pick.length}, разборов Комбайна ${refFiles.length}, 🔥 ${hot.length}`);
}

(step === 'render' ? Promise.resolve(render()) : collect()).catch(e => { console.error(e); process.exit(1); });
