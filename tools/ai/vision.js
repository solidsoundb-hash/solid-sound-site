// «Глаза» для роботов (18.12.2026, владелец: «для всех ботов сделаем ИИ»; план — docs/ai-robots-plan.md).
// Снимок → JSON проблем: пусто / наезд / невидимая кнопка / белый блок в тёмном стиле / текст не на том языке / сломано.
// Бесплатно: GitHub Models из Actions (GITHUB_TOKEN, permissions: models: read). На сайт — 0 запросов: смотрит уже снятые снимки.
// Экономно: кэш по хэшу снимка (reports/ai/cache.json), потолок AI_MAX на прогон и AI_DAY_MAX в сутки.
// Любой сбой (лимит, нет токена, кривой ответ) → { skipped: 'причина' }, робот работает по-старому.
//
// В роботе:
//   const ai = require('./ai/vision');            // путь от tools/
//   const r = await ai.look('shots/home.jpg', { page: '/en/', lang: 'en', device: 'A31 412×780' });
//   lines.push(...ai.md(r, 'home.jpg'));          // строки для отчёта
//   ai.save();                                    // в конце прогона — записать кэш и счётчик
// Из командной строки: node tools/ai/vision.js снимок.jpg [ещё.png …] [--lang=uk] [--page=/ua/]
'use strict';
const fs = require('fs');
const path = require('path');
const crypto = require('crypto');

const ENDPOINT = process.env.AI_ENDPOINT || 'https://models.github.ai/inference/chat/completions';
const MODEL = process.env.AI_MODEL || 'openai/gpt-4o-mini';
const MAX_RUN = +(process.env.AI_MAX || 10);       // запросов за прогон
const MAX_DAY = +(process.env.AI_DAY_MAX || 100);  // запросов за сутки на все роботы (лимит Low ≈ 150)
const CACHE = process.env.AI_CACHE || path.join(__dirname, '..', '..', 'reports', 'ai', 'cache.json');
const TOKEN = process.env.GITHUB_TOKEN || process.env.GH_TOKEN || '';

let db = null, used = 0, stopped = '', lastLimits = null;
function load() {
  if (db) return db;
  try { db = JSON.parse(fs.readFileSync(CACHE, 'utf8')); } catch (e) { db = {}; }
  db.items = db.items || {}; db.day = db.day || {};
  return db;
}
function today() { return new Date().toISOString().slice(0, 10); }
function dayCount() { const d = load().day; return d.date === today() ? d.n : 0; }
function bump() { const d = load().day; if (d.date !== today()) { d.date = today(); d.n = 0; } d.n++; used++; }

// Высокие снимки (fullPage) режем на куски ≤ 1400 px и уменьшаем до ширины ≤ 1024 — через Playwright, он есть у всех роботов.
async function slices(file, maxH = 1400, maxN = 3) {
  const buf = fs.readFileSync(file);
  const mime = /\.png$/i.test(file) ? 'image/png' : 'image/jpeg';
  const size = imgSize(buf);
  if (size && size.h <= maxH && size.w <= 1400) return [{ b64: buf.toString('base64'), mime }];
  let chromium; try { ({ chromium } = require('playwright')); } catch (e) { return [{ b64: buf.toString('base64'), mime, low: true }]; }
  const w = Math.min(size ? size.w : 1024, 1024), scale = size ? w / size.w : 1;
  const h = size ? Math.round(size.h * scale) : 3000;
  const b = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined }).catch(() => null);
  if (!b) return [{ b64: buf.toString('base64'), mime, low: true }];
  try {
    const p = await b.newPage({ viewport: { width: w, height: Math.min(h, maxH) } });
    await p.setContent(`<body style="margin:0;background:#000"><img id=i style="width:${w}px;display:block" src="data:${mime};base64,${buf.toString('base64')}"></body>`);
    await p.waitForFunction(() => document.getElementById('i').complete);
    const out = [];
    for (let y = 0; y < h && out.length < maxN; y += maxH) {
      const c = await p.screenshot({ type: 'jpeg', quality: 70, fullPage: true, clip: { x: 0, y, width: w, height: Math.min(maxH, h - y) } });
      out.push({ b64: c.toString('base64'), mime: 'image/jpeg', part: `${out.length + 1}`, of: Math.ceil(h / maxH) });
    }
    return out;
  } finally { await b.close(); }
}
function imgSize(b) {
  if (b[0] === 0x89 && b[1] === 0x50) return { w: b.readUInt32BE(16), h: b.readUInt32BE(20) };
  if (b[0] === 0xff && b[1] === 0xd8) {
    for (let i = 2; i < b.length - 9;) {
      if (b[i] !== 0xff) { i++; continue; }
      const m = b[i + 1], len = b.readUInt16BE(i + 2);
      if (m >= 0xc0 && m <= 0xcf && m !== 0xc4 && m !== 0xc8 && m !== 0xcc) return { h: b.readUInt16BE(i + 5), w: b.readUInt16BE(i + 7) };
      i += 2 + len;
    }
  }
  return null;
}

const LANGS = { en: 'English', uk: 'Ukrainian', ua: 'Ukrainian', de: 'German', fr: 'French', es: 'Spanish', it: 'Italian', pt: 'Portuguese' };
function prompt(o) {
  return `You are a strict QA reviewer of screenshots of solid-sound.net (dark-themed music store: Ableton templates, presets, mixing/mastering).
Page: ${o.page || '?'} · device: ${o.device || '?'} · expected language of visible UI text: ${LANGS[o.lang] || o.lang || 'English'}${o.part ? ` · this is part ${o.part} of ${o.of} of a long page` : ''}.
${o.context ? 'Context: ' + o.context + '\n' : ''}Report ONLY real visible defects a customer would notice:
- empty: large empty area / section with a heading but no content / "no items", "No results found", "0 results", blank page; a product page (template, preset, music) with no audio demo player or play button
- overlap: elements covering each other, text cut off, element over the bottom bar
- hidden_button: button/link with unreadable text (same colour as background) or cut off
- white_block: a light/white block that breaks the dark design
- wrong_language: UI text in another language than expected (brand names, product names, prices, units are fine)
- broken: broken image, error message, raw code/shortcode, "undefined", "NaN", 404/500 text
Do NOT report: cookie banner, normal design, stylistic opinions, things you are unsure about.
Answer ONLY JSON: {"issues":[{"type":"empty|overlap|hidden_button|white_block|wrong_language|broken","where":"short place on the page","severity":"high|mid|low","note":"what exactly, max 15 words"}]}. No issues → {"issues":[]}.`;
}

// Адреса GitHub Models: основной и прежний (Azure). Рабочий запоминаем на весь прогон.
const ENDPOINTS = process.env.AI_ENDPOINT ? [[process.env.AI_ENDPOINT, MODEL]] : [
  ['https://models.github.ai/inference/chat/completions', MODEL],
  ['https://models.inference.ai.azure.com/chat/completions', MODEL.replace(/^[a-z-]+\//, '')],
];
let epOk = -1, epNotes = [];
// Cloudflare Workers AI (бесплатно 10 000 «нейронов» в сутки). Секреты: CF_ACCOUNT_ID, CF_API_TOKEN (вводит владелец).
const CF_ID = process.env.CF_ACCOUNT_ID || '', CF_TOKEN = process.env.CF_API_TOKEN || '';
const CF_MODEL = process.env.CF_MODEL || '@cf/meta/llama-3.2-11b-vision-instruct';
let cfAgreed = false;
async function askCF(o, im) {
  const url = `https://api.cloudflare.com/client/v4/accounts/${CF_ID}/ai/run/${CF_MODEL}`;
  const hdr = { Authorization: 'Bearer ' + CF_TOKEN, 'Content-Type': 'application/json' };
  if (!cfAgreed && /llama-3\.2/.test(CF_MODEL)) { // модель Meta просит один раз принять лицензию
    await fetch(url, { method: 'POST', headers: hdr, body: JSON.stringify({ prompt: 'agree' }), signal: AbortSignal.timeout(60000) }).catch(() => {});
    cfAgreed = true;
  }
  const r = await fetch(url, { method: 'POST', headers: hdr, signal: AbortSignal.timeout(120000),
    body: JSON.stringify({ messages: [{ role: 'user', content: prompt(o) }], image: im.b64, max_tokens: 600, temperature: 0 }) });
  if (r.status === 429) { stopped = 'лимит Cloudflare AI (429)'; throw new Error(stopped); }
  const raw = await r.text(); let j = null; try { j = JSON.parse(raw); } catch (e) {}
  if (r.status === 401 || r.status === 403) { stopped = `нет доступа к Cloudflare AI (${r.status})`; throw new Error(stopped); }
  if (!r.ok || !j || !j.success) throw new Error(`Cloudflare HTTP ${r.status} «${raw.slice(0, 120).replace(/\s+/g, ' ')}»`);
  const txt = String((j.result || {}).response || '');
  const m = txt.match(/\{[\s\S]*\}/);
  const out = JSON.parse(m ? m[0] : '{"issues":[]}');
  return { issues: Array.isArray(out.issues) ? out.issues : [], tokens: 0 };
}
async function ask(o, imgs) {
  if (CF_ID && CF_TOKEN) return askCF(o, imgs[0]);
  const content = [{ type: 'text', text: prompt(o) }].concat(imgs.map(i => ({ type: 'image_url', image_url: { url: `data:${i.mime};base64,${i.b64}`, detail: i.low ? 'low' : 'high' } })));
  const list = epOk >= 0 ? [ENDPOINTS[epOk]] : ENDPOINTS;
  let j = null, last = '';
  for (const [url, model] of list) {
    const r = await fetch(url, {
      method: 'POST',
      headers: { Authorization: 'Bearer ' + TOKEN, 'Content-Type': 'application/json', Accept: 'application/json', 'X-GitHub-Api-Version': '2022-11-28' },
      body: JSON.stringify({ model, temperature: 0, max_tokens: 600, response_format: { type: 'json_object' }, messages: [{ role: 'user', content }] }),
      signal: AbortSignal.timeout(90000),
    });
    lastLimits = {};
    r.headers.forEach((v, k) => { if (/ratelimit/i.test(k)) lastLimits[k] = v; });
    if (r.status === 429) { stopped = 'лимит GitHub Models (429)'; throw new Error(stopped); }
    const raw = await r.text();
    try { j = JSON.parse(raw); } catch (e) { j = null; }
    if (r.ok && j && j.choices) { epOk = ENDPOINTS.findIndex(x => x[0] === url); break; }
    const ct = r.headers.get('content-type') || '';
    last = `${new URL(url).host} HTTP ${r.status} ${ct.split(';')[0]} «${raw.slice(0, 100).replace(/\s+/g, ' ')}»`;
    epNotes.push(last); j = null;
  }
  if (!j) {
    if (/HTTP 40[13]/.test(last)) stopped = 'нет доступа к GitHub Models — ' + last;
    throw new Error('нет ответа модели: ' + last);
  }
  const txt = (((j.choices || [])[0] || {}).message || {}).content || '';
  const m = txt.match(/\{[\s\S]*\}/);
  const out = JSON.parse(m ? m[0] : txt);
  return { issues: Array.isArray(out.issues) ? out.issues : [], tokens: j.usage && j.usage.total_tokens };
}

// Главная функция. file — снимок; o: { page, lang, device, context, force }.
async function look(file, o = {}) {
  try {
    if (!fs.existsSync(file)) return { skipped: 'нет файла' };
    const hash = crypto.createHash('sha1').update(fs.readFileSync(file)).update(JSON.stringify([o.page, o.lang, MODEL])).digest('hex');
    const c = load().items[hash];
    if (c && !o.force) return Object.assign({ cached: true }, c.res);
    if (!TOKEN && !(CF_ID && CF_TOKEN)) return { skipped: 'нет ключа ИИ' };
    if (stopped) return { skipped: stopped };
    if (used >= MAX_RUN) return { skipped: `потолок прогона ${MAX_RUN}` };
    const imgs = await slices(file);
    const issues = [];
    let tokens = 0;
    for (const im of imgs) {
      if (used >= MAX_RUN) break;
      if (dayCount() >= MAX_DAY) return { skipped: `потолок суток ${MAX_DAY}` };
      bump();
      const r = await ask(Object.assign({}, o, { part: im.part, of: im.of }), [im]);
      tokens += r.tokens || 0;
      r.issues.forEach(x => issues.push(Object.assign(im.part ? { part: im.part } : {}, x)));
    }
    const res = { issues, tokens };
    load().items[hash] = { at: new Date().toISOString(), file: path.basename(file), page: o.page || '', res };
    return res;
  } catch (e) {
    return { skipped: stopped || ('ошибка ИИ: ' + String(e.message || e).slice(0, 400)) };
  }
}

const TYPE = { empty: 'пусто', overlap: 'наезд', hidden_button: 'невидимая кнопка', white_block: 'белый блок', wrong_language: 'не тот язык', broken: 'сломано' };
const SEV = { high: '🔴', mid: '🟡', low: '⚪' };
// Строки markdown для отчёта робота.
function md(r, label) {
  const name = label ? `\`${label}\`` : '';
  if (!r) return [];
  if (r.skipped) return [`- 👁 ИИ ${name}: пропущено (${r.skipped})`];
  if (!r.issues.length) return [`- 👁 ИИ ${name}: замечаний нет${r.cached ? ' (кэш)' : ''}`];
  return [`- 👁 ИИ ${name}${r.cached ? ' (кэш)' : ''}:`].concat(r.issues.map(x =>
    `  - ${SEV[x.severity] || '⚪'} ${TYPE[x.type] || x.type}${x.part ? ` (часть ${x.part})` : ''} — ${x.where || ''}: ${x.note || ''}`));
}

// Записать кэш (оставляем последние 400 снимков) и счётчик суток.
function save() {
  if (!db) return;
  const keys = Object.keys(db.items).sort((a, b) => (db.items[b].at || '').localeCompare(db.items[a].at || ''));
  keys.slice(400).forEach(k => delete db.items[k]);
  fs.mkdirSync(path.dirname(CACHE), { recursive: true });
  fs.writeFileSync(CACHE, JSON.stringify(db, null, 1));
}
function stats() { return { used, day: dayCount(), stopped, limits: lastLimits, model: CF_ID && CF_TOKEN ? CF_MODEL : MODEL, endpoint: epOk >= 0 ? ENDPOINTS[epOk][0] : '', notes: epNotes }; }

module.exports = { look, md, save, stats };

if (require.main === module) {
  (async () => {
    const args = process.argv.slice(2);
    const opt = {}; args.filter(a => a.startsWith('--')).forEach(a => { const [k, v] = a.slice(2).split('='); opt[k] = v; });
    const out = [`# 👁 ИИ-проверка снимков (${stats().model}, ${new Date().toISOString().slice(0, 16)} UTC)`, ''];
    for (const f of args.filter(a => !a.startsWith('--'))) {
      const m = path.basename(f).match(/(?:^|[-_])(ua|uk|de|fr|es|it|pt)(?:[-_.]|$)/i);
      const r = await look(f, { page: opt.page || path.basename(f), lang: opt.lang || (m ? m[1].toLowerCase() : 'en'), device: /a31|m7\d\d|412/i.test(f) ? 'phone 412px' : 'desktop' });
      out.push(...md(r, f));
    }
    const s = stats();
    out.push('', `Запросов: ${s.used} за прогон, ${s.day} за сутки${s.stopped ? ' · остановлено: ' + s.stopped : ''}`);
    if (CF_ID && CF_TOKEN) out.push('Адрес модели: Cloudflare Workers AI');
    if (s.endpoint) out.push('Адрес модели: ' + s.endpoint);
    if (s.notes.length) out.push('Не ответили: ' + [...new Set(s.notes)].slice(0, 4).join(' · '));
    if (s.limits && Object.keys(s.limits).length) out.push('Лимиты (заголовки ответа): ' + Object.entries(s.limits).map(([k, v]) => k + '=' + v).join(', '));
    save();
    console.log(out.join('\n'));
    if (process.env.GITHUB_STEP_SUMMARY) fs.appendFileSync(process.env.GITHUB_STEP_SUMMARY, out.join('\n') + '\n');
  })();
}
