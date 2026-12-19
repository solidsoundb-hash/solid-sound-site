// OPTIMIZER (owner via «Задачи» 19.12: «роботы постоянно ищут мёртвый код и способы облегчить сайт — грузить постепенно,
// по требованию». For: the buyer on a weak phone (A31) — faster; the hosting — fewer CPU minutes).
// Weekly at night through lane.sh, one robot. Report only: nothing on the site is deleted or changed.
//   node tools/optimize/optimize.js           static part only (repo, 0 requests to the site)
//   node tools/optimize/optimize.js --live    + live part (~10 pages × PC + A31, Chrome Coverage) — NIGHT ONLY
// Output: reports/optimize/latest.md (top-10 by gain + «что сделать» + file:line), latest.json, history.json, digest.txt.
'use strict';
const fs = require('fs'); const path = require('path'); const zlib = require('zlib');
const ROOT = path.resolve(__dirname, '../..'); const OUT = path.join(ROOT, 'reports/optimize');
const BUILD = path.join(ROOT, 'plugin/solid-sound-custom/build');
const LIVE = process.argv.includes('--live');
const cov = require('./coverage');
const at = new Date().toISOString().slice(0, 16).replace('T', ' ') + ' UTC';

// where a live file comes from in the repo: build/assets/name.hash.js → src file of that asset
function repoOf(url) {
  const m = url.match(/solid-sound-custom\/build\/assets\/([a-z0-9-]+)\.[0-9a-f]{6,}\.(js|css)/); if (m) return `plugin/solid-sound-custom/build/assets/${m[1]}.*.${m[2]} (исходник: tools/build.mjs → '${m[1]}')`;
  const t = url.match(/\/wp-content\/(themes|plugins)\/([^/]+)\//); if (t) return `${t[1] === 'themes' ? 'тема' : 'плагин'} ${t[2]} (чужой код — только отключать/откладывать)`;
  return '';
}

function buildSizes() {
  const rows = [];
  const walk = d => { if (!fs.existsSync(d)) return; for (const n of fs.readdirSync(d)) { const f = path.join(d, n); const s = fs.statSync(f); if (s.isDirectory()) walk(f); else if (/\.(js|css|php|html|txt)$/.test(n)) rows.push([path.relative(ROOT, f), s.size, zlib.gzipSync(fs.readFileSync(f)).length]); } };
  walk(BUILD); return rows.sort((a, b) => b[1] - a[1]);
}

async function run() {
  fs.mkdirSync(OUT, { recursive: true });
  const code = await require('../sitebots/code.js')();
  const srv = require('./server.js')();
  const big = buildSizes();
  let live = null; if (LIVE) live = cov.summarize(await cov.main());
  else if (fs.existsSync(path.join(OUT, 'coverage.json'))) { const c = JSON.parse(fs.readFileSync(path.join(OUT, 'coverage.json'), 'utf8')); if (c.base === 'https://solid-sound.net') live = { ...cov.summarize(c), old: c.at }; }
  let speed = null; try { speed = JSON.parse(fs.readFileSync(path.join(ROOT, 'speed/latest.json'), 'utf8')); } catch (e) {}

  // ---- findings with a gain estimate; score by rules (KB a visitor downloads × pages, CPU on every visitor) ----
  const F = [];
  if (live) {
    for (const f of live.files.slice(0, 15)) F.push({ kind: f.kind === 'js' ? 'JS не используется' : 'CSS не используется', gain: `−${f.avgUnusedKB} КБ на страницу (${f.n} стр., ${f.devs.join('+')})`, score: f.avgUnusedKB * Math.sqrt(f.n) * (f.kind === 'js' ? 1.5 : 1),
      where: cov.short(f.url) + (repoOf(f.url) ? ' → ' + repoOf(f.url) : ''), todo: f.kind === 'js' ? 'грузить только на страницах, где нужен, или по действию (клик/прокрутка), остальное — defer' : 'разделить: общий минимум + стили страницы; неиспользуемые правила убрать' });
    for (const [u, n] of live.blocking.slice(0, 6)) F.push({ kind: 'Блокирует отрисовку', gain: `${n} стр.`, score: 8 * Math.sqrt(n), where: cov.short(u), todo: /\.js/.test(u) ? 'добавить defer или перенести в подвал' : 'критичное — в <head>, остальное — media="print" onload / по требованию' });
    for (const i of live.imgs.slice(0, 6)) F.push({ kind: 'Тяжёлая картинка', gain: `${i.kb} КБ${i.nw && i.w ? `, файл ${i.nw}px при показе ${i.w}px` : ''}`, score: i.kb / 8, where: cov.short(i.url) + ` (${i.page}, ${i.dev})`, todo: (i.nw > i.w * 2.2 ? 'уменьшить до ~' + Math.round(i.w * 2) + 'px, ' : '') + 'WebP/AVIF' + (!i.above && !i.lazy ? ', loading="lazy"' : '') });
    const fk = live.fonts.reduce((a, f) => a + f[1], 0); if (fk > 120) F.push({ kind: 'Шрифты', gain: `${fk} КБ, ${live.fonts.length} файлов`, score: fk / 10, where: live.fonts.slice(0, 4).map(f => cov.short(f[0])).join(', '), todo: 'оставить 2 начертания, woff2, font-display:swap, subset латиницы' });
    for (const [u, kb] of live.noGzip) F.push({ kind: 'Без сжатия', gain: `${kb} КБ`, score: kb / 4, where: cov.short(u), todo: 'включить gzip/brotli для этого типа файлов' });
  }
  for (const r of srv.heavy) F.push({ kind: r.timer ? 'Сервер: по таймеру на запросе посетителя' : 'Сервер: на каждом посетителе', gain: r.found.join(', '), score: r.cpu * 3, where: `${r.file}:${r.line} (${r.hook})`, todo: r.timer ? 'по таймеру: раз в сутки/час один посетитель ждёт эту работу — перенести в WP-Cron ночью или удалить, если диагностика больше не нужна' : 'добавить раннюю проверку «не моя страница → return» или делать по крону/по действию, кешировать результат' });
  if (srv.dead.length) F.push({ kind: 'Выключено навсегда', gain: srv.dead.map(r => (r.size / 1024).toFixed(1) + ' КБ').join(' + ') + ' кода', score: 6, where: srv.dead.map(r => `${r.file}:${r.line}`).join(', '), todo: 'удалить блок из src (функция отключена «return;»)' });
  if (srv.once.length) { const kb = srv.once.reduce((a, r) => a + r.size, 0) / 1024; F.push({ kind: 'Старые одноразовые миграции', gain: `${srv.once.length} шт., ${kb.toFixed(0)} КБ PHP на каждом запросе`, score: kb / 2, where: srv.once.slice(0, 5).map(r => `${r.file}:${r.line}`).join(', ') + (srv.once.length > 5 ? ' …' : ''), todo: 'после проверки флага в базе — убрать из сборки (оставить только откат, если нужен)' }); }
  if (srv.printers.length) for (const r of srv.printers.slice(0, 3)) F.push({ kind: 'Вставка в каждую страницу', gain: `~${(r.bytes / 1024).toFixed(1)} КБ HTML`, score: r.bytes / 1024, where: `${r.file}:${r.line} (${r.hook})`, todo: 'печатать только на нужных страницах или вынести в файл с кешем' });
  const m = code.metrics; if (m.code_modules) F.push({ kind: 'Мёртвые модули', gain: `${m.code_modules} файлов`, score: 4 * m.code_modules, where: 'см. раздел «Код» ниже', todo: 'удалить из src и сборки' });
  if (m.code_css > 20) F.push({ kind: 'Мёртвые CSS-классы', gain: `${m.code_css} классов`, score: m.code_css / 10, where: 'см. раздел «Код» ниже', todo: 'проверить, что чужой код их не ставит, и убрать правила' });
  if (m.code_interval) F.push({ kind: 'setInterval', gain: `${m.code_interval} мест`, score: 3 * m.code_interval, where: 'см. раздел «Код» ниже', todo: 'заменить на MutationObserver + requestAnimationFrame (правило проекта)' });
  F.sort((a, b) => b.score - a.score);

  // ---- compare with last week ----
  const hf = path.join(OUT, 'history.json'); let hist = []; try { hist = JSON.parse(fs.readFileSync(hf, 'utf8')); } catch (e) {}
  const now = { at, open: srv.open, once: srv.once.length, printKB: srv.kb, unusedKB: live ? live.pages.reduce((a, p) => a + p.unusedKB, 0) : null, pages: live ? live.pages.length : 0, deadPhp: m.code_deadPhp, deadJs: m.code_deadJs, css: m.code_css, buildKB: Math.round(big.reduce((a, r) => a + r[1], 0) / 1024) };
  const prev = hist[hist.length - 1];
  const delta = (k, unit = '') => prev && prev[k] != null && now[k] != null ? ` (было ${prev[k]}${unit})` : '';

  let md = `# 🪶 Оптимизатор — ${at}\n\n**Для кого и зачем:** покупатель на слабом телефоне (Samsung A31) — меньше КБ и быстрее открывается; хостинг — меньше минут процессора (лимит 100 мин/сутки).\n\n`;
  md += `Только отчёт: на сайте ничего не удалено и не изменено. Исправляет Разработчик по этому списку.\n\n`;
  md += `| Показатель | Сейчас |\n|---|---|\n`;
  md += `| Обработчиков PHP без ранней проверки (на каждом посетителе) | ${now.open}${delta('open')} |\n| Старых одноразовых миграций в коде | ${now.once}${delta('once')} |\n`;
  md += `| Неиспользуемый JS+CSS, сумма по ${now.pages} страницам | ${now.unusedKB == null ? 'живой разбор не запускался' : now.unusedKB + ' КБ' + delta('unusedKB', ' КБ')}${live && live.old ? ` (данные от ${live.old.slice(0, 10)})` : ''} |\n`;
  md += `| Мёртвые функции PHP / JS, CSS-классы | ${now.deadPhp} / ${now.deadJs}, ${now.css}${prev ? ` (было ${prev.deadPhp} / ${prev.deadJs}, ${prev.css})` : ''} |\n| Размер build/ | ${now.buildKB} КБ${delta('buildKB', ' КБ')} |\n\n`;
  md += `## 🏆 Топ-10 по выигрышу\n\nПорядок — правилами: КБ, которые скачивает посетитель × число страниц; тяжёлое на каждом посетителе — выше.${process.env.CF_API_TOKEN ? '' : ' (Когда будет ключ ИИ, порядок поправят «глаза».)'}\n\n| # | Что | Выигрыш | Где (файл:строка) | Что сделать |\n|---|---|---|---|---|\n`;
  md += F.slice(0, 10).map((f, i) => `| ${i + 1} | ${f.kind} | ${f.gain.replace(/\|/g, '/')} | \`${f.where.replace(/\|/g, '/')}\` | ${f.todo} |`).join('\n') + '\n\n';
  if (live) {
    md += `## 📱 Страницы (живой разбор${live.old ? ', от ' + live.old.slice(0, 10) : ''})\n\n| Страница | Устройство | Всего КБ | Код КБ | Не используется | Блокирующих | Встроено КБ | Загрузка |\n|---|---|---|---|---|---|---|---|\n`;
    md += live.pages.map(p => `| ${p.page} | ${p.dev === 'pc' ? 'ПК' : 'A31'} | ${p.kb} | ${p.codeKB} | ${p.unusedKB} КБ (${p.unusedPct}%) | ${p.block} | ${p.inlineKB} | ${(p.loadMs / 1000).toFixed(1)} с |`).join('\n') + '\n\n';
    if (live.bad.length) md += '⚠️ Не разобраны: ' + live.bad.join('; ') + '\n\n';
    if (live.stopped) md += '⛔ ' + live.stopped + '\n\n';
  }
  if (speed && speed.results) { const s = speed.results['/en/|mobile']; if (s && s.why && s.why.save) md += `## 💡 Lighthouse (из робота скорости, ${speed.date.slice(0, 10)}, главная, телефон)\n\n${s.why.save.map(x => '- ' + x).join('\n')}\n\n`; }
  md += srv.md + '\n';
  md += `## 📦 Самые большие файлы сборки\n\n| Файл | КБ | gzip КБ |\n|---|---|---|\n${big.slice(0, 10).map(r => `| \`${r[0]}\` | ${Math.round(r[1] / 1024)} | ${Math.round(r[2] / 1024)} |`).join('\n')}\n\n`;
  md += code.md.replace(/^## /m, '## ') + '\n';
  md += `---\nРобот \`tools/optimize/optimize.js\` (Тестировщик). Раз в неделю ночью через очередь \`lane.sh\`; вручную — строка в \`.github/optimize.txt\` (\`дата live\` — с живым разбором). Находки → Разработчику через \`docs/SYNC.md\`.\n`;

  fs.writeFileSync(path.join(OUT, 'latest.md'), md);
  fs.writeFileSync(path.join(OUT, 'latest.json'), JSON.stringify({ now, top: F.slice(0, 20) }, null, 1));
  hist.push(now); fs.writeFileSync(hf, JSON.stringify(hist.slice(-26), null, 1));
  const digest = `🪶 Оптимизатор: топ-1 — ${F[0] ? F[0].kind + ' (' + F[0].gain + ')' : 'нет находок'}; PHP на каждом посетителе без проверки: ${now.open}; миграций: ${now.once}${now.unusedKB != null ? `; лишний JS/CSS: ${now.unusedKB} КБ` : ''}`;
  fs.writeFileSync(path.join(OUT, 'digest.txt'), new Date().toISOString().slice(0, 10) + ' ' + digest + '\n'); // the date lets daily-digest skip a stale line
  console.log(md); return md;
}
if (require.main === module) run().catch(e => { console.error('робот упал: ' + e.message); process.exit(1); });
