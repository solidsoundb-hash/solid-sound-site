# 🪶 Оптимизатор — 2026-12-19 08:16 UTC

**Для кого и зачем:** покупатель на слабом телефоне (Samsung A31) — меньше КБ и быстрее открывается; хостинг — меньше минут процессора (лимит 100 мин/сутки).

Только отчёт: на сайте ничего не удалено и не изменено. Исправляет Разработчик по этому списку.

| Показатель | Сейчас |
|---|---|
| Обработчиков PHP без ранней проверки (на каждом посетителе) | 45 |
| Старых одноразовых миграций в коде | 24 |
| Неиспользуемый JS+CSS, сумма по 0 страницам | живой разбор не запускался |
| Мёртвые функции PHP / JS, CSS-классы | 3 / 0, 42 |
| Размер build/ | 4775 КБ |

## 🏆 Топ-10 по выигрышу

Порядок — правилами: КБ, которые скачивает посетитель × число страниц; тяжёлое на каждом посетителе — выше. (Когда будет ключ ИИ, порядок поправят «глаза».)

| # | Что | Выигрыш | Где (файл:строка) | Что сделать |
|---|---|---|---|---|
| 1 | Сервер: по таймеру на запросе посетителя | запись в базу ×1, обход папки ×1, чтение файла / проверка файла ×3 | `plugin/solid-sound-custom/src/modules/light-load.php:159 (init)` | по таймеру: раз в сутки/час один посетитель ждёт эту работу — перенести в WP-Cron ночью или удалить, если диагностика больше не нужна |
| 2 | setInterval | 7 мест | `см. раздел «Код» ниже` | заменить на MutationObserver + requestAnimationFrame (правило проекта) |
| 3 | Старые одноразовые миграции | 24 шт., 38 КБ PHP на каждом запросе | `plugin/solid-sound-custom/src/modules/prof.php:13, plugin/solid-sound-custom/src/modules/user-audit.php:12, plugin/solid-sound-custom/src/modules/dl-private.php:42, plugin/solid-sound-custom/src/modules/speed-diet.php:15, plugin/solid-sound-custom/src/modules/speed-opts.php:15 …` | после проверки флага в базе — убрать из сборки (оставить только откат, если нужен) |
| 4 | Мёртвые модули | 4 файлов | `см. раздел «Код» ниже` | удалить из src и сборки |
| 5 | Выключено навсегда | 4.9 КБ кода | `plugin/solid-sound-custom/src/custom.php:4379` | удалить блок из src (функция отключена «return;») |
| 6 | Мёртвые CSS-классы | 42 классов | `см. раздел «Код» ниже` | проверить, что чужой код их не ставит, и убрать правила |
| 7 | Вставка в каждую страницу | ~0.6 КБ HTML | `plugin/solid-sound-custom/src/custom.php:758 (wp_head)` | печатать только на нужных страницах или вынести в файл с кешем |

## 💡 Lighthouse (из робота скорости, 2026-12-17, главная, телефон)

- Reduce unused CSS −840ms
- Serve images in next-gen formats −840ms
- Reduce unused JavaScript −560ms
- Initial server response time was short −306ms
- Efficiently encode images −280ms

## 🖥️ Сервер: что работает на КАЖДОМ посетителе (статический разбор `src/`, 0 запросов к сайту)

Обработчиков на общих хуках: **314**, из них без ранней проверки «не моя страница → выход»: **45**; одноразовых миграций (уже отработали, флаг в базе): **24**.
Встроенные <style>/<script>, которые печатаются в КАЖДУЮ страницу без проверки: **~0.6 КБ** (до сжатия, 1 мест).

| Хук | Всего | Без проверки |
|---|---|---|
| init | 56 | 37 |
| template_redirect | 41 | 9 |
| wp_head | 67 | 8 |
| the_content | 21 | 8 |
| wp_footer | 80 | 4 |
| wp_print_scripts | 4 | 2 |
| wp | 5 | 1 |
| wp_loaded | 13 | 1 |
| script_loader_tag | 3 | 1 |
| wp_enqueue_scripts | 7 | 0 |
| shutdown | 7 | 0 |
| wp_print_styles | 1 | 0 |
| style_loader_tag | 1 | 0 |
| parse_request | 1 | 0 |
| body_class | 5 | 0 |
| wp_body_open | 1 | 0 |
| send_headers | 1 | 0 |

### 🔴 Тяжёлое на каждом посетителе (база, интернет, запись, файлы)
- `plugin/solid-sound-custom/src/modules/light-load.php:159` init — запись в базу ×1, обход папки ×1, чтение файла / проверка файла ×3 (вес 14)

### 🟡 Выключено навсегда («return;» первой строкой) — код мёртвый, но грузится и разбирается PHP
- `plugin/solid-sound-custom/src/custom.php:4379` wp_footer — 4.9 КБ кода

### 🟡 Старые одноразовые миграции — код грузится на каждом посетителе, хотя давно отработал (кандидаты на удаление из сборки)
- `plugin/solid-sound-custom/src/modules/prof.php:13` init — 5.8 КБ кода
- `plugin/solid-sound-custom/src/modules/user-audit.php:12` wp_loaded — 4.4 КБ кода
- `plugin/solid-sound-custom/src/modules/dl-private.php:42` init — 3.3 КБ кода
- `plugin/solid-sound-custom/src/modules/speed-diet.php:15` init — 3.1 КБ кода
- `plugin/solid-sound-custom/src/modules/speed-opts.php:15` init — 2.6 КБ кода
- `plugin/solid-sound-custom/src/modules/demo-norm.php:19` init — 2.5 КБ кода
- `plugin/solid-sound-custom/src/modules/user-del.php:12` init — 1.8 КБ кода
- `plugin/solid-sound-custom/src/modules/wpsc-secret.php:10` init — 1.7 КБ кода
- `plugin/solid-sound-custom/src/modules/dl-private.php:143` init — 1.5 КБ кода
- `plugin/solid-sound-custom/src/modules/speed-db.php:13` init — 1.5 КБ кода
- `plugin/solid-sound-custom/src/modules/dl-private.php:122` init — 1.4 КБ кода
- `plugin/solid-sound-custom/src/modules/dl-private.php:95` init — 1.2 КБ кода
- `plugin/solid-sound-custom/src/custom.php:5142` init — 1.1 КБ кода
- `plugin/solid-sound-custom/src/modules/kudos.php:23` init — 0.7 КБ кода
- `plugin/solid-sound-custom/src/modules/perf.php:77` init — 0.7 КБ кода
- `plugin/solid-sound-custom/src/modules/cleanup.php:63` init — 0.6 КБ кода
- `plugin/solid-sound-custom/src/modules/cleanup.php:86` init — 0.6 КБ кода
- `plugin/solid-sound-custom/src/modules/currency.php:65` init — 0.6 КБ кода
- `plugin/solid-sound-custom/src/modules/cancel-order.php:14` init — 0.5 КБ кода
- `plugin/solid-sound-custom/src/modules/dl-private.php:109` init — 0.5 КБ кода
- `plugin/solid-sound-custom/src/modules/mono-prep.php:16` init — 0.5 КБ кода
- `plugin/solid-sound-custom/src/modules/demo-level.php:33` init — 0.4 КБ кода
- `plugin/solid-sound-custom/src/modules/daw-steps.php:26` init — 0.4 КБ кода
- `plugin/solid-sound-custom/src/modules/currency.php:115` init — 0.2 КБ кода

### 🟠 Самые большие вставки в каждую страницу
- `plugin/solid-sound-custom/src/custom.php:758` wp_head — ~0.6 КБ


## 📦 Самые большие файлы сборки

| Файл | КБ | gzip КБ |
|---|---|---|
| `plugin/solid-sound-custom/build/custom.php` | 527 | 166 |
| `plugin/solid-sound-custom/build/assets/home-app-ua.2855982d4f.js` | 321 | 72 |
| `plugin/solid-sound-custom/build/assets/home-app-fr.ef117bc1cf.js` | 242 | 63 |
| `plugin/solid-sound-custom/build/assets/home-app-pt.cf37fef605.js` | 242 | 62 |
| `plugin/solid-sound-custom/build/assets/home-app-es.c4c85f6aae.js` | 241 | 62 |
| `plugin/solid-sound-custom/build/assets/home-app-it.49630d7134.js` | 239 | 62 |
| `plugin/solid-sound-custom/build/assets/home-app-de.355bcf4b6e.js` | 239 | 62 |
| `plugin/solid-sound-custom/build/assets/home-app.27273c67fb.js` | 207 | 52 |
| `plugin/solid-sound-custom/build/modules/i18n-dict-ua.php` | 178 | 55 |
| `plugin/solid-sound-custom/build/assets/react-dom.35f4f974f4.js` | 129 | 42 |

## 🧹 Код: мёртвый код и ошибки

Проверено файлов: **121** (3132 КБ).

| Проверка | Найдено |
|---|---|
| 🔴 Ошибки синтаксиса | 0 |
| 🔴 Глобальное имя перекрыто (как баг с плеером 21.11) | 0 |
| 🟠 Модули, которые не подключены | 4 |
| 🟠 Файлы сборки, которые никто не грузит | 0 |
| 🟡 PHP-функции без вызовов | 3 |
| 🟡 JS-функции без вызовов | 0 |
| 🟡 Наши CSS-классы, которых нет в разметке | 42 |
| 🟡 setInterval (правило: только MutationObserver/rAF) | 7 |
| 🟡 Скрипты без defer | 2 |
| ⚪ console.log в коде | 1 |
| ⚪ Повторы кода (6+ одинаковых строк) | 27 |

### 🟠 Модули не подключены (мёртвые файлы)
- `modules/i18n-dict-de.php`
- `modules/i18n-dict-es.php`
- `modules/i18n-dict-fr.php`
- `modules/i18n-dict-ua.php`

### 🟡 PHP-функции, которые нигде не вызываются
- `plugin/solid-sound-custom/src/custom.php:7036` — ss_is_vendor_user()
- `plugin/solid-sound-custom/src/modules/account.php:18` — ss_acc_is_vendor_only()
- `plugin/solid-sound-custom/src/modules/packages.php:51` — ss_pk_html()

### 🟡 CSS-классы без разметки (кандидаты на удаление — проверить, не ставит ли их чужой код)
- `.ss-ap-format`
- `.ss-ap-mp3`
- `.ssh-lead`
- `.ssh-lt`
- `.ssh-ls`
- `.ssh-tag-presets`
- `.ssh-tag-music`
- `.ssh-svc`
- `.ssh-sn`
- `.ssh-sp`
- `.ssh-svc-all`
- `.ssh-col-free`
- `.ssh-col-svc`
- `.ssh-from`
- `.ssh-tier-best`
- `.ssh-tier-trending`
- `.ss-soc`
- `.ss-cart-n`
- `.ss-ft`
- `.ss-slider`
- `.ss-sim`
- `.ss-ap-version`
- `.ss-ap-daw`
- `.ss-ds-off`
- `.ss-ap-genre`
- `.ss-ff-x1`
- `.ss-ff-x2`
- `.ss-ap-mood`
- `.ss-ap-ext`
- `.ss-ap-dl`
- `.ss-ap-bpm`
- `.ss-ap-key`
- `.ss-bak`
- `.ss-pp-buy`
- `.ss-wm-send`
- `.ss-ap-send`
- `.ssw-sub`
- `.ss-tmp`
- `.ssg-tri-btn`
- `.ssw-rate`
- `.ss-hide`
- `.ss-lead-msg`

### 🟡 setInterval
- `plugin/solid-sound-custom/src/home/app.template.html:669` — `setInterval(function () { self.setState({ tick: Date.now() }); }, 1000);`
- `plugin/solid-sound-custom/src/home/app.template.html:670` — `setInterval(function () {`
- `plugin/solid-sound-custom/src/home/patches.js:69` — `setInterval(function () { self.setState({ tick: Date.now() }); }, 60000);").join("this._cd`
- `plugin/solid-sound-custom/src/home/patches.js:69` — `setInterval(function () { self.setState({ tick: Date.now() }); }, 1000);")`
- `plugin/solid-sound-custom/src/home/patches.js:70` — `setInterval(function () { self.setState({ tick: Date.now() }); }, 1000);").join("this._cd `
- `plugin/solid-sound-custom/src/home/patches.js:70` — `setInterval(function () { var L = self.cd(), S = self.cd(true), n = document.querySelector`
- `plugin/solid-sound-custom/src/home/patches.js:77` — `setInterval(function () {\n      var st = self.state;\n      if (st.page !== 'home' || st.`

### 🟡 Скрипты без defer
- `plugin/solid-sound-custom/src/modules/prices.php:14`
- `plugin/solid-sound-custom/src/modules/prices.php:15`

### ⚪ Повторы кода
- `plugin/solid-sound-custom/src/audio/ss-audio.js:269` = `plugin/solid-sound-custom/src/custom.php:3438`
- `plugin/solid-sound-custom/src/modules/forum.php:335` = `plugin/solid-sound-custom/src/modules/forum.php:351`
- `plugin/solid-sound-custom/src/modules/home-wow.php:239` = `plugin/solid-sound-custom/src/modules/home-wow.php:250`
- `plugin/solid-sound-custom/src/modules/speed-diet.php:33` = `plugin/solid-sound-custom/src/modules/speed-diet.php:51`
- `plugin/solid-sound-custom/src/home/ai-search.js:2` = `plugin/solid-sound-custom/src/ss-global.js:418`
- `plugin/solid-sound-custom/src/home/ai-search.js:8` = `plugin/solid-sound-custom/src/ss-global.js:424`
- `plugin/solid-sound-custom/src/home/ai-search.js:18` = `plugin/solid-sound-custom/src/ss-global.js:437`
- `plugin/solid-sound-custom/src/home/ai-search.js:43` = `plugin/solid-sound-custom/src/ss-global.js:466`
- `plugin/solid-sound-custom/src/home/ai-search.js:49` = `plugin/solid-sound-custom/src/ss-global.js:472`
- `plugin/solid-sound-custom/src/home/ai-search.js:55` = `plugin/solid-sound-custom/src/ss-global.js:478`
- `plugin/solid-sound-custom/src/home/ai-search.js:61` = `plugin/solid-sound-custom/src/ss-global.js:484`
- `plugin/solid-sound-custom/src/home/ai-search.js:67` = `plugin/solid-sound-custom/src/ss-global.js:490`
- `plugin/solid-sound-custom/src/home/ai-search.js:73` = `plugin/solid-sound-custom/src/ss-global.js:496`
- `plugin/solid-sound-custom/src/home/ai-search.js:87` = `plugin/solid-sound-custom/src/ss-global.js:510`
- `plugin/solid-sound-custom/src/home/ai-search.js:96` = `plugin/solid-sound-custom/src/ss-global.js:519`
- … и ещё 12

### Самые большие файлы
| Файл | КБ | Строк |
|---|---|---|
| `plugin/solid-sound-custom/src/custom.php` | 690 | 7154 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-ua.php` | 178 | 1448 |
| `plugin/solid-sound-custom/src/home/app.template.html` | 130 | 1139 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-fr.php` | 122 | 1266 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-es.php` | 119 | 1266 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-de.php` | 118 | 1286 |
| `plugin/solid-sound-custom/src/modules/home-wow.php` | 105 | 832 |
| `plugin/solid-sound-custom/src/ss-global.js` | 76 | 658 |

---
Робот `tools/optimize/optimize.js` (Тестировщик). Раз в неделю ночью через очередь `lane.sh`; вручную — строка в `.github/optimize.txt` (`дата live` — с живым разбором). Находки → Разработчику через `docs/SYNC.md`.
