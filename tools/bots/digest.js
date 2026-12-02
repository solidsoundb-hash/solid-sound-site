// DIGEST (Аналитик, 01.12.2026; поправка владельца через «Задачи», 01.12: LLM в роботе не нужна).
// Робот делает ТОЛЬКО механику, чистым кодом, без моделей и без выводов: по каждому сильному свежему ролику ниши
// сырой отчёт reports/analyst/raw/<id>.md (до 40 строк): цифры, длина, темп речи, склейки, хук 0–3 с, речь с таймкодами, текст на экране.
// Приём, «чем цепляет» и наши темы пишет «Задачи» (Claude) по этим отчётам, когда нужно.
// Источники: 1) ссылки владельца из .github/refs.txt — первыми (Instagram, который API не отдаёт, разбирает Комбайн на ПК → docs/marketing/refs/<id>.md);
// 2) YouTube Shorts (YouTube Data API, YOUTUBE_KEY); 3) Instagram — сильные ролики из ig-watch (Graph API, IG_TOKEN).
// Речь: субтитры или faster-whisper small (CPU); кадры ffmpeg 1 в 2 с + tesseract; склейки ffmpeg scene — tools/bots/digest/transcribe.py.
// Кадры в репо не кладём (tmp/). Если YouTube не пустил сервер GitHub — НЕ обходим: отчёт по цифрам и описанию. Без платных API.
// Шаги: `node digest.js collect` -> tmp/digest-queue.json; `python3 tools/bots/digest/transcribe.py`; `node digest.js render`.
'use strict';
const fs = require('fs');
const path = require('path');

const DAY = 864e5;
const YT_Q = [
  ['music producer tips', 'en'], ['techno production', 'en'], ['ableton tips', 'en'], ['dj tips', 'en'],
  ['record label demo', 'en'], ['music industry advice', 'en'], ['битмейкинг', 'ru'], ['диджей советы', 'ru'],
];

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
function structure(segs, frames, dur, nw = 12) {
  segs = segs || []; frames = frames || [];
  const end = Math.max(dur || 0, ...segs.map(s => s.e || 0), ...frames.map(f => f.s || 0));
  if (!end) return [];
  const wins = [[0, 3]]; for (let a = 3; a < end; a += 5) wins.push([a, Math.min(a + 5, Math.ceil(end))]);
  return wins.map(([a, b]) => ({ a, b,
    say: words(segs.filter(s => s.s >= a && s.s < b).map(s => s.t).join(' '), nw),
    screen: words([...new Set(frames.filter(f => f.s >= a && f.s < b && f.text).map(f => f.text))].join(' / '), Math.ceil(nw * 0.8)) })).filter(w => w.say || w.screen);
}
const hookWords = (segs, frames) => ({ say: words((segs || []).filter(s => s.s < 3).map(s => s.t).join(' '), 14) || null,
  screen: words([...new Set((frames || []).filter(f => f.s < 3 && f.text).map(f => f.text))].join(' / '), 10) || null });
// Темп и склейки — только числа.
function tempo(c) {
  const r = [];
  const n = (c.segs || []).map(x => x.t).join(' ').split(/\s+/).filter(Boolean).length;
  if (n && c.dur) r.push(`речь ${(n / c.dur).toFixed(1)} слов/с (${n} слов)`); else r.push(c.segs && c.segs.length ? `речь ${n} слов` : 'речи нет или не распознана');
  if (c.cuts != null && c.dur) r.push(`склеек ${c.cuts} (в среднем каждые ${(c.dur / (c.cuts + 1)).toFixed(1)} с)`); else r.push('склейки не считались');
  r.push((c.frames || []).some(f => f.text) ? `текст на экране в ${(c.frames || []).filter(f => f.text).length} из ${(c.frames || []).length} кадров` : ((c.frames || []).length ? 'текста на экране нет' : 'кадров нет'));
  return r.join(' · ');
}
// Сырой отчёт по ролику: только факты, до 40 строк.
function rawReport(c, today, note) {
  const n = (x) => (Number.isFinite(x) ? x.toLocaleString('ru-RU') : '—');
  const hw = hookWords(c.segs, c.frames);
  const L = [
    `# ${String(c.title || 'ролик').replace(/\s+/g, ' ').slice(0, 120)}`, '',
    `- Ссылка: ${c.url}${c.ref ? ' (ссылка владельца)' : ''}`,
    `- Где / кто / дата: ${c.kind === 'yt' ? 'YouTube Shorts' : 'Instagram'} · ${c.author || '—'} · опубликован ${String(c.published || '').slice(0, 10) || '—'}`,
    `- Цифры на ${today}: ${c.kind === 'yt' ? `просмотры ${n(c.views)} (${n(c.perDay)} в сутки) · ` : ''}лайки ${n(c.likes)} · комментарии ${n(c.comments)}${c.power ? ` · ×${c.power} к медиане автора` : ''}`,
    `- Длина: ${c.dur ? `${Math.round(c.dur)} с` : 'нет данных'}`,
    `- Темп: ${tempo(c)}`,
    `- Хук 0–3 с: речь «${hw.say || '—'}» · экран «${hw.screen || '—'}»`,
    `- Текст получен: ${note}`,
  ];
  if (c.desc) L.push(`- Описание: ${words(c.desc, 40)}`);
  L.push('', '## По секундам (речь · текст на экране)');
  const st = structure(c.segs, c.frames, c.dur, 30);
  const room = 40 - L.length;
  if (!st.length) L.push('- нет речи и кадров');
  st.slice(0, room).forEach(w => L.push(`- ${w.a}–${w.b} с: ${[w.say && `«${w.say}»`, w.screen && `экран: «${w.screen}»`].filter(Boolean).join(' · ')}`));
  if (st.length > room) L[L.length - 1] += ` … (ещё ${st.length - room} окон)`;
  return L.slice(0, 40).join('\n') + '\n';
}

if (require.main !== module) { module.exports = { isoDur, ytId, parseRefs, perDay, parseVtt, structure, hookWords, tempo, rawReport }; return; }

// --- запуск ---
const ROOT = path.join(__dirname, '..', '..');
const TMP = path.join(ROOT, 'tmp');
const MODE = process.env.MODE || 'run';
const TEST = MODE === 'probe' || MODE === 'sample'; // sample: учебный ролик без видео — проверка цепочки, итог в ig-probe.md
const OUT = path.join(ROOT, 'reports', 'analyst', TEST ? 'ig-probe.md' : 'ig-daily.md');
const HIST = path.join(ROOT, 'reports', 'analyst', 'digest-history.json');
const RAW = path.join(ROOT, 'reports', 'analyst', 'raw');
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
  if (MODE === 'sample') pick.splice(0, pick.length, { kind: 'yt', id: 'sample00001', ref: false, url: 'https://www.youtube.com/shorts/sample00001', title: '3 mistakes that kill your techno drop', desc: 'Stop doing this in your drop. Mistake 1: no tension. Mistake 2: too long. Mistake 3: weak kick.', author: 'учебный пример', published: today, dur: 24, views: 120000, likes: 6000, comments: 400, perDay: 120000 });
  fs.writeFileSync(path.join(TMP, 'digest-queue.json'), JSON.stringify(pick, null, 1));
  fs.writeFileSync(path.join(TMP, 'digest-notes.json'), JSON.stringify(notes));
  console.log(`digest collect: кандидатов ${cands.length}, в выжимку ${pick.length}, запросов YouTube ${calls}`);
}

function render() {
  const pick = rd(path.join(TMP, 'digest-queue.json'), []);
  const text = rd(path.join(TMP, 'digest-text.json'), {});
  const notes = rd(path.join(TMP, 'digest-notes.json'), []);
  const hist = rd(HIST, {});
  hist.done = hist.done || {}; hist.refs = hist.refs || {}; delete hist.topics;
  const n = (x) => (Number.isFinite(x) ? x.toLocaleString('ru-RU') : '—');
  const L = ['## Сырые отчёты роликов', '', 'Робот, без выводов: цифры, длина, темп, склейки, хук 0–3 с, речь и текст на экране по секундам. Приём и наши темы пишет «Задачи» по этим отчётам.', ''];
  // Разборы Комбайна (Instagram, который API не отдаёт) — уже лежат в docs/marketing/refs/, просто отмечаем новые.
  const refFiles = fs.existsSync(REFS_DIR) ? fs.readdirSync(REFS_DIR).filter(f => /^[\w-]+\.md$/.test(f) && !hist.refs[f]) : [];
  refFiles.forEach((f) => { L.push(`- 📌 разбор Комбайна: docs/marketing/refs/${f}`); hist.refs[f] = today; });
  if (!pick.length && !refFiles.length) L.push('Сегодня роликов нет.');
  fs.mkdirSync(RAW, { recursive: true });
  pick.forEach((c) => {
    const tx = text[c.id] || {};
    c.segs = tx.vtt ? parseVtt(fs.existsSync(tx.vtt) ? fs.readFileSync(tx.vtt, 'utf8') : '') : (tx.segments || []);
    c.frames = tx.frames || []; c.cuts = tx.cuts; c.dur = c.dur || tx.dur;
    const note = tx.note || (tx.vtt ? 'субтитры YouTube' : (tx.segments ? 'речь — faster-whisper small' : 'распознавание не запускалось')) + (c.frames.length ? `; кадры 1 в 2 с + tesseract (${c.frames.length})` : '');
    const file = `${String(c.id).replace(/[^\w-]/g, '')}.md`;
    fs.writeFileSync(path.join(RAW, file), rawReport(c, today, note));
    L.push(`- ${c.ref ? '📌 ' : ''}[${String(c.title || 'ролик').replace(/[[\]]/g, '').slice(0, 90)}](raw/${file}) · ${c.kind === 'yt' ? `${n(c.perDay)} просмотров в сутки` : `×${c.power || '—'} к медиане автора`} · ${c.dur ? Math.round(c.dur) + ' с' : '—'}`);
    if (!TEST) hist.done[c.kind === 'yt' ? c.id : c.url] = today;
  });
  L.push('');
  if (notes.length) L.push('_Источники: ' + notes.join(' · ') + '._', '');
  for (const [k, d] of Object.entries(hist.done)) if (Date.parse(today) - Date.parse(d) > 60 * DAY) delete hist.done[k];
  if (!TEST) fs.writeFileSync(HIST, JSON.stringify(hist, null, 1));
  const prev = fs.existsSync(OUT) ? fs.readFileSync(OUT, 'utf8') : `# Instagram и YouTube: сильные ролики — ${today}\n\n`;
  const bodyAll = prev.replace(/\n## (Выжимки|Сырые отчёты роликов)[\s\S]*?(?=\n## |\n_Запросов|$)/, '\n');
  const at = bodyAll.indexOf('\n## Новые сильные ролики') >= 0 ? bodyAll.indexOf('\n## Новые сильные ролики') : bodyAll.indexOf('\n## Ролики блогеров');
  const block = '\n' + L.join('\n');
  fs.writeFileSync(OUT, at >= 0 ? bodyAll.slice(0, at) + block + bodyAll.slice(at) : bodyAll.trimEnd() + '\n' + block + '\n');
  console.log(`digest render: сырых отчётов ${pick.length}, разборов Комбайна ${refFiles.length}`);
}

(step === 'render' ? Promise.resolve(render()) : collect()).catch(e => { console.error(e); process.exit(1); });
