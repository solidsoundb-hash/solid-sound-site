// Bugs from robots → docs/bugs/ (owner's order 25.12.2026, docs/bugs/README.md): one file per NEW bug + its snapshot in docs/bugs/shots/,
// status «ждёт решения владельца» — nobody fixes until «Задачи» write «чинить». The same bug seen again is not filed twice
// (a line «key:» in the file; a bug whose file says «исправлено» and shows up again is filed anew as «вернулся»).
// Writes the SYNC lines for new bugs to <outdir>/new-bugs-sync.txt. Usage: node tools/tester/file-bugs.js reports/tester/night-bugs.json
const fs = require('fs'), path = require('path'), crypto = require('crypto');
const src = process.argv[2] || 'reports/tester/night-bugs.json'; if (!fs.existsSync(src)) { console.log('no bugs file'); process.exit(0); }
const list = JSON.parse(fs.readFileSync(src, 'utf8')), D = 'docs/bugs', SH = D + '/shots'; fs.mkdirSync(SH, { recursive: true });
const now = new Date(), day = now.toISOString().slice(0, 10), hm = now.toISOString().slice(11, 16);
const old = fs.readdirSync(D).filter(f => /^\d{4}-\d\d-\d\d-.*\.md$/.test(f)).map(f => ({ f, t: fs.readFileSync(path.join(D, f), 'utf8') }));
const TR = { а: 'a', б: 'b', в: 'v', г: 'g', д: 'd', е: 'e', ё: 'e', ж: 'zh', з: 'z', и: 'i', й: 'i', к: 'k', л: 'l', м: 'm', н: 'n', о: 'o', п: 'p', р: 'r', с: 's', т: 't', у: 'u', ф: 'f', х: 'h', ц: 'c', ч: 'ch', ш: 'sh', щ: 'sch', ы: 'y', э: 'e', ю: 'yu', я: 'ya' };
const slug = s => s.toLowerCase().replace(/[а-яё]/g, c => TR[c] ?? '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 40);
function who(b) { const t = b.where + ' ' + b.what;
  if (/корзин|cart|счётчик|оформлен|checkout|Add to cart/i.test(t)) return ['Разработчик', /два «Add to cart»/.test(t) ? 'добавления ставить в очередь, а не выбрасывать второе нажатие; надпись «In cart» — только после ответа сервера с товаром в корзине, при ошибке вернуть кнопку' : /счётчик|значок/.test(t) ? 'счётчик брать из ответа корзины (Store API / фрагменты WooCommerce), на странице корзины не обнулять' : 'сверять надписи и счётчик с ответом корзины сервера после каждого действия'];
  if (/aria-label|фокус|Tab /.test(t)) return ['Разработчик', 'кнопкам-значкам добавить aria-label (англ.), у фокуса — заметную рамку :focus-visible; ничего не менять внешне для мыши'];
  if (/закрывают|демо не/.test(t)) return ['Разработчик (вёрстка; Дизайнер — если нужен новый вид)', /демо/.test(t) ? 'проверить запуск звука в этом браузере (встроенные браузеры соцсетей, Safari): play() строго в обработчике нажатия, без задержек и await перед ним' : 'на низких экранах (лёжа, встроенные браузеры) плеер и нижнюю панель делать тоньше или прятать нижнюю панель при прокрутке вниз'];
  if (/звук/.test(t)) return ['Разработчик', 'запуск любого плеера ставит остальные на паузу (modules/one-sound.php) — проверить этот плеер'];
  if (/уехала|прыгнула/.test(t)) return ['Разработчик', 'найти, что двигает страницу после загрузки (фокус, автопрокрутка, восстановление позиции, поздно загруженный блок над экраном); history.scrollRestoration и размеры у поздних блоков'];
  if (/наезжают/.test(t)) return ['Разработчик (вёрстка; Дизайнер — если нужен новый вид)', 'на этой ширине сжать или спрятать часть элементов шапки (поиск — до значка, подписи — убрать), чтобы кнопки не перекрывались'];
  if (/щель|заезжает|поверх|спрятан/.test(t)) return ['Разработчик (вёрстка; Дизайнер — если нужен новый вид)', 'нижний плеер ставить вплотную к нижней панели (bottom = её высота), а странице давать отступ снизу = плеер + панель'];
  return ['Разработчик (вёрстка; Дизайнер — если нужен новый вид)', 'ограничить ширину элемента экраном (max-width:100%, перенос строк, min-width:0 у колонок)']; }
const sync = [];
for (const b of list) {
  const key = crypto.createHash('sha1').update(b.key).digest('hex').slice(0, 10);
  const prev = old.find(o => o.t.includes('key: ' + key));
  if (prev && !/Статус:\*\*\s*исправлено/i.test(prev.t)) { console.log('уже есть: ' + prev.f); continue; }
  let name = `${day}-${slug(b.where + ' ' + b.what.split(/[:—]/)[0])}`; while (fs.existsSync(`${D}/${name}.md`)) name += '-2';
  let shot = ''; if (b.shot && fs.existsSync(b.shot)) { shot = `shots/${name}${path.extname(b.shot)}`; fs.copyFileSync(b.shot, `${D}/${shot}`); }
  const [w, how] = who(b);
  fs.writeFileSync(`${D}/${name}.md`, [`# ${b.where}: ${b.what.slice(0, 90)}`, '',
    `- **Нашёл:** робот Тестировщика (${b.tool || 'tools/tester/night.js'}), ${day} ${hm} UTC${prev ? ' — **вернулся** после «исправлено» (' + prev.f + ')' : ''}`,
    `- **Где:** ${b.where} · ${b.on.join(', ')}`, `- **Шаги:** ${b.steps}`, `- **Что видно:** ${b.what}`,
    `- **Что должно быть:** ${b.should || 'то, что показывает сайт, совпадает с тем, что на самом деле (корзина сервера / экран / звук)'}`,
    `- **Снимок:** ${shot ? `![](${shot})` : 'нет (баг виден по данным, не на картинке)'}`,
    `- **Кто чинит:** ${w}`, `- **Как предлагаем чинить:** ${how}`, `- **Статус:** ждёт решения владельца`, '', `<!-- key: ${key} -->`, ''].join('\n'));
  sync.push(`- ${day.slice(8, 10)}.${day.slice(5, 7)} ${hm} UTC 🐞 Робот Тестировщика: новый баг — docs/bugs/${name}.md: ${b.where} — ${b.what.slice(0, 160)} (${b.on.join(', ')}). Шаги: ${b.steps.slice(0, 160)}. Статус: ждёт решения владельца.`);
  console.log('новый баг: ' + name);
}
fs.writeFileSync(path.dirname(src) + '/new-bugs-sync.txt', sync.join('\n') + (sync.length ? '\n' : ''));
