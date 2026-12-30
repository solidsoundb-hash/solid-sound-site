// LEAD RADAR — Analyst (owner 30.12.2026: «со всех соцсетей и вообще со всех мест, даже с форумов, к нам в CRM должны попадать
// потенциальные клиенты — кто заинтересован в сведении, мастеринге, шаблонах, пресетах, музыке для YouTube и т. д.»).
// Finds people who THEMSELVES ask for a service/product we sell and sends them to Solid CRM → «Potential».
// Rules: public, official sources only (no Instagram/TikTok/Facebook scraping, no logins of bots); read-only — never posts,
// comments, votes or follows; the team answers by hand. Runs in GitHub Actions once a night; our server gets ONE request.
// Repo is public → here only counts and hashes of seen posts; names and links go only to the CRM (secret RADAR_TOKEN).
// `--exam` checks the sorter on tools/bots/lead-radar/exam.json. `--dry` prints what would be sent (local check only).
'use strict';
const fs = require('fs');
const path = require('path');
const crypto = require('crypto');

const OUT = path.join(__dirname, '../../reports/radar');
const MEM = path.join(OUT, 'memory.json');
const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';
const RADAR_URL = process.env.RADAR_URL || 'https://solid-sound.net/wp-json/ss/v1/radar';
const DRY = process.argv.includes('--dry');
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
const hash = (s) => crypto.createHash('sha256').update(String(s)).digest('hex').slice(0, 16);

// ---------- sorter ----------
const WANT = '(?:looking for|look(?:ing)? to hire|need(?:ed|s)?|want(?:ed)?|searching for|seeking|in search of|hiring|hire|recommend(?:ation)?s?(?: for)?|anyone (?:know|recommend|offer|do)|who (?:can|could|would|do you use|should i)|where (?:can|do|should) i (?:get|find|buy)|can (?:someone|anyone|somebody)|is there (?:someone|anyone)|any good|(?:does )?any(?:one|body) have|(?:will|would) pay(?: for)?|paid (?:gig|job|work|project)|budget|suche|gesucht|cherche)';
const CATS = [
  { id: 'mastering', re: /\b(master(?:ing)? engineer|mastering (?:service|studio|house)s?|someone to master|master(?:ed)? my (?:track|song|ep|album|single|mix)|get (?:my |the |this |our )?(?:\w+ )?mastered|(?:online|affordable|cheap|good) mastering|mastern lassen)\b/i },
  { id: 'mixing', re: /\b(mix(?:ing)? engineer|mixing (?:service|studio)s?|someone to mix|mix my (?:track|song|ep|album|single|vocals|stems)|get (?:my |the |this |our )?(?:\w+ )?mixed|mix(?:ing)? and master(?:ing)?|mix\s*\/\s*master|mixing help|mischen lassen)\b/i },
  { id: 'ghost', re: /\b(ghost ?produc\w*|ghost ?writer for (?:my )?(?:track|edm|music)|(?:edm|house|techno|music) producer (?:for hire|to (?:make|produce|finish))|someone to (?:produce|finish|complete) (?:my|a|the) (?:track|song|beat|ep)|producer to (?:help )?finish|finish my (?:track|song|ep))\b/i },
  { id: 'remake', re: /\b(remake|recreat\w* (?:this|a|the) (?:track|song|beat|sound|drop)|re-?produce (?:this|a) (?:track|song)|make (?:me )?a (?:track|beat|song) (?:like|similar to)|sound(?:s)? exactly like)\b/i },
  { id: 'templates', re: /\b((?:ableton|fl studio|logic|bitwig|cubase) (?:template|project file)s?|project files?|\.als\b|als files?|template (?:for|in) (?:ableton|techno|house|tech house|trance|edm|fl)|(?:techno|house|tech house|trance|edm|dnb) templates?)\b/i },
  { id: 'presets', re: /\b((?:serum|vital|massive|sylenth|diva|pigments|phase plant|spire) (?:presets?|patch(?:es)?|bank|soundbank)|preset (?:pack|bank)s?|presets? for (?:serum|vital|techno|house|trance)|sound ?bank)\b/i },
  { id: 'video', re: /\b((?:music|soundtrack|track|song|beat)s? for (?:my |our |a )?(?:youtube|yt|video|videos|channel|vlog|podcast|game|indie game|short film|film|trailer|reels?|twitch|stream)|background music|royalty[- ]free music|copyright[- ]free music|no[- ]copyright music|(?:composer|musician) for (?:my |our |an? )?(?:game|indie game|film|short|podcast|project|video)|(?:game|film|podcast|youtube) (?:composer|music)|intro music|theme (?:song|music) for)\b/i },
];
// someone OFFERS (not asks), adverts, classifieds of others, giveaways
const OFFER = /(\[(?:for hire|fh|offer(?:ing)?|selling|wts|self[- ]?promo(?:tion)?)\]|\bfor hire\b(?![^.?!]{0,20}\?)|\bi (?:offer|provide|can (?:mix|master|produce|make|do))\b|\bmy (?:services|rates|portfolio)\b|\bwe (?:offer|provide|are offering)\b|\bhire me\b|\b(?:dm|pm|message) me (?:for|if you)|\b(?:check out|listen to) (?:my|our) (?:new|latest)|\bon sale\b|\b\d+ ?% off\b|\bdiscount code\b|\bcoupon\b|\bgiveaway\b|\bfree download\b|\bout now\b|\bavailable now\b|\bnew (?:pack|release|sample pack|preset pack)\b|\bbuy now\b|\bcrypto\b|\bnft\b|\bnsfw\b|\bonlyfans\b)/i;
const ASK = new RegExp('\\b' + WANT + '\\b|\\?|\\[(?:hiring|paid|request|looking)\\]', 'i');
// "how do I master…" is a question about DIY, not a request for an engineer — those go to client-scout «pains»
const DIY = /\b(how (?:do|can|should|to) (?:i|you|we) (?:master|mix)|tips? (?:for|on) (?:mastering|mixing)|learn(?:ing)? (?:to|how to) (?:mix|master)|tutorial|plugin (?:for|to) (?:mastering|mixing)|best (?:plugin|vst|daw)|(?<![-\w])free (?:presets?|templates?|samples?|download)\b)/i;
const GENRES = ['melodic techno', 'hard techno', 'tech house', 'afro house', 'deep house', 'progressive house', 'drum and bass', 'dnb', 'hip hop', 'hip-hop', 'trap', 'lofi', 'lo-fi', 'trance', 'dubstep', 'house', 'techno', 'edm', 'pop', 'rock', 'metal', 'r&b', 'ambient', 'cinematic', 'orchestral'];

function classify(text, tags = '') {
  const t = String(text || '');
  if (OFFER.test(t)) return { cat: 'none', why: 'offer' };
  const hiringTag = /\[(?:hiring|paid|request|looking)\]/i.test(t) || /\bhiring\b/i.test(tags);
  if (!hiringTag && !ASK.test(t)) return { cat: 'none', why: 'no-ask' };
  let cat = 'none';
  for (const c of CATS) if (c.re.test(t)) { cat = c.id; break; }
  if (cat === 'none') return { cat, why: 'no-category' };
  if (!hiringTag && DIY.test(t) && !new RegExp('\\b' + WANT + '\\b[^.?!]{0,50}\\b(engineer|someone|producer|composer|service|studio|person)\\b', 'i').test(t)) return { cat: 'none', why: 'diy' };
  // a request must tie the wish to the thing: "need/looking for/who can … <category>" within one sentence, or a hiring tag
  if (!hiringTag) {
    const tied = t.split(/(?<=[.!?\n])\s+/).some((s) => new RegExp('\\b' + WANT + '\\b', 'i').test(s) && CATS.find((c) => c.id === cat).re.test(s));
    if (!tied) return { cat: 'none', why: 'not-tied' };
  }
  return { cat, why: hiringTag ? 'hiring-tag' : 'ask' };
}
const genreOf = (t) => { const low = ' ' + String(t).toLowerCase() + ' '; for (const g of GENRES) if (new RegExp('[^a-z]' + g.replace(/[-&]/g, '\\$&') + '[^a-z]').test(low)) return g.replace('hip-hop', 'hip hop').replace('lo-fi', 'lofi'); return ''; };

const strip = (s) => String(s || '').replace(/<br\s*\/?>/gi, '\n').replace(/<\/p>/gi, '\n').replace(/<[^>]+>/g, ' ').replace(/&quot;/g, '"').replace(/&#0?39;|&apos;/g, "'").replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/&#x27;/g, "'").replace(/[ \t]+/g, ' ').trim();

async function getJson(url, opt = {}) {
  for (let i = 0; i < 3; i++) {
    try {
      const r = await fetch(url, { ...opt, headers: { 'User-Agent': UA, Accept: 'application/json', ...(opt.headers || {}) }, signal: AbortSignal.timeout(30000) });
      if (r.ok) return await r.json();
      if (r.status === 429 || r.status >= 500) { await sleep(5000 * (i + 1)); continue; }
      throw new Error('HTTP ' + r.status);
    } catch (e) { if (i === 2 || /^HTTP 4/.test(e.message)) throw e; await sleep(3000); }
  }
  throw new Error('retries');
}
async function getText(url) {
  const r = await fetch(url, { headers: { 'User-Agent': UA, Accept: 'application/atom+xml,application/rss+xml,text/xml' }, signal: AbortSignal.timeout(30000) });
  if (!r.ok) throw new Error('HTTP ' + r.status);
  return r.text();
}

// ---------- sources: each returns [{uid, name, link, text, date(ms), tags}] ----------
const REDDIT_SUBS = ['mixingmastering', 'WeAreTheMusicMakers', 'edmproduction', 'ableton', 'musicproduction', 'youtubers', 'NewTubers', 'podcasting', 'gamedev', 'gameDevClassifieds', 'IndieDev', 'PartneredYoutube', 'Beatmatch', 'TechnoProduction', 'FL_Studio'];
const REDDIT_Q = ['"looking for a mixing engineer"', '"looking for a mastering engineer"', '"need someone to mix"', '"need someone to master"', '"ghost producer"', '"ableton template"', '"music for my youtube"', '"composer for my game"', '"serum presets" looking'];
let _rt = null;
async function redditToken() {
  if (_rt) return _rt;
  const auth = Buffer.from(process.env.REDDIT_ID + ':' + process.env.REDDIT_SECRET).toString('base64');
  const j = await getJson('https://www.reddit.com/api/v1/access_token', { method: 'POST', headers: { Authorization: 'Basic ' + auth, 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'grant_type=client_credentials' });
  if (!j.access_token) throw new Error('Reddit не выдал доступ');
  return (_rt = j.access_token);
}
const redditMap = (j) => (((j || {}).data || {}).children || []).map((c) => c.data).filter((d) => d && !d.stickied).map((d) => ({ uid: 'rd-' + d.id, name: 'u/' + d.author, link: 'https://www.reddit.com' + d.permalink, text: (d.title || '') + '\n' + (d.selftext || '').slice(0, 1200), date: d.created_utc * 1000, tags: d.link_flair_text || '', where: 'r/' + d.subreddit }));
function atomEntries(xml, prefix) {
  return [...xml.matchAll(/<entry>([\s\S]*?)<\/entry>/g)].map((m) => {
    const e = m[1]; const g = (re) => ((e.match(re) || [])[1] || '');
    const link = g(/<link[^>]*href="([^"]+)"/); const id = g(/<id>([^<]+)<\/id>/) || link;
    return { uid: prefix + hash(id), name: strip(g(/<name>([^<]+)<\/name>/)), link, text: strip(g(/<title[^>]*>([\s\S]*?)<\/title>/)) + '\n' + strip(strip(g(/<content[^>]*>([\s\S]*?)<\/content>/))).slice(0, 1200), date: Date.parse(g(/<updated>([^<]+)<\/updated>/)) || Date.now(), tags: '' };
  });
}

const SOURCES = [
  // Reddit — official API (secret REDDIT_ID + REDDIT_SECRET); without it the public Atom feed is tried (often blocked for data centres)
  ...(process.env.REDDIT_ID
    ? REDDIT_SUBS.map((sub) => ({ id: 'reddit:' + sub, platform: 'reddit', fn: async () => redditMap(await getJson(`https://oauth.reddit.com/r/${sub}/new?limit=100`, { headers: { Authorization: 'Bearer ' + (await redditToken()) } })) }))
    : [{ id: 'reddit:rss (без ключа, одна лента на все разделы)', platform: 'reddit', fn: async () => atomEntries(await getText(`https://www.reddit.com/r/${REDDIT_SUBS.join('+')}/new/.rss?limit=100`), 'rd-') }]),
  ...REDDIT_Q.map((q) => ({ id: 'reddit-search:' + q, platform: 'reddit', needs: 'REDDIT_ID', fn: async () => redditMap(await getJson(`https://oauth.reddit.com/search?q=${encodeURIComponent(q)}&sort=new&t=week&limit=50`, { headers: { Authorization: 'Bearer ' + (await redditToken()) } })) })),
  // Stack Exchange — official API, no key needed (300 requests/day)
  ...[['sound', 'mastering'], ['sound', 'mixing'], ['music', 'mastering'], ['music', 'mixing'], ['music', 'template'], ['music', 'preset'], ['gamedev', 'composer'], ['gamedev', 'music'], ['video', 'music']].map(([site, q]) => ({ id: 'se:' + site + ':' + q, platform: 'stackexchange', fn: async () => {
    const j = await getJson(`https://api.stackexchange.com/2.3/search/advanced?order=desc&sort=creation&site=${site}&q=${q}&pagesize=50&filter=withbody`);
    return (j.items || []).map((x) => ({ uid: 'se-' + site + '-' + x.question_id, name: strip((x.owner || {}).display_name || ''), link: x.link, text: strip(x.title) + '\n' + strip(x.body).slice(0, 1200), date: x.creation_date * 1000, tags: (x.tags || []).join(' ') }));
  } })),
  // Mastodon — public tag timelines (no login)
  ...['mixingengineer', 'mastering', 'mixing', 'musicproduction', 'ableton', 'gamedev', 'indiedev', 'podcasting', 'youtube', 'composer', 'synth', 'edm'].map((tag) => ({ id: 'mastodon:' + tag, platform: 'mastodon', fn: async () => {
    const j = await getJson(`https://mastodon.social/api/v1/timelines/tag/${tag}?limit=40`);
    return (j || []).filter((s) => !s.reblog).map((s) => ({ uid: 'md-' + hash(s.uri || s.url), name: '@' + ((s.account || {}).acct || ''), link: s.url, text: strip(s.content).slice(0, 1200), date: Date.parse(s.created_at), tags: (s.tags || []).map((x) => x.name).join(' ') }));
  } })),
  // Lemmy — public search API
  ...['looking for mixing engineer', 'need mastering', 'mastering engineer', 'music for my game', 'composer for game', 'music for youtube', 'ableton template', 'serum presets', 'ghost producer'].map((q) => ({ id: 'lemmy:' + q, platform: 'lemmy', fn: async () => {
    const j = await getJson(`https://lemmy.world/api/v3/search?q=${encodeURIComponent(q)}&type_=Posts&sort=New&limit=30`);
    return (j.posts || []).map((p) => ({ uid: 'lm-' + hash(p.post.ap_id), name: (p.creator || {}).name ? '@' + p.creator.name + '@' + String(p.creator.actor_id || '').split('/')[2] : '', link: p.post.ap_id, text: strip(p.post.name) + '\n' + strip(p.post.body || '').slice(0, 1200), date: Date.parse(p.post.published), tags: ((p.community || {}).name) || '' }));
  } })),
  // Bluesky — public search API; if it asks for a login, the owner adds BSKY_HANDLE + BSKY_APP_PW (free app password, read-only use)
  ...['"looking for a mixing engineer"', '"looking for a mastering engineer"', '"need music for my"', '"composer for my game"', '"ableton template"', '"ghost producer"'].map((q) => ({ id: 'bluesky:' + q, platform: 'bluesky', fn: async () => {
    const headers = {};
    if (process.env.BSKY_HANDLE && process.env.BSKY_APP_PW) {
      if (!SOURCES._bsky) SOURCES._bsky = (await getJson('https://bsky.social/xrpc/com.atproto.server.createSession', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ identifier: process.env.BSKY_HANDLE, password: process.env.BSKY_APP_PW }) })).accessJwt;
      headers.Authorization = 'Bearer ' + SOURCES._bsky;
    }
    const host = headers.Authorization ? 'https://bsky.social' : 'https://public.api.bsky.app';
    const j = await getJson(`${host}/xrpc/app.bsky.feed.searchPosts?q=${encodeURIComponent(q)}&sort=latest&limit=50`, { headers });
    return (j.posts || []).map((p) => ({ uid: 'bs-' + hash(p.uri), name: '@' + ((p.author || {}).handle || ''), link: `https://bsky.app/profile/${(p.author || {}).handle}/post/${String(p.uri).split('/').pop()}`, text: String((p.record || {}).text || '').slice(0, 1200), date: Date.parse((p.record || {}).createdAt || p.indexedAt), tags: '' }));
  } })),
  // Forums (Gearspace, KVR, Reddit-free corners) — through Brave Search API (secret BRAVE_KEY, free 2000/month), last week only
  ...['site:gearspace.com "looking for" mastering engineer', 'site:gearspace.com "looking for" mixing engineer', 'site:kvraudio.com "looking for" composer OR producer OR mastering', 'forum "need someone to mix" my track', 'forum "looking for" "ghost producer"', '"looking for" "ableton template" forum'].map((q) => ({ id: 'brave:' + q, platform: 'forum', needs: 'BRAVE_KEY', fn: async () => {
    const j = await getJson(`https://api.search.brave.com/res/v1/web/search?q=${encodeURIComponent(q)}&freshness=pw&count=20`, { headers: { 'X-Subscription-Token': process.env.BRAVE_KEY } });
    return ((j.web && j.web.results) || []).map((x) => ({ uid: 'bv-' + hash(x.url), name: '', link: x.url, text: strip(x.title) + '\n' + strip(x.description || ''), date: Date.now(), tags: '', where: (x.url.split('/')[2] || '').replace(/^www\./, '') }));
  } })),
];

function exam() {
  const cases = JSON.parse(fs.readFileSync(path.join(__dirname, 'lead-radar/exam.json'), 'utf8'));
  let ok = 0; const bad = [];
  for (const c of cases) { const r = classify(c.text, c.tags || ''); if (r.cat === c.expect) ok++; else bad.push(`  ✗ ждали ${c.expect}, получили ${r.cat} (${r.why}): ${c.text.slice(0, 90)}`); }
  console.log(`Экзамен радара: ${ok}/${cases.length}`); bad.forEach((b) => console.log(b));
  process.exit(ok === cases.length ? 0 : 1);
}

async function send(items) {
  if (!process.env.RADAR_TOKEN) return { ok: false, why: 'нет секрета RADAR_TOKEN' };
  let added = 0, dup = 0;
  for (let i = 0; i < items.length; i += 50) {
    const r = await fetch(RADAR_URL, { method: 'POST', headers: { 'User-Agent': UA, 'Content-Type': 'application/json', Authorization: 'Bearer ' + process.env.RADAR_TOKEN }, body: JSON.stringify({ items: items.slice(i, i + 50) }), signal: AbortSignal.timeout(60000) }).catch((e) => ({ ok: false, status: e.message }));
    if (!r.ok) return { ok: false, why: 'CRM ответила ' + r.status, added, dup };
    const j = await r.json().catch(() => ({}));
    added += Number(j.added || 0); dup += Number(j.dup || 0);
  }
  return { ok: true, added, dup };
}

async function main() {
  if (process.argv.includes('--exam')) return exam();
  fs.mkdirSync(OUT, { recursive: true });
  let mem; try { mem = JSON.parse(fs.readFileSync(MEM, 'utf8')); } catch { mem = {}; }
  mem = { seen: {}, runs: 0, sources: {}, totals: {}, ...mem };
  // held = found but not yet accepted by the CRM; only hash → expiry is stored (the post itself is re-read on the next run)
  const waiting = SOURCES.filter((s) => s.needs && !process.env[s.needs]);
  const ready = SOURCES.filter((s) => !s.needs || process.env[s.needs]);
  const maxAge = Date.now() - 30 * 864e5;
  const leads = []; const byKey = {}; const health = []; const why = {};
  const seenNow = new Set();
  for (const s of ready) {
    const st = mem.sources[s.id] || (mem.sources[s.id] = { runs: 0, ok: 0, read: 0, hits: 0, failStreak: 0 });
    st.runs++;
    try {
      const items = await s.fn(); st.ok++; st.failStreak = 0; let fresh = 0, hits = 0;
      for (const it of items) {
        const h = hash(it.uid);
        if (!it.link || mem.seen[h] || seenNow.has(h) || (it.date && it.date < maxAge)) continue;
        seenNow.add(h); fresh++;
        const c = classify(it.text, it.tags);
        why[c.why] = (why[c.why] || 0) + 1;
        if (c.cat === 'none') { mem.seen[h] = Date.now(); continue; }
        hits++;
        const firstLine = it.text.split('\n')[0];
        leads.push({ h, platform: s.platform, cat: c.cat, item: { uid: it.uid, name: it.name || '', link: it.link, platform: s.platform, category: c.cat, looking: (firstLine + ' — ' + it.text.split('\n').slice(1).join(' ')).replace(/\s+/g, ' ').slice(0, 300), genre: genreOf(it.text), date: new Date(it.date || Date.now()).toISOString().slice(0, 10), source: 'Radar · ' + s.platform + (it.where ? ' · ' + it.where : '') } });
      }
      st.read += fresh; st.hits += hits;
      health.push(`- ${s.id}: ок, новых ${fresh}, заявок ${hits}`);
    } catch (e) { st.failStreak++; health.push(`- ${s.id}: ❌ ${String(e.message).slice(0, 80)}`); }
    await sleep(s.platform === 'reddit' ? 1200 : 800);
  }
  for (const l of leads) { const k = l.platform + '|' + l.cat; byKey[k] = (byKey[k] || 0) + 1; }

  let res = { ok: false, why: 'проба (--dry)' };
  if (DRY) leads.forEach((l) => console.log(`[${l.cat}] ${l.item.source} ${l.item.date}: ${l.item.looking.slice(0, 140)}`));
  else if (leads.length) res = await send(leads.map((l) => l.item));
  else res = { ok: true, added: 0, dup: 0 };
  if (res.ok) for (const l of leads) mem.seen[l.h] = Date.now();   // not sent → not marked: the next night tries again (posts up to 30 days)
  const cut = Date.now() - 45 * 864e5; for (const k of Object.keys(mem.seen)) if (mem.seen[k] < cut) delete mem.seen[k];
  if (DRY) return;
  mem.runs++; mem.last = new Date().toISOString().slice(0, 16);
  for (const [k, n] of Object.entries(byKey)) mem.totals[k] = (mem.totals[k] || 0) + (res.ok ? n : 0);
  fs.writeFileSync(MEM, JSON.stringify(mem, null, 1));

  const CAT_RU = { mixing: 'сведение', mastering: 'мастеринг', ghost: 'гост-продакшн', remake: 'ремейк', templates: 'шаблоны', presets: 'пресеты', video: 'музыка для видео/игр' };
  const plats = [...new Set(SOURCES.map((s) => s.platform))];
  const table = ['| Площадка | ' + Object.values(CAT_RU).join(' | ') + ' | всего |', '|---|' + Object.keys(CAT_RU).map(() => '---|').join('') + '---|',
    ...plats.map((p) => { const row = Object.keys(CAT_RU).map((c) => byKey[p + '|' + c] || 0); return `| ${p} | ${row.join(' | ')} | ${row.reduce((a, b) => a + b, 0)} |`; })];
  const totalAll = Object.values(mem.totals).reduce((a, b) => a + b, 0);
  const today = new Date().toISOString().slice(0, 10);
  const L = [`# Радар заявок — ${today}`, '',
    '_Робот Аналитика `tools/bots/lead-radar.js`: ищет людей, которые сами просят сведение, мастеринг, гост-продакшн, ремейк, шаблоны, пресеты, музыку для видео. Только читает публичное, никому не пишет. Ники и ссылки — только в Solid CRM → Potential (здесь их нет: репозиторий публичный)._', '',
    `**Найдено сегодня: ${leads.length}.** ` + (res.ok ? `В CRM: новых ${res.added ?? 0}, уже были ${res.dup ?? 0}.` : `⏸ В CRM не отправлено — ${res.why}. Находки не потеряны: робот попробует снова следующей ночью.`), '',
    ...table, '',
    `Отсеяно: предложения/реклама ${why.offer || 0} · без просьбы ${why['no-ask'] || 0} · не наша тема ${why['no-category'] || 0} · «как сделать самому» ${why.diy || 0} · просьба не о том ${why['not-tied'] || 0}.`, '',
    '## Источники', ...health,
    ...(waiting.length ? ['', `- ⏸ ждут ключ: ${[...new Set(waiting.map((s) => s.needs))].map((k) => ({ REDDIT_ID: 'Reddit API (REDDIT_ID + REDDIT_SECRET, бесплатно) — поиск по всему Reddit', BRAVE_KEY: 'Brave Search (BRAVE_KEY, бесплатно) — форумы Gearspace/KVR' }[k] || k)).join('; ')}`] : []), '',
    `_Всего отправлено в CRM за все ночи: ${totalAll}; прогонов ${mem.runs}._`];
  fs.writeFileSync(path.join(OUT, 'latest.md'), L.join('\n') + '\n');
  fs.mkdirSync(path.join(OUT, 'history'), { recursive: true });
  fs.writeFileSync(path.join(OUT, 'history', today + '.md'), L.join('\n') + '\n');
  console.log(L.slice(0, 4).join('\n')); console.log(health.join('\n'));
}
module.exports = { classify, genreOf };
if (require.main === module) main().catch((e) => { console.error(e); process.exit(1); });
