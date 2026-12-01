// QUESTION-WATCH (Analyst, 01.12.2026; owner via «Задачи»: «боты должны искать каждый божий день, это основа»).
// Daily: questions of OUR clients — artists and DJs (release, label, demo, promo, booking, first track, money, scams),
// not sound engineers. Output: reports/analyst/questions-daily.md (top-10 new questions verbatim + link + answers/votes,
// growing topics) + questions-history.json (per-day counts per topic, 60 days).
// Sources, in priority order: RMMedia (public forum RSS, robots.txt checked), Reddit (official API, secrets REDDIT_ID /
// REDDIT_SECRET), YouTube comments (secret YOUTUBE_KEY), Bluesky (secrets BSKY_ID / BSKY_PASS, optional), Lemmy, Stack Exchange last.
// Read-only: never posts, votes or logs in as a person. UA SolidSoundQA. No names/handles stored: question text, counts, links without user part.
//   MODE=probe node tools/bots/question-watch.js -> RMMedia + 1 Lemmy query (training);  MODE=run -> all sources.
'use strict';
const fs = require('fs'), path = require('path');
const ROOT = path.join(__dirname, '..', '..');
const OUT = path.join(ROOT, 'reports', 'analyst');

// Topics: id, Russian label, pattern (EN + RU), what of ours helps
const TOPICS = [
  ['label', 'Лейбл и демо', /\b(record )?labels?\b|\bdemos?\b|\bA&R\b|\bget(ting)? signed\b|\bsign(ed)? (to|with|by)\b|лейбл|демо/i, 'статья «демо, которое открывают» · сведение · мастеринг'],
  ['release', 'Релиз и дистрибуция', /\brelease (my|your|our|music|tracks?|songs?|an? (ep|album|single|track|song))\b|\breleasing (my|music|an?|tracks?)\b|\bdistribut\w*|distrokid|tunecore|cd ?baby|\bisrc\b|spotify for artists|\bstreaming\b|beatport|bandcamp|релиз|выпуст[а-яё]*|выпуск[а-яё]* трек|дистрибу[а-яё]*|стриминг/i, 'Release Ready (от €99) · мастеринг'],
  ['promo', 'Промо и раскрутка', /\bpromot\w*|\bmarketing\b|\bplaylist\w*|\bpitch\w*|\bfollowers\b|\baudience\b|\bgrow (my|an?|the)\b|\binstagram\b|\btiktok\b|\breels?\b|\bpress kit\b|\bepk\b|\bsoundcloud\b|продвиж[а-яё]*|раскрут[а-яё]*|промо[а-яё]*|плейлист[а-яё]*|подписчик[а-яё]*|аудитори[а-яё]*/i, 'статьи о промо · ролики'],
  ['booking', 'Букинг и выступления', /\bgigs?\b|\bbook(ed|ing)\b|\bbooking agent\b|\bresidenc\w*|\bpromoters?\b|\bplay (out|at|in) (a |the )?(club|bar|festival|party)|\bget(ting)? (booked|gigs)\b|\bopening (set|slot)\b|букинг[а-яё]*|выступ[а-яё]*|гиг[а-яё]*|сыграть в клуб[а-яё]*|промоутер[а-яё]*|резиденц[а-яё]*/i, 'статья «как диджею получить букинг» · первый трек = шаблоны'],
  ['first', 'Первый трек, с чего начать', /\bfirst (tracks?|songs?|releases?|ep|gigs?|sets?|mix)\b|\bbeginner\b|\bjust start(ed|ing)\b|\bwhere (do i |to )?start\b|\bhow (do i |to )?(get )?start(ed)?\b|\bnew to (producing|djing|production)\b|перв[а-яё]+ трек|перв[а-яё]+ релиз|с чего начать|новичок|начинающ[а-яё]*/i, 'бесплатный пак · шаблоны · вики'],
  ['money', 'Деньги: заработок, гонорары, роялти', /\bmoney\b|\bpaid\b|\bearn\w*|\bincome\b|\broyalt\w*|\bfees?\b|\bhow much (do|should|does|to)\b|\bcharge\b|\bliving (from|off|as)\b|\bfull.?time\b|\bprofit\w*|деньг[а-яё]*|заработ[а-яё]*|гонорар[а-яё]*|роялти|сколько (платят|стоит|берут)|оплат[а-яё]*/i, 'честные статьи · Release Ready'],
  ['scam', 'Обман и договоры', /\bscams?\b|\blegit\b|\bfake\b|\brip.?off\b|\bpay(ing)? to (release|play|be)\b|\bcontracts?\b|\bagreements?\b|\b(my )?rights\b|\bcopyright\w*|обман[а-яё]*|кида[а-яё]*|развод[а-яё]*|мошен[а-яё]*|договор[а-яё]*|контракт[а-яё]*|авторск[а-яё]* прав[а-яё]*/i, 'статья «как распознать фальшивый лейбл»'],
  ['djprod', 'Диджей → продюсер: свои треки', /\bdjs? (who|that) (produce|make)\b|\bdj.{0,30}(produc\w+|make (my|your) own)\b|\bproduc\w+.{0,20}as a dj\b|дидже[а-яё]*.{0,30}(сво[а-яё]* трек[а-яё]*|продюс[а-яё]*)/i, 'шаблоны · бесплатный пак'],
  ['djset', 'Диджей-сеты: подбор треков, переходы', /\b(track|music) selection\b|\bwhere (do|can|to)\b.{0,20}\b(find|get|buy|dig)\b.{0,25}\b(music|tracks)\b|\btransitions?\b|\bbeatmatch\w*|\bset (prep|building|structure)\b|\bphrasing\b|\bmixing (two|tracks)\b|подбор трек[а-яё]*|сведени[а-яё]* трек[а-яё]* в сете|переход[а-яё]*|где (брать|искать|покупать) (трек|музык)\w*/i, 'шаблоны (DJ-friendly интро) · сэмплы'],
  ['mixhire', 'Нанять сведение/мастеринг, качество для лейбла', /\b(pay|hire|hiring|paying) (for |a |an )?(mix\w*|master\w*|engineer)\b|\bmastering (service|engineer)\b|\b(label|club).?ready\b|\bprofessional (sound|mix|master)\b|свед[а-яё]+ (и|или) мастеринг[а-яё]*|заказать (сведение|мастеринг)|мастеринг[а-яё]* (для|под) лейбл/i, 'сведение (от €69) · мастеринг (от €35) · бесплатный разбор'],
];
const NOISE = /\b(for sale|selling my|\[wts\]|\[wtb\]|job offer|we are hiring|giveaway|nsfw|crypto|nft|black friday|cyber monday|% off|discount code|weekly (thread|discussion)|megathread|daily (thread|discussion))\b|продам|куплю|вакансия/i;
const QWORD = /\?|^(how|what|which|why|where|should|is|are|can|could|do|does|did|any|anyone|has|have|would|need|help|advice)\b|^(как|что|где|когда|почему|зачем|стоит|нужно|нужен|нужна|подскажите|посоветуйте|кто|какой|какая|какие|сколько|можно|есть ли|помогите)/i;

const isQuestion = (t) => QWORD.test(String(t || '').trim());
function classify(text) { const t = String(text || ''); if (!t.trim() || NOISE.test(t)) return []; return TOPICS.filter(p => p[2].test(t)).map(p => p[0]); }
const clean = (s) => String(s || '').replace(/\S+@\S+\.\S+/g, '').replace(/(^|\s)@\w[\w.-]*/g, '$1').replace(/(^|\s)u\/\w+/g, '$1').replace(/https?:\/\/\S+/g, '').replace(/\s+/g, ' ').trim();
const safeLink = (u) => u && !/@|\/u\/|\/user\/|\/users\/|\/profile|\/members\//i.test(u) ? u : null;
function parseRss(xml) {
  const tag = (s, n) => { const m = s.match(new RegExp(`<${n}[^>]*>([\\s\\S]*?)</${n}>`, 'i')); return m ? m[1].replace(/^<!\[CDATA\[|\]\]>$/g, '').trim() : ''; };
  return String(xml || '').split(/<item[\s>]/i).slice(1).map(s => ({ title: tag(s, 'title'), link: tag(s, 'link'), date: tag(s, 'pubDate'), comments: +tag(s, 'slash:comments') || 0, cat: tag(s, 'category') }));
}

if (require.main !== module) { module.exports = { classify, isQuestion, clean, safeLink, parseRss, TOPICS }; return; }

const MODE = process.env.MODE || 'run';
const UA = 'SolidSoundQA-Analyst/1.0 (+https://solid-sound.net; read-only research bot)';
const S = require('./lib/shop.js').make({ maxRequests: 120, pauseMs: 2000, ua: UA });
const getJ = async (u) => { const r = await S.get(u); if (r.error) return { error: r.error }; if (r.status !== 200) return { error: 'HTTP ' + r.status }; return S.json(r) || { error: 'не JSON' }; };
const DAY = 864e5, NOW = Date.now();
const SUBS = ['DJs', 'Beatmatch', 'Techno', 'edmproduction', 'WeAreTheMusicMakers', 'musicmarketing'];
const LEMMY = ['record label', 'demo label', 'dj gigs', 'release music', 'promote music', 'spotify artist'];
const YT_Q = ['how to send demo to record labels', 'how to get dj gigs', 'techno producer release music label', 'how to promote your music as a dj', 'dj booking agent advice'];
const RM_SECTION = /лейбл|релиз|продвиж|промо|бизнес|диджей|dj|авторск|право|карьер|монетиз|дистриб|electronic|электрон|клубн/i;

(async () => {
  fs.mkdirSync(OUT, { recursive: true });
  const today = new Date().toISOString().slice(0, 10);
  const items = []; const src = []; const waiting = [];
  const rej = [];
  const add = (it) => { const t = clean(it.text); if (rej.length < 40 && !rej.some(r => r.src === it.src && rej.filter(q => q.src === it.src).length >= 12)) rej.push({ src: it.src, t: t.slice(0, 100) });
    if (!isQuestion(t)) return 0; const ids = classify(t + ' ' + clean(it.extra || ''));
    if (!ids.length) return 0; items.push({ ...it, text: t.slice(0, 220), ids, url: safeLink(it.url) }); return 1; };

  // 1) RMMedia — public forum RSS (XenForo): whole-forum feed + sections whose names match our clients' topics
  const rmAll = [], rmHrefs = [];
  { let n = 0, hit = 0, err = ''; const feeds = ['https://rmmedia.ru/forums/-/index.rss'];
    if (MODE !== 'probe') for (const home of ['https://rmmedia.ru/', 'https://rmmedia.ru/forums/']) { const r = await S.get(home);
      if (r.error || r.status !== 200) { err = r.error || 'HTTP ' + r.status; continue; }
      for (const h of r.text.matchAll(/href="([^"]*forums[^"]*)"/gi)) if (rmHrefs.length < 30) rmHrefs.push(h[1]);
      for (const m of r.text.matchAll(/href="(?:https?:\/\/rmmedia\.ru)?(\/forums\/(?:[^"\/?#]+\.)?\d+\/)"[^>]*>(?:\s*<[^>]+>)*\s*([^<]{3,80})</gi)) { const nm = S.dec(m[2]).trim();
        if (!rmAll.some(x => x[0] === m[1])) rmAll.push([m[1], nm]); if (RM_SECTION.test(nm) && feeds.length < 12) feeds.push('https://rmmedia.ru' + m[1] + 'index.rss'); } }
    const seen = new Set();
    for (const f of [...new Set(feeds)]) { const r = await S.get(f); if (r.error || r.status !== 200) { err = r.error || 'HTTP ' + r.status; continue; }
      for (const x of parseRss(r.text)) { if (seen.has(x.link)) continue; seen.add(x.link); n++;
        const t = Date.parse(x.date) || 0; hit += add({ src: 'RMMedia', text: S.dec(x.title), extra: x.cat, score: x.comments, ans: x.comments, votes: 0, ts: t, url: x.link }); } }
    src.push(`RMMedia (RSS, лент ${feeds.length}): тем ${n}, вопросов артистов ${hit}${err ? ' (' + err + ')' : ''}`); }

  if (MODE !== 'probe') {
    // 2) Reddit — official API, app-only token (reddit.com/prefs/apps → «script»; secrets REDDIT_ID, REDDIT_SECRET)
    if (process.env.REDDIT_ID && process.env.REDDIT_SECRET) {
      let n = 0, hit = 0, err = '';
      try { const auth = Buffer.from(process.env.REDDIT_ID + ':' + process.env.REDDIT_SECRET).toString('base64');
        const tr = await fetch('https://www.reddit.com/api/v1/access_token', { method: 'POST', headers: { Authorization: 'Basic ' + auth, 'User-Agent': UA, 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'grant_type=client_credentials', signal: AbortSignal.timeout(30000) });
        const tok = (await tr.json()).access_token; if (!tok) throw new Error('Reddit не выдал доступ (HTTP ' + tr.status + ')');
        for (const sub of SUBS) { await new Promise(r => setTimeout(r, 1500));
          const r = await fetch(`https://oauth.reddit.com/r/${sub}/new?limit=100&raw_json=1`, { headers: { Authorization: 'Bearer ' + tok, 'User-Agent': UA }, signal: AbortSignal.timeout(30000) });
          if (r.status !== 200) { err = `r/${sub} HTTP ${r.status}`; continue; }
          for (const c of ((await r.json()).data || {}).children || []) { const p = c.data || {}; if (p.stickied) continue; n++;
            hit += add({ src: 'Reddit r/' + sub, text: p.title, extra: '', score: (p.num_comments || 0) + (p.score || 0), ans: p.num_comments || 0, votes: p.score || 0, ts: (p.created_utc || 0) * 1000, url: 'https://www.reddit.com' + (p.permalink || '') }); } }
      } catch (e) { err = e.message.slice(0, 80); }
      src.push(`Reddit (${SUBS.map(s => 'r/' + s).join(', ')}): постов ${n}, вопросов артистов ${hit}${err ? ' (' + err + ')' : ''}`);
    } else { waiting.push('Reddit — секреты REDDIT_ID и REDDIT_SECRET'); src.push('Reddit: ⏸ ждёт ключ (REDDIT_ID, REDDIT_SECRET)'); }

    // 3) YouTube comments under fresh videos for artists/DJs (secret YOUTUBE_KEY; ~525 of 10 000 free quota units a day)
    if (process.env.YOUTUBE_KEY) {
      let n = 0, hit = 0, err = ''; const K = process.env.YOUTUBE_KEY; const after = new Date(NOW - 60 * DAY).toISOString();
      const yt = async (u) => { try { const r = await fetch(u, { headers: { 'User-Agent': UA }, signal: AbortSignal.timeout(30000) }); const j = await r.json(); if (r.status !== 200) err = 'HTTP ' + r.status + ' ' + ((j.error || {}).message || '').slice(0, 60); return r.status === 200 ? j : null; } catch (e) { err = e.message.slice(0, 60); return null; } };
      for (const q of YT_Q) { const s = await yt(`https://www.googleapis.com/youtube/v3/search?part=id&type=video&maxResults=5&order=relevance&publishedAfter=${after}&q=${encodeURIComponent(q)}&key=${K}`);
        for (const v of (s && s.items) || []) { const id = v.id && v.id.videoId; if (!id) continue;
          const c = await yt(`https://www.googleapis.com/youtube/v3/commentThreads?part=snippet&maxResults=50&order=relevance&textFormat=plainText&videoId=${id}&key=${K}`);
          for (const th of (c && c.items) || []) { const sn = ((th.snippet || {}).topLevelComment || {}).snippet || {}; n++;
            hit += add({ src: 'YouTube (комментарии)', text: sn.textOriginal || '', extra: '', score: (sn.likeCount || 0) + ((th.snippet || {}).totalReplyCount || 0), ans: (th.snippet || {}).totalReplyCount || 0, votes: sn.likeCount || 0, ts: Date.parse(sn.publishedAt) || 0, url: `https://www.youtube.com/watch?v=${id}&lc=${th.id}` }); } } }
      src.push(`YouTube: комментариев ${n}, вопросов артистов ${hit}${err ? ' (' + err + ')' : ''}`);
    } else { waiting.push('YouTube — секрет YOUTUBE_KEY'); src.push('YouTube: ⏸ ждёт ключ (YOUTUBE_KEY)'); }

    // 4) Bluesky — public search answers 403 without login (26.11); optional app password (secrets BSKY_ID, BSKY_PASS). Text only, links carry handles.
    if (process.env.BSKY_ID && process.env.BSKY_PASS) {
      let n = 0, hit = 0, err = '';
      try { const sr = await fetch('https://bsky.social/xrpc/com.atproto.server.createSession', { method: 'POST', headers: { 'Content-Type': 'application/json', 'User-Agent': UA }, body: JSON.stringify({ identifier: process.env.BSKY_ID, password: process.env.BSKY_PASS }), signal: AbortSignal.timeout(30000) });
        const jwt = (await sr.json()).accessJwt; if (!jwt) throw new Error('вход не удался (HTTP ' + sr.status + ')');
        for (const q of ['record label demo', 'dj gigs', 'release my track', 'promote my music']) { await new Promise(r => setTimeout(r, 1500));
          const r = await fetch(`https://bsky.social/xrpc/app.bsky.feed.searchPosts?q=${encodeURIComponent(q)}&sort=latest&limit=50`, { headers: { Authorization: 'Bearer ' + jwt, 'User-Agent': UA }, signal: AbortSignal.timeout(30000) });
          for (const p of ((await r.json()).posts || [])) { n++; hit += add({ src: 'Bluesky', text: (p.record || {}).text || '', extra: '', score: (p.replyCount || 0) + (p.likeCount || 0), ans: p.replyCount || 0, votes: p.likeCount || 0, ts: Date.parse(p.indexedAt) || 0, url: null }); } }
      } catch (e) { err = e.message.slice(0, 80); }
      src.push(`Bluesky: постов ${n}, вопросов артистов ${hit}${err ? ' (' + err + ')' : ''}`);
    } else src.push('Bluesky: без входа поиск закрыт (403) — по желанию секреты BSKY_ID, BSKY_PASS (пароль приложения)');
  }

  // 5) Lemmy — public API, newest posts
  { let n = 0, hit = 0, err = '';
    for (const q of (MODE === 'probe' ? LEMMY.slice(0, 1) : LEMMY)) { const r = await getJ(`https://lemmy.world/api/v3/search?q=${encodeURIComponent(q)}&type_=Posts&sort=New&limit=50`);
      if (!r || r.error || !r.posts) { err = (r && r.error) || 'нет ответа'; continue; }
      for (const p of r.posts) { n++; const c = p.counts || {}; hit += add({ src: 'Lemmy', text: (p.post && p.post.name) || '', extra: '', score: (c.score || 0) + (c.comments || 0), ans: c.comments || 0, votes: c.score || 0, ts: Date.parse((p.post || {}).published) || 0, url: p.post && p.post.ap_id }); } }
    src.push(`Lemmy: постов ${n}, вопросов артистов ${hit}${err ? ' (' + err + ')' : ''}`); }

  // 6) Stack Exchange (Music) — last: mostly engineers, kept only for business questions
  if (MODE !== 'probe') { let n = 0, hit = 0, err = '';
    for (const q of ['record label', 'royalties', 'music industry', 'demo']) { const r = await getJ(`https://api.stackexchange.com/2.3/search/advanced?order=desc&sort=creation&q=${encodeURIComponent(q)}&site=music&pagesize=30`);
      if (!r || r.error || !r.items) { err = (r && (r.error || r.error_message)) || 'нет ответа'; continue; }
      for (const x of r.items) { n++; hit += add({ src: 'Stack Exchange — Music', text: S.dec(x.title), extra: '', score: (x.answer_count || 0) + (x.score || 0), ans: x.answer_count || 0, votes: x.score || 0, ts: (x.creation_date || 0) * 1000, url: x.link }); } }
    src.push(`Stack Exchange — Music (в конце): вопросов ${n}, артистов ${hit}${err ? ' (' + err + ')' : ''}`); }

  // Dedupe by text; "new" = last 48 h; top-10 by answers + votes
  const uniq = items.filter((x, i, a) => a.findIndex(y => y.text.toLowerCase() === x.text.toLowerCase()) === i);
  const fresh = uniq.filter(x => x.ts && NOW - x.ts < 2 * DAY).sort((a, b) => b.score - a.score);
  const older = uniq.filter(x => !(x.ts && NOW - x.ts < 2 * DAY)).sort((a, b) => b.score - a.score);
  const top = fresh.concat(older).slice(0, 10);
  // Growth: today's count per topic vs mean of the previous 7 days
  const HF = path.join(OUT, MODE === 'probe' ? 'questions-history-probe.json' : 'questions-history.json');
  let H = {}; try { H = JSON.parse(fs.readFileSync(HF, 'utf8')); } catch (e) { /* first run */ }
  const cnt = {}; for (const it of fresh) for (const id of it.ids) cnt[id] = (cnt[id] || 0) + 1;
  H[today] = cnt; const days = Object.keys(H).sort(); for (const d of days.slice(0, Math.max(0, days.length - 60))) delete H[d];
  const prev = Object.keys(H).sort().filter(d => d < today).slice(-7);
  const grow = TOPICS.map(t => { const n = cnt[t[0]] || 0; const avg = prev.length ? prev.reduce((s, d) => s + ((H[d] || {})[t[0]] || 0), 0) / prev.length : null; return { id: t[0], label: t[1], ours: t[3], n, avg }; })
    .filter(g => g.n > 0).sort((a, b) => (b.avg == null ? b.n : b.n - b.avg) - (a.avg == null ? a.n : a.n - a.avg) || b.n - a.n);
  const lab = Object.fromEntries(TOPICS.map(t => [t[0], t[1]]));
  const esc = (s) => String(s).replace(/\|/g, '/');
  const L = [`# Вопросы артистов и диджеев — ${today} (${MODE})`, '',
    'Каждое утро. Вопросы наших клиентов (артисты, диджеи) дословно, без имён. «Новые» = за 48 часов; если новых меньше 10 — добавлены самые обсуждаемые из свежих лент. «Ответов / голосов» — на момент сбора.', '',
    '## Топ-10 вопросов', '| # | Вопрос (дословно) | Тема | Ответов / голосов | Где | Новый? |', '|---|---|---|---|---|---|'];
  top.forEach((x, i) => L.push(`| ${i + 1} | ${x.url ? `[«${esc(x.text)}»](${x.url})` : `«${esc(x.text)}»`} | ${x.ids.map(id => lab[id]).join(', ')} | ${x.ans} / ${x.votes} | ${x.src} | ${x.ts && NOW - x.ts < 2 * DAY ? 'да' : '—'} |`));
  L.push('', '## Темы сегодня и рост', prev.length ? `Сравнение с средним за ${prev.length} дн.` : 'Первый день — рост будет виден со второго запуска.', '',
    '| Тема | Новых вопросов | Среднее раньше | Что из нашего помогает |', '|---|---|---|---|');
  grow.forEach(g => L.push(`| ${g.avg != null && g.n >= 3 && g.n > g.avg * 1.3 ? '📈 ' : ''}${g.label} | ${g.n} | ${g.avg == null ? '—' : g.avg.toFixed(1)} | ${g.ours} |`));
  L.push('', '## Источники', ...src.map(s => '- ' + s));
  if (process.env.SAMPLES || MODE === 'probe') L.push('', '## Примеры заголовков из лент (для настройки фильтра)', ...rej.map(r => `- ${r.src}: «${esc(r.t)}» ${items.some(x => x.text === r.t) ? '✅' : '—'}`));
  if ((process.env.SAMPLES || MODE === 'probe') && !rmAll.length) L.push('', 'RMMedia: ссылки на разделы не распознаны, образцы href: ' + (rmHrefs.slice(0, 15).join(' ') || 'нет'));
  if (process.env.SAMPLES || MODE === 'probe') L.push('', `## Разделы RMMedia (${rmAll.length}; взяты — те, где лейбл/релиз/промо/диджей/бизнес)`, rmAll.map(x => `${x[1]} (${x[0]})`).join(' · ') || '—');
  if (waiting.length) L.push('', `⏸ Ждут ключ от владельца: ${waiting.join('; ')}.`);
  L.push('', `_Вопросов артистов всего: ${uniq.length}, новых за 48 ч: ${fresh.length}. Запросов к сайтам: ${S.used()}._`);
  const name = MODE === 'probe' ? 'questions-probe' : 'questions-daily';
  fs.writeFileSync(path.join(OUT, name + '.md'), L.join('\n') + '\n');
  fs.writeFileSync(HF, JSON.stringify(H, null, 1));
  console.log(L.join('\n'));
})();
