// OPTIMIZER · server part (owner via «Задачи» 19.12: «роботы постоянно ищут мёртвый код и способы облегчить сайт»).
// No network: reads plugin/solid-sound-custom/src and finds what runs on EVERY visitor (hosting limit 100 CPU-min/day):
// callbacks on init / wp / template_redirect / wp_head / wp_footer / … without an early «if (…) return» guard,
// what they do there (database queries, remote calls, files, option writes) and how many bytes of inline <style>/<script>
// wp_head / wp_footer print into every page. Report only — nothing on the site changes.
'use strict';
const fs = require('fs'); const path = require('path');
const ROOT = path.resolve(__dirname, '../..');
const SRC = path.join(ROOT, 'plugin/solid-sound-custom/src');
const rel = f => path.relative(ROOT, f);
const EVERY = ['plugins_loaded', 'init', 'wp_loaded', 'wp', 'template_redirect', 'wp_head', 'wp_footer', 'wp_enqueue_scripts', 'wp_print_scripts', 'wp_print_styles', 'shutdown', 'send_headers', 'parse_request', 'the_content', 'body_class', 'script_loader_tag', 'style_loader_tag', 'wp_body_open'];
const PRINTS = /^(wp_head|wp_footer|wp_body_open|wp_print_scripts|wp_print_styles)$/;
// costly things: [regex, label, CPU weight]
const COST = [
  [/new\s+WP_Query|\bget_posts\s*\(|\bwc_get_products\s*\(|\bwc_get_orders\s*\(|\bget_users\s*\(|\bget_terms\s*\(|\bwp_count_posts\s*\(/g, 'запрос к базе (WP_Query/get_posts/…)', 5],
  [/\$wpdb\s*->\s*(get_\w+|query)\s*\(/g, 'прямой SQL ($wpdb)', 5],
  [/\bwp_remote_(get|post|request|head)\s*\(|\bcurl_exec\s*\(|file_get_contents\s*\(\s*['"]https?:/g, 'запрос в интернет', 10],
  [/\bupdate_option\s*\(|\badd_option\s*\(|\bupdate_post_meta\s*\(|\bupdate_user_meta\s*\(|\bset_transient\s*\(/g, 'запись в базу', 6],
  [/\bRecursiveDirectoryIterator\b|\bDirectoryIterator\b/g, 'обход папки', 5],
  [/\bfile_put_contents\s*\(|\bfopen\s*\(|\bglob\s*\(|\bscandir\s*\(|\bunlink\s*\(/g, 'работа с файлами', 3],
  [/\bfile_get_contents\s*\((?!\s*['"]https?:)|\bfilemtime\s*\(|\bfile_exists\s*\(|\bis_readable\s*\(/g, 'чтение файла / проверка файла', 1],
  [/\bwp_mail\s*\(/g, 'письмо', 8],
  [/\bdo_shortcode\s*\(|\bapply_filters\s*\(\s*['"]the_content/g, 'шорткоды/the_content', 2],
  [/\bget_option\s*\(|\bget_transient\s*\(|\bget_post_meta\s*\(|\bget_user_meta\s*\(/g, 'чтение опции/мета', 0.3],
  [/\bjson_decode\s*\(|\bunserialize\s*\(|\bpreg_replace_callback\s*\(|\bstr_replace\s*\(.*ob_get|\bob_start\s*\(/g, 'обработка строк / буфер вывода', 1],
];
const GUARD = /\b(is_admin|wp_doing_ajax|wp_doing_cron|is_product|is_page|is_singular|is_single|is_front_page|is_home|is_shop|is_cart|is_checkout|is_account_page|is_wc_endpoint_url|is_product_category|is_tax|is_archive|is_search|is_feed|is_user_logged_in|current_user_can|is_bbpress|is_forum|defined\s*\(\s*['"](REST_REQUEST|DOING_AJAX|DOING_CRON)|isset\s*\(\s*\$_(GET|POST|REQUEST|COOKIE)|empty\s*\(\s*\$_(GET|POST|REQUEST)|\$_SERVER\s*\[\s*['"]REQUEST_(URI|METHOD)|strpos\s*\(\s*\$_SERVER|ss_is_\w+|ss_page_is\w*|is_wcfm\w*|wcfm_is_\w+|is_tag|is_category|is_404|is_preview|is_customize_preview|ss_\w*?(?:_is_|_on|_off|is_|_ok)\w*|empty\s*\(\s*\$GLOBALS|isset\s*\(\s*\$GLOBALS|\$wp\s*->\s*query_vars|get_query_var)\b/;
// «run once» migrations: an option / transient flag says it already ran → cheap now, but the code is dead weight
const ONCE = /\b(get_option|get_transient|get_site_option|wp_load_alloptions|\$al\s*\[|did_action|add_option)\b/;

const walk = (d, out = []) => { for (const n of fs.readdirSync(d)) { const f = path.join(d, n); const s = fs.statSync(f);
  if (s.isDirectory()) { if (!/^(vendor|node_modules)$/.test(n)) walk(f, out); } else if (f.endsWith('.php')) out.push(f); } return out; };
const lineOf = (t, i) => t.slice(0, i).split('\n').length;

// From index `i` (just after an opening «{» in PHP code) find the matching «}». Skips strings, comments and ?>html<?php.
function matchBrace(t, i) {
  let depth = 1, html = 0, n = t.length;
  while (i < n) {
    const c = t[i], c2 = t.substr(i, 2);
    if (c2 === '?>') { const j = t.indexOf('<?php', i), k = t.indexOf('<?=', i); let e = [j, k].filter(x => x >= 0); e = e.length ? Math.min(...e) : n;
      html += e - i - 2; i = e + (t.startsWith('<?php', e) ? 5 : 3); continue; }
    if (c2 === '//' || c === '#') { const e = t.indexOf('\n', i); const q = t.indexOf('?>', i); i = (q >= 0 && (e < 0 || q < e)) ? q : (e < 0 ? n : e + 1); continue; }
    if (c2 === '/*') { const e = t.indexOf('*/', i + 2); i = e < 0 ? n : e + 2; continue; }
    if (c === "'" || c === '"') { let j = i + 1; while (j < n && t[j] !== c) { if (t[j] === '\\') j++; j++; } i = j + 1; continue; }
    if (t.startsWith('<<<', i)) { const m = t.slice(i, i + 60).match(/^<<<\s*['"]?(\w+)['"]?\n/); if (m) { const e = t.indexOf('\n' + m[1], i + m[0].length); const end = e < 0 ? n : e + m[1].length + 1; html += end - i; i = end; continue; } }
    if (c === '{') depth++; else if (c === '}') { depth--; if (!depth) return { end: i, html }; }
    i++;
  }
  return { end: n, html };
}
// strip strings/comments/html so cost regexes only see code; keep string literals with echo for size estimate
const codeOnly = s => s.replace(/\?>[\s\S]*?(<\?php|<\?=|$)/g, ' ').replace(/\/\*[\s\S]*?\*\//g, ' ').replace(/(^|[^:])\/\/[^\n]*/g, '$1');

function analyse() {
  const files = walk(SRC); const text = {}; for (const f of files) text[f] = fs.readFileSync(f, 'utf8');
  const named = {}; // function name -> [file, index after «{»]
  for (const [f, t] of Object.entries(text)) for (const m of t.matchAll(/^\s*function\s+([A-Za-z_]\w*)\s*\([^)]*\)\s*(?::\s*\??\w+\s*)?\{/gm)) named[m[1]] = [f, m.index + m[0].length, m.index];
  const rows = [];
  for (const [f, t] of Object.entries(text)) {
    for (const m of t.matchAll(/add_(action|filter)\s*\(\s*['"]([a-z_]+)['"]\s*,\s*/g)) {
      const hook = m[2]; if (!EVERY.includes(hook)) continue;
      const after = t.slice(m.index + m[0].length, m.index + m[0].length + 300);
      let body = '', html = 0, where = [rel(f), lineOf(t, m.index)], fname = '';
      const cl = after.match(/^(static\s+)?function\s*\([^)]*\)\s*(use\s*\([^)]*\)\s*)?(:\s*\??\w+\s*)?\{/) || after.match(/^(static\s+)?fn\s*\(/);
      if (cl && cl[0].endsWith('{')) { const st = m.index + m[0].length + cl[0].length; const r = matchBrace(t, st); body = t.slice(st, r.end); html = r.html; }
      else { const nm = after.match(/^['"]([A-Za-z_]\w*)['"]/); if (nm && named[nm[1]]) { fname = nm[1]; const [nf, st, at] = named[nm[1]]; const r = matchBrace(text[nf], st); body = text[nf].slice(st, r.end); html = r.html; where = [rel(nf), lineOf(text[nf], at)]; } else continue; }
      const prio = (t.slice(m.index, m.index + m[0].length + (cl ? 0 : 60) + (body.length + 400)).match(/\}\s*,\s*(-?\d+)/) || [])[1];
      // a guard = an «if (…guard…) return» (or a whole-body if) in the first ~6 statements
      const head = codeOnly(body).slice(0, 1400);
      const conds = [...head.matchAll(/if\s*\(((?:[^()]|\((?:[^()]|\([^()]*\))*\))*)\)\s*(?:\{\s*)?(?:[^;{}]*;\s*)?return/g)].map(x => x[1]);
      const whole = head.match(/^\s*if\s*\(((?:[^()]|\((?:[^()]|\([^()]*\))*\))*)\)\s*\{/); if (whole) conds.push(whole[1]);
      let gm = null, once = false; for (const c of conds) { const x = c.match(GUARD); if (x) { gm = x; break; } if (ONCE.test(c)) once = true; }
      const pre = head.slice(0, Math.max(0, head.search(/\breturn\b/))).slice(0, 500); // «$l = ss_vp_on(); if ( ! $l ) return;»
      if (!gm && pre) gm = pre.match(GUARD);
      const disabled = /^\s*return\s*;/.test(head); // «return; /* switched off */» — the rest is dead forever
      if (!gm && !once && ONCE.test(head.slice(0, 400)) && /\breturn\b/.test(head)) once = true;
      const nested = /^[ \t]+/.test(t.slice(t.lastIndexOf('\n', m.index) + 1, m.index)); // registered inside another function / if → only sometimes
      const TM = /[<>]=?\s*time\s*\(\s*\)|\btime\s*\(\s*\)\s*[-<>]/; const timer = !!conds[0] && TM.test(conds[0]);
      const guarded = !!gm || nested || disabled;
      const code = codeOnly(body); const found = []; let cpu = 0;
      for (const [re, label, w] of COST) { const k = (code.match(re) || []).length; if (k) { found.push(`${label} ×${k}`); cpu += w * k; } }
      // inline text printed on every page: ?>html<?php blocks + echo '...' literals
      let bytes = html; for (const e of code.matchAll(/\becho\s+(['"])([\s\S]*?)\1\s*[;.]/g)) bytes += e[2].length;
      rows.push({ file: where[0], line: where[1], hook, prio: prio || '', fname, guarded, guard: gm ? gm[0] : (nested ? 'вложенная регистрация' : ''), once: !guarded && once && !timer, disabled, timer, found, cpu: Math.round(cpu * 10) / 10, bytes, prints: PRINTS.test(hook), size: body.length });
    }
  }
  return rows;
}

function report(rows) {
  const dead = rows.filter(r => r.disabled).sort((a, b) => b.size - a.size);
  const once = rows.filter(r => r.once && r.cpu >= 3).sort((a, b) => b.size - a.size);
  const open = rows.filter(r => !r.guarded && !r.once);
  const heavy = open.filter(r => r.cpu >= 3).sort((a, b) => b.cpu - a.cpu);
  const printers = open.filter(r => r.prints && r.bytes > 600).sort((a, b) => b.bytes - a.bytes);
  const kb = Math.round(printers.reduce((a, r) => a + r.bytes, 0) / 102.4) / 10;
  const byHook = {}; for (const r of rows) { const h = byHook[r.hook] = byHook[r.hook] || [0, 0]; h[0]++; if (!r.guarded) h[1]++; }
  let md = `## 🖥️ Сервер: что работает на КАЖДОМ посетителе (статический разбор \`src/\`, 0 запросов к сайту)\n\n`;
  md += `Обработчиков на общих хуках: **${rows.length}**, из них без ранней проверки «не моя страница → выход»: **${open.length}**; одноразовых миграций (уже отработали, флаг в базе): **${once.length}**.\n`;
  md += `Встроенные <style>/<script>, которые печатаются в КАЖДУЮ страницу без проверки: **~${kb} КБ** (до сжатия, ${printers.length} мест).\n\n`;
  md += '| Хук | Всего | Без проверки |\n|---|---|---|\n' + Object.entries(byHook).sort((a, b) => b[1][1] - a[1][1]).map(([h, [a, o]]) => `| ${h} | ${a} | ${o} |`).join('\n') + '\n\n';
  if (heavy.length) md += '### 🔴 Тяжёлое на каждом посетителе (база, интернет, запись, файлы)\n' + heavy.slice(0, 20).map(r => `- \`${r.file}:${r.line}\` ${r.hook}${r.fname ? ' → ' + r.fname + '()' : ''} — ${r.found.join(', ')} (вес ${r.cpu})`).join('\n') + '\n\n';
  if (dead.length) md += '### 🟡 Выключено навсегда («return;» первой строкой) — код мёртвый, но грузится и разбирается PHP\n' + dead.map(r => `- \`${r.file}:${r.line}\` ${r.hook} — ${(r.size / 1024).toFixed(1)} КБ кода`).join('\n') + '\n\n';
  if (once.length) md += '### 🟡 Старые одноразовые миграции — код грузится на каждом посетителе, хотя давно отработал (кандидаты на удаление из сборки)\n' + once.slice(0, 25).map(r => `- \`${r.file}:${r.line}\` ${r.hook} — ${(r.size / 1024).toFixed(1)} КБ кода`).join('\n') + (once.length > 25 ? `\n- … и ещё ${once.length - 25}` : '') + '\n\n';
  if (printers.length) md += '### 🟠 Самые большие вставки в каждую страницу\n' + printers.slice(0, 15).map(r => `- \`${r.file}:${r.line}\` ${r.hook} — ~${(r.bytes / 1024).toFixed(1)} КБ`).join('\n') + '\n\n';
  return { md, heavy, printers, once, dead, kb, open: open.length, total: rows.length };
}

module.exports = () => report(analyse());
module.exports.analyse = analyse;
if (require.main === module) { const r = module.exports(); console.log(r.md); }
