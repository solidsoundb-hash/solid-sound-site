// Competitor watch (Маркетолог + Тестировщик; owner via «Задачи» 18–19.12.2026, plan docs/marketing/competitor-watch-plan.md).
// Once a week reads PUBLIC pages of competitor shops (tools/bots/competitors.json): Shopify product list (/products.json)
// → new products, price changes, sales; main page → promo banner words. Compares with last week (loadState/saveState).
// Polite: robots.txt respected, 1 request per 6 s, honest user-agent, 2–4 pages per shop, no logins, 403/captcha → skip.
// Stage ladder (docs/team/bots.md): STAGE=1 → only the first shop; STAGE=2/3 → all. Run standalone → reports/intel/competitors.md.
'use strict';
const fs = require('fs');
const path = require('path');
const { get, esc, sleep, loadState, saveState } = require('./lib');

const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';
const PAUSE = 6000;
const PROMO = /(black friday|cyber monday|christmas|xmas|holiday|new year|winter sale|summer sale|\bsale\b|\d{1,2}\s?% off|free (?:pack|download|template|samples)|bundle)/gi;
const robotsCache = {};

async function allowed(url) {
  const u = new URL(url);
  if (!(u.origin in robotsCache)) {
    const r = await get(u.origin + '/robots.txt', { tries: 1, headers: { 'User-Agent': UA } }); await sleep(PAUSE);
    const rules = []; let mine = false;
    if (r.status === 200) for (const line of String(r.text || '').split('\n')) {
      const [k, ...v] = line.split(':'); const key = (k || '').trim().toLowerCase(); const val = v.join(':').trim();
      if (key === 'user-agent') mine = val === '*' || /solidsound/i.test(val);
      else if (mine && key === 'disallow' && val) rules.push(val);
    }
    robotsCache[u.origin] = rules;
  }
  // robots.txt patterns: * = any chars, $ = end; matched against path + query (Google's rules, without Allow priority)
  const target = u.pathname + u.search;
  return !robotsCache[u.origin].some(d => new RegExp('^' + d.replace(/[.+?^{}()|[\]\\]/g, '\\$&').replace(/\*/g, '.*').replace(/\\\$$/, '$')).test(target));
}

async function fetchPolite(url) {
  if (!(await allowed(url))) return { status: 'robots', error: 'robots.txt запрещает' };
  const r = await get(url, { tries: 1, headers: { 'User-Agent': UA } }); await sleep(PAUSE);
  return r;
}

function promoWords(html) {
  const text = String(html).replace(/<script[\s\S]*?<\/script>|<style[\s\S]*?<\/style>/gi, ' ').replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ');
  const found = [...new Set((text.match(PROMO) || []).map(s => s.toLowerCase()))];
  const title = (String(html).match(/<title[^>]*>([^<]*)<\/title>/i) || [])[1] || '';
  return { title: title.trim().slice(0, 120), promo: found.slice(0, 8) };
}

module.exports = async function competitors() {
  const STAGE = Number(process.env.STAGE || 3);
  const L = [`## 🕵️ Конкуренты: что изменилось за неделю${STAGE === 1 ? ' (ступень 1: один магазин)' : ''}`, ''];
  const cfg = JSON.parse(fs.readFileSync(path.join(__dirname, 'competitors.json'), 'utf8'));
  const st = loadState('competitors') || {}; const next = {};
  let shops = (cfg.shopify || []).map(s => ({ ...s, kind: 'shopify' })).concat((cfg.other || []).map(s => ({ ...s, kind: 'other' })));
  if (STAGE === 1) shops = shops.slice(0, 1);
  for (const c of shops) {
    const old = st[c.name] || {}; const cur = { products: {}, home: null };
    if (c.kind === 'shopify') {
      const r = await fetchPolite(c.url);
      if (r.status !== 200) L.push(`- **${c.name}**: список товаров не прочитан (${r.error || 'HTTP ' + r.status})`);
      else {
        let prods = []; try { prods = r.json().products || []; } catch (e) { L.push(`- **${c.name}**: неожиданный ответ`); }
        prods.forEach(p => { const v = (p.variants || [])[0] || {}; cur.products[p.handle] = { t: p.title, p: +v.price || 0, cmp: +v.compare_at_price || 0 }; });
        const map = cur.products; const om = old.products || (old.home === undefined ? old : {}); // old format = plain map
        const prices = Object.values(map).map(x => x.p).filter(Boolean).sort((a, b) => a - b);
        const onSale = Object.values(map).filter(x => x.cmp > x.p).length;
        const added = Object.keys(map).filter(h => !om[h]); const removed = Object.keys(om).filter(h => !map[h]);
        const changed = Object.keys(map).filter(h => om[h] && om[h].p !== map[h].p);
        const host = new URL(c.url).origin;
        L.push(`- **${c.name}**: товаров ${prods.length}, цены ${prices[0] || '—'}–${prices[prices.length - 1] || '—'} (медиана ${prices[Math.floor(prices.length / 2)] || '—'}), со скидкой ${onSale}`);
        if (Object.keys(om).length) {
          if (added.length) L.push(`  - 🆕 новые: ${added.slice(0, 8).map(h => `[${esc(map[h].t)}](${host}/products/${h}) (${map[h].p})`).join(', ')}${added.length > 8 ? ` и ещё ${added.length - 8}` : ''}`);
          if (changed.length) L.push(`  - 💲 изменили цену: ${changed.slice(0, 8).map(h => `${esc(map[h].t)} ${om[h].p} → ${map[h].p}`).join(', ')}`);
          if (removed.length) L.push(`  - убрали: ${removed.length}`);
          if (!added.length && !changed.length && !removed.length) L.push('  - товары без изменений');
        } else L.push('  - первый замер товаров — изменения покажу со следующей недели');
      }
    } else L.push(`- **${c.name}**`);
    if (c.home) {
      const h = await fetchPolite(c.home);
      if (h.status !== 200) L.push(`  - главная не прочитана (${h.error || 'HTTP ' + h.status})`);
      else {
        cur.home = promoWords(h.text || '');
        const was = (old.home && old.home.promo) || [];
        const neu = cur.home.promo.filter(w => !was.includes(w));
        L.push(`  - главная: ${cur.home.promo.length ? 'акционные слова — ' + cur.home.promo.join(', ') : 'акций не видно'}${old.home && neu.length ? ` · 🆕 появилось: ${neu.join(', ')}` : ''}`);
      }
    }
    next[c.name] = cur;
  }
  saveState('competitors', { ...st, ...next });
  L.push('', '_Для решения: если конкуренты массово снижают цены или запускают акцию — подумать о своей акции или бандле. Выжимка ИИ — когда будет ключ (tools/ai)._');
  return L.join('\n') + '\n';
};

if (require.main === module) {
  module.exports().then(md => {
    const out = path.join(__dirname, '../../reports/intel/competitors.md');
    fs.mkdirSync(path.dirname(out), { recursive: true });
    fs.writeFileSync(out, `# Конкуренты — ${new Date().toISOString().slice(0, 10)}\n\n` + md);
    console.log(md);
  }).catch(e => { console.error(e); process.exit(1); });
}
