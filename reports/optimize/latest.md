# 🪶 Оптимизатор — 2026-12-31 01:56 UTC

**Для кого и зачем:** покупатель на слабом телефоне (Samsung A31) — меньше КБ и быстрее открывается; хостинг — меньше минут процессора (лимит 100 мин/сутки).

Только отчёт: на сайте ничего не удалено и не изменено. Исправляет Разработчик по этому списку.

| Показатель | Сейчас |
|---|---|
| Обработчиков PHP без ранней проверки (на каждом посетителе) | 45 (было 45) |
| Старых одноразовых миграций в коде | 26 (было 26) |
| Неиспользуемый JS+CSS, сумма по 9 страницам | 16004 КБ (было 15808 КБ) |
| Мёртвые функции PHP / JS, CSS-классы | 4 / 0, 42 (было 3 / 0, 41) |
| Размер build/ | 5403 КБ (было 4814 КБ) |

## 🏆 Топ-10 по выигрышу

Порядок — правилами: КБ, которые скачивает посетитель × число страниц; тяжёлое на каждом посетителе — выше. (Когда будет ключ ИИ, порядок поправят «глаза».)

| # | Что | Выигрыш | Где (файл:строка) | Что сделать |
|---|---|---|---|---|
| 1 | JS не используется | −840.8 КБ на страницу (1 стр., a31) | `js.stripe.com/v3/` | грузить только на страницах, где нужен, или по действию (клик/прокрутка), остальное — defer |
| 2 | JS не используется | −278 КБ на страницу (9 стр., a31) | `www.googletagmanager.com/gtag/js` | грузить только на страницах, где нужен, или по действию (клик/прокрутка), остальное — defer |
| 3 | CSS не используется | −403.3 КБ на страницу (6 стр., a31) | `/…/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css → тема Impreza (чужой код — только отключать/откладывать)` | разделить: общий минимум + стили страницы; неиспользуемые правила убрать |
| 4 | CSS не используется | −405.5 КБ на страницу (3 стр., a31) | `/…/themes/Impreza/css/style.min.css → тема Impreza (чужой код — только отключать/откладывать)` | разделить: общий минимум + стили страницы; неиспользуемые правила убрать |
| 5 | CSS не используется | −479.1 КБ на страницу (2 стр., a31) | `/…/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.CLZNN8Egfy.css → плагин js_composer (чужой код — только отключать/откладывать)` | разделить: общий минимум + стили страницы; неиспользуемые правила убрать |
| 6 | JS не используется | −141.1 КБ на страницу (6 стр., a31) | `/…/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js → тема Impreza (чужой код — только отключать/откладывать)` | грузить только на страницах, где нужен, или по действию (клик/прокрутка), остальное — defer |
| 7 | CSS не используется | −472.8 КБ на страницу (1 стр., a31) | `/…/plugins/js_composer/assets/css/js_composer.min.css → плагин js_composer (чужой код — только отключать/откладывать)` | разделить: общий минимум + стили страницы; неиспользуемые правила убрать |
| 8 | JS не используется | −140.1 КБ на страницу (3 стр., a31) | `/…/themes/Impreza/js/us.core.min.js → тема Impreza (чужой код — только отключать/откладывать)` | грузить только на страницах, где нужен, или по действию (клик/прокрутка), остальное — defer |
| 9 | JS не используется | −209.2 КБ на страницу (1 стр., a31) | `accounts.google.com/gsi/client` | грузить только на страницах, где нужен, или по действию (клик/прокрутка), остальное — defer |
| 10 | CSS не используется | −249.7 КБ на страницу (1 стр., a31) | `/…/plugins/wpforo/themes/classic/style.css → плагин wpforo (чужой код — только отключать/откладывать)` | разделить: общий минимум + стили страницы; неиспользуемые правила убрать |

## 📱 Страницы (живой разбор)

| Страница | Устройство | Всего КБ | Код КБ | Не используется | Блокирующих | Встроено КБ | Загрузка |
|---|---|---|---|---|---|---|---|
| /en/ | A31 | 1846 | 2370 | 1528 КБ (64%) | 19 | 289 | 7.2 с |
| /en/all-products/ | A31 | 1707 | 2430 | 1748 КБ (72%) | 16 | 154 | 7.1 с |
| /product/techno-christmas-synthwave/ | A31 | 5711 | 3374 | 2257 КБ (67%) | 23 | 165 | 5.2 с |
| /en/cart/ | A31 | 1953 | 2353 | 1686 КБ (72%) | 17 | 193 | 5.9 с |
| /en/checkout/ | A31 | 1950 | 2355 | 1688 КБ (72%) | 17 | 193 | 7.5 с |
| /en/my-account/ | A31 | 3354 | 3655 | 2211 КБ (60%) | 22 | 157 | 6.0 с |
| /en/community/ | A31 | 2265 | 3046 | 2288 КБ (75%) | 26 | 179 | 6.5 с |
| /en/wiki/how-much-does-mixing-and-mastering-cost/ | A31 | 1075 | 1839 | 1303 КБ (71%) | 16 | 149 | 5.8 с |
| /en/about/ | A31 | 1080 | 1825 | 1295 КБ (71%) | 18 | 136 | 4.6 с |

⚠️ Не разобраны: pc /en/: капча хостинга; pc /en/all-products/: капча хостинга; a31 /en/mixing-mastering/: 404

⛔ два ответа подряд капча хостинга — робот остановился, чтобы не нагружать сайт

## 💡 Lighthouse (из робота скорости, 2026-12-29, главная, телефон)

- Serve images in next-gen formats −920ms
- Initial server response time was short −380ms
- Reduce unused CSS −310ms
- Reduce unused JavaScript −310ms
- Properly size images −310ms

## 🖥️ Сервер: что работает на КАЖДОМ посетителе (статический разбор `src/`, 0 запросов к сайту)

Обработчиков на общих хуках: **341**, из них без ранней проверки «не моя страница → выход»: **45**; одноразовых миграций (уже отработали, флаг в базе): **26**.
Встроенные <style>/<script>, которые печатаются в КАЖДУЮ страницу без проверки: **~0.6 КБ** (до сжатия, 1 мест).

| Хук | Всего | Без проверки |
|---|---|---|
| init | 67 | 39 |
| template_redirect | 46 | 9 |
| wp_head | 72 | 8 |
| the_content | 22 | 8 |
| wp_footer | 84 | 4 |
| wp_print_scripts | 4 | 2 |
| wp | 5 | 1 |
| wp_loaded | 13 | 1 |
| script_loader_tag | 3 | 1 |
| wp_enqueue_scripts | 7 | 0 |
| shutdown | 7 | 0 |
| wp_print_styles | 1 | 0 |
| style_loader_tag | 1 | 0 |
| parse_request | 1 | 0 |
| body_class | 6 | 0 |
| wp_body_open | 1 | 0 |
| send_headers | 1 | 0 |

### 🟡 Выключено навсегда («return;» первой строкой) — код мёртвый, но грузится и разбирается PHP
- `plugin/solid-sound-custom/src/custom.php:4382` wp_footer — 4.9 КБ кода

### 🟡 Старые одноразовые миграции — код грузится на каждом посетителе, хотя давно отработал (кандидаты на удаление из сборки)
- `plugin/solid-sound-custom/src/modules/prof.php:13` init — 5.8 КБ кода
- `plugin/solid-sound-custom/src/modules/user-audit.php:12` wp_loaded — 4.4 КБ кода
- `plugin/solid-sound-custom/src/modules/dl-private.php:42` init — 3.3 КБ кода
- `plugin/solid-sound-custom/src/modules/speed-diet.php:15` init — 3.1 КБ кода
- `plugin/solid-sound-custom/src/modules/speed-opts.php:15` init — 2.6 КБ кода
- `plugin/solid-sound-custom/src/modules/demo-norm.php:19` init — 2.5 КБ кода
- `plugin/solid-sound-custom/src/modules/user-del.php:12` init — 1.8 КБ кода
- `plugin/solid-sound-custom/src/modules/light-load.php:163` init — 1.8 КБ кода
- `plugin/solid-sound-custom/src/modules/dl-private.php:143` init — 1.5 КБ кода
- `plugin/solid-sound-custom/src/modules/speed-db.php:13` init — 1.5 КБ кода
- `plugin/solid-sound-custom/src/modules/dl-private.php:122` init — 1.4 КБ кода
- `plugin/solid-sound-custom/src/modules/dl-private.php:95` init — 1.2 КБ кода
- `plugin/solid-sound-custom/src/custom.php:5145` init — 1.1 КБ кода
- `plugin/solid-sound-custom/src/modules/track-master.php:23` init — 0.8 КБ кода
- `plugin/solid-sound-custom/src/modules/light-load.php:224` init — 0.7 КБ кода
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
- … и ещё 1

### 🟠 Самые большие вставки в каждую страницу
- `plugin/solid-sound-custom/src/custom.php:759` wp_head — ~0.6 КБ


## 📦 Самые большие файлы сборки

| Файл | КБ | gzip КБ |
|---|---|---|
| `plugin/solid-sound-custom/build/custom.php` | 531 | 168 |
| `plugin/solid-sound-custom/build/assets/home-app-ua.dbee6ab713.js` | 322 | 72 |
| `plugin/solid-sound-custom/build/assets/home-app-fr.cfbfe9ac62.js` | 244 | 63 |
| `plugin/solid-sound-custom/build/assets/home-app-pt.ded0cfdd2b.js` | 244 | 63 |
| `plugin/solid-sound-custom/build/assets/home-app-es.218cbb2205.js` | 243 | 63 |
| `plugin/solid-sound-custom/build/assets/home-app-it.852d266e6c.js` | 241 | 62 |
| `plugin/solid-sound-custom/build/assets/home-app-de.2d53ed66fa.js` | 241 | 63 |
| `plugin/solid-sound-custom/build/modules/i18n-dict-ua.php` | 213 | 64 |
| `plugin/solid-sound-custom/build/assets/home-app.dff9321cfa.js` | 209 | 53 |
| `plugin/solid-sound-custom/build/modules/i18n-dict-es.php` | 152 | 49 |

## 🧹 Код: мёртвый код и ошибки

Проверено файлов: **143** (3725 КБ).

| Проверка | Найдено |
|---|---|
| 🔴 Ошибки синтаксиса | 0 |
| 🔴 Глобальное имя перекрыто (как баг с плеером 21.11) | 0 |
| 🟠 Модули, которые не подключены | 6 |
| 🟠 Файлы сборки, которые никто не грузит | 0 |
| 🟡 PHP-функции без вызовов | 4 |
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
- `modules/i18n-dict-it.php`
- `modules/i18n-dict-pt.php`
- `modules/i18n-dict-ua.php`

### 🟡 PHP-функции, которые нигде не вызываются
- `plugin/solid-sound-custom/src/custom.php:7039` — ss_is_vendor_user()
- `plugin/solid-sound-custom/src/modules/account.php:18` — ss_acc_is_vendor_only()
- `plugin/solid-sound-custom/src/modules/money-crm.php:36` — ss_money_uah()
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
- `.ssw-mi`
- `.ss-bak`
- `.ss-pp-buy`
- `.ss-wm-send`
- `.ss-ap-send`
- `.ssw-sub`
- `.ssg-tri-btn`
- `.ssw-rate`
- `.ss-hide`
- `.ss-lead-msg`

### 🟡 setInterval
- `plugin/solid-sound-custom/src/home/app.template.html:669` — `setInterval(function () { self.setState({ tick: Date.now() }); }, 1000);`
- `plugin/solid-sound-custom/src/home/app.template.html:670` — `setInterval(function () {`
- `plugin/solid-sound-custom/src/home/patches.js:77` — `setInterval(function () { self.setState({ tick: Date.now() }); }, 60000);").join("this._cd`
- `plugin/solid-sound-custom/src/home/patches.js:77` — `setInterval(function () { self.setState({ tick: Date.now() }); }, 1000);")`
- `plugin/solid-sound-custom/src/home/patches.js:78` — `setInterval(function () { self.setState({ tick: Date.now() }); }, 1000);").join("this._cd `
- `plugin/solid-sound-custom/src/home/patches.js:78` — `setInterval(function () { var L = self.cd(), S = self.cd(true), n = document.querySelector`
- `plugin/solid-sound-custom/src/home/patches.js:85` — `setInterval(function () {\n      var st = self.state;\n      if (st.page !== 'home' || st.`

### 🟡 Скрипты без defer
- `plugin/solid-sound-custom/src/modules/prices.php:14`
- `plugin/solid-sound-custom/src/modules/prices.php:15`

### ⚪ Повторы кода
- `plugin/solid-sound-custom/src/audio/ss-audio.js:269` = `plugin/solid-sound-custom/src/custom.php:3439`
- `plugin/solid-sound-custom/src/modules/forum.php:398` = `plugin/solid-sound-custom/src/modules/forum.php:414`
- `plugin/solid-sound-custom/src/modules/home-wow.php:241` = `plugin/solid-sound-custom/src/modules/home-wow.php:252`
- `plugin/solid-sound-custom/src/modules/speed-diet.php:33` = `plugin/solid-sound-custom/src/modules/speed-diet.php:51`
- `plugin/solid-sound-custom/src/home/ai-search.js:2` = `plugin/solid-sound-custom/src/ss-global.js:423`
- `plugin/solid-sound-custom/src/home/ai-search.js:8` = `plugin/solid-sound-custom/src/ss-global.js:429`
- `plugin/solid-sound-custom/src/home/ai-search.js:18` = `plugin/solid-sound-custom/src/ss-global.js:442`
- `plugin/solid-sound-custom/src/home/ai-search.js:43` = `plugin/solid-sound-custom/src/ss-global.js:471`
- `plugin/solid-sound-custom/src/home/ai-search.js:49` = `plugin/solid-sound-custom/src/ss-global.js:477`
- `plugin/solid-sound-custom/src/home/ai-search.js:55` = `plugin/solid-sound-custom/src/ss-global.js:483`
- `plugin/solid-sound-custom/src/home/ai-search.js:61` = `plugin/solid-sound-custom/src/ss-global.js:489`
- `plugin/solid-sound-custom/src/home/ai-search.js:67` = `plugin/solid-sound-custom/src/ss-global.js:495`
- `plugin/solid-sound-custom/src/home/ai-search.js:73` = `plugin/solid-sound-custom/src/ss-global.js:501`
- `plugin/solid-sound-custom/src/home/ai-search.js:87` = `plugin/solid-sound-custom/src/ss-global.js:515`
- `plugin/solid-sound-custom/src/home/ai-search.js:96` = `plugin/solid-sound-custom/src/ss-global.js:524`
- … и ещё 12

### Самые большие файлы
| Файл | КБ | Строк |
|---|---|---|
| `plugin/solid-sound-custom/src/custom.php` | 694 | 7176 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-ua.php` | 213 | 1645 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-es.php` | 152 | 1491 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-fr.php` | 150 | 1464 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-de.php` | 145 | 1484 |
| `plugin/solid-sound-custom/src/home/app.template.html` | 130 | 1139 |
| `plugin/solid-sound-custom/src/modules/home-wow.php` | 108 | 840 |
| `plugin/solid-sound-custom/src/ss-global.js` | 77 | 663 |

---
Робот `tools/optimize/optimize.js` (Тестировщик). Раз в неделю ночью через очередь `lane.sh`; вручную — строка в `.github/optimize.txt` (`дата live` — с живым разбором). Находки → Разработчику через `docs/SYNC.md`.
