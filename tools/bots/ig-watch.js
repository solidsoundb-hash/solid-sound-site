// IG-WATCH (Аналитик, 01.12.2026). Каждое утро: сильные ролики блогеров Instagram (продакшн, диджеинг, музыка; RU и EN)
// + 3 темы для нас в формате эталона «Why labels ignore your demo — 3 mistakes» -> reports/analyst/ig-daily.md.
// ТОЛЬКО официальный путь: Instagram Graph API (business_discovery + hashtag search), токен бизнес-аккаунта владельца.
// Секреты: IG_TOKEN, IG_USER_ID (инструкция — docs/team/ig-token.md). Без них — «⏸ ждёт ключ», темы всё равно пишутся (из questions-daily).
// Кого смотрим — tools/bots/ig-watch.json. Экзамен — tools/bots/ig-watch/exam.js. Режимы MODE: run / probe (probe = 3 блогера, 1 хэштег).
'use strict';
const fs = require('fs');
const path = require('path');

const API = 'https://graph.facebook.com/v21.0';
const DAY = 864e5;

// Банк тем в формате эталона: короткий заголовок «почему/что» + 3 пункта + CTA. Тексты для клиентов — по-английски.
// Ключи — темы question-watch (label, release, promo, booking, first, money, scam, djprod, djset, mixhire).
const BANK = {
  label: [
    { t: 'Signed artists all did this before the label said yes — 3 habits', p: ['Release on their own first', 'Send 1 track, not 10', 'Follow up once, after 2 weeks'] },
    { t: 'Your demo email gets deleted in 5 seconds — 3 reasons', p: ['No private link, just an attachment', 'Subject line says nothing', 'Sent to the wrong label for your genre'] },
  ],
  release: [
    { t: 'Why your release got 200 streams — 3 mistakes', p: ['No pre-save, no plan', 'Released on a random Tuesday', 'Pitched to playlists after release day'] },
    { t: 'Before you hit “release” — 3 things to check', p: ['Master checked at Spotify loudness (−14 LUFS)', 'Metadata and ISRC are right', 'Pitch 4 weeks ahead'] },
  ],
  promo: [
    { t: 'Why your music reels get 300 views — 3 mistakes', p: ['Logo or text intro, no sound in 1 s', 'Static cover, nothing moves', 'No reason to watch twice'] },
    { t: 'Promo that actually sells a track — 3 moves', p: ['Show the drop, not the artwork', 'One clip, three platforms', 'Same hook for 2 weeks'] },
  ],
  booking: [
    { t: 'Why promoters never book you — 3 mistakes', p: ['No short video of you playing', 'Mix is 2 hours, nobody listens', 'You ask for a gig, not offer a crowd'] },
    { t: 'Your first club gig — 3 things nobody tells you', p: ['Warm-up is not peak time', 'Bring USB backups', 'Watch the room, not the screen'] },
  ],
  first: [
    { t: 'Why your first track never gets finished — 3 mistakes', p: ['8-bar loop forever', 'Mixing before arranging', 'Too many plugins, not enough decisions'] },
    { t: 'First techno track in Ableton — 3 rules', p: ['Kick and bass first', 'Copy a reference arrangement', 'Finish in a week, then the next'] },
  ],
  money: [
    { t: 'Why streams don’t pay your rent — 3 better incomes', p: ['Sell sample packs or projects', 'Register with a PRO and collect royalties', 'Gigs and merch beat streams'] },
    { t: '3 royalties producers forget to collect', p: ['Performance (PRO)', 'Neighbouring rights', 'Publishing / YouTube Content ID'] },
  ],
  scam: [
    { t: '3 signs that “label deal” is a scam', p: ['They ask you to pay to release', 'No contract, or 100 years of rights', 'Never heard of their artists'] },
    { t: 'Before you sign — 3 lines to read twice', p: ['Term and territory', 'Who owns the masters', 'How and when you get paid'] },
  ],
  djprod: [
    { t: 'Why DJs who produce get booked more — 3 reasons', p: ['Your own track = your identity', 'Edits only you can play', 'Promoters can hear you before booking'] },
    { t: 'DJ to producer in 30 days — 3 steps', p: ['Make edits of tracks you play', 'Rebuild one track you love', 'Test it in your set'] },
  ],
  djset: [
    { t: 'Why your mixes sound amateur — 3 mistakes', p: ['Clashing keys', 'Long blends of two full tracks', 'Same energy for an hour'] },
    { t: 'Track selection like a headliner — 3 habits', p: ['Dig weekly, not before the gig', 'Know the 3 best bars of every track', 'Plan the peak, improvise the rest'] },
  ],
  mixhire: [
    { t: 'Why labels reject “almost finished” tracks — 3 mix mistakes', p: ['Kick and bass fight', 'Too loud, no punch', 'Lead buried in reverb'] },
    { t: 'Paying for mastering? 3 things to send first', p: ['Mix peaking around −6 dB, no limiter', 'A reference track', 'Notes: where it plays (club / stream)'] },
  ],
};
const DEFAULT_ORDER = ['label', 'release', 'promo', 'first', 'booking', 'money', 'scam', 'djprod', 'djset', 'mixhire'];

const median = (a) => { const s = a.filter(Number.isFinite).sort((x, y) => x - y); if (!s.length) return 0; const m = s.length >> 1; return s.length % 2 ? s[m] : (s[m - 1] + s[m]) / 2; };
const score = (m) => (m.like_count || 0) + 3 * (m.comments_count || 0);
const isReel = (m) => m.media_product_type === 'REELS' || m.media_type === 'VIDEO';
const igLink = (u) => (/^https:\/\/(www\.)?instagram\.com\/(reel|p|tv)\/[\w-]+\/?$/.test(String(u || '')) ? u : null);
const hook = (cap) => String(cap || '').replace(/#[^\s#]+/g, '').replace(/(^|\s)@[\w.]+/g, '$1').replace(/https?:\/\/\S+/g, '').replace(/\s+/g, ' ').trim().split(/(?<=[.!?…])\s|\n/)[0].slice(0, 110);

// Сильные ролики блогера: ролик, свежий (≤ days), очки ≥ k × медианы его последних постов. Возвращает с «силой» (×медианы).
function pickStrong(media, { now = Date.now(), days = 3, k = 2 } = {}) {
  const base = median((media || []).map(score));
  return (media || [])
    .filter(m => isReel(m) && now - Date.parse(m.timestamp) <= days * DAY && base > 0 && score(m) >= k * base)
    .map(m => ({ ...m, power: +(score(m) / base).toFixed(1) }))
    .sort((a, b) => b.power - a.power);
}

// 3 темы: темы с ростом вопросов (question-watch) + темы сильных роликов, затем по умолчанию; без повторов за 14 дней.
function pickTopics(counts, used, day) {
  const order = [...new Set([...Object.entries(counts || {}).sort((a, b) => b[1] - a[1]).map(e => e[0]), ...DEFAULT_ORDER])].filter(id => BANK[id]);
  const out = [];
  for (const id of order) {
    const fresh = BANK[id].filter(x => !(used || {})[x.t]);
    if (!fresh.length) continue;
    out.push({ id, ...fresh[day % fresh.length] });
    if (out.length === 3) break;
  }
  return out;
}

if (require.main !== module) { module.exports = { median, score, pickStrong, pickTopics, hook, igLink, BANK }; return; }

const ROOT = path.join(__dirname, '..', '..');
const OUT = path.join(ROOT, 'reports', 'analyst');
const MODE = process.env.MODE || 'run';
const TOKEN = process.env.IG_TOKEN, UID = process.env.IG_USER_ID;
const cfg = JSON.parse(fs.readFileSync(path.join(__dirname, 'ig-watch.json'), 'utf8'));
const histFile = path.join(OUT, /probe|sample/.test(MODE) ? 'ig-history-probe.json' : 'ig-history.json');
const hist = fs.existsSync(histFile) ? JSON.parse(fs.readFileSync(histFile, 'utf8')) : { seen: {}, followers: {}, topics: {} };
const today = new Date().toISOString().slice(0, 10);
const sleep = (ms) => new Promise(r => setTimeout(r, ms));
let calls = 0;

async function graph(p, params) {
  calls++;
  const q = new URLSearchParams({ ...params, access_token: TOKEN });
  const r = await fetch(`${API}/${p}?${q}`, { headers: { 'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36' } });
  const j = await r.json().catch(() => ({}));
  await sleep(1200);
  if (j.error) throw new Error(`${j.error.code || r.status}: ${String(j.error.message || '').slice(0, 120)}`);
  return j;
}

const L = (s) => String(s || '').replace(/\|/g, '/');
const num = (n) => (Number.isFinite(n) ? n.toLocaleString('ru-RU') : '—');

(async () => {
  const lines = [], strong = [], fol = [], errs = [], tagTop = [];
  const capTopics = {};
  if (TOKEN && UID) {
    const creators = /probe|sample/.test(MODE) ? cfg.creators.slice(0, 3) : cfg.creators;
    for (const c of creators) {
      try {
        const f = `business_discovery.username(${c.nick}){followers_count,media_count,media.limit(25){caption,like_count,comments_count,media_type,media_product_type,permalink,timestamp,media_url}}`;
        const bd = (await graph(UID, { fields: f })).business_discovery || {};
        const prev = hist.followers[c.nick];
        hist.followers[c.nick] = bd.followers_count;
        fol.push({ c, n: bd.followers_count, d: Number.isFinite(prev) ? bd.followers_count - prev : null });
        for (const m of pickStrong((bd.media || {}).data)) {
          const link = igLink(m.permalink);
          if (!link || hist.seen[link]) continue;
          hist.seen[link] = today;
          strong.push({ c, m, link });
          for (const id of require('./question-watch.js').classify(m.caption)) capTopics[id] = (capTopics[id] || 0) + 1;
        }
      } catch (e) { errs.push(`@${c.nick}: ${e.message}`); }
    }
    const tags = /probe|sample/.test(MODE) ? cfg.hashtags.slice(0, 1) : cfg.hashtags.slice(0, 25);
    for (const tag of tags) {
      try {
        const id = ((await graph('ig_hashtag_search', { user_id: UID, q: tag })).data || [])[0]?.id;
        if (!id) continue;
        const media = (await graph(`${id}/top_media`, { user_id: UID, fields: 'caption,like_count,comments_count,media_type,media_product_type,permalink,timestamp,media_url', limit: 25 })).data || [];
        const best = media.filter(isReel).sort((a, b) => score(b) - score(a))[0];
        if (best && igLink(best.permalink)) tagTop.push({ tag, m: best });
      } catch (e) { errs.push(`#${tag}: ${e.message}`); }
    }
  }

  // Темы: вопросы артистов (question-watch, последние 3 дня) + подписи сильных роликов.
  const qh = (() => { try { return JSON.parse(fs.readFileSync(path.join(OUT, 'questions-history.json'), 'utf8')); } catch { return {}; } })();
  const counts = { ...capTopics };
  for (const d of Object.keys(qh).sort().slice(-3)) for (const [id, n] of Object.entries(qh[d] || {})) counts[id] = (counts[id] || 0) + n;
  for (const [t, d] of Object.entries(hist.topics || {})) if (Date.parse(today) - Date.parse(d) > 14 * DAY) delete hist.topics[t];
  const topics = pickTopics(counts, hist.topics, Math.floor(Date.now() / DAY));
  for (const t of topics) hist.topics[t.t] = today;
  for (const [u, d] of Object.entries(hist.seen)) if (Date.parse(today) - Date.parse(d) > 60 * DAY) delete hist.seen[u];

  lines.push(`# Instagram: сильные ролики блогеров и 3 темы для нас — ${today} (${MODE})`, '');
  lines.push('Каждое утро. «Сила» = (лайки + 3 × комментарии) ролика, делённые на медиану последних 25 постов того же блогера; берём ролики за 3 дня с силой ≥ 2. Просмотры чужих роликов Instagram по API не отдаёт — только лайки и комментарии.', '');
  lines.push('## 3 темы для нас (формат эталона «Why labels ignore your demo — 3 mistakes»)', '');
  topics.forEach((t, i) => lines.push(`${i + 1}. **${t.t}** — ${t.p.join(' · ')}. Конец: FOLLOW • LIKE • SAVE. _Почему:_ ${counts[t.id] ? `тема «${(require('./question-watch.js').TOPICS.find(x => x[0] === t.id) || [])[1] || t.id}» — ${counts[t.id]} сигн. (вопросы артистов + подписи сильных роликов)` : 'запас по умолчанию'}.`));
  lines.push('');
  if (!(TOKEN && UID)) {
    lines.push('## Ролики блогеров', '', '⏸ Ждёт ключ от владельца: секреты IG_TOKEN и IG_USER_ID (инструкция — docs/team/ig-token.md). Список блогеров — reports/analyst/ig-creators.md.', '');
  } else {
    lines.push('## Новые сильные ролики', '');
    if (!strong.length) lines.push('Сегодня новых сильных роликов нет.', '');
    else {
      lines.push('| Блогер | Яз. | Крючок (первая фраза подписи) | Лайки / комм. | Сила | Дата | Ссылка |', '|---|---|---|---|---|---|---|');
      for (const s of strong.slice(0, 15)) lines.push(`| @${s.c.nick} | ${s.c.lang} | ${L(hook(s.m.caption)) || '—'} | ${num(s.m.like_count)} / ${num(s.m.comments_count)} | ×${s.m.power} | ${String(s.m.timestamp).slice(0, 10)} | [ролик](${s.link}) |`);
      lines.push('');
    }
    if (tagTop.length) {
      lines.push('## Лучший ролик по хэштегам (топ Instagram)', '', '| Хэштег | Крючок | Лайки / комм. | Дата | Ссылка |', '|---|---|---|---|---|');
      for (const x of tagTop) lines.push(`| #${x.tag} | ${L(hook(x.m.caption)) || '—'} | ${num(x.m.like_count)} / ${num(x.m.comments_count)} | ${String(x.m.timestamp).slice(0, 10)} | [ролик](${x.m.permalink}) |`);
      lines.push('');
    }
    lines.push('## Подписчики', '', '| Блогер | Яз. | О чём | Подписчики | За сутки |', '|---|---|---|---|---|');
    for (const f of fol) lines.push(`| @${f.c.nick} | ${f.c.lang} | ${f.c.about} | ${num(f.n)} | ${f.d == null ? '—' : (f.d > 0 ? '+' : '') + num(f.d)} |`);
    lines.push('');
    if (errs.length) lines.push('## Не получилось', '', ...errs.map(e => `- ${e}`), '', '_Код 110 / «not found» обычно значит: личный (не бизнес/креатор) аккаунт или ник сменился — поправить tools/bots/ig-watch.json._', '');
  }
  lines.push(`_Запросов к Graph API: ${calls}._`);
  fs.mkdirSync(OUT, { recursive: true });
  fs.writeFileSync(path.join(OUT, /probe|sample/.test(MODE) ? 'ig-probe.md' : 'ig-daily.md'), lines.join('\n') + '\n');
  fs.writeFileSync(histFile, JSON.stringify(hist, null, 1));
  // Для робота выжимок (tools/bots/digest.js): сильные ролики с media_url (официально отдаёт Graph API).
  fs.mkdirSync(path.join(ROOT, 'tmp'), { recursive: true });
  if (TOKEN && UID) fs.writeFileSync(path.join(ROOT, 'tmp', 'ig-strong.json'), JSON.stringify([
    ...strong.map(s => ({ nick: s.c.nick, lang: s.c.lang, link: s.link, caption: s.m.caption, likes: s.m.like_count, comments: s.m.comments_count, date: s.m.timestamp, media_url: s.m.media_url, power: s.m.power })),
    ...tagTop.map(x => ({ nick: '#' + x.tag, lang: '', link: igLink(x.m.permalink), caption: x.m.caption, likes: x.m.like_count, comments: x.m.comments_count, date: x.m.timestamp, media_url: x.m.media_url, power: null })),
  ], null, 1));
  console.log(`ig-watch: сильных ${strong.length}, хэштегов ${tagTop.length}, ошибок ${errs.length}, запросов ${calls}, темы: ${topics.map(t => t.id).join(', ')}`);
})().catch(e => { console.error(e); process.exit(1); });
