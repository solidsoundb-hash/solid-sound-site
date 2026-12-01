// DIGEST (Аналитик, 01.12.2026; «Задачи», владелец одобрил). Каждое утро — выжимки 3–5 самых сильных свежих роликов ниши
// (музыка, продакшн, диджеинг; RU + EN) -> раздел «## Выжимки» в reports/analyst/ig-daily.md.
// Выжимка: ссылка; реальные цифры с датой сбора; крючок первых 2 с; структура по секундам; почему зашло; «как сделать у нас»
// (тема в формате эталона «Why labels ignore your demo — 3 mistakes», структура как у «3 MIC RULES»). Текст и кадры НЕ копируем — только приём.
// Источники: 1) ссылки владельца из .github/refs.txt — первыми; 2) YouTube Shorts (YouTube Data API, секрет YOUTUBE_KEY);
// 3) Instagram — сильные ролики из ig-watch (tmp/ig-strong.json, Graph API, секрет IG_TOKEN).
// Текст ролика: субтитры YouTube или распознавание речи (tools/bots/digest/transcribe.py, faster-whisper) — если сервер GitHub не пустили, НЕ обходим:
// выжимка по названию, описанию и цифрам.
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
// Структура по секундам: 0–2 с (крючок), дальше окна по 5 с; текст своими словами не пересказываем — даём первые слова окна.
function structure(segs, dur) {
  if (!segs || !segs.length) return [];
  const end = Math.max(dur || 0, segs[segs.length - 1].e || 0);
  const wins = [[0, 2]]; for (let a = 2; a < end; a += 5) wins.push([a, Math.min(a + 5, Math.ceil(end))]);
  return wins.map(([a, b]) => ({ a, b, t: segs.filter(s => s.s >= a && s.s < b).map(s => s.t).join(' ').split(' ').slice(0, 9).join(' ') })).filter(w => w.t);
}
const firstWords = (segs, title) => { const t = (segs || []).filter(s => s.s < 2).map(s => s.t).join(' ').trim(); return t ? t.split(' ').slice(0, 10).join(' ') : null; };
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
function why(c) {
  const r = [`крючок: ${hookType(c.title + ' ' + (c.hook || '')).join(', ')}`];
  if (c.dur && c.dur <= 30) r.push(`короткий (${c.dur} с) — досматривают до конца`);
  else if (c.dur) r.push(`${c.dur} с`);
  if (c.likes && c.comments / c.likes >= 0.05) r.push('много комментариев на лайк — зовёт спорить или ответить');
  if (c.perDay) r.push(`${c.perDay.toLocaleString('ru-RU')} просмотров в сутки`);
  if (c.power) r.push(`×${c.power} к обычным роликам автора`);
  return r.join('; ');
}
// «Как сделать у нас»: тема ролика -> наша тема из банка (формат эталона), приём крючка — их, текст — наш.
function ours(c, used = {}, i = 0) {
  const ids = classify(`${c.title} ${c.text || ''}`).filter(id => BANK[id]);
  const id = ids[0] || TOPIC_ORDER[i % TOPIC_ORDER.length];
  const pick = BANK[id].find(x => !used[x.t]) || BANK[id][0];
  used[pick.t] = 1;
  return { id, name: (TOPICS.find(x => x[0] === id) || [])[1] || id, t: pick.t, p: pick.p, hook: hookType(c.title + ' ' + (c.hook || ''))[0] };
}
const strong = (c) => (c.perDay || 0) >= 100000 || (c.power || 0) >= 5;

if (require.main !== module) { module.exports = { isoDur, ytId, parseRefs, perDay, parseVtt, structure, firstWords, hookType, why, ours, strong }; return; }

// --- запуск ---
const ROOT = path.join(__dirname, '..', '..');
const TMP = path.join(ROOT, 'tmp');
const OUT = path.join(ROOT, 'reports', 'analyst', process.env.MODE === 'probe' ? 'ig-probe.md' : 'ig-daily.md');
const HIST = path.join(ROOT, 'reports', 'analyst', 'digest-history.json');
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
  for (const r of refs.filter(r => r.kind === 'ig' && !cands.some(c => c.url === r.url))) notes.push(`Ссылка владельца ${r.url}: Instagram по API отдаёт только ролики бизнес-аккаунтов из нашего списка — добавьте автора в tools/bots/ig-watch.json`);
  // 3–5: ссылки владельца первыми, затем 3 лучших YouTube (по просмотрам в сутки) и 2 лучших Instagram (по силе).
  const pick = [
    ...cands.filter(c => c.ref),
    ...cands.filter(c => !c.ref && c.kind === 'yt').sort((a, b) => b.perDay - a.perDay).slice(0, 3),
    ...cands.filter(c => !c.ref && c.kind === 'ig').sort((a, b) => (b.power || 0) - (a.power || 0)).slice(0, 2),
  ].slice(0, 5);
  fs.writeFileSync(path.join(TMP, 'digest-queue.json'), JSON.stringify(pick, null, 1));
  fs.writeFileSync(path.join(TMP, 'digest-notes.json'), JSON.stringify(notes));
  console.log(`digest collect: кандидатов ${cands.length}, в выжимку ${pick.length}, запросов YouTube ${calls}`);
}

function render() {
  const pick = rd(path.join(TMP, 'digest-queue.json'), []);
  const text = rd(path.join(TMP, 'digest-text.json'), {});
  const notes = rd(path.join(TMP, 'digest-notes.json'), []);
  const hist = rd(HIST, { done: {} });
  const used = {}; const L = [];
  const n = (x) => (Number.isFinite(x) ? x.toLocaleString('ru-RU') : '—');
  const hot = [];
  L.push('## Выжимки', '', 'Самые сильные свежие ролики ниши. Цифры — на дату сбора. Текст, кадры и фразы не копируем: берём структуру и приём. Ссылки владельца (`.github/refs.txt`) разбираются первыми.', '');
  if (!pick.length) L.push('Сегодня роликов для выжимки нет.', '');
  pick.forEach((c, i) => {
    const tx = text[c.id] || {};
    const segs = tx.vtt ? parseVtt(fs.existsSync(tx.vtt) ? fs.readFileSync(tx.vtt, 'utf8') : '') : (tx.segments || []);
    c.text = segs.map(s => s.t).join(' ');
    c.hook = firstWords(segs);
    const o = ours(c, used, i);
    if (strong(c)) hot.push(c);
    L.push(`### ${i + 1}. ${c.ref ? '📌 ссылка владельца · ' : ''}${strong(c) ? '🔥 ' : ''}[${String(c.title || 'ролик').replace(/[[\]]/g, '')}](${c.url})`);
    L.push(`- **Где / кто:** ${c.kind === 'yt' ? 'YouTube Shorts' : 'Instagram'} · ${c.author || '—'} · опубликован ${String(c.published || '').slice(0, 10)}${c.dur ? ` · ${c.dur} с` : ''}`);
    L.push(`- **Цифры на ${today}:** ${c.kind === 'yt' ? `просмотры ${n(c.views)} (${n(c.perDay)} в сутки) · ` : ''}лайки ${n(c.likes)} · комментарии ${n(c.comments)}${c.power ? ` · ×${c.power} к обычным роликам автора` : ''}`);
    L.push(`- **Крючок первых 2 с:** ${c.hook ? `«${c.hook}»` : `нет текста — по названию: «${String(c.title || '').slice(0, 90)}»`} (приём: ${hookType(c.title + ' ' + (c.hook || '')).join(', ')})`);
    const st = structure(segs, c.dur);
    if (st.length) { L.push('- **Структура по секундам:**'); st.forEach(w => L.push(`  - ${w.a}–${w.b} с: ${w.t}…`)); }
    else L.push(`- **Структура по секундам:** нет текста (${tx.note || 'субтитров нет, распознавание не запускалось'}) — по описанию: ${String(c.desc || '—').replace(/\s+/g, ' ').slice(0, 160)}`);
    L.push(`- **Почему зашло:** ${why(c)}.`);
    L.push(`- **Как сделать у нас** (${o.name}): **${o.t}** — ${o.p.join(' · ')}. Приём крючка — «${o.hook}», своими словами. Структура как у «3 MIC RULES»: хук-вопрос 0–2 с → «3» → правило 01–03 с метрами «до/после» → чек-лист → FOLLOW • LIKE • SAVE.`, '');
    hist.done[c.kind === 'yt' ? c.id : c.url] = today;
  });
  if (hot.length) L.push(`**Для владельца (очень сильная тема):** ${hot.map(c => c.title).join('; ')}. Иначе — только в субботней сводке.`, '');
  if (notes.length) L.push('_Источники: ' + notes.join(' · ') + '._', '');
  for (const [k, d] of Object.entries(hist.done)) if (Date.parse(today) - Date.parse(d) > 60 * DAY) delete hist.done[k];
  fs.writeFileSync(HIST, JSON.stringify(hist, null, 1));
  const prev = fs.existsSync(OUT) ? fs.readFileSync(OUT, 'utf8') : `# Instagram и YouTube: сильные ролики — ${today}\n\n`;
  const body = prev.replace(/\n## Выжимки[\s\S]*?(?=\n## |\n_Запросов|$)/, '\n');
  const at = body.indexOf('\n## Новые сильные ролики') >= 0 ? body.indexOf('\n## Новые сильные ролики') : body.indexOf('\n## Ролики блогеров');
  const block = '\n' + L.join('\n');
  fs.writeFileSync(OUT, at >= 0 ? body.slice(0, at) + block + body.slice(at) : body.trimEnd() + '\n' + block + '\n');
  console.log(`digest render: выжимок ${pick.length}, 🔥 ${hot.length}`);
}

(step === 'render' ? Promise.resolve(render()) : collect()).catch(e => { console.error(e); process.exit(1); });
