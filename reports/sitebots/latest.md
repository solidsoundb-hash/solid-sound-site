# Роботы-аналитики сайта — 2026-12-27 13:15 UTC

Запущены: 🧹 Мёртвый код (5 с), 🛒 Покупатель (38 с), 💶 Цены (27 с), 🎛 Товары (16 с), 🔎 SEO страниц (1917 с), ✍️ Тексты (140 с), ♿ Доступность (178 с), ✉️ Письма (3 с), 🛡 Безопасность (62 с), 🍪 Cookie/GDPR (61 с), 🩺 Здоровье (36 с), 📝 Формы (54 с), 🗄 Сервер (1439 с).

## ⚠️ Главное

- SEO: 1 серьёзных проблем (см. раздел SEO)
- Доступность: 2 критичных нарушений

Для Claude: 🔴 — чинить сразу, 🟠 — в ближайшей правке, 🟡/⚪ — по возможности. Правило «скрины до и после» действует.

---

## 🧹 Код: мёртвый код и ошибки

Проверено файлов: **129** (3259 КБ).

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
- `plugin/solid-sound-custom/src/custom.php:7039` — ss_is_vendor_user()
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
- `plugin/solid-sound-custom/src/home/ai-search.js:2` = `plugin/solid-sound-custom/src/ss-global.js:421`
- `plugin/solid-sound-custom/src/home/ai-search.js:8` = `plugin/solid-sound-custom/src/ss-global.js:427`
- `plugin/solid-sound-custom/src/home/ai-search.js:18` = `plugin/solid-sound-custom/src/ss-global.js:440`
- `plugin/solid-sound-custom/src/home/ai-search.js:43` = `plugin/solid-sound-custom/src/ss-global.js:469`
- `plugin/solid-sound-custom/src/home/ai-search.js:49` = `plugin/solid-sound-custom/src/ss-global.js:475`
- `plugin/solid-sound-custom/src/home/ai-search.js:55` = `plugin/solid-sound-custom/src/ss-global.js:481`
- `plugin/solid-sound-custom/src/home/ai-search.js:61` = `plugin/solid-sound-custom/src/ss-global.js:487`
- `plugin/solid-sound-custom/src/home/ai-search.js:67` = `plugin/solid-sound-custom/src/ss-global.js:493`
- `plugin/solid-sound-custom/src/home/ai-search.js:73` = `plugin/solid-sound-custom/src/ss-global.js:499`
- `plugin/solid-sound-custom/src/home/ai-search.js:87` = `plugin/solid-sound-custom/src/ss-global.js:513`
- `plugin/solid-sound-custom/src/home/ai-search.js:96` = `plugin/solid-sound-custom/src/ss-global.js:522`
- … и ещё 12

### Самые большие файлы
| Файл | КБ | Строк |
|---|---|---|
| `plugin/solid-sound-custom/src/custom.php` | 693 | 7165 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-ua.php` | 178 | 1448 |
| `plugin/solid-sound-custom/src/home/app.template.html` | 130 | 1139 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-fr.php` | 122 | 1266 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-es.php` | 119 | 1266 |
| `plugin/solid-sound-custom/src/modules/i18n-dict-de.php` | 118 | 1286 |
| `plugin/solid-sound-custom/src/modules/home-wow.php` | 107 | 834 |
| `plugin/solid-sound-custom/src/ss-global.js` | 77 | 661 |

---

## 🛒 Покупатель: путь до оформления заказа

Робот проходит покупку как клиент (без оплаты). ❌ — здесь путь ломается, снимок в `reports/sitebots/shots/`.

**компьютер** — ✅ весь путь пройден

| Шаг | Время | Итог |
|---|---|---|
| Главная | 1.8 с | ✅  |
| Каталог | 2.9 с | ✅ первый товар: /product/techno-christmas-synthwave/ |
| Страница товара | 2.8 с | ✅ Techno Christmas Synthwave – Melodic Techno Royalty-Free Mus |
| Добавить в корзину | 2.7 с | ✅ товар добавлен за 2.6 с |
| Корзина | 5.1 с | ✅ товаров: 1, итого €24.00 |
| Оформление (форма видна) | 2.4 с | ✅ есть блок оплаты, быстрые кнопки оплаты есть. Саму оплату робот не делает — проходит ли она, видно только по реальному заказу |

**Samsung A31** — ✅ весь путь пройден

| Шаг | Время | Итог |
|---|---|---|
| Главная | 1.5 с | ✅  |
| Каталог | 0.8 с | ✅ первый товар: /product/techno-christmas-synthwave/ |
| Страница товара | 0.5 с | ✅ Techno Christmas Synthwave – Melodic Techno Royalty-Free Mus |
| Добавить в корзину | 4.0 с | ✅ товар добавлен за 4.0 с ⚠️ медленно (покупатель видит паузу) |
| Корзина | 5.1 с | ✅ товаров: 1, итого €24.00 |
| Оформление (форма видна) | 1.8 с | ✅ есть блок оплаты, быстрые кнопки оплаты есть. Саму оплату робот не делает — проходит ли она, видно только по реальному заказу |


---

## 💶 Цены: одна цена везде

Товаров: **9**, со скидкой в магазине: **0**, с расхождениями: **0**.

| Товар | Обычная | Магазин | Google | На странице | Что не так |
|---|---|---|---|---|---|
| [Techno Christmas Synthwave](https://solid-sound.net/product/techno-christmas-synthwave/) | 24 | 24 | 24 | 24 | ✅ |
| [Time Goes Fast Documentary Piano](https://solid-sound.net/product/time-goes-fast-documentary-piano/) | 15 | 15 | 15 | 15 | ✅ |
| [Melodic Techno Presets](https://solid-sound.net/product/melodic-techno-presets/) | 9 | 9 | 9 | 9 | ✅ |
| [Pitch](https://solid-sound.net/product/pitch/) | 24 | 24 | 24 | 24 | ✅ |
| [Mutualism](https://solid-sound.net/product/mutualism/) | 24 | 24 | 24 | 24 | ✅ |
| [Intricate](https://solid-sound.net/product/intricate/) | 24 | 24 | 24 | 24 | ✅ |
| [Infinity](https://solid-sound.net/product/infinity/) | 24 | 24 | 24 | 24 | ✅ |
| [Kratos](https://solid-sound.net/product/kratos/) | 24 | 24 | 24 | 24 | ✅ |
| [Protos](https://solid-sound.net/product/protos/) | 24 | 24 | 24 | 24 | ✅ |

---

## 🎛 Товары: всё ли на месте и открывается

Товаров: **9**. Сломано (файл не открывается / нельзя купить): **0**. Неполных: **9**. Тексты и картинки для Google — в недельном отчёте `reports/weekly`.

| Товар | BPM · тон | Превью | Что не так |
|---|---|---|---|
| [Techno Christmas Synthwave](https://solid-sound.net/product/techno-christmas-synthwave/) | 130 · D | — | ⚠️ нет превью-звука в описании (на странице может быть свой плеер — проверить)<br>🟡 только одна картинка (галерея: скрин проекта в Ableton, список каналов — помогает продавать)<br>⚪ нет отзывов (звёзды в Google появятся с первым отзывом) |
| [Time Goes Fast Documentary Piano](https://solid-sound.net/product/time-goes-fast-documentary-piano/) | — | ✅ 1 | 🟡 только одна картинка (галерея: скрин проекта в Ableton, список каналов — помогает продавать)<br>🟡 не указан BPM<br>🟡 не указана тональность<br>⚪ нет отзывов (звёзды в Google появятся с первым отзывом) |
| [Melodic Techno Presets](https://solid-sound.net/product/melodic-techno-presets/) | — | ✅ 1 | 🟡 только одна картинка (галерея: скрин проекта в Ableton, список каналов — помогает продавать)<br>⚪ нет отзывов (звёзды в Google появятся с первым отзывом) |
| [Pitch](https://solid-sound.net/product/pitch/) | 130 · Bm | ✅ 1 | 🟡 только одна картинка (галерея: скрин проекта в Ableton, список каналов — помогает продавать)<br>⚪ нет отзывов (звёзды в Google появятся с первым отзывом) |
| [Mutualism](https://solid-sound.net/product/mutualism/) | G | ✅ 1 | 🟡 только одна картинка (галерея: скрин проекта в Ableton, список каналов — помогает продавать)<br>🟡 не указан BPM<br>⚪ нет отзывов (звёзды в Google появятся с первым отзывом) |
| [Intricate](https://solid-sound.net/product/intricate/) | 130 · G | ✅ 1 | 🟡 только одна картинка (галерея: скрин проекта в Ableton, список каналов — помогает продавать)<br>⚪ нет отзывов (звёзды в Google появятся с первым отзывом) |
| [Infinity](https://solid-sound.net/product/infinity/) | 130 · Am | ✅ 1 | 🟡 только одна картинка (галерея: скрин проекта в Ableton, список каналов — помогает продавать)<br>⚪ нет отзывов (звёзды в Google появятся с первым отзывом) |
| [Kratos](https://solid-sound.net/product/kratos/) | 128 | ✅ 1 | 🟡 только одна картинка (галерея: скрин проекта в Ableton, список каналов — помогает продавать)<br>🟡 не указана тональность<br>⚪ нет отзывов (звёзды в Google появятся с первым отзывом) |
| [Protos](https://solid-sound.net/product/protos/) | 128 | ✅ 1 | 🟡 только одна картинка (галерея: скрин проекта в Ableton, список каналов — помогает продавать)<br>🟡 не указана тональность<br>⚪ нет отзывов (звёзды в Google появятся с первым отзывом) |

---

## 🔎 SEO: полная проверка глазами Google

Страниц обойдено: **709** (из карты сайта 146 + найдены по ссылкам). Картинок проверено: 120. 🔴 1 · 🟠 51 · 🟡 54 · ⚪ 260

robots.txt: ✅ (карта сайта указана) · карта сайта: ✅ 146 адресов · языки в hreflang: de, en, es, fr, it, pt, uk, x-default

### Проблемы на страницах

| | Проблема | Страниц | Где |
|---|---|---|---|
| 🔴 | закрыта от Google (noindex), а стоит в карте сайта | 1 | /en/cancel-order/ |
| 🟠 | нет в карте сайта (Google найдёт её позже или не найдёт) | 37 | /ua/all-products/, /ua/services-prices/, /ua/faq/, /ua/terms/, /ua/refund_returns/, /ua/license/, /ua/privacy-policy/, /ua/legal-notice/ … |
| 🟠 | canonical указывает на другую страницу | 9 | /en/community/mixing-mastering/, /en/community/templates-presets-help/, /en/community/share-your-track/, /en/community/ideas/, /en/community/ideas/ideas-suggestions/, /en/community/recent/, /en/community/tags/, /en/community/ … |
| 🟠 | языковая версия en не ссылается обратно | 4 | /fr/why-solid-sound/, /fr/get-heard/, /es/why-solid-sound/, /es/get-heard/ |
| 🟡 | нет ссылок на языковые версии (hreflang) | 23 | /en/forum/, /en/prices/, /en/wiki/how-much-do-djs-get-paid/, /en/wiki/how-to-promote-yourself-as-a-dj/, /en/wiki/how-to-get-booked-as-a-dj/, /en/wiki/how-much-does-mixing-and-mastering-cost/, /en/wiki/techno-rumble-kick-ableton/, /en/wiki/how-loud-should-techno-master-be/ … |
| 🟡 | мало текста (168 слов) — «тонкая» страница | 14 | /en/contacts/, /en/forum/, /en/legal-notice/, /ua/presety/, /ua/kontakty/, /ua/wiki-ua/, /ua/legal-notice/, /ua/free/ … |
| 🟡 | сирота | 8 | /en/prices/, /en/sitemap/, /ua/kontakty/, /ua/wiki-ua/, /pt/product/melodic-techno-presets/, /it/product/melodic-techno-presets/, /pt/product/time-goes-fast-documentary-piano/, /it/product/time-goes-fast-documentary-piano/ |
| 🟡 | описание короткое (12 зн.) | 3 | /en/community/recent/, /en/community/tags/, /en/community/ |
| 🟡 | FAQ без разметки FAQPage (вопросы могут показываться прямо в Google) | 2 | /ua/faq/, /de/faq/ |
| 🟡 | заголовок длинный (67 зн., Google обрежет после ~60) | 2 | /ua/free/, /es/studio-calculator/ |
| 🟡 | описание длинное (166 зн.) | 1 | /ua/services-prices/ |
| ⚪ | картинок без размеров (width/height) | 172 | /en/all-products/, /en/privacy-policy/, /en/refund_returns/, /en/license/, /en/contacts/, /en/faq/, /en/templates/, /en/presets/ … |
| ⚪ | товар без рейтинга (звёзды появятся с отзывами) | 63 | /product/protos/, /ua/product/protos/, /de/product/protos/, /fr/product/protos/, /pt/product/protos/, /es/product/protos/, /it/product/protos/, /product/kratos/ … |
| ⚪ | нет хлебных крошек (BreadcrumbList) | 25 | /en/forum/, /en/get-heard/, /en/why-solid-sound/, /en/community/mixing-mastering/, /en/community/templates-presets-help/, /en/community/share-your-track/, /en/community/ideas/, /en/community/ideas/ideas-suggestions/ … |

### 🟠 Нет в карте сайта (37)
Открыты для Google, но не перечислены в карте сайта:
- /ua/all-products/
- /ua/services-prices/
- /ua/faq/
- /ua/terms/
- /ua/refund_returns/
- /ua/license/
- /ua/privacy-policy/
- /ua/legal-notice/
- /ua/free/
- /ua/sell/
- /ua/about/
- /ua/why-solid-sound/
- /ua/get-heard/
- /ua/free-demo-feedback/
- /de/all-products/
- /de/services-prices/
- /de/faq/
- /de/terms/
- /de/refund_returns/
- /de/license/
- /de/privacy-policy/
- /de/legal-notice/
- /de/free/
- /de/why-solid-sound/
- /de/get-heard/
- /fr/all-products/
- /fr/why-solid-sound/
- /fr/get-heard/
- /es/all-products/
- /es/why-solid-sound/
- /es/get-heard/
- /ua/creator-terms/
- /ua/studio-calculator/
- /de/free-demo-feedback/
- /de/studio-calculator/
- /fr/studio-calculator/
- /es/studio-calculator/

### Порядок в адресах
- 🟠 http://www → https: http://www.solid-sound.net/en/faq/ → 301 https://www.solid-sound.net/en/faq/ (нужно 301 сразу на https://solid-sound.net/en/faq/)
- 🟡 ссылки с параметром ?add-to-cart= на 74 страницах (например /en/all-products/) — Google видит дубли; закрыть такие адреса от индекса или убрать из ссылок

### Картинки
- Тяжелее 250 КБ: **1** — x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.1PMkolE0p3.jpg 1908 КБ (/en/all-products/)
- JPEG/PNG больше 60 КБ (в WebP были бы в 2–3 раза легче): **38**

### Один заголовок на нескольких страницах
- «Privacy Policy / Solid Sound» — /en/privacy-policy/, /ua/privacy-policy/, /de/privacy-policy/
- «Refund Policy for Digital Products / Solid Sound» — /en/refund_returns/, /ua/refund_returns/, /de/refund_returns/
- «License Agreement – Royalty-Free Use / Solid Sound» — /en/license/, /ua/license/, /de/license/
- «FAQ – Payments, Licenses & Downloads / Solid Sound» — /en/faq/, /ua/faq/, /de/faq/
- «Music Production Forum / Solid Sound» — /en/forum/, /en/community/mixing-mastering/, /en/community/templates-presets-help/, /en/community/share-your-track/, /en/community/ideas/, /en/community/ideas/ideas-suggestions/, /en/community/recent/, /en/community/tags/, /en/community/, /en/community/main-category/
- «Free Track Feedback – Honest Notes on Your Mix / Solid Sound» — /en/free-demo-feedback/, /ua/free-demo-feedback/, /de/free-demo-feedback/
- «Creator Terms – Sell Your Templates & Presets / Solid Sound» — /en/creator-terms/, /ua/creator-terms/
- «Legal Notice – Solid Sound» — /en/legal-notice/, /ua/legal-notice/, /de/legal-notice/
- «About Solid Sound — Online Mixing Studio & Ableton Templates» — /en/about/, /ua/about/
- «Get Your DJ Set Heard by Club & Festival Managers / Solid Sound» — /en/get-heard/, /ua/get-heard/, /de/get-heard/, /fr/get-heard/, /es/get-heard/
- «Why Solid Sound — Everything You Get / Solid Sound» — /en/why-solid-sound/, /ua/why-solid-sound/, /de/why-solid-sound/, /fr/why-solid-sound/, /es/why-solid-sound/
- «Protos – Dark Techno Template Ableton Live / Solid Sound» — /fr/product/protos/, /pt/product/protos/, /it/product/protos/
- «Kratos – Dark Techno Template Ableton Live / Solid Sound» — /fr/product/kratos/, /pt/product/kratos/, /it/product/kratos/
- «Infinity – Dark Techno Template Ableton Live / Solid Sound» — /fr/product/infinity/, /pt/product/infinity/, /it/product/infinity/
- «Intricate – Dark Techno Template Ableton Live / Solid Sound» — /fr/product/intricate/, /pt/product/intricate/, /it/product/intricate/

### Одно описание на нескольких страницах
- «How Solid Sound collects, uses and protects your personal data when yo…» — 3 стр.: /en/privacy-policy/, /ua/privacy-policy/, /de/privacy-policy/
- «Refund rules for Solid Sound digital downloads: Ableton templates, Ser…» — 3 стр.: /en/refund_returns/, /ua/refund_returns/, /de/refund_returns/
- «Answers about payments, licenses, downloads and using Solid Sound temp…» — 3 стр.: /en/faq/, /ua/faq/, /de/faq/
- «Send a link to your track and get free, honest notes on the arrangemen…» — 3 стр.: /en/free-demo-feedback/, /ua/free-demo-feedback/, /de/free-demo-feedback/
- «Sell your Ableton templates, presets and sample packs on Solid Sound. …» — 2 стр.: /en/sell/, /ua/sell/
- «Legal Notice Last updated: 1 November 2026 Website: solid-sound.net Pu…» — 3 стр.: /en/legal-notice/, /ua/legal-notice/, /de/legal-notice/
- «Online music studio and marketplace since 2018: mixing, mastering, rem…» — 2 стр.: /en/about/, /ua/about/
- «Instant prices for mixing, mastering (stereo, stem, album), remix, cus…» — 5 стр.: /studio-calculator/, /ua/studio-calculator/, /de/studio-calculator/, /fr/studio-calculator/
- «Send your best DJ set or track. A sound engineer listens to every one …» — 5 стр.: /en/get-heard/, /ua/get-heard/, /de/get-heard/, /fr/get-heard/
- «Free starter pack, free feedback, a live client dashboard, 3% bonus ba…» — 5 стр.: /en/why-solid-sound/, /ua/why-solid-sound/, /de/why-solid-sound/, /fr/why-solid-sound/

_Что видит сам Google (индекс, запросы, позиции, скорость у посетителей) — робот Search Console, ждёт ключ `GOOGLE_SA_JSON` (`docs/keys-todo.md`)._

---

## ✍️ Тексты: опечатки и ошибки (английский)

Проверено: 12 страниц и 9 описаний товаров. Возможных ошибок: **25**.

| Слово | Что не так | Как исправить | Где | Фрагмент |
|---|---|---|---|---|
| Synthwave | Spelling mistake | Synth wave | /en/, /en/all-products/, товар «Techno Christmas Synthwave» | …resets €9.00 Techno Christmas Synthwave €24.00 We use essential cooki… |
|  and | Use a comma before ‘and’ if it connects two independent clauses (unless they are closely connected and short). | , and | /en/faq/, /en/sell/, /en/terms/ | … it, contact us within 30 days and we'll fix it, replace it or r… |
| fxp | Spelling mistake | FDP / FP | /en/all-products/, товар «Melodic Techno Presets» | …rds, version 1.363 or later: .fxp files for PC and Mac, 1 MB in… |
| wavetables | Spelling mistake | wavetable / wave tables | /en/all-products/, товар «Melodic Techno Presets» | …rs and hooks, then change the wavetables, filters and effects to fit y… |
| kbps | Spelling mistake | KBS / KBP | /en/services-prices/ | …WAV 24-bit 44.1 kHz + MP3 320 kbps ✓ Optional extras Stems +10 €… |
| low end | Did you mean the adjective “high-end” (spelled with a hyphen)? | high-end | /en/services-prices/, товар «Pitch» | …Mud and rumble removed, tight low end Real messages from clients An… |
| Anouch Anouch | Word repetition | Anouch | /en/services-prices/ | …nd Real messages from clients Anouch Anouch Marco L. Marco L. Marco L. Ma… |
| package Package | Word repetition | package | /en/services-prices/ | …x Ultra from 450€ Label-ready package Package Versions Radio edit What is i… |
| books | Possible agreement error | book | /en/get-heard/, /en/wiki/ | …ed at clubs and festivals Who books, when they book, and the mess… |
| Sølid | Spelling mistake | Solid / Slid | /en/terms/, /en/legal-notice/ | …olid-sound.net is operated by Sølid Søund Studio, Cannes, France … |
| Søund | Spelling mistake | Sound | /en/terms/, /en/legal-notice/ | …ound.net is operated by Sølid Søund Studio, Cannes, France (detai… |
| royalty free | Compound | royalty-free | /en/all-products/ | …eton live project dark techno royalty free positive #Pitch #Techno #Pres… |
| Presets Preset | You’ve repeated a verb. Did you mean to only write one of them? | Presets / Preset | /en/all-products/ | …inematic · 3 3 Melodic Techno Presets Preset · Melodic Techno · 1 1 Melodi… |
| services Services | Word repetition | services | /en/services-prices/ | …s / Solid Sound Online studio services Services & Prices Professional sound r… |
| Multiband | Spelling mistake | — | /en/services-prices/ | …tion (corrective and tonal) ✓ Multiband compression for dynamics cont… |
| Kedavra | Spelling mistake | Kadabra | /en/services-prices/ | …ut killing the dynamics ▶ Ava Kedavra Mud and rumble removed, tight… |
| de-essing | Spelling mistake | dressing / depressing | /en/services-prices/ | …oval ✓ Voice EQ, compression, de-essing ✓ Loudness for the platform (… |
| showreel | Spelling mistake | show reel | /en/services-prices/ | …e Ask a question ▶ Film & ads showreel Sound design, Foley, music an… |
| FREE Free | Word repetition | FREE | /en/why-solid-sound/ | …. Join the forum → Solid Wiki FREE Free guides by a working engineer:… |
| is is | Word repetition | is | /en/faq/ | …easing a template rendered as is isn't allowed, and you can't res… |
|  or | Use a comma before ‘or’ if it connects two independent clauses (unless they are closely connected and short). | , or | /en/faq/ | … doesn't match its description or you didn't receive it, contac… |
| me | Consider adding a comma here to clarify the structure of the sentence. | me, | /en/sell/ | …ucts — please upload them for me I have 5+ products — please u… |
| Solid Sound Solid Sound | Duplicated phrase | Solid Sound | /en/get-heard/ | …by Club & Festival Managers / Solid Sound Solid Sound · Artist support Get your set… |
| Mixcloud | Spelling mistake | Mix cloud | /en/get-heard/ | …. 1 Send one link SoundCloud, Mixcloud, YouTube or a private downloa… |
| licence | Possible spelling mistake. ‘licence’ is British English. | license | /en/terms/ | …License Agreement . You buy a licence to use the content, not owner… |


---

## ♿ Доступность (контраст, подписи, клавиатура)

Проверено страниц: **18** (9 адресов × компьютер и A31). Правил нарушено: 🔴 2 · 🟠 4 · 🟡 0 · ⚪ 1

| | Что не так | Элементов | Страниц | Пример (где искать) |
|---|---|---|---|---|
| 🔴 | неполная ARIA-структура | 6 | 6 | `.tasks` |
| 🔴 | поле формы без подписи | 2 | 2 | `#sc-range` |
| 🟠 | текст плохо читается (мало контраста с фоном) | 18 | 18 | `.ss-cc-open` |
| 🟠 | кнопка внутри кнопки/ссылки | 4 | 4 | `.ssw-match[role="button"]` |
| 🟠 | прокручиваемый блок недоступен с клавиатуры | 4 | 2 | `ol[data-dc-tpl="725"]` |
| 🟠 | Links must be distinguishable without relying on color | 2 | 2 | `.muted > a` |
| ⚪ | Table header text should not be empty | 2 | 2 | `#pr-mixing > .pr-tw > table > tfoot > tr > .pr-f` |

---

## ✉️ Письма: дойдут ли до клиента

| | Настройка | Состояние |
|---|---|---|
| ✅ | Почтовый сервер (MX) | mx.ukraine.com.ua. |
| 🟡 | SPF (кому можно слать от нашего имени) | `v=spf1 include:_spf.ukraine.com.ua ~all` — нет Brevo (include:spf.brevo.com), письма Brevo могут уйти в спам |
| ✅ | DKIM (подпись писем) | найдено: brevo1, brevo2 |
| 🟡 | DMARC (политика против подделки) | `v=DMARC1; p=none; rua=mailto:rua@dmarc.brevo.com` — только наблюдение (p=none), можно ужесточить позже |
| ✅ | Домен подтверждён в Brevo | да |

⏸ Статистика доставки Brevo — нужен ключ: секрет `BREVO_API_KEY` в GitHub (Settings → Secrets → Actions). Ключ создаётся в Brevo: SMTP & API → API keys.

---

## 🛡 Безопасность сайта снаружи

То, что видит любой посетитель или взломщик (без входа). Устаревшие плагины — в недельном отчёте `reports/weekly`.

- 🟠 нет заголовка HSTS (только HTTPS)
- 🟠 список пользователей открыт через /wp-json/wp/v2/users (4 имён; сами имена в отчёт не пишу — репозиторий публичный) — облегчает подбор паролей
- 🟠 xmlrpc.php включён — через него подбирают пароли (если Jetpack не нужен — выключить)
- 🟡 нет заголовка X-Content-Type-Options
- 🟡 нет заголовка защита от встраивания в чужой сайт (X-Frame-Options)
- 🟡 на странице видна версия WordPress 7.2
- ⚪ нет заголовка Referrer-Policy
- ⚪ нет заголовка Content-Security-Policy
- ⚪ нет заголовка Permissions-Policy
- ⚪ readme.html показывает, что это WordPress (мелочь) (`/readme.html`)

---

## 🍪 Cookie и GDPR: новый посетитель из ЕС

Страницы: /en/, /product/infinity/, /en/all-products/. Отслеживаются запросы, которые отправляют данные (Meta, Google, TikTok, Hotjar, Clarity, LinkedIn).

| | Проверка | Итог |
|---|---|---|
| ✅ | Баннер согласия показывается новому посетителю | да |
| ✅ | До выбора данные не уходят | ничего не уходит (скрипты грузятся: Google tag (скрипт) — это допустимо, если они ждут согласия; лучше грузить после) |
| ✅ | «Reject non-essential» — ничего не уходит | да |
| ✅ | «Accept all» — пиксель Meta работает | уходят: Brevo, Meta Pixel, Google Analytics |
| ✅ | «Cookie settings» в подвале снова открывает выбор | да |
| 🟡 | Google Analytics до согласия | шлёт обезличенные сигналы без cookie (gcs=G100) — так работает режим согласия Google, в ЕС обычно допустимо; строже — грузить GA только после «Accept» |
| 🟡 | Сторонние cookie до выбора | sbjs_migrations (.solid-sound.net), sbjs_current_add (.solid-sound.net), sbjs_first_add (.solid-sound.net), sbjs_current (.solid-sound.net), sbjs_first (.solid-sound.net), sbjs_udata (.solid-sound.net), sbjs_session (.solid-sound.net), _fbp (.solid-sound.net) |

---

## 🩺 Здоровье: файлы, база, магазин, внешние сервисы

Проверено на сервере за 17.4 с, WordPress 7.2.

### Подмена файлов (признаки взлома)

✅ Ядро WordPress: все 4127 файлов совпадают с оригиналом
✅ Плагины с wordpress.org (19): файлы совпадают с оригиналом
⚪ Не проверены (платные/не с wordpress.org): Ultimate_VC_Addons, js_composer, us-core
✅ В загрузках нет чужих PHP-файлов (1 известный файл плагина Ultimate Addons — шрифты иконок)

### База данных

Размер **68 МБ**, таблиц 149. Самые большие: posts 31.4 МБ, usermeta 6.8 МБ, options 5.8 МБ, actionscheduler_actions 5.1 МБ, postmeta 3.2 МБ.

| | Что | Сколько |
|---|---|---|
| ✅ | Автозагрузка (грузится на КАЖДОЙ странице) | 491 КБ (норма до ~500) |
| ✅ | Ревизии страниц | 1423 |
| ✅ | Пустые черновики | 0 |
| ✅ | В корзине | 1 |
| ✅ | Просроченные временные записи | 79 из 1931 |
| ✅ | Мусорные поля без записей | 1 |
| ✅ | Спам/удалённые комментарии | 0 |
| ✅ | Старые фоновые задачи (Action Scheduler) | 8318 |
| ✅ | Упавшие фоновые задачи | 23 |
| ✅ | Фоновые задачи, застрявшие >1 ч | 0 |
| ✅ | Просроченные задания WP-Cron | 0 |
| ✅ | Сессии корзин | 337 |

### Магазин и отзывы

- Способы оплаты включены: WooPayments (карты, Apple/Google Pay), woocommerce_payments_alipay, woocommerce_payments_bancontact, woocommerce_payments_eps, woocommerce_payments_ideal, woocommerce_payments_multibanco, woocommerce_payments_klarna, woocommerce_payments_p24, woocommerce_payments_wechat_pay, woocommerce_payments_apple_pay, woocommerce_payments_google_pay, woocommerce_payments_amazon_pay, amazon_payments_advanced_express
- Заказы за 7 дней: оплачено 0, неудачных 0, брошено на оплате 0, отменено 0. Последний оплаченный заказ: 2026-12-01
- Отзывы: всего 0, новых за неделю 0, ждут проверки **0**; комментарии ждут проверки: 0

### Внешние сервисы

| | Что | Итог |
|---|---|---|
| ✅ | Кнопка чата на главной | есть |
| ✅ | Вход через Google (кабинет) | кнопка есть |

---

## 📝 Формы: работают ли

Обычный режим: формы проверены без отправки. Отправить тестовые письма — строка `<дата> forms-send` в `.github/sitebots.txt`.

| | Форма | Страница | Итог |
|---|---|---|---|
| ✅ | Контакты | /en/contacts/ | полей 5 (видно 5), кнопка есть, защита от спама есть; пустую не отправляет ✅ |
| ✅ | Бесплатный разбор трека | /en/free-demo-feedback/ | полей 6 (видно 6), кнопка есть, защита от спама есть; пустую не отправляет ✅ |
| ✅ | Get your set heard | /en/get-heard/ | полей 13 (видно 13), кнопка есть, защита от спама есть; пустую не отправляет ✅ |
| ✅ | Заявка на услугу (калькулятор) | /studio-calculator/?s=mixing | полей 4 (видно 4), кнопка есть, защита от спама есть; пустую не отправляет ✅ |
| ✅ | Эксклюзивная лицензия (товар) | /product/infinity/ | полей 2 (видно 2), кнопка есть, защита от спама есть; пустую не отправляет ✅ |

---

## 🗄 Сервер: что лежит на хостинге и не нужно

Файлов: **14564**, всего **730.4 МБ** (обход остановлен на лимите — показано не всё). Робот только смотрит, ничего не удаляет.

| Папка | Размер |
|---|---|
| `solid-sound.net/www/wp-content/uploads` | 445.3 МБ |
| `solid-sound.net/www/wp-content` | 445.3 МБ |
| `solid-sound.net/www` | 445.3 МБ |
| `solid-sound.net/www_old` | 220.2 МБ |
| `solid-sound.net/_removed` | 64.9 МБ |
| `solid-sound.net/www/wp-content/plugins` | 0.0 МБ |
| `solid-sound.net/www/wp-content/themes` | 0.0 МБ |
| `solid-sound.net/www/wp-content/cache` | 0.0 МБ |
| `solid-sound.net/landingpt` | 0.0 МБ |
| `solid-sound.net/post` | 0.0 МБ |
| `solid-sound.net/ss-paid-files` | 0.0 МБ |
| `solid-sound.net/ssl` | 0.0 МБ |
| `solid-sound.net/studio` | 0.0 МБ |
| `solid-sound.net/templates` | 0.0 МБ |

Загрузки по годам: 

### ⚪ Логи и архивы закрыты от интернета (60): сервер отвечает 403 — опасности нет, место занимают (6.5 МБ)

### 🟡 Копии .htaccess (сервер обычно не отдаёт .ht*, но лучше убрать)
- `/_removed/landingpt-2026-11-21/.htaccess.bak`

### 🟠 Папки старых копий (1)
- `solid-sound.net/_removed` — 64.9 МБ

### Самые большие файлы
| Файл | Размер |
|---|---|
| `solid-sound.net/www/wp-content/uploads/Example-of-Post-Production-Before-After-Etiquette.mp4` | 80.2 МБ |
| `solid-sound.net/www/wp-content/uploads/woocommerce_uploads/Techno-Christmas-Synthwave.zip` | 53.0 МБ |
| `solid-sound.net/www/wp-content/uploads/01-After.mp3` | 16.3 МБ |
| `solid-sound.net/www/wp-content/uploads/02-After.mp3` | 14.1 МБ |
| `solid-sound.net/www/wp-content/uploads/01-Before.mp3` | 13.6 МБ |
| `solid-sound.net/www/wp-content/uploads/Mixing-Cases-Feeling-Good.mp4` | 8.9 МБ |
| `solid-sound.net/www/wp-content/uploads/Mixing-Example-AVA-KEDAVRA.mp4.mp4` | 7.9 МБ |
| `solid-sound.net/www/wp-content/uploads/Example-In-My-Mind.mp4` | 7.8 МБ |
| `solid-sound.net/www_old/wp-content/themes/Impreza/Addons/revslider.zip` | 7.7 МБ |
| `solid-sound.net/www/wp-content/uploads/02-Example-Before-After.mp4` | 7.5 МБ |
| `solid-sound.net/www/wp-content/uploads/01-Example-Before-After.mp4` | 7.5 МБ |
| `solid-sound.net/www/wp-content/uploads/Intricate_Dark-Techno_128kbps-norm.mp3` | 6.9 МБ |
| `solid-sound.net/www/wp-content/uploads/Intricate_Dark-Techno_128kbps.mp3` | 6.9 МБ |
| `solid-sound.net/www/wp-content/uploads/Pitch_128_kbps-norm.mp3` | 6.9 МБ |
| `solid-sound.net/www/wp-content/uploads/melisa_ft_tommo_-_im_alone_2021.mp3` | 6.8 МБ |

### 🟡 Загрузки, которых нет в медиатеке (78 файлов, 55.3 МБ)
Кандидаты на удаление: файл лежит в uploads, но в медиатеке WordPress такого нет. Перед удалением — проверить поиском по сайту.

- `Intricate_Dark-Techno_128kbps-norm.mp3` — 6.9 МБ
- `Pitch_128_kbps-norm.mp3` — 6.9 МБ
- `Kratos_Dark_Techno_128kbps-norm.mp3` — 6.2 МБ
- `acf-master-1.zip` — 6.1 МБ
- `Mutualism_Dark_Techno_128kbps-norm.mp3` — 5.6 МБ
- `Infinity_Tech_House_128Kbps-norm.mp3` — 4.9 МБ
- `Techno_Christmas_Synthwave-wm-norm.mp3` — 3.8 МБ
- `Protos_128kbps-norm.mp3` — 3.5 МБ
- `Time-Goes-Fast-Documentary-Piano-Watermark-norm.mp3` — 3.2 МБ
- `Time-Goes-Fast-Documentary-Piano-Watermark-sold.mp3` — 3.2 МБ
- `Solid-Sound-Presets-Melodic-Techno-Demo-norm.mp3` — 0.7 МБ
- `0621-Обложка.jpg` — 0.3 МБ
- `0621-Обложка-e1750602842251.jpg` — 0.3 МБ
- `vocal-recording-checklist-de-1-pdf.jpg` — 0.2 МБ
- `vocal-recording-checklist-fr-1-pdf.jpg` — 0.2 МБ
- `vocal-recording-checklist-it-1-pdf.jpg` — 0.2 МБ
- `vocal-recording-checklist-pt-1-pdf.jpg` — 0.2 МБ
- `vocal-recording-checklist-ua-1-pdf.jpg` — 0.2 МБ
- `vocal-recording-checklist-es-1-pdf.jpg` — 0.2 МБ
- `0621-Обложка-e1750602842251-1200x896.jpg` — 0.2 МБ
- `vocal-recording-checklist-en-1-pdf.jpg` — 0.2 МБ
- `0621-Обложка-1200x675.jpg` — 0.1 МБ
- `vocal-recording-checklist-de-1-pdf-848x1200.jpg` — 0.1 МБ
- `vocal-recording-checklist-fr-1-pdf-848x1200.jpg` — 0.1 МБ
- `vocal-recording-checklist-ua-1-pdf-848x1200.jpg` — 0.1 МБ
- `vocal-recording-checklist-it-1-pdf-848x1200.jpg` — 0.1 МБ
- `vocal-recording-checklist-pt-1-pdf-848x1200.jpg` — 0.1 МБ
- `vocal-recording-checklist-es-1-pdf-848x1200.jpg` — 0.1 МБ
- `0621-Обложка-e1755550985382.jpg` — 0.1 МБ
- `vocal-recording-checklist-en-1-pdf-848x1200.jpg` — 0.1 МБ
- `0621-Обложка-e1750602842251-600x448.jpg` — 0.1 МБ
- `Монтажная-область-0_3-400x164.png` — 0.1 МБ
- `vocal-recording-checklist-fr-1-pdf-424x600.jpg` — 0.0 МБ
- `vocal-recording-checklist-de-1-pdf-424x600.jpg` — 0.0 МБ
- `vocal-recording-checklist-it-1-pdf-424x600.jpg` — 0.0 МБ
- `Монтажная-область-0_3.png` — 0.0 МБ
- `0621-Обложка-600x338.jpg` — 0.0 МБ
- `vocal-recording-checklist-pt-1-pdf-424x600.jpg` — 0.0 МБ
- `vocal-recording-checklist-ua-1-pdf-424x600.jpg` — 0.0 МБ
- `vocal-recording-checklist-es-1-pdf-424x600.jpg` — 0.0 МБ
- … и ещё 38

