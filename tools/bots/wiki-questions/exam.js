#!/usr/bin/env node
// Экзамен робота «статьи вики из вопросов» — без сети, без ИИ. Выход 1, если хоть один ответ неверный.
'use strict';
const fs = require('fs'), path = require('path');
const W = require('../wiki-questions.js');
const E = JSON.parse(fs.readFileSync(path.join(__dirname, 'exam.json'), 'utf8'));
let bad = 0, n = 0;
const ok = (c, msg) => { n++; if (!c) { bad++; console.log('✗ ' + msg); } };
for (const x of E.keep) {
  const q = { t: x.q, low: x.q.toLowerCase(), src: 'exam', url: '', views: 1 };
  ok(W.keep(q) === x.keep, `«${x.q}»: ${x.keep ? 'оставить' : 'отсеять'}`);
  if (x.keep && x.topic) {
    const g = W.groupKw([q]);
    ok(g.length === 1 && g[0].key === x.topic, `«${x.q}»: тема ${x.topic} (дал ${g.map(t => t.key).join(',') || 'нет'})`);
    if (g.length) { const c = W.covered(g[0], E.wiki_slugs); ok(x.wiki ? c.has && c.slug === x.wiki : !c.has, `«${x.q}»: в вики ${x.wiki || 'нет'} (дал ${c.has ? c.slug : 'нет'})`); }
  }
}
for (const q of E.catalog) ok(W.MOOD.test(q), `«${q}» → в каталог`);
for (const q of E.not_catalog) ok(!W.MOOD.test(q), `«${q}» → не каталог`);
/* черновик не попадает на сайт: к сайту только один GET хаба вики, ни одного POST и ни одного wp-json */
const src = fs.readFileSync(path.join(__dirname, '..', 'wiki-questions.js'), 'utf8');
ok(!/wp-json/i.test(src.replace(/\/\/.*$/gm, '').replace(/'[^']*0 wp-json[^']*'/g, '')), 'в коде нет запросов к wp-json');
const siteFetches = [...src.matchAll(/fetch\(\s*([^,)]+)/g)].map(m => m[1].trim());
ok(siteFetches.filter(f => /SITE/.test(f)).length === 1 && siteFetches.filter(f => /SITE/.test(f))[0].includes("'/en/wiki/'"), 'к сайту ровно один fetch — хаб /en/wiki/');
ok(!/method:\s*'POST'[^}]*SITE|SITE[^;]*method:\s*'POST'/.test(src), 'нет POST на сайт (POST — только Cloudflare AI)');
console.log(`Экзамен: ${n - bad} из ${n} верно`);
process.exit(bad ? 1 : 0);
