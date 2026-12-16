// SUPPORT-MORNING — robot of «Продажи и поддержка» (owner 25.11.2026: «у каждой роли свой рой роботов»).
// Every morning: new orders and their state (paid / not paid → needs a follow-up), cart & checkout views without an order
// (Solid Stats, /wp-json/ss/v1/stats), new forum topics without a reply → reports/support/morning.md + .json.
// PUBLIC REPO: no names, e-mails, phones, addresses — only order number, status, items, total, country (scrub() below).
// Logs in like a person with the admin test account from GitHub Secrets (same way as tools/bots/stats-daily.js).
'use strict';
const fs = require('fs');
const S = 'https://solid-sound.net';
const OUT = 'reports/support';
const HOURS = +(process.env.HOURS || 24);

// ---- pure helpers (checked by exam.js) ----
const scrub = (t) => String(t || '')
  .replace(/[\w.+-]+@[\w-]+(\.[\w-]+)+/g, '[email]')
  .replace(/\+?\d[\d\s().-]{7,}\d/g, '[phone]')
  .replace(/https?:\/\/\S+/g, '[link]')
  .replace(/\s+/g, ' ').trim().slice(0, 120);
// what support must do with an order
const action = (status) => ({
  pending: 'не оплачен — напомнить (шаблон 19, письмо корзины)', failed: 'оплата не прошла — написать (шаблон 19)',
  'on-hold': 'ждёт подтверждения оплаты — проверить', processing: 'оплачен — проверить, что скачал', completed: 'оплачен — через 7 дней просьба об отзыве',
  cancelled: 'отменён — узнать причину', refunded: 'возврат — проверить причину', 'checkout-draft': 'бросил оформление — напомнить',
}[status] || 'проверить вручную');
// €0 order = test or free download → nothing to do (25.11 exam: tester's order #2707 asked for a review)
const orderAction = (o) => Number(o.total) > 0 ? action(o.status) : '€0 — тест или бесплатный, ничего не делать';
const urgent = (status) => ['pending', 'failed', 'on-hold', 'checkout-draft'].includes(status);
// RSS 2.0 → [{title, link, date}] (wpForo topic feed)
const parseRss = (xml) => (String(xml).match(/<item>[\s\S]*?<\/item>/g) || []).map(it => {
  const g = (t) => { const m = it.match(new RegExp('<' + t + '>(?:<!\\[CDATA\\[)?([\\s\\S]*?)(?:\\]\\]>)?</' + t + '>')); return m ? m[1].trim() : ''; };
  return { title: g('title').replace(/&amp;/g, '&').replace(/&#0?39;|&apos;/g, "'").replace(/&quot;/g, '"'), link: g('link').replace(/[?#].*$/, ''), date: g('pubDate') ? new Date(g('pubDate')).toISOString() : '' };
});
// HTML entities in RSS titles (&#x1f44b; → 👋)
const decode = (t) => String(t || '').replace(/&#x([0-9a-f]+);/gi, (_, h) => String.fromCodePoint(parseInt(h, 16))).replace(/&#(\d+);/g, (_, d) => String.fromCodePoint(+d))
  .replace(/&amp;/g, '&').replace(/&quot;/g, '"').replace(/&apos;/g, "'").replace(/&lt;/g, '<').replace(/&gt;/g, '>');
// forum feed has topics and replies («RE: …») → one row per topic with the number of new replies
const groupTopics = (items) => { const m = new Map();
  for (const it of items) { const reply = /^RE:\s*/i.test(it.title); const k = it.link;
    if (!m.has(k)) m.set(k, { title: it.title.replace(/^RE:\s*/i, ''), url: k, date: it.date, replies: 0 });
    const g = m.get(k); if (reply) g.replies++; else { g.title = it.title; g.date = it.date || g.date; } }
  return [...m.values()]; };
// Get heard (16.12, «Задачи»): sets wait for a reply ≤ 14 days (promise on /get-heard/) → who waits, days left, ⚠ at ≤ 3
const ghWaiting = (leads, done, now) => (leads || []).filter(x => /get your set heard/i.test(x.form) && !x.spam && !x.test && !(done || []).includes(x.id))
  .map(x => { const left = 14 - Math.round((Date.parse(new Date(now).toISOString().slice(0, 10)) - Date.parse(x.date.slice(0, 10))) / 864e5); /* calendar days: sent 11.12 → reply by 25.12 */ return { id: x.id, date: x.date.slice(0, 10), left, warn: left <= 3 }; })
  .sort((a, b) => a.left - b.left);
const isQuestion = (title) => /\?|^(how|why|what|where|which|can|does|is|help|wie|comment|cómo|как|чому|чем|що)\b/i.test(String(title || '').trim());

if (require.main !== module) { module.exports = { ghWaiting, scrub, action, orderAction, urgent, isQuestion, parseRss, decode, groupTopics }; return; }

(async () => {
  fs.mkdirSync(OUT, { recursive: true });
  const { chromium } = require('playwright');
  const browser = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  const ctx = await browser.newContext({ locale: 'en-US', userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0' });
  const page = await ctx.newPage();
  const since = new Date(Date.now() - HOURS * 3600e3).toISOString().slice(0, 19);
  const R = { updated: new Date().toISOString(), hours: HOURS, orders: [], funnel: null, leads: null, forum: [], errors: [] };
  try {
    let resp = null;
    for (let i = 0; i < 4; i++) { // hosting answers 429 when many robots run at once
      resp = await page.goto(S + '/en/my-account/?ss_tab=login', { waitUntil: 'domcontentloaded', timeout: 120000 });
      if (resp && resp.status() < 400 && await page.locator('#username:visible').count()) break;
      await page.waitForTimeout(60000);
    }
    if (!(await page.locator('#username:visible').count())) throw new Error(`нет формы входа (HTTP ${resp && resp.status()})`);
    let nonce = '';
    for (let t = 0; t < 2 && !/^[a-f0-9]{6,}$/.test(nonce); t++) { // 09.12: one more try a minute later — a short login hiccup (08.12) must not fail the whole report
      if (t) { await page.waitForTimeout(60000); await page.goto(S + '/en/my-account/?ss_tab=login', { waitUntil: 'domcontentloaded', timeout: 120000 }).catch(() => {}); if (!(await page.locator('#username:visible').count())) break; }
      const form = page.locator('form.login').filter({ has: page.locator('#username:visible') }).first();
      await form.locator('#username').fill(process.env.TEST_ADMIN_USER || '');
      await form.locator('#password').fill(process.env.TEST_ADMIN_PASS || '');
      await Promise.all([page.waitForNavigation({ timeout: 120000 }).catch(() => {}), form.locator('button[name=login]').click()]);
      nonce = (await (await ctx.request.get(S + '/wp-admin/admin-ajax.php?action=rest-nonce')).text()).trim();
    }
    if (!/^[a-f0-9]{6,}$/.test(nonce)) throw new Error('вход не удался (нет ключа REST)');
    const H = { headers: { 'X-WP-Nonce': nonce } };

    // 1. orders (all statuses, incl. checkout drafts) — only non-personal fields are kept
    const o = await ctx.request.get(`${S}/wp-json/wc/v3/orders?after=${since}&per_page=50&status=any&orderby=date&order=desc`, H);
    if (o.status() === 200) {
      for (const x of await o.json()) R.orders.push({ id: x.id, status: x.status, total: x.total, currency: x.currency, country: (x.billing || {}).country || '',
        items: (x.line_items || []).map(i => scrub(i.name)).join(', '), method: x.payment_method_title || '', date: x.date_created });
    } else R.errors.push('заказы: ответ ' + o.status());

    // 2. carts without an order — page views from Solid Stats (true guest carts are not stored by WooCommerce)
    const s = await ctx.request.get(S + '/wp-json/ss/v1/stats?days=2', H);
    if (s.status() === 200) {
      const d = await s.json(); const day = Object.keys(d.days || {}).sort().pop(); const x = (d.days || {})[day] || {};
      const sum = (re) => Object.entries(x.p || {}).reduce((n, [p, v]) => n + (re.test(p) ? v : 0), 0);
      R.funnel = { day, product: sum(/\/product\//), cart: sum(/\/cart\/?$/), checkout: sum(/\/checkout\/?$/), thanks: sum(/order-received/), orders: ((d.orders || {})[day] || {}).n || 0 };
    } else R.errors.push('статистика: ответ ' + s.status());

    // 2b. requests from site forms (modules/site-leads.php, admin «Requests») — form, time, TEST flag only (no names / e-mails)
    const l = await ctx.request.get(`${S}/wp-json/ss/v1/leads?days=${Math.max(1, Math.ceil(HOURS / 24))}`, H);
    if (l.status() === 200) { const d = await l.json(); R.leads = (d.leads || []).map(x => ({ id: x.id, date: x.date, form: scrub(x.form), test: !!x.test, spam: !!x.spam, reply: !!x.has_email })); }
    else R.errors.push('заявки: ответ ' + l.status());
    const g = await ctx.request.get(`${S}/wp-json/ss/v1/leads?days=16`, H);
    if (g.status() === 200) { let done = []; try { done = JSON.parse(fs.readFileSync(OUT + '/get-heard-done.json', 'utf8')); } catch (e) {}
      R.getHeard = ghWaiting((await g.json()).leads || [], done, Date.now()); }
    else R.errors.push('Get heard: ответ ' + g.status());
  } catch (e) { R.errors.push(e.message.split('\n')[0]); }

  // 3. forum: wpForo RSS of all topics (public, titles + dates only — no nicknames); new = published within HOURS
  try {
    let r = null;
    for (let i = 0; i < 3; i++) { r = await ctx.request.get(S + '/en/forum/?type=rss2&forum=g&topic=g', { timeout: 90000 }); if (r.status() < 400) break; await page.waitForTimeout(45000); }
    if (r.status() >= 400) throw new Error('лента форума ответила ' + r.status());
    const items = parseRss(await r.text()).map(it => ({ ...it, title: decode(it.title) }));
    for (const t of groupTopics(items).slice(0, 15)) {
      R.forum.push({ title: scrub(t.title), url: t.url, date: t.date, replies: t.replies, question: isQuestion(t.title), fresh: !!t.date && Date.parse(t.date) > Date.now() - HOURS * 3600e3 });
    }
  } catch (e) { R.errors.push('форум: ' + e.message.split('\n')[0]); }
  await browser.close();

  // ---- report (Russian, for the role) ----
  const L = [`# Утренняя сводка поддержки — ${R.updated.slice(0, 16).replace('T', ' ')} UTC (за ${HOURS} ч)`, ''];
  const ghWarn = (R.getHeard || []).filter(x => x.warn).length;
  const todo = R.orders.filter(x => urgent(x.status) && Number(x.total) > 0);
  L.push(`**Сделать сегодня:** ${todo.length ? todo.length + ' заказ(ов) без оплаты — написать клиенту' : 'неоплаченных заказов нет'}` +
    `${R.forum.some(f => f.fresh) ? '; новые темы на форуме — ответить' : ''}${ghWarn ? '; ⚠ Get heard: ' + ghWarn + ' ждут ответа ≤ 3 дн.' : ''}.`, '');
  L.push('## Заказы', R.orders.length ? '| № | Статус | Что делать | Товары | Сумма | Страна | Оплата |' : '_Новых заказов нет._');
  if (R.orders.length) { L.push('|---|---|---|---|---|---|---|'); for (const x of R.orders) L.push(`| #${x.id} | ${x.status} | ${orderAction(x)} | ${x.items} | ${x.total} ${x.currency} | ${x.country} | ${x.method} |`); }
  L.push('', '## Корзина без заказа (Solid Stats, последний день)');
  L.push(R.funnel ? `${R.funnel.day}: товар ${R.funnel.product} → корзина ${R.funnel.cart} → оформление ${R.funnel.checkout} → «спасибо» ${R.funnel.thanks}; заказов ${R.funnel.orders}.` +
    (R.funnel.checkout > R.funnel.orders ? ' ⚠ дошли до оформления, но не купили — вероятно, мешает оплата.' : '') : '_нет данных_');
  L.push('', `## Форум — темы (${R.forum.length}, новых ${R.forum.filter(f => f.fresh).length})`, R.forum.length ? R.forum.map(f => `- ${f.fresh ? '🆕 ' : ''}${f.question ? '❓ ' : ''}${f.title} (${(f.date || '').slice(0, 10)}${f.replies ? ', ответов ' + f.replies : ''}) — ${f.url}`).join('\n') : '_тем не найдено_');
  const all = R.leads || [], real = all.filter(x => !x.test && !x.spam), junk = all.length - real.length;
  const byForm = Object.entries(real.reduce((o, x) => (o[x.form] = (o[x.form] || 0) + 1, o), {})).map(([f, n]) => `${f} ${n}`).join(', ');
  L.push('', `## Заявки с форм (${real.length}${junk ? ', спам/тест ' + junk : ''})`, !R.leads ? '_нет данных_' : !real.length ? '_Новых заявок нет._' :
    (real.length > 10 ? `⚠ Много одинаковых — проверь на спам: ${byForm}\n` : '') + real.slice(0, 10).map(x => `- ${x.date.slice(0, 16).replace('T', ' ')} — ${x.form}${x.reply ? '' : ' (без e-mail)'} — ответить: wp-admin → Requests #${x.id}`).join('\n') + (real.length > 10 ? `\n- … и ещё ${real.length - 10}` : '') + '\n_Каждую настоящую заявку — наблюдением в docs/clients/personas.md (роль, что хотел, где застрял)._');
  if (R.getHeard) L.push('', `## Get heard — ждут ответа (${R.getHeard.length}), срок 14 дней`, R.getHeard.length ? R.getHeard.map(x =>
    `- ${x.warn ? '⚠ ' : ''}#${x.id} · пришёл ${x.date} · ${x.left > 0 ? 'осталось ' + x.left + ' дн.' : 'СРОК ПРОШЁЛ (' + (-x.left) + ' дн.)'} — шаблоны docs/support/get-heard-replies.md, ответ отправляет владелец`).join('\n') +
    '\n_Ответили — номер в reports/support/get-heard-done.json._' : '_Никто не ждёт._');
  if (R.errors.length) L.push('', '## Ошибки робота', ...R.errors.map(e => '- ' + e));
  const md = L.join('\n') + '\n';
  if (/[\w.+-]+@[\w-]+\.[a-z]{2,}/i.test(md.replace(/actions@users\.noreply\.github\.com/g, ''))) { console.log('STOP: в отчёте нашлась почта — не сохраняю'); process.exit(1); }
  fs.writeFileSync(OUT + '/morning.md', md);
  fs.writeFileSync(OUT + '/morning.json', JSON.stringify(R, null, 1));
  console.log(md);
  process.exit(R.errors.length && !R.orders.length && !R.funnel ? 1 : 0);
})();
