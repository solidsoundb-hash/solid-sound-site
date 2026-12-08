/* п.22 шаг 4 (08.12, «Задачи»: главная причина 508 — кэш страниц выключен): включить WP Super Cache, режим Simple.
 * Вход TEST_ADMIN через форму сайта → Плагины: активировать WP Super Cache → вкладка Easy: Caching On →
 * Advanced: Simple, не кэшировать вошедших и адреса с ?параметрами, исключения адресов и cookie, время жизни 1 ч.
 * MODE=off — откат: Caching Off. Снимки и итог: checks/wpsc/. Значения скрытых полей и всё с «secret» не пишем. */
const fs = require('fs');
const S = 'https://solid-sound.net';
const OUT = 'checks/wpsc';
const MODE = process.env.MODE || 'on';
const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36 SolidSound-admin';
const URIS = ['/cart', '/checkout', 'my-account', 'store-manager', 'add-product', 'wc-ajax', 'add-to-cart', 'preview='];
const COOKIES = ['woocommerce_items_in_cart', 'wp_woocommerce_session_'];
const log = []; const say = (s) => { log.push(s); console.log(s); };
const WPSC = '/wp-admin/options-general.php?page=wpsupercache';

async function fields(page) {
  return page.evaluate(() => [...document.querySelectorAll('#wpbody input, #wpbody textarea, #wpbody select')]
    .filter(e => e.name && e.type !== 'hidden' && !/secret|nonce/i.test(e.name))
    .map(e => ({ n: e.name, t: e.type, v: e.type === 'checkbox' || e.type === 'radio' ? (e.checked ? 'ON ' : 'off ') + e.value : (e.value || '').slice(0, 300) })));
}
async function submitFormOf(page, sel) {
  const ok = await page.evaluate((sel) => {
    const el = document.querySelector(sel); const f = el && el.form; if (!f) return false;
    const b = f.querySelector('input[type=submit], button[type=submit], button:not([type])'); if (!b) return false;
    b.click(); return b.value || b.textContent || 'submit';
  }, sel);
  if (ok) await page.waitForLoadState('domcontentloaded', { timeout: 90000 }).catch(() => {});
  await page.waitForTimeout(3000);
  return ok;
}
/* (08.12) при перегрузке хостинг отвечает 508 на GET и 405 на любой POST (вход) — это не наша поломка:
   до 5 попыток с паузой 30 с; неверный пароль (форма вернулась с 200) — сразу стоп, без перебора */
async function login(page, U, P) {
  const tries = [];
  for (let i = 0; i < 5; i++) {
    if (i) await page.waitForTimeout(30000);
    const g = await page.goto(S + '/en/my-account/?ss_tab=login', { waitUntil: 'domcontentloaded', timeout: 90000 }).catch(() => null);
    const gs = g ? g.status() : 0;
    if (gs !== 200) { tries.push('страница ' + gs); continue; }
    const form = page.locator('form.login').filter({ has: page.locator('#username:visible') }).first();
    if (!await form.count()) { tries.push('нет формы'); continue; }
    await form.locator('#username').fill(U); await form.locator('#password').fill(P);
    const [r] = await Promise.all([page.waitForNavigation({ timeout: 90000 }).catch(() => null), form.locator('button[name=login]').click()]);
    const ps = r ? r.status() : 0;
    await page.waitForTimeout(1500);
    if (await page.evaluate(() => document.body.classList.contains('logged-in')).catch(() => false)) return { ok: true, note: 'ок' + (tries.length ? ` (после: ${tries.join(', ')})` : '') };
    if (ps === 200) return { ok: false, note: 'НЕ вошёл: сайт ответил 200, но вход не принят (логин/пароль?) ' + tries.join(', ') };
    tries.push('отправка ' + ps);
  }
  return { ok: false, note: 'НЕ вошёл за 5 попыток — хостинг перегружен: ' + tries.join(', ') };
}
async function shot(page, n) { await page.screenshot({ path: `${OUT}/${n}.jpg`, quality: 60, fullPage: true }).catch(() => {}); }
async function go(page, p) { const r = await page.goto(S + p, { waitUntil: 'domcontentloaded', timeout: 90000 }); await page.waitForTimeout(2000); return r ? r.status() : 0; }

(async () => {
  fs.rmSync(OUT, { recursive: true, force: true }); fs.mkdirSync(OUT, { recursive: true });
  const U = process.env.TEST_ADMIN_USER, P = process.env.TEST_ADMIN_PASS;
  if (!U || !P) { say('нет логина в секретах'); return finish(); }
  const { chromium } = require('playwright');
  const b = await chromium.launch({ channel: process.env.PW_CHANNEL || undefined });
  const ctx = await b.newContext({ viewport: { width: 1366, height: 900 }, userAgent: UA });
  await ctx.addCookies([{ name: 'ss_cc', value: '1', domain: 'solid-sound.net', path: '/' }]);
  const page = await ctx.newPage();
  try {
    const lg = await login(page, U, P);
    say('вход: ' + lg.note);
    if (!lg.ok) return;
    say('вход: ок');

    /* 1) плагин */
    say('плагины: ' + await go(page, '/wp-admin/plugins.php'));
    const row = page.locator('tr[data-slug="wp-super-cache"]');
    if (!await row.count()) { say('WP Super Cache в списке плагинов НЕ найден'); await shot(page, '1-plugins'); return; }
    const act = row.locator('span.activate a');
    if (MODE === 'on' && await act.count()) {
      await Promise.all([page.waitForNavigation({ timeout: 90000 }).catch(() => {}), act.click()]);
      await page.waitForTimeout(3000);
      say('плагин: нажал «Activate» → ' + ((await page.locator('#message, .notice').first().textContent().catch(() => '')) || '').trim().slice(0, 150));
    } else say('плагин: ' + (await act.count() ? 'не активен' : 'уже активен'));
    await shot(page, '1-plugins');

    /* 2) Easy: Caching On / Off */
    say('Easy: ' + await go(page, WPSC + '&tab=easy'));
    await shot(page, '2-easy-before');
    const want = MODE === 'on' ? '1' : '0';
    const radio = `input[name="wp_cache_easy_on"][value="${want}"]`;
    if (await page.locator(radio).count()) {
      await page.locator(radio).check();
      say('Easy: Caching ' + (MODE === 'on' ? 'On' : 'Off') + ' → ' + await submitFormOf(page, radio));
    } else say('Easy: переключатель wp_cache_easy_on НЕ найден');
    say('Easy после: ' + ((await page.locator('#wpbody .notice, #wpbody .updated, #wpbody .error').allTextContents().catch(() => [])).join(' | ').replace(/\s+/g, ' ').slice(0, 400)));
    await shot(page, '2-easy-after');
    if (MODE !== 'on') return;

    /* 3) Advanced */
    say('Advanced: ' + await go(page, WPSC + '&tab=settings'));
    fs.writeFileSync(`${OUT}/fields-before.json`, JSON.stringify(await fields(page), null, 1));
    await shot(page, '3-advanced-before');
    const setChk = async (name, on) => { const l = page.locator(`input[type=checkbox][name="${name}"]`); if (!await l.count()) return say(`  ${name}: нет поля`); if (on) await l.first().check(); else await l.first().uncheck(); say(`  ${name}: ${on ? 'вкл' : 'выкл'}`); };
    if (await page.locator('input[name="wp_cache_mod_rewrite"][value="0"]').count()) { await page.locator('input[name="wp_cache_mod_rewrite"][value="0"]').check(); say('  режим: Simple'); }
    await setChk('wp_cache_enabled', true);
    await setChk('wp_cache_not_logged_in', true);
    await setChk('wp_cache_no_cache_for_get', true);
    const main = await page.locator('input[name="wp_cache_mod_rewrite"]').count() ? 'input[name="wp_cache_mod_rewrite"]' : 'input[name="wp_cache_not_logged_in"]';
    say('Advanced основное → ' + await submitFormOf(page, main));

    /* время жизни 1 ч */
    const mt = page.locator('input[name="wp_max_time"], input[name="cache_max_time"]').first();
    if (await mt.count()) { await mt.fill('3600'); say('время жизни 3600 с → ' + await submitFormOf(page, 'input[name="wp_max_time"], input[name="cache_max_time"]')); }
    else say('время жизни: поле НЕ найдено');

    /* исключения адресов */
    const ru = 'textarea[name="wp_rejected_uri"]';
    if (await page.locator(ru).count()) {
      const cur = (await page.locator(ru).inputValue()).split(/\r?\n/).map(s => s.trim()).filter(Boolean);
      const add = URIS.filter(u => !cur.includes(u));
      await page.locator(ru).fill([...cur, ...add].join('\n'));
      say('исключения адресов + ' + (add.join(' ') || 'всё уже было') + ' → ' + await submitFormOf(page, ru));
    } else say('исключения адресов: поле НЕ найдено');

    /* исключения cookie */
    const rc = 'textarea[name="wp_rejected_cookies"], textarea[name="wpsc_rejected_cookies"]';
    if (await page.locator(rc).count()) {
      const cur = (await page.locator(rc).first().inputValue()).split(/\r?\n/).map(s => s.trim()).filter(Boolean);
      const add = COOKIES.filter(u => !cur.includes(u));
      await page.locator(rc).first().fill([...cur, ...add].join('\n'));
      say('исключения cookie + ' + (add.join(' ') || 'всё уже было') + ' → ' + await submitFormOf(page, rc));
    } else say('исключения cookie: поле НЕ найдено');

    await go(page, WPSC + '&tab=settings');
    fs.writeFileSync(`${OUT}/fields-after.json`, JSON.stringify(await fields(page), null, 1));
    say('предупреждения: ' + ((await page.locator('#wpbody .notice, #wpbody .error, #wpbody .updated').allTextContents().catch(() => [])).join(' | ').replace(/\s+/g, ' ').slice(0, 600) || 'нет'));
    await shot(page, '3-advanced-after');
  } catch (e) { say('сбой: ' + e.message.split('\n')[0]); await shot(page, 'error'); }
  finally { await b.close(); finish(); }
})();

function finish() { fs.writeFileSync(`${OUT}/report.md`, `# WP Super Cache ${MODE} ${new Date().toISOString().slice(0, 16)} UTC\n\n` + log.map(s => '- ' + s).join('\n') + '\n'); }
