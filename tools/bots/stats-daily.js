// Daily table of OUR site: visits → product pages → cart → checkout → orders (Analyst robot, owner 25.11.2026:
// «у каждой роли свой рой роботов»). Source: Solid Stats (option ss_stats) + WooCommerce orders, read through the
// admin-only endpoint /wp-json/ss/v1/stats (modules/site-stats.php). The robot logs in like a person (admin test
// account from GitHub Secrets), reads the numbers, writes reports/analyst/stats-daily.md + stats-daily.json.
// Robots are not people: sessions with time zone "Other: UTC" are our GitHub robots → shown apart.
'use strict';
const fs = require('fs');

const S = 'https://solid-sound.net';
const OUT = 'reports/analyst';
const DAYS = +(process.env.DAYS || 30);

const sumWhere = (pages, test) => Object.entries(pages || {}).reduce((n, [p, v]) => n + (test(p) ? v : 0), 0);
const isProduct = (p) => /\/product\//.test(p);
const isCart = (p) => /\/cart\/?$/.test(p);
const isCheckout = (p) => /\/checkout\/?$/.test(p);
const isThanks = (p) => /order-received/.test(p);
const top = (o, n) => Object.entries(o || {}).sort((a, b) => b[1] - a[1]).slice(0, n).map(([k, v]) => `${k} ${v}`).join(', ');

const DIRTY = ['2026-11-24', '2026-11-25', '2026-11-26', '2026-11-27']; // outside crawler; counter fixed 27.11 05:02 UTC (Tester, deploy 48016c83)
const isDirty = (d) => DIRTY.includes(d);
if (require.main !== module) { module.exports = { isProduct, isCart, isCheckout, isThanks, isDirty }; return; }
(async () => {
  fs.mkdirSync(OUT, { recursive: true });
  const { chromium } = require('playwright');
  const browser = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  const ctx = await browser.newContext({ locale: 'en-US', userAgent: 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36 SolidSoundQA/1.0' }); /* (25.11 tester) «HeadlessChrome» gets 403 from the host */ const page = await ctx.newPage();
  let data = null, err = '';
  try {
    let resp = null;
    for (let i = 0; i < 4; i++) { // hosting may answer 429 when many robots run at once — wait and retry
      resp = await page.goto(S + '/en/my-account/?ss_tab=login', { waitUntil: 'domcontentloaded', timeout: 120000 });
      if (resp && resp.status() < 400 && await page.locator('#username:visible').count()) break;
      await page.waitForTimeout(60000);
    }
    if (!(await page.locator('#username:visible').count())) throw new Error(`нет формы входа (HTTP ${resp && resp.status()}, «${(await page.title()).slice(0, 60)}»)`);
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
    const r = await ctx.request.get(S + '/wp-json/ss/v1/stats?days=' + DAYS, { headers: { 'X-WP-Nonce': nonce } });
    if (r.status() !== 200) throw new Error('точка статистики ответила ' + r.status() + (r.status() === 404 ? ' (модуль ещё не выложен)' : ''));
    data = await r.json();
  } catch (e) { err = e.message.split('\n')[0]; }
  await browser.close();

  const L = [`# Наш сайт по дням — ${new Date().toISOString().slice(0, 16).replace('T', ' ')} UTC`, ''];
  if (!data) {
    L.push('❌ Не прочитал статистику: ' + err);
    fs.writeFileSync(OUT + '/stats-daily.md', L.join('\n') + '\n'); console.log(L.join('\n')); process.exit(1);
  }
  const days = Object.keys(data.days).sort().reverse();
  const rows = days.map(d => {
    const x = data.days[d]; const o = data.orders[d] || { n: 0, paid: 0, sum: 0 };
    const bots = (x.c || {})['Other: UTC'] || 0;
    const raw = x.raw || {};
    return { d, dirty: isDirty(d), rawS: raw.s || 0, rawV: raw.v || 0, rawCtry: top(raw.c, 3), rawPhone: (raw.m || {}).phone || 0, add: (x.e || {}).add || 0, s: x.s, people: x.s - bots, bots, v: x.v, prod: sumWhere(x.p, isProduct), cart: sumWhere(x.p, isCart), co: sumWhere(x.p, isCheckout), thx: sumWhere(x.p, isThanks), orders: o.n, paid: o.paid, sum: Math.round(o.sum * 100) / 100, phone: (x.m || {}).phone || 0, src: top(x.r, 3), ctry: top(x.c, 3), funnelPaths: Object.fromEntries(Object.entries(x.p || {}).filter(([p]) => isCart(p) || isCheckout(p) || isThanks(p))), lang: top(x.l, 4), sessCountry: x.c || {} };
  });
  // Days spoiled by an outside crawler (24.11–27.11, counter fixed 27.11 05:02 UTC) are not used for conclusions.
  const clean = rows.filter(r => !r.dirty);
  const T = (k) => clean.slice(0, 7).reduce((n, r) => n + r[k], 0); const P = (k) => clean.slice(7, 14).reduce((n, r) => n + r[k], 0);
  const ch = (k) => { const a = T(k), b = P(k); return b ? `${a} (${a >= b ? '+' : ''}${Math.round((a - b) / b * 100)} % к прошлой неделе)` : `${a}`; };
  L.push('## 7 чистых дней', `- ⚠ дни ${DIRTY.join(', ')} — «грязные» (внешний краулер), в итог не входят`, `- люди (засчитанные визиты): **${ch('people')}**; страниц: ${ch('v')}; сырых загрузок: ${T('rawV')}; событий «в корзину»: ${T('add')}`,
    `- воронка: товар ${T('prod')} → корзина ${T('cart')} → оформление ${T('co')} → «спасибо» ${T('thx')}; заказов ${T('orders')}, оплачено ${T('paid')} на ${Math.round(clean.slice(0, 7).reduce((n, r) => n + r.sum, 0) * 100) / 100} ${data.currency}`,
    `- с телефона: ${T('phone')} из ${T('s')} сессий`, '');
  // 27.12 (owner: «добавим много языков… потом выявим самые маловостребованные и откажемся»): demand by page language —
  // counted from the page paths already collected (/de/…, /it/…), nothing new on the server. Products without a prefix = EN shop.
  {
    const LG = (p) => { const m = String(p).match(/^\/([a-z]{2}(?:-[a-z]{2})?)\//i); return m ? m[1].toLowerCase() : (/^\/product\//.test(p) ? 'en (товары без префикса)' : (p === '/' ? 'en (главная /)' : 'прочее')); };
    const per = (rs) => { const o = {}; for (const r of rs) for (const [pp, v] of Object.entries((data.days[r.d] || {}).p || {})) { const k = LG(pp); o[k] = (o[k] || 0) + v; } return o; };
    const a = per(clean.slice(0, 7)), b = per(clean.slice(7, 14)), m30 = per(clean.slice(0, 30));
    const keys = Object.keys(m30).sort((x, y) => (m30[y] || 0) - (m30[x] || 0));
    const bl = {}; for (const r of clean.slice(0, 30)) for (const [k, v] of Object.entries((data.days[r.d] || {}).l || {})) bl[k] = (bl[k] || 0) + v;
    L.push('## Языки страниц (просмотры людей)', '| Язык | 7 дней | прошлые 7 | 30 дней |', '|---|---|---|---|');
    for (const k of keys) L.push(`| ${k} | ${a[k] || 0} | ${b[k] || 0} | ${m30[k] || 0} |`);
    L.push('', `Язык браузера посетителей (30 дней): ${top(bl, 12) || '—'}`, '_Через 1–2 месяца языки с почти нулевыми просмотрами — кандидаты на отключение (решает владелец)._', '');
  }
  // 28.12 (owner «да»): devices from the same visit beacon (OS, browser, in-app browser, type, screen width, orientation, lite/reduced) —
  // 7 clean days; and the funnel product → cart → checkout → thanks inside in-app browsers (Instagram, Facebook, TikTok, Telegram, WhatsApp).
  {
    const wk = clean.slice(0, 7); const F = { os: 'ОС', br: 'Браузер', app: 'Встроенный браузер', type: 'Тип', screen: 'Ширина экрана', orient: 'Ориентация', mode: 'Режим (lite / reduced motion)' };
    const agg = (k) => { const o = {}; for (const r of wk) for (const [v, n] of Object.entries((((data.days[r.d] || {}).dv) || {})[k] || {})) o[v] = (o[v] || 0) + n; return o; };
    const any = Object.keys(F).some(k => Object.keys(agg(k)).length);
    L.push('## Устройства (7 чистых дней, сессии людей)');
    if (!any) L.push('_Данных пока нет — поля добавлены 28.12, появятся со следующих визитов._', '');
    else { for (const [k, t] of Object.entries(F)) { const o = agg(k), tot = Object.values(o).reduce((a, b) => a + b, 0); L.push(`- **${t}**: ${Object.entries(o).sort((a, b) => b[1] - a[1]).slice(0, 10).map(([v, n]) => `${v} ${n} (${tot ? Math.round(n / tot * 100) : 0} %)`).join(', ') || '—'}`); } L.push(''); }
    const af = {}; for (const r of wk) for (const [ap, o] of Object.entries(((data.days[r.d] || {}).af) || {})) { af[ap] = af[ap] || {}; for (const [st, n] of Object.entries(o)) af[ap][st] = (af[ap][st] || 0) + n; }
    L.push('## Воронка во встроенных браузерах (7 дней, просмотры страниц)', '| Приложение | Сессии | Товар | Корзина | Оформление | «Спасибо» |', '|---|---|---|---|---|---|');
    const aps = Object.keys(af).sort((x, y) => (af[y].sessions || 0) - (af[x].sessions || 0));
    if (!aps.length) L.push('| — | 0 | 0 | 0 | 0 | 0 |');
    for (const ap of aps) { const o = af[ap]; L.push(`| ${ap} | ${o.sessions || 0} | ${o.product || 0} | ${o.cart || 0} | ${o.checkout || 0} | ${o.thanks || 0} |`); }
    L.push(`| все посетители | ${T('s')} | ${T('prod')} | ${T('cart')} | ${T('co')} | ${T('thx')} |`, '');
  }
  L.push('## По дням (UTC)', '| День | Люди | Роботы | Страниц | Сырые загрузки | В корзину | Товар | Корзина | Оформл. | Заказы (оплач.) | Сумма | Источники | Страны |', '|---|---|---|---|---|---|---|---|---|---|---|---|---|');
  for (const r of rows) L.push(`| ${r.d}${r.dirty ? ' ⚠' : ''} | ${r.people} | ${r.bots} | ${r.v} | ${r.rawV || '—'}${r.rawCtry ? ` (${r.rawCtry}; тел. ${r.rawPhone})` : ''} | ${r.add} | ${r.prod} | ${r.cart} | ${r.co} | ${r.orders} (${r.paid}) | ${r.sum} | ${r.src} | ${r.ctry} |`);
  L.push('', '_С 27.11 05:02 UTC визит засчитывается только после действия человека (касание, клавиша, прокрутка, 8 с на виду); «сырые загрузки» — все открытия страниц до действий; наши роботы не пишутся вообще. ⚠ = «грязный» день. «Роботы» = старая метка часового пояса UTC (до 25.11). Страница «Товар» — просмотры /product/…; корзина/оформление — просмотры этих страниц. Заказы — из WooCommerce._');
  // 03.12 (Analyst): demo plays (listen) and searches with nothing found (miss) — were in the endpoint, never in the report
  const listen = data.listen || {}, miss = data.miss || {};
  L.push('', '## Прослушивания демо (люди)', '| День | Прослушиваний | Товаров | Средне дослушали | В корзину после демо |', '|---|---|---|---|---|');
  const lrows = Object.keys(listen).sort().reverse().map(d => { const ps = Object.values(listen[d] || {}); const n = ps.reduce((a, x) => a + (x.n || 0), 0), sp = ps.reduce((a, x) => a + (x.s || 0), 0), ad = ps.reduce((a, x) => a + (x.a || 0), 0); return { d, n, prods: ps.length, avg: n ? Math.round(sp / n) : 0, a: ad, by: listen[d] }; });
  for (const r of lrows) L.push(`| ${r.d} | ${r.n} | ${r.prods} | ${r.n ? r.avg + ' %' : '—'} | ${r.a} |`);
  if (!lrows.length) L.push('| — | 0 | — | — | — |');
  L.push('', '## Искали и не нашли', '| День | Запросы (сколько раз) |', '|---|---|');
  const mrows = Object.keys(miss).sort().reverse().map(d => ({ d, q: miss[d] || {} }));
  for (const r of mrows) L.push(`| ${r.d} | ${Object.entries(r.q).sort((a, b) => b[1] - a[1]).slice(0, 15).map(([q, n]) => q.replace(/\|/g, '/') + (n > 1 ? ' ×' + n : '')).join('; ')} |`);
  if (!mrows.length) L.push('| — | нет |');
  L.push('', '_Прослушивания с 03.12 считаются у всех плееров (главная, слайдер, карточки, A/B, AI-поиск), до этого — только нижний плеер сайта._');
  fs.writeFileSync(OUT + '/stats-daily.md', L.join('\n') + '\n');
  fs.writeFileSync(OUT + '/stats-daily.json', JSON.stringify({ updated: new Date().toISOString(), currency: data.currency, rows, listen: lrows, miss: mrows }, null, 1));
  console.log(L.slice(0, 8).join('\n'));
})();
