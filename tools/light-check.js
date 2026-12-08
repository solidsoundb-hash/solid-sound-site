/* Лёгкая проверка «после выкладки» (Тестировщик, 08.12 — после 508: роботы днём только лёгкие).
 * Гость: 8 адресов по одному, обычный GET без браузера, пауза 4 с, проверка кода, <title> и времени ответа.
 * Кабинет (MODE=account|both): один вход в браузере, только Add Product и My Account, снимки ПК 1366 и телефон 412×780.
 * Бережно к хостингу: перед стартом проверка robots.txt; 508/503/429 — одна повторная попытка через 30 с;
 * два ответа 508 подряд → проверка ОСТАНАВЛИВАЕТСЯ (не добиваем сервер) и в отчёте «СТОП: хостинг перегружен».
 * Итог: checks/light/report.md (+ report.json, снимки кабинета). Запуск: правка .github/light-check.txt или вручную. */
const fs = require('fs');
const S = 'https://solid-sound.net';
const OUT = process.env.OUT || 'checks/light';
const MODE = process.env.MODE || 'both';
const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36 SolidSound-light';
const GUEST = [
  ['/en/', /Solid Sound/i, 'главная'],
  ['/en/all-products/', /Solid Sound/i, 'каталог'],
  ['/product/infinity/', /Infinity/i, 'товар'],
  ['/cart/', /Cart/i, 'корзина'],
  ['/en/my-account/', /My Account/i, 'вход / аккаунт'],
  ['/en/sell/', /Sell/i, 'стать автором'],
  ['/en/prices/', /./, 'цены на услуги'],
  ['/robots.txt', null, 'robots.txt'],
];
const LIMIT = new Set([429, 503, 508]);
const sleep = (ms) => new Promise(r => setTimeout(r, ms));
const rows = []; let stop = '';

async function get(path) {
  const t = Date.now();
  try {
    const r = await fetch(S + path, { headers: { 'User-Agent': UA }, redirect: 'follow', signal: AbortSignal.timeout(45000) });
    const body = await r.text();
    return { st: r.status, ms: Date.now() - t, url: r.url.replace(S, ''), title: ((body.match(/<title[^>]*>([^<]*)/i) || [])[1] || '').replace(/&#8211;/g, '–').trim(), block: /Безпечне з|captcha|cf-challenge/i.test(body.slice(0, 3000)) };
  } catch (e) { return { st: 0, ms: Date.now() - t, err: e.message.slice(0, 80) }; }
}

async function guest() {
  let lim = 0;
  for (const [p, re, name] of GUEST) {
    let r = await get(p);
    if (LIMIT.has(r.st) || r.st === 0) { await sleep(30000); r = await get(p); }
    const ok = r.st === 200 && !r.block && (!re || re.test(r.title));
    rows.push({ who: 'гость', name, path: p, ...r, ok });
    lim = r.st === 508 ? lim + 1 : 0;
    if (lim >= 2) { stop = 'СТОП: хостинг отвечает 508 (лимит ресурсов) два раза подряд — проверка остановлена, чтобы не нагружать сервер'; return; }
    await sleep(4000);
  }
}

async function account() {
  const U = process.env.TEST_ADMIN_USER, P = process.env.TEST_ADMIN_PASS;
  if (!U || !P) { rows.push({ who: 'кабинет', name: 'вход', ok: false, err: 'нет логина в секретах' }); return; }
  const { chromium } = require('playwright');
  const b = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  const ctx = await b.newContext({ viewport: { width: 1366, height: 800 }, userAgent: UA, deviceScaleFactor: 1 });
  await ctx.addCookies([{ name: 'ss_cc', value: '1', domain: 'solid-sound.net', path: '/' }]);
  const page = await ctx.newPage(); const errs = []; page.on('pageerror', e => errs.push(e.message.slice(0, 150)));
  try {
    /* (08.12) при перегрузке хостинг отвечает 508 на GET и 405 на любой POST — до 5 попыток с паузой 30 с;
       если форма вернулась с 200 без входа (логин/пароль) — сразу стоп, без перебора */
    let inn = false, last = 0; const tries = [];
    for (let i = 0; i < 5 && !inn; i++) {
      if (i) await sleep(30000);
      const g = await page.goto(S + '/en/my-account/?ss_tab=login', { waitUntil: 'domcontentloaded', timeout: 90000 }).catch(() => null);
      last = g ? g.status() : 0;
      if (last !== 200) { tries.push('страница ' + last); continue; }
      const form = page.locator('form.login').filter({ has: page.locator('#username:visible') }).first();
      if (!await form.count()) { tries.push('нет формы'); continue; }
      await form.locator('#username').fill(U); await form.locator('#password').fill(P);
      const [r] = await Promise.all([page.waitForNavigation({ timeout: 90000 }).catch(() => null), form.locator('button[name=login]').click()]);
      last = r ? r.status() : 0; await sleep(1500);
      inn = await page.evaluate(() => document.body.classList.contains('logged-in')).catch(() => false);
      if (!inn && last === 200) { tries.push('вход не принят (логин/пароль?)'); break; }
      if (!inn) tries.push('отправка ' + last);
    }
    rows.push({ who: 'кабинет', name: 'вход', path: '/en/my-account/', st: inn ? 200 : last, ok: inn, err: inn ? (tries.length ? 'вошёл после: ' + tries.join(', ') : '') : 'не вошёл: ' + tries.join(', ') });
    if (!inn) { if ([405, 508, 503].includes(last)) stop = 'СТОП: хостинг перегружен (вход отвечает ' + last + ' 5 раз) — это не поломка сайта'; return; }
    const pages = [['/en/store-manager/ss-add-product/', 'Add Product', () => !!document.querySelector('form, #solid-sound-upload-form, .ss-wm-drop')], ['/en/my-account/', 'My Account', () => document.body.classList.contains('logged-in')]];
    for (const [p, name, test] of pages) {
      for (const [dev, vp] of [['pc', { width: 1366, height: 800 }], ['a31', { width: 412, height: 780 }]]) {
        await page.setViewportSize(vp); await sleep(4000);
        const t = Date.now(); const r = await page.goto(S + p, { waitUntil: 'domcontentloaded', timeout: 90000 }).catch(e => null);
        const st = r ? r.status() : 0; await page.waitForTimeout(2000);
        const title = await page.title().catch(() => ''); const has = st === 200 && await page.evaluate(test).catch(() => false);
        await page.screenshot({ path: `${OUT}/${name.replace(/\W+/g, '-').toLowerCase()}-${dev}.jpg`, quality: 60 }).catch(() => {});
        rows.push({ who: 'кабинет', name: name + (dev === 'pc' ? ' (ПК)' : ' (телефон)'), path: p, st, ms: Date.now() - t, title, url: page.url().replace(S, ''), ok: has });
        if (st === 508) { stop = 'СТОП: кабинет отвечает 508 — проверка остановлена'; return; }
      }
    }
    if (errs.length) rows.push({ who: 'кабинет', name: 'ошибки JS', ok: false, err: [...new Set(errs)].slice(0, 3).join(' | ') });
  } finally { await b.close(); }
}

(async () => {
  fs.rmSync(OUT, { recursive: true, force: true }); fs.mkdirSync(OUT, { recursive: true });
  const h = await get('/robots.txt');
  if (h.st !== 200) { await sleep(60000); const h2 = await get('/robots.txt'); if (h2.st !== 200) stop = `СТОП: сайт не отвечает (robots.txt — ${h2.st || 'нет ответа'}), проверка не запускалась`; }
  if (!stop && MODE !== 'account') await guest();
  if (!stop && MODE !== 'guest') await account().catch(e => rows.push({ who: 'кабинет', name: 'сбой робота', ok: false, err: e.message.split('\n')[0] }));
  const bad = rows.filter(r => !r.ok);
  const L = [`# Лёгкая проверка ${new Date().toISOString().slice(0, 16).replace('T', ' ')} UTC`, '',
    stop ? `**${stop}**` : bad.length ? `**Есть проблемы: ${bad.length}**` : '**Всё отвечает: ' + rows.length + ' проверок, 200**', '',
    '| Кто | Страница | Код | Время | Заголовок / итог |', '|---|---|---|---|---|',
    ...rows.map(r => `| ${r.who} | ${r.name} \`${r.path || ''}\` | ${r.st ?? ''}${r.ok ? ' ✅' : ' ❌'} | ${r.ms ? (r.ms / 1000).toFixed(1) + ' с' : ''} | ${(r.block ? 'страница защиты хостинга ' : '') + (r.err || r.title || '').slice(0, 70)}${r.url && r.path && r.url !== r.path ? ' → ' + r.url : ''} |`)];
  fs.writeFileSync(OUT + '/report.md', L.join('\n') + '\n');
  fs.writeFileSync(OUT + '/report.json', JSON.stringify({ at: new Date().toISOString(), stop, rows }, null, 1));
  console.log(L.join('\n'));
})();
