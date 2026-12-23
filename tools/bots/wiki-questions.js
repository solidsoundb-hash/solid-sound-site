#!/usr/bin/env node
// Робот «статьи для вики из вопросов людей» (Разработчик по ТЗ Копирайтера docs/copy/wiki-from-questions.md, 23.12.2026).
// Только черновики в git: docs/wiki-drafts/<дата>-<slug>.md + отчёт reports/copywriter/wiki-questions.md. На сайт НИЧЕГО не пишет:
// к сайту ровно 1 GET хаба вики (node fetch, наша подпись), ни одного POST и ни одного запроса к wp-json.
// Источники — из репозитория: reports/analyst/questions-daily.md, pains.json, stats-daily.json (miss), reports/support/morning.md.
// ИИ: Cloudflare Workers AI (CF_ACCOUNT_ID, CF_API_TOKEN), потолок 6 вызовов; без ключа — только отчёт со списком тем.
// MODE=probe — только отчёт (без ИИ и без черновиков); MODE=run — полный прогон. OFFLINE=1 — без запроса к сайту (экзамен).
'use strict';
const fs = require('fs'), path = require('path');
const ROOT = path.resolve(__dirname, '../..');
const R = p => path.join(ROOT, p);
const MODE = process.env.MODE || 'run';
const SITE = 'https://solid-sound.net';
const UA = 'Mozilla/5.0 (compatible; SolidSound-robot)';
const CF_ID = process.env.CF_ACCOUNT_ID || '', CF_TOKEN = process.env.CF_API_TOKEN || '';
const MODELS = ['@cf/meta/llama-3.3-70b-instruct-fp8-fast', '@cf/meta/llama-3.1-8b-instruct'];
const MAX_AI = 6;
let aiUsed = 0, aiNote = '';
const today = new Date().toISOString().slice(0, 10);
const readJ = (p, d) => { try { return JSON.parse(fs.readFileSync(R(p), 'utf8')); } catch (e) { return d; } };
const readT = p => { try { return fs.readFileSync(R(p), 'utf8'); } catch (e) { return ''; } };

/* ---------- 1. collect ---------- */
function norm(t) { return String(t || '').replace(/https?:\/\/\S+/g, '').replace(/\s+/g, ' ').trim().slice(0, 200); }
function collect() {
  const qs = [], miss = {}, notes = [];
  const add = (t, src, url, views) => { const n = norm(t); if (n.length > 8) qs.push({ t: n, low: n.toLowerCase(), src, url: url || '', views: +views || 0 }); };
  const qd = readT('reports/analyst/questions-daily.md');
  for (const m of qd.matchAll(/\|\s*\d+\s*\|\s*\[«(.+?)»\]\((https?:[^)]+)\)\s*\|[^|]*\|\s*([\d ]+)\s*\/\s*\d+/g)) add(m[1], 'questions', m[2], m[3]);
  notes.push('вопросы артистов: ' + qs.length);
  const pn = readJ('reports/analyst/pains.json', {});
  let np = 0;
  for (const t of (pn.top || [])) for (const e of (t.examples || [])) { add(e.t, 'pains', e.url, e.views); np++; }
  notes.push('боли (pains.json): ' + np);
  const st = readJ('reports/analyst/stats-daily.json', {});
  const since = new Date(Date.now() - 7 * 864e5).toISOString().slice(0, 10);
  for (const d of (st.miss || [])) if (!d.d || d.d >= since) for (const [q, n] of Object.entries(d.q || {})) miss[q] = (miss[q] || 0) + n;
  const mo = readT('reports/support/morning.md');
  let nf = 0;
  const fsec = mo.split(/^## Форум/m)[1] || '';
  for (const m of (fsec.split(/^## /m)[0] || '').matchAll(/^- (.+?) \(\d{4}-\d\d-\d\d\) — (https?:\S+)/gm)) { if (/\?|how|why|what/i.test(m[1])) { add(m[1], 'forum', m[2], 0); nf++; } }
  notes.push('форум: ' + nf, 'чат: нет данных');
  return { qs, miss, notes };
}

/* ---------- 2. filter (no AI) ---------- */
const OFF = [
  /\bguitar|гитар|singing technique|вокальн\w* техник|how to sing|orchestra|оркестр|sheet music|\bнот[ыа]\b|music theory homework|piano lesson/i,
  /lawsuit|суд\b|судеб|court|\btax|налог|ascap|\bbmi\b|\bprs\b|royalt\w* (payout|distribut)|distribute royalties|авторск\w* прав\w* .*(суд|иск)/i,
  /^\[demo\]|\[demo\]|оцените|rate my|feedback on my|послушайте мой|for sale|продам|куплю|promo code/i,
];
const MOOD = /^(peaceful|relaxing|morning|calmness|happiness|tender|soothing|hopeful|comfort\w*|cinematic|dark|uplifting|sad|chill|epic|calm|dreamy|romantic|emotional|ambient|melancholic|energetic|happy)$/i;
function keep(q) { return !OFF.some(r => r.test(q.t)); }

/* ---------- 3. group (keywords, or AI 4.1) ---------- */
const TOPICS = [ // [key, regex, main phrase, title a person would google] — order matters: the first match wins
  ['formats', /flac|lossless|bitrate|bit depth|sample rate|\bwav\b|\bmp3\b|dither/i, 'audio formats', 'WAV, FLAC or MP3: which format and settings?'],
  ['cables', /\b(ts|trs|xlr|balanced|unbalanced|cable|кабел)/i, 'balanced vs unbalanced cables', 'Balanced vs unbalanced cables: what goes where?'],
  ['latency', /latency|cpu|buffer|crackl|затримк|задержк|overload/i, 'ableton cpu latency', 'How to fix CPU overload and latency in Ableton'],
  ['loudness', /lufs|loud|limiter|true peak|громк|0 ?db|mastering level/i, 'how loud master', 'How loud should my master be?'],
  ['mud', /muddy|mud\b|low end|bass and kick|kick and bass|dull|amateur/i, 'muddy mix low end', 'Why does my mix sound muddy or dull?'],
  ['drums', /\bdrums?\b|snare|hi-?hats?|\bhats\b|percussion|groove|swing|punchy|барабан|ударн/i, 'punchy drums', 'How to make drums punchy and groovy'],
  ['compression', /sidechain|компрес|сайдчейн|\bcompressor|compression (on|ratio|attack|release)/i, 'compression sidechain', 'How to use compression and sidechain'],
  ['vocal-mix', /(vocal|voice|вокал)s?.{0,40}(mix|sit|buried|on top|eq\b|compress|de-?ess|depth|clarity|stand out|duck)|(mix|buried|sit).{0,40}(vocal|voice|вокал)/i, 'vocals sit in mix', 'How to make vocals sit in the mix'],
  ['vocals', /vocal|вокал|microphone|\bmics?\b|мікрофон|микрофон|record(ing)? voice|pitch shift/i, 'record vocals at home', 'How to record clean vocals at home'],
  ['reverb', /reverb|delay|stereo|width|depth|space/i, 'reverb width depth', 'How to use reverb, delay and width'],
  ['synth', /serum|synth|preset|patch|sound design|recreate|oscillat/i, 'recreate sound synth', 'How to recreate a sound on a synth'],
  ['kick', /\bkick|rumble|бочк/i, 'techno kick', 'How to make a techno kick'],
  ['label', /label|лейбл|demo\b|демо|signed/i, 'label demo', 'How to send a demo to a label'],
  ['release', /release|distribut|spotify|streaming|дистриб|релиз|\bep\b|album|vinyl/i, 'release music', 'How to release your music'],
  ['dj', /\bdj\b|диджей|gig|booking|promoter/i, 'dj gigs', 'How to get DJ gigs'],
  ['ableton', /ableton|arrang|workflow|midi|routing|daw\b|роутинг|keyboard|two computers/i, 'ableton workflow', 'How to set up an Ableton project for a faster workflow'],
  ['monitor', /monitor|headphone|навушник|наушник|speaker|room|acoustic/i, 'studio monitoring', 'Headphones or monitors: how to mix at home'],
  ['mixing', /\bmix(ing)?\b|зведен|сведен|\beq\b|equaliz/i, 'mixing basics', 'Mixing basics: where to start'],
];
function groupKw(qs) {
  const g = {};
  for (const q of qs) {
    const t = TOPICS.find(([, re]) => re.test(q.t));
    const k = t ? t[0] : 'other';
    (g[k] = g[k] || { key: k, keyword: t ? t[2] : 'other', title: t ? t[3] : '', qs: [] }).qs.push(q);
  }
  return Object.values(g).filter(v => v.key !== 'other');
}
async function ai(messages, temperature, max_tokens) {
  if (!CF_ID || !CF_TOKEN) { aiNote = 'пропущено (нет ключа)'; return null; }
  if (aiUsed >= MAX_AI) { aiNote = `потолок ${MAX_AI} вызовов`; return null; }
  for (const model of MODELS) {
    if (aiUsed >= MAX_AI) break;
    aiUsed++;
    try {
      const r = await fetch(`https://api.cloudflare.com/client/v4/accounts/${CF_ID}/ai/run/${model}`, {
        method: 'POST', headers: { Authorization: 'Bearer ' + CF_TOKEN, 'Content-Type': 'application/json' },
        body: JSON.stringify({ messages, temperature, max_tokens }), signal: AbortSignal.timeout(120000) });
      const j = await r.json().catch(() => null);
      if (r.ok && j && j.success) return String((j.result || {}).response || '');
      aiNote = `ошибка Cloudflare ${r.status}`;
    } catch (e) { aiNote = 'сбой сети: ' + e.message.slice(0, 60); }
  }
  return null;
}
const P41 = 'You group questions from music producers and DJs into topics for a help wiki.\nInput: a numbered list of questions. Output ONLY JSON:\n{"topics":[{"title":"<the question a person would type into Google, max 70 chars>","ids":[<question numbers>],"keyword":"<2-4 word main phrase>"}]}\nRules: one topic = one problem with one answer. Merge only true duplicates. Max 15 topics. Skip questions about lawsuits, taxes, royalty payouts of a specific society, or feedback on one person\'s track.';
async function groupAi(qs) {
  const list = qs.slice(0, 80);
  const out = await ai([{ role: 'system', content: P41 }, { role: 'user', content: list.map((q, i) => `${i + 1}. ${q.t}`).join('\n') }], 0.2, 1500);
  if (!out) return null;
  try {
    const j = JSON.parse(out.match(/\{[\s\S]*\}/)[0]);
    return (j.topics || []).slice(0, 15).map((t, i) => ({ key: 'ai' + i, title: String(t.title || '').slice(0, 70), keyword: String(t.keyword || '').toLowerCase(),
      qs: (t.ids || []).map(n => list[n - 1]).filter(Boolean) })).filter(t => t.title && t.qs.length);
  } catch (e) { aiNote = 'ИИ вернул не JSON — группировка по словам'; return null; }
}

/* ---------- 4. what the wiki already has ---------- */
async function wikiHave() {
  const have = new Set();
  if (!process.env.OFFLINE) {
    try {
      const r = await fetch(SITE + '/en/wiki/', { headers: { 'User-Agent': UA }, signal: AbortSignal.timeout(30000) });
      const h = await r.text();
      for (const m of h.matchAll(/\/en\/wiki\/([a-z0-9-]+)\//g)) have.add(m[1]);
      if (!have.size) have.add('__hub_unread_' + r.status);
    } catch (e) { have.add('__hub_error'); }
  }
  try { for (const d of fs.readdirSync(R('site-content'))) { const m = d.match(/^wiki-(.+)$/); if (m) have.add(m[1]); } } catch (e) {}
  try { for (const f of fs.readdirSync(R('docs/wiki-drafts'))) have.add(f.replace(/^\d{4}-\d\d-\d\d-/, '').replace(/\.md$/, '')); } catch (e) {}
  return [...have];
}
const SYN = { 'audio formats': ['format'], 'muddy mix low end': ['muddy'], 'release music': ['release'], 'ableton workflow': ['ableton'], 'studio monitoring': ['headphone'], 'balanced vs unbalanced cables': ['cable', 'balanced'], 'ableton cpu latency': ['latency', 'cpu'], 'how loud master': ['loud', 'master'],
  'compression sidechain': ['compression', 'sidechain'], 'record vocals at home': ['vocal'], 'reverb width depth': ['reverb', 'width'],
  'recreate sound synth': ['recreate', 'synth'], 'techno kick': ['kick'], 'label demo': ['label', 'demo'], 'dj gigs': ['dj'], 'mixing basics': ['mixing'] };
function covered(t, have) {
  const words = (SYN[t.keyword] || t.keyword.split(/\s+/).filter(w => w.length > 3));
  const hit = have.find(s => words.length && words.every(w => s.includes(w)));
  const near = hit || have.find(s => words.some(w => w.length > 3 && s.includes(w)));
  return hit ? { has: true, slug: hit } : near ? { has: false, like: near } : { has: false };
}

/* ---------- 5. score + products ---------- */
const OURS = [
  [/mix|muddy|eq|compress|sidechain|vocal/i, ['/en/services-prices/', '/en/free-demo-feedback/']],
  [/master|lufs|loud|limiter|peak/i, ['/en/services-prices/']],
  [/ableton|arrang|workflow|routing|latency|cpu/i, ['/en/all-products/']],
  [/techno|kick|rumble|bass/i, ['/en/templates/']],
  [/serum|sound design|preset|synth/i, ['/en/presets/']],
  [/label|demo|release/i, ['/en/free-demo-feedback/']],
  [/video|royalty/i, ['/en/music/']],
];
function links(t) { const s = t.title + ' ' + t.keyword; const o = new Set(); for (const [re, l] of OURS) if (re.test(s)) l.forEach(x => o.add(x)); return [...o]; }
function score(t) {
  const src = new Set(t.qs.map(q => q.src)).size, views = t.qs.reduce((a, q) => a + q.views, 0);
  return Math.round((t.qs.length * 3 + src * 2 + Math.log10(views + 1) + (links(t).length ? 3 : 0)) * 10) / 10;
}

/* ---------- 6–8. draft + self-check ---------- */
const BANNED = ["in today's world", "whether you're a beginner or a pro", 'look no further', 'game-changer', 'game changer', 'elevate', 'unleash', 'take your', 'next level',
  'ultimate guide', 'dive into', 'delve', "it's important to note", 'in conclusion', 'the world of music production', 'journey', 'landscape', 'crucial', 'plethora'];
const P42 = 'You write a help article for Solid Wiki, the free guide of Solid Sound (Ableton templates, Serum presets, mixing and mastering studio).\nReader: a producer or DJ who just googled this question. Write in plain, friendly English, like an engineer explaining to a friend.\nFormat (Markdown):\n- Title: the question or a direct "How to …", max 60 characters.\n- Meta description: max 155 characters, the answer in short.\n- First 2 sentences: the direct answer (max 45 words). No intro, no history.\n- 3-5 H2 sections with practical steps; numbered steps where order matters.\n- A "Common mistakes" section (3-5 bullets).\n- "FAQ" with 3-5 questions, each answered in 40-80 words; the first sentence of each answer answers it.\n- 600-1000 words in total.\nRules:\n- Only common, verifiable studio practice. If you give a number (dB, LUFS, Hz, ms), it must be a widely used rule of thumb; mark each number with [check].\n- No invented studies, statistics, quotes, people or brands\' features.\n- Mention Solid Sound at most twice, only where it helps: link to the products/services given, never as an ad.\n- Use the main phrase naturally, at most 3 times. No keyword lists.\n- Banned: "in today\'s world", "whether you\'re a beginner or a pro", "look no further", "game-changer", "elevate", "unleash", "take your … to the next level", "ultimate guide", "dive into", "delve", "it\'s important to note", "in conclusion", "the world of music production", "journey", "landscape", "crucial", "plethora".\nOutput only the article.';
function check(md, t, allowed) {
  const e = [];
  const lines = md.split('\n');
  const title = (lines.find(l => /^#\s/.test(l)) || '').replace(/^#\s+/, '');
  const meta = (md.match(/meta description:?\**\s*(.+)/i) || [])[1] || '';
  const body = md.replace(/^#.*$/gm, '').replace(/meta description:.*$/gim, '');
  const words = body.split(/\s+/).filter(Boolean).length;
  const sent = body.replace(/\s+/g, ' ').trim().split(/(?<=[.!?])\s+/).slice(0, 2).join(' ');
  const h2 = (md.match(/^##\s/gm) || []).length;
  const faqPart = md.split(/^##\s*FAQ/im)[1] || '';
  const faqQ = (faqPart.match(/^(###\s|\*\*Q|\*\*.+\?\*\*|.+\?\s*$)/gm) || []).length;
  if (!title || title.length > 60) e.push(`заголовок ${title.length} знаков (нужно ≤ 60)`);
  if (!meta || meta.length > 155) e.push(`description ${meta.length} знаков (нужно 1–155)`);
  if (sent.split(/\s+/).length > 45) e.push('первые 2 предложения длиннее 45 слов');
  if (words < 600 || words > 1000) e.push(`объём ${words} слов (нужно 600–1000)`);
  if (h2 < 3 || h2 > 7) e.push(`H2: ${h2} (нужно 3–5 + Common mistakes + FAQ)`);
  if (!/^##\s*Common mistakes/im.test(md)) e.push('нет «Common mistakes»');
  if (!/^##\s*FAQ/im.test(md)) e.push('нет «FAQ»'); else if (faqQ < 3 || faqQ > 5) e.push(`FAQ: ${faqQ} вопросов (нужно 3–5)`);
  const low = md.toLowerCase(); const ban = BANNED.filter(b => low.includes(b));
  if (ban.length) e.push('запрещённые фразы: ' + ban.join(', '));
  const kw = t.keyword && t.keyword !== 'other' ? (body.split(/^##\s*FAQ/im)[0].toLowerCase().split(t.keyword).length - 1) : 0;
  if (kw > 3) e.push(`главная фраза «${t.keyword}» ${kw} раз (≤ 3)`);
  const nums = (body.match(/\b\d+(?:\.\d+)?\s?(?:dB|LUFS|Hz|kHz|ms|%)/g) || []).length, checks = (body.match(/\[check\]/g) || []).length;
  if (nums > checks) e.push(`чисел ${nums}, меток [check] ${checks}`);
  const ext = [...md.matchAll(/\]\((https?:\/\/[^)]+)\)/g)].map(m => m[1]).filter(u => !u.startsWith(SITE));
  const bad = [...md.matchAll(/\]\((\/[^)]+)\)/g)].map(m => m[1]).filter(u => !allowed.includes(u));
  if (ext.length) e.push('чужие ссылки: ' + ext.slice(0, 3).join(', '));
  if (bad.length) e.push('ссылки не из списка: ' + bad.slice(0, 3).join(', '));
  const ss = (body.match(/Solid Sound/g) || []).length; if (ss > 2) e.push(`«Solid Sound» ${ss} раз (≤ 2)`);
  return { errors: e, words, nums_to_check: checks, title };
}
function slugify(s) { return s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 60) || 'topic'; }
function persona(t) { const s = t.title + ' ' + t.keyword; return /dj|gig|book/i.test(s) ? 'диджей' : /vocal|mic|sing/i.test(s) ? 'вокалист' : /master|lufs|label|release/i.test(s) ? 'опытный продюсер' : 'начинающий продюсер'; }
async function draft(t) {
  const allowed = links(t);
  const facts = `Topic: ${t.title}\nMain phrase: ${t.keyword}\nQuestions people asked (verbatim):\n${t.qs.slice(0, 8).map(q => '- ' + q.t).join('\n')}\nOur pages you may link (relative URLs, max 2 mentions): ${allowed.join(', ') || 'none'}`;
  let md = await ai([{ role: 'system', content: P42 }, { role: 'user', content: facts }], 0.4, 1800);
  if (!md) return null;
  let c = check(md, t, allowed);
  if (c.errors.length) {
    const md2 = await ai([{ role: 'system', content: P42 }, { role: 'user', content: facts + '\n\nYour previous draft broke these rules, rewrite it and fix them:\n- ' + c.errors.join('\n- ') + '\n\nPrevious draft:\n' + md }], 0.4, 1800);
    if (md2) { md = md2; c = check(md, t, allowed); }
  }
  const slug = slugify(c.title || t.title);
  const head = ['---', `title: ${JSON.stringify(c.title || t.title)}`, `slug: ${slug}`, `status: ${c.errors.length ? 'needs-fix' : 'draft-ai'}`, `topic_score: ${t.score}`,
    'questions:', ...t.qs.slice(0, 8).map(q => `  - ${JSON.stringify(q.t + (q.url ? ' — ' + q.url : ''))}`), `persona: ${persona(t)}`, `links: ${JSON.stringify(allowed)}`,
    `checks: {words: ${c.words}, banned: ${c.errors.filter(x => x.startsWith('запрещ')).length}, numbers_to_check: ${c.nums_to_check}}`,
    ...(c.errors.length ? ['errors:', ...c.errors.map(x => '  - ' + JSON.stringify(x))] : []), '---', ''].join('\n');
  fs.mkdirSync(R('docs/wiki-drafts'), { recursive: true });
  const f = `docs/wiki-drafts/${today}-${slug}.md`;
  fs.writeFileSync(R(f), head + md.trim() + '\n');
  return { file: f, status: c.errors.length ? 'needs-fix' : 'draft-ai' };
}

/* ---------- main ---------- */
if (require.main === module) (async () => {
  const { qs, miss, notes } = collect();
  const mem = readJ('reports/copywriter/memory.json', { rejected: [], done: [] });
  const kept = qs.filter(keep);
  const catalog = Object.entries(miss).filter(([q]) => MOOD.test(q.trim())).sort((a, b) => b[1] - a[1]);
  const wikiQs = Object.entries(miss).filter(([q]) => !MOOD.test(q.trim()) && q.split(/\s+/).length >= 3).map(([q, n]) => ({ t: q, low: q, src: 'site-search', url: '', views: n }));
  const pool = kept.concat(wikiQs);
  let topics = (MODE === 'run' ? await groupAi(pool) : null) || groupKw(pool);
  const have = await wikiHave();
  const rej = new Set([...(mem.rejected || []), ...(mem.done || [])].map(s => String(s).toLowerCase()));
  topics = topics.filter(t => !rej.has(t.title.toLowerCase()) && !rej.has(t.keyword));
  for (const t of topics) { t.cov = covered(t, have); t.score = score(t); t.links = links(t); }
  topics.sort((a, b) => b.score - a.score);
  const pick = topics.filter(t => !t.cov.has).slice(0, 2);
  const drafts = [];
  if (MODE === 'run') for (const t of pick) drafts.push(await draft(t));
  const L = [`# Вопросы для вики — ${today} (${MODE})`, '', 'Робот docs/copy/wiki-from-questions.md. Только черновики в git: на сайт ничего не пишется (1 GET хаба вики, 0 POST, 0 wp-json).', '',
    '## Выбрано (1–2)', '| Тема | Балл | Вопросов / источников / просмотров | Наш товар | Черновик |', '|---|---|---|---|---|'];
  pick.forEach((t, i) => { const d = drafts[i];
    L.push(`| ${t.title} | ${t.score} | ${t.qs.length} / ${new Set(t.qs.map(q => q.src)).size} / ${t.qs.reduce((a, q) => a + q.views, 0)} | ${t.links.join(', ') || '—'} | ${d ? `[${d.status}](../../${d.file})` : (MODE === 'run' ? 'нет (ИИ: ' + (aiNote || 'сбой') + ')' : '— (probe)')} |`); });
  if (!pick.length) L.push('| — | | | | |');
  L.push('', '## Ещё 10 тем', '| Тема | Балл | Пример вопроса | Есть в вики? |', '|---|---|---|---|');
  for (const t of topics.filter(x => !pick.includes(x)).slice(0, 10)) {
    const ex = t.qs.slice().sort((a, b) => b.views - a.views)[0];
    L.push(`| ${t.title} | ${t.score} | ${ex.url ? `[${ex.t.slice(0, 70)}](${ex.url})` : ex.t.slice(0, 70)} | ${t.cov.has ? 'да: ' + t.cov.slug : t.cov.like ? 'похоже на ' + t.cov.like : 'нет'} |`);
  }
  L.push('', '## Для каталога (поиск по сайту без результата)', catalog.length ? catalog.map(([q, n]) => `${q} ×${n}`).join(', ') + ' → не статьи, а теги/подборки товаров' : '—',
    '', '## Источники и сбои', ...notes.map(n => '- ' + n), `- отсеяно фильтром: ${qs.length - kept.length} из ${qs.length}`,
    `- вики: ${have.filter(s => !s.startsWith('__')).length} тем${have.some(s => s.startsWith('__')) ? ' (хаб не прочитан: ' + have.find(s => s.startsWith('__')) + ')' : ''}`,
    `- ИИ: ${MODE === 'probe' ? 'не нужен (probe)' : aiUsed ? `вызовов ${aiUsed} из ${MAX_AI}${aiNote ? ' · ' + aiNote : ''}` : (aiNote || 'пропущено')}`);
  fs.mkdirSync(R('reports/copywriter'), { recursive: true });
  fs.writeFileSync(R('reports/copywriter/wiki-questions.md'), L.join('\n') + '\n');
  console.log(L.join('\n'));
})().catch(e => { console.error(e); process.exit(1); });
module.exports = { keep, MOOD, groupKw, covered, check, BANNED };
