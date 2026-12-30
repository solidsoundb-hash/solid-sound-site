// PLUGIN WISHES — Analyst, one-off (owner 30.12.2026 via «Задачи»: «поройся на форумах хорошенько — какие плагины нужны продюсерам»).
// Reads PUBLIC thread titles / questions (no login, never posts): KVR forums, Ableton forum, Stack Exchange, Lemmy, Reddit (API key or RSS).
// Keeps only «wish / is there a plugin / looking for a device» posts, sorts them into categories, counts, and writes
// reports/clients/plugin-wishes-raw.md — titles and links to public threads only, no user names. Light: ~50 requests, 2 s apart.
'use strict';
const fs = require('fs');
const path = require('path');
const OUT = path.join(__dirname, '../../reports/clients/plugin-wishes-raw.md');
const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
const strip = (s) => String(s || '').replace(/<[^>]+>/g, ' ').replace(/&quot;/g, '"').replace(/&#0?39;|&apos;|&#x27;/g, "'").replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>').replace(/\s+/g, ' ').trim();

const WISH = /\b(wish (?:there was|there were|someone (?:would|made)|for a|list)|is there (?:a|any) (?:plugin|plug-?in|vst|device|m4l|max ?for ?live|tool|way|free)|looking for (?:a|an) (?:plugin|plug-?in|vst|device|m4l|tool|effect|synth)|(?:plugin|plug-?in|vst|device|m4l) (?:idea|request|that (?:can|does|will|would))|(?:does|do) (?:a|any) (?:plugin|vst|device) (?:like|that) |any (?:plugin|vst|device|m4l)s? (?:for|that|like)|what (?:plugin|vst|device)s? (?:do you use|for|is)|alternative to|cheaper (?:alternative|version)|free alternative|too expensive|max for live device (?:for|that|to)|m4l device (?:for|that|to)|recommend (?:a|me a) (?:plugin|vst|device))\b/i;
const CATS = [
  ['MIDI-генератор / аккорды / мелодии', /\b(midi|chord|arpegg|melody|progression|generat|sequenc|euclid|random|humani[sz]|groove|scale)\w*/i],
  ['Сайдчейн / громкость / огибающие', /\b(sidechain|side-chain|ducking|volume shap|envelope follow|lfo ?tool|pump)\w*/i],
  ['Сатурация / дисторшн / тёплый звук', /\b(saturat|distort|tape|warmth|analog|clip(?:per|ping)|overdrive|exciter|harmonic)\w*/i],
  ['Анализ микса / референс / громкость', /\b(analy[sz]|reference|lufs|loudness|meter|spectrum|masking|collision|frequency clash|mix check|compare)\w*/i],
  ['Вокал / тюн / де-эссер', /\b(vocal|voice|tune|pitch correct|autotune|de-?ess|harmoni[sz]er|formant|vocoder)\w*/i],
  ['Барабаны / кик / транзиенты', /\b(drum|kick|snare|hi-?hat|transient|percussion|909|808|groove box|drum machine)\w*/i],
  ['Бас / низ / фаза', /\b(bass|sub|low end|phase|mono(?:ize)?|kick and bass)\w*/i],
  ['Ревер / дилей / пространство', /\b(reverb|delay|echo|space|room|stereo|width|imager|haas|panning|pan law)\w*/i],
  ['EQ / компрессия / динамика', /\b(eq|equali[sz]|compress|limiter|dynamic|multiband|gate|expander|de-?ess)\w*/i],
  ['Синтез / звук / сэмплы', /\b(synth|wavetable|granular|sampler|resynth|sound design|oscillator|morph|preset)\w*/i],
  ['Маршрутизация / контроллеры / работа в Ableton', /\b(routing|output|controller|macro|automation|clip|launch|workflow|organi[sz]|session|arrangement|template|map(?:ping)?|cc\b)\w*/i],
  ['Аудио → MIDI / стемы / ИИ', /\b(audio to midi|stem|separat|split|ai\b|machine learning|demix|transcri)\w*/i],
];
const catOf = (t) => { for (const [name, re] of CATS) if (re.test(t)) return name; return 'Другое'; };

async function get(url, json) {
  for (let i = 0; i < 2; i++) {
    try {
      const r = await fetch(url, { headers: { 'User-Agent': UA, Accept: json ? 'application/json' : 'text/html,application/xml' }, signal: AbortSignal.timeout(30000) });
      if (r.ok) return json ? r.json() : r.text();
      if (r.status === 429 || r.status >= 500) { await sleep(6000); continue; }
      throw new Error('HTTP ' + r.status);
    } catch (e) { if (i === 1 || /^HTTP 4/.test(e.message)) throw e; await sleep(3000); }
  }
  throw new Error('retries');
}

const found = []; const health = [];
const add = (src, title, text, link, date) => { const t = strip(title); const full = t + ' ' + strip(text || ''); if (date && date < '2021') return; if (/Feature Wishlist/.test(src) ? !/^(re:|announc|sticky)/i.test(t) : WISH.test(full)) found.push({ src, title: t.slice(0, 160), link, cat: catOf(full), date: date || '' }); };

async function phpbbForums(name, base, wanted, pages) {
  // find forum ids by name on the index page, then read thread titles from the first N listing pages
  const idx = await get(base + '/index.php');
  const forums = [...idx.matchAll(/viewforum\.php\?f=(\d+)[^"]*"[^>]*>([^<]+)</g)].map((m) => ({ id: m[1], title: strip(m[2]) })).filter((f) => wanted.test(f.title));
  const uniq = [...new Map(forums.map((f) => [f.id, f])).values()].slice(0, 6);
  for (const f of uniq) {
    let n = 0;
    const np = /Feature Wishlist|Max For Live/i.test(f.title) ? pages * 2 : pages;
    for (let p = 0; p < np; p++) {
      try {
        const html = await get(`${base}/viewforum.php?f=${f.id}&start=${p * 30}`);
        for (const m of html.matchAll(/<a href="\.?\/?viewtopic\.php\?([^"]*t=\d+[^"]*)"[^>]*class="topictitle"[^>]*>([^<]+)</g)) { n++; add(name + ' · ' + f.title, m[2], '', base + '/viewtopic.php?' + m[1].replace(/&amp;/g, '&').replace(/&?sid=[0-9a-f]+/, '')); }
      } catch (e) { health.push(`- ${name} · ${f.title} стр.${p + 1}: ❌ ${e.message}`); break; }
      await sleep(2000);
    }
    health.push(`- ${name} · ${f.title}: заголовков ${n}`);
  }
  if (!uniq.length) health.push(`- ${name}: разделы не найдены`);
}

async function main() {
  // 1) KVR forums (phpBB): Effects, Instruments, Hosts/DAW, Plugin development wishes
  try { await phpbbForums('KVR', 'https://www.kvraudio.com/forum', /^(Effects|Instruments|Hosts|DSP and Plugin Development|Getting Started)/i, 5); } catch (e) { health.push('- KVR: ❌ ' + e.message); }
  // 2) Ableton forum (phpBB): Max for Live, Production techniques, Feature wishlist
  try { await phpbbForums('Ableton forum', 'https://forum.ableton.com', /(Max For Live|Production|Feature Wishlist|Live Talk|Tips)/i, 5); } catch (e) { health.push('- Ableton forum: ❌ ' + e.message); }
  // 3) Stack Exchange (API)
  for (const [site, q] of [['sound', 'plugin'], ['music', 'plugin'], ['sound', 'vst'], ['music', 'vst'], ['music', 'ableton']]) {
    try {
      const j = await get(`https://api.stackexchange.com/2.3/search/advanced?order=desc&sort=creation&site=${site}&q=${q}&pagesize=100&filter=withbody`, true);
      let n = 0; for (const x of j.items || []) { n++; add('Stack Exchange ' + site, x.title, String(x.body).slice(0, 600), x.link, new Date(x.creation_date * 1000).toISOString().slice(0, 10)); }
      health.push(`- Stack Exchange ${site} «${q}»: вопросов ${n}`);
    } catch (e) { health.push(`- Stack Exchange ${site}: ❌ ${e.message}`); }
    await sleep(1500);
  }
  // 4) Lemmy
  for (const q of ['plugin', 'vst', 'max for live', 'ableton device']) {
    try {
      const j = await get(`https://lemmy.world/api/v3/search?q=${encodeURIComponent(q)}&type_=Posts&sort=TopAll&limit=50`, true);
      let n = 0; for (const p of j.posts || []) { n++; add('Lemmy', p.post.name, String(p.post.body || '').slice(0, 600), p.post.ap_id, String(p.post.published).slice(0, 10)); }
      health.push(`- Lemmy «${q}»: постов ${n}`);
    } catch (e) { health.push(`- Lemmy «${q}»: ❌ ${e.message}`); }
    await sleep(1500);
  }
  // 5) Reddit — only with the official API key (data centres are blocked otherwise)
  if (process.env.REDDIT_ID) {
    try {
      const auth = Buffer.from(process.env.REDDIT_ID + ':' + process.env.REDDIT_SECRET).toString('base64');
      const tok = (await (await fetch('https://www.reddit.com/api/v1/access_token', { method: 'POST', headers: { Authorization: 'Basic ' + auth, 'User-Agent': UA, 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'grant_type=client_credentials' })).json()).access_token;
      for (const sub of ['edmproduction', 'ableton', 'WeAreTheMusicMakers', 'musicproduction', 'TechnoProduction', 'AudioProductionDeals', 'maxforlive']) for (const q of ['"is there a plugin"', '"wish there was"', '"max for live device"', '"plugin that"', 'alternative expensive plugin']) {
        try {
          const r = await fetch(`https://oauth.reddit.com/r/${sub}/search?q=${encodeURIComponent(q)}&restrict_sr=1&sort=top&t=year&limit=50`, { headers: { Authorization: 'Bearer ' + tok, 'User-Agent': UA } });
          const j = await r.json(); for (const c of (j.data || {}).children || []) add('Reddit r/' + sub, c.data.title, String(c.data.selftext || '').slice(0, 600), 'https://www.reddit.com' + c.data.permalink, new Date(c.data.created_utc * 1000).toISOString().slice(0, 10));
        } catch (e) { /* one query failed — go on */ }
        await sleep(1200);
      }
      health.push('- Reddit: прочитан через API');
    } catch (e) { health.push('- Reddit: ❌ ' + e.message); }
  } else health.push('- Reddit: ⏸ нет ключа REDDIT_ID (без него Reddit не пускает GitHub)');

  const seen = new Set(); const uniq = found.filter((f) => { const k = f.title.toLowerCase(); if (seen.has(k)) return false; seen.add(k); return true; });
  const byCat = {}; for (const f of uniq) (byCat[f.cat] = byCat[f.cat] || []).push(f);
  const order = Object.entries(byCat).sort((a, b) => b[1].length - a[1].length);
  const L = [`# Желания по плагинам — сырые данные (${new Date().toISOString().slice(0, 10)})`, '',
    '_Разовый робот Аналитика `tools/bots/plugin-wishes.js`. Только заголовки публичных тем, без ников. Итог с выводами — `reports/clients/plugin-wishes.md`._', '',
    `**Всего тем-желаний: ${uniq.length}.**`, '', '| Категория | Тем |', '|---|---|', ...order.map(([c, a]) => `| ${c} | ${a.length} |`), '',
    ...order.flatMap(([c, a]) => [`## ${c} (${a.length})`, ...a.slice(0, 40).map((f) => `- [${f.title.replace(/[\[\]|]/g, ' ')}](${f.link}) — ${f.src}${f.date ? ', ' + f.date : ''}`), '']),
    '## Источники', ...health];
  fs.mkdirSync(path.dirname(OUT), { recursive: true });
  fs.writeFileSync(OUT, L.join('\n') + '\n');
  console.log(L.slice(0, 20).join('\n')); console.log(health.join('\n'));
}
main().catch((e) => { console.error(e); process.exit(1); });
