# 🪶 Оптимизатор — 2026-12-24 01:21 UTC

**Для кого и зачем:** покупатель на слабом телефоне (Samsung A31) — меньше КБ и быстрее открывается; хостинг — меньше минут процессора (лимит 100 мин/сутки).

Только отчёт: на сайте ничего не удалено и не изменено. Исправляет Разработчик по этому списку.

| Показатель | Сейчас |
|---|---|
| Обработчиков PHP без ранней проверки (на каждом посетителе) | 45 (было 45) |
| Старых одноразовых миграций в коде | 26 (было 24) |
| Неиспользуемый JS+CSS, сумма по 9 страницам | 15852 КБ |
| Мёртвые функции PHP / JS, CSS-классы | 3 / 0, 41 (было 3 / 0, 42) |
| Размер build/ | 4814 КБ (было 4775 КБ) |

## 🏆 Топ-10 по выигрышу

Порядок — правилами: КБ, которые скачивает посетитель × число страниц; тяжёлое на каждом посетителе — выше. (Когда будет ключ ИИ, порядок поправят «глаза».)

| # | Что | Выигрыш | Где (файл:строка) | Что сделать |
|---|---|---|---|---|
| 1 | JS не используется | −835.9 КБ на страницу (1 стр., a31) | `js.stripe.com/v3/` | грузить только на страницах, где нужен, или по действию (клик/прокрутка), остальное — defer |
| 2 | JS не используется | −277.3 КБ на страницу (9 стр., a31) | `www.googletagmanager.com/gtag/js` | грузить только на страницах, где нужен, или по действию (клик/прокрутка), остальное — defer |
| 3 | CSS не используется | −403.3 КБ на страницу (6 стр., a31) | `/…/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css → тема Impreza (чужой код — только отключать/откладывать)` | разделить: общий минимум + стили страницы; неиспользуемые правила убрать |
| 4 | CSS не используется | −405.5 КБ на страницу (3 стр., a31) | `/…/themes/Impreza/css/style.min.css → тема Impreza (чужой код — только отключать/откладывать)` | разделить: общий минимум + стили страницы; неиспользуемые правила убрать |
| 5 | CSS не используется | −479.1 КБ на страницу (2 стр., a31) | `/…/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.CLZNN8Egfy.css → плагин js_composer (чужой код — только отключать/откладывать)` | разделить: общий минимум + стили страницы; неиспользуемые правила убрать |
| 6 | JS не используется | −141.2 КБ на страницу (6 стр., a31) | `/…/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js → тема Impreza (чужой код — только отключать/откладывать)` | грузить только на страницах, где нужен, или по действию (клик/прокрутка), остальное — defer |
| 7 | CSS не используется | −472.8 КБ на страницу (1 стр., a31) | `/…/plugins/js_composer/assets/css/js_composer.min.css → плагин js_composer (чужой код — только отключать/откладывать)` | разделить: общий минимум + стили страницы; неиспользуемые правила убрать |
| 8 | JS не используется | −140.2 КБ на страницу (3 стр., a31) | `/…/themes/Impreza/js/us.core.min.js → тема Impreza (чужой код — только отключать/откладывать)` | грузить только на страницах, где нужен, или по действию (клик/прокрутка), остальное — defer |
| 9 | JS не используется | −213.2 КБ на страницу (1 стр., a31) | `accounts.google.com/gsi/client` | грузить только на страницах, где нужен, или по действию (клик/прокрутка), остальное — defer |
| 10 | CSS не используется | −249.7 КБ на страницу (1 стр., a31) | `/…/plugins/wpforo/themes/classic/style.css → плагин wpforo (чужой код — только отключать/откладывать)` | разделить: общий минимум + стили страницы; неиспользуемые правила убрать |

## 📱 Страницы (живой разбор)

| Страница | Устройство | Всего КБ | Код КБ | Не используется | Блокирующих | Встроено КБ | Загрузка |
|---|---|---|---|---|---|---|---|
| /en/ | A31 | 1825 | 2328 | 1500 КБ (64%) | 19 | 277 | 8.1 с |
| /en/all-products/ | A31 | 1598 | 2406 | 1740 КБ (72%) | 18 | 145 | 7.0 с |
| /product/techno-christmas-synthwave/ | A31 | 5710 | 3344 | 2230 КБ (67%) | 23 | 154 | 6.4 с |
| /en/cart/ | A31 | 1938 | 2334 | 1672 КБ (72%) | 17 | 189 | 5.9 с |
| /en/checkout/ | A31 | 1930 | 2335 | 1673 КБ (72%) | 17 | 189 | 8.6 с |
| /en/my-account/ | A31 | 3342 | 3636 | 2201 КБ (61%) | 22 | 148 | 11.3 с |
| /en/community/ | A31 | 2250 | 3018 | 2274 КБ (75%) | 26 | 166 | 5.5 с |
| /en/wiki/how-much-does-mixing-and-mastering-cost/ | A31 | 1060 | 1811 | 1285 КБ (71%) | 17 | 136 | 9.7 с |
| /en/about/ | A31 | 1065 | 1802 | 1277 КБ (71%) | 18 | 128 | 6.0 с |

⚠️ Не разобраны: pc /en/: капча хостинга; pc /en/all-products/: капча хостинга; a31 /en/mixing-mastering/: 404

⛔ два ответа подряд капча хостинга — робот остановился, чтобы не нагружать сайт

## 💡 Lighthouse (из робота скорости, 2026-12-23, главная, телефон)

- Reduce unused JavaScript −650ms
- Initial server response time was short −402ms
- Reduce unused CSS −340ms
- Serve images in next-gen formats −340ms

## 🖥️ Сервер: что работает на КАЖДОМ посетителе (статический разбор `src/`, 0 запросов к сайту)

Обработчиков на общих хуках: **319**, из них без ранней проверки «не моя страница → выход»: **45**; одноразовых миграций (уже отработали, флаг в базе): **26**.
Встроенные <style>/<script>, которые печатаются в КАЖДУЮ страницу без проверки: **~0.6 КБ** (до сжатия, 1 мест).

| Хук | Всего | Без проверки |
|---|---|---|
| init | 61 | 39 |
| template_redirect | 40 | 9 |
| wp_head | 68 | 8 |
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

### 🟡 Выключено навсегда («return;» первой строкой) — код мёртвый, но грузится и разбирается PHP
- `plugin/solid-sound-custom/src/custom.php:4380` wp_footer — 4.9 КБ кода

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
- `plugin/solid-sound-custom/src/custom.php:5143` init — 1.1 КБ кода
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
| `plugin/solid-sound-custom/build/custom.php` | 528 | 167 |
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

Проверено файлов: **124** (3169 КБ).

| Проверка | Найдено |
|---|---|
| 🔴 Ошибки синтаксиса | 0 |
| 🔴 Глобальное имя перекрыто (как баг с плеером 21.11) | 0 |
| 🟠 Модули, которые не подключены | 4 |
| 🟠 Файлы сборки, которые никто не грузит | 0 |
| 🟡 PHP-функции без вызовов | 3 |
| 🟡 JS-функции без вызовов | 0 |
| 🟡 Наши CSS-классы, которых нет в разметке | 41 |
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
- `plugin/solid-sound-custom/src/custom.php:7037` — ss_is_vendor_user()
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
- `plugin/solid-sound-custom/src/audio/ss-audio.js:269` = `plugin/solid-sound-custom/src/custom.php:3439`
- `plugin/solid-sound-custom/src/modules/forum.php:398` = `plugin/solid-sound-custom/src/modules/forum.php:414`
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
| `plugin/solid-sound-custom/src/custom.php` | 691 | 7158 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-ua.php` | 178 | 1448 |
| `plugin/solid-sound-custom/src/home/app.template.html` | 130 | 1139 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-fr.php` | 122 | 1266 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-es.php` | 119 | 1266 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-de.php` | 118 | 1286 |
| `plugin/solid-sound-custom/src/modules/home-wow.php` | 105 | 832 |
| `plugin/solid-sound-custom/src/ss-global.js` | 76 | 658 |

---
Робот `tools/optimize/optimize.js` (Тестировщик). Раз в неделю ночью через очередь `lane.sh`; вручную — строка в `.github/optimize.txt` (`дата live` — с живым разбором). Находки → Разработчику через `docs/SYNC.md`.
