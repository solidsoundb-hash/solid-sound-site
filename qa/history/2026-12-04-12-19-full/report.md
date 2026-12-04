# Автотестировщик — отчёт 2026-12-04 12:19 UTC (полная проверка)

Проверено: страниц 98, кнопок 703, кнопок звука 54, файлов звука 35, ссылок 1151, роботов 23, плюс-проверок (Safari/Firefox, клавиатура, хаос, вчера↔сегодня, экраны) 106. Время: 60 мин.
Переводы не проверялись (владелец 17.11: сначала сайт на английском) — пропущено замечаний: 50.
Найдено: 🔴 Критично 0 · 🟠 Важно 10 · 🟡 Мелочь 5 · ⚪ Проверить глазами 1 · новых 1 · исправлено с прошлого раза 36

Для Claude: каждый пункт — задача. Исправить → выложить → бот перепроверит сам. Пункты «Проверить глазами» — возможные ложные срабатывания, решать по скриншоту.

## 🟠 Важно (10)

### 1. Кнопки/ссылки слишком маленькие для пальца (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/sitemap/, https://solid-sound.net/en/forum/, https://solid-sound.net/en/wiki/record-clean-vocals-at-home/, https://solid-sound.net/en/sell/, https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ и ещё 7 (телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (телефон) 2) Где: a «Pitch» 46×23; a «Mutualism» 96×23; a «Intricate» 77×23; a «Infinity» 65×23; a «Kratos» 60×23
- **Ожидалось:** Увеличить зону нажатия (padding).
- **На деле:** Почему важно: Промахиваются и жмут соседнюю кнопку. Норма — 44×44 px (Apple), 48 px (Google).
- **Скриншот:** [shots/10_007.jpg](../../latest/shots/10_007.jpg)

### 2. Одинаковые id у разных элементов (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/music/, https://solid-sound.net/en/free-demo-feedback/, https://solid-sound.net/en/sell/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/ и ещё 2 (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (компьютер) 2) Где: templates
- **Ожидалось:** Уникальные id.
- **На деле:** Почему важно: Кнопки, якоря и подписи полей начинают работать не с тем элементом.
- **Скриншот:** [shots/10_005.jpg](../../latest/shots/10_005.jpg)

### 3. Скрипты в <head> без defer/async — тормозят показ страницы (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/forum/, https://solid-sound.net/forum/, https://solid-sound.net/en/my-account/edit-account/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ (компьютер) 2) Где: https://solid-sound.net/wp-content/uploads/wpforo/assets/phrases.js,qver=3.2.2.56ca56b977786945ca64b6e0e5548eed.pagespeed.ce.VspWuXd4aU.js
- **Ожидалось:** defer (правило проекта в CLAUDE.md).
- **На деле:** Почему важно: Браузер ждёт скачивания скрипта, страница белая.
- **Скриншот:** [shots/11_003.jpg](../../latest/shots/11_003.jpg)

### 4. Ссылка-пустышка: href="#" или пусто, ничего не происходит (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/forum/, https://solid-sound.net/forum/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ (компьютер) 2) Где: a «Forums»
- **Ожидалось:** Настоящий адрес или кнопка с действием.
- **На деле:** Почему важно: Человек нажимает — и ничего.
- **Скриншот:** [shots/11_004.jpg](../../latest/shots/11_004.jpg)

### 5. Слишком мелкий текст на телефоне (меньше 12 px) (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/prices/, https://solid-sound.net/en/sell/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/prices/ (телефон) 2) Где: div.absolute.top-0 «POPULAR» 10px
- **Ожидалось:** Минимум 12–13 px для подписей, 15–16 для текста.
- **На деле:** Почему важно: Нечитаемо без увеличения.
- **Скриншот:** [shots/13_003.jpg](../../latest/shots/13_003.jpg)

### 6. Текст плохо читается: слишком бледный на фоне (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/free-demo-feedback/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ (компьютер) 2) Где: a.btn «GET A FREE DEMO FEEDBACK» 1.2:1
- **Ожидалось:** Контраст не ниже 4.5:1 (мелкий текст).
- **На деле:** Почему важно: На телефоне на улице такой текст не видно.
- **Скриншот:** [shots/12_005.jpg](../../latest/shots/12_005.jpg)

### 7. Акция/таймер уже закончились, а на сайте ещё висят
- **Где:** https://solid-sound.net/en/, https://solid-sound.net/en/all-products/, https://solid-sound.net/en/music/, https://solid-sound.net/en/data-deletion/, https://solid-sound.net/en/sitemap/, https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/ и ещё 41 (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (компьютер)
- **Ожидалось:** Убирать баннеры по дате автоматически.
- **На деле:** Black Month −50% закончилась 2026-11-30, но текст на странице есть. Почему важно: Обещание скидки, которой нет, — жалобы, возвраты, в ЕС это нарушение закона о защите потребителей.
- **Скриншот:** [shots/10_002.jpg](../../latest/shots/10_002.jpg)

### 8. Ошибка скрипта в Firefox ПК: «[JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain»
- **Где:** https://solid-sound.net/en/ (Firefox ПК)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (Firefox ПК)
- **Ожидалось:** Без ошибок скриптов
- **На деле:** [JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain." {file: "https://solid-sound.net/en/" line: 0}]
- **Скриншот:** [shots/21_012_firefox_en_.jpg](../../latest/shots/21_012_firefox_en_.jpg)

### 9. Ошибка скрипта в Safari iPhone: «ResizeObserver loop completed with undelivered notifications.»
- **Где:** https://solid-sound.net/en/ (Safari iPhone)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (Safari iPhone)
- **Ожидалось:** Без ошибок скриптов
- **На деле:** ResizeObserver loop completed with undelivered notifications.
- **Скриншот:** [shots/21_001_webkit_en_.jpg](../../latest/shots/21_001_webkit_en_.jpg)

### 10. ↩ вернулся после исправления: Tab попадает на невидимые элементы 🆕
- **Где:** https://solid-sound.net/en/all-products/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ 2) Нажимать Tab
- **Ожидалось:** Фокус только на видимых кнопках
- **На деле:** a «Mutualism»
- **Скриншот:** [shots/22_002_keys_en_all_products_.jpg](../../latest/shots/22_002_keys_en_all_products_.jpg)

## 🟡 Мелочь (5)

### 11. Превью «01-Before.mp3» начинается с тишины (4.4 с)
- **Где:** https://solid-sound.net/en/all-products/ (звук)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ 2) Нажать ▶ у трека «01-Before.mp3»
- **Ожидалось:** Музыка с первой секунды — покупатель слушает 2–3 секунды
- **На деле:** Первые 4.4 с тишина

### 12. Не видно, где фокус клавиатуры (нет рамки)
- **Где:** https://solid-sound.net/en/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «BPM»; input «on»
- **Скриншот:** [shots/22_001_keys_en_.jpg](../../latest/shots/22_001_keys_en_.jpg)

### 13. Не видно, где фокус клавиатуры (нет рамки)
- **Где:** https://solid-sound.net/en/studio-calculator/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/studio-calculator/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «12»; input «on»
- **Скриншот:** [shots/22_005_keys_en_studio_calculator_.jpg](../../latest/shots/22_005_keys_en_studio_calculator_.jpg)

### 14. Tab попадает на невидимые элементы
- **Где:** https://solid-sound.net/en/sell/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажимать Tab
- **Ожидалось:** Фокус только на видимых кнопках
- **На деле:** input «wcfmvm_custom_infos[what-do-yo»
- **Скриншот:** [shots/22_007_keys_en_sell_.jpg](../../latest/shots/22_007_keys_en_sell_.jpg)

### 15. Не видно, где фокус клавиатуры (нет рамки)
- **Где:** https://solid-sound.net/en/sell/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «first_name»; input «last_name»; input «user_email»; input «store_name»
- **Скриншот:** [shots/22_007_keys_en_sell_.jpg](../../latest/shots/22_007_keys_en_sell_.jpg)

## ⚪ Проверить глазами (1)

### 16. Страница весит больше 3 МБ
- **Где:** https://solid-sound.net/en/my-account/edit-account/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/my-account/edit-account/ (телефон)
- **Ожидалось:** Смотреть, что самое тяжёлое.
- **На деле:** Скачано 3.1 МБ. Почему важно: На 3G/4G в дороге — долго и дорого.
- **Скриншот:** [shots/19_006.jpg](../../latest/shots/19_006.jpg)

## ✅ Исправлено с прошлой проверки (36)

- Страница /en/wiki/audio-interface-for-vocals/ не открывается (код 500)
- Страница /en/cancel-order/ не открывается (код 500)
- Страница /en/free/ не открывается (код 500)
- Страница /en/wiki/closed-back-headphones-for-recording/ не открывается (код 500)
- Страница /en/wiki/how-much-does-mixing-and-mastering-cost/ не открывается (код 500)
- Нет заголовка страницы (title) или он слишком длинный/короткий
- Битая ссылка: /en/wiki/ (код 500)
- Битая ссылка: /en/forum/ (код 500)
- Битая ссылка: /en/why-solid-sound/ (код 500)
- Битая ссылка: /contacts (код 500)
- Битая ссылка: /en/terms/ (код 500)
- Битая ссылка: /refund_returns/ (код 500)
- Битая ссылка: /license/ (код 500)
- Битая ссылка: /privacy-policy/ (код 500)
- Битая ссылка: /en/legal-notice/ (код 500)
- Битая ссылка: /en/free/ (код 500)
- Битая ссылка: /de/faq/ (код 500)
- Битая ссылка: /fr/faq/ (код 500)
- Битая ссылка: /es/faq/ (код 500)
- Битая ссылка: /ua/ (код 500)
- Битая ссылка: /pt/ (код 500)
- Битая ссылка: /it/ (код 500)
- Битая ссылка: /en/faq/?currency=USD (код 500)
- Битая ссылка: /en/faq/?currency=EUR (код 500)
- Битая ссылка: /en/faq/?currency=GBP (код 500)
- Битая ссылка: /en/faq/?currency=CAD (код 500)
- Битая ссылка: /en/faq/?currency=AUD (код 500)
- Не загружается файл или ресурс на странице
- Не загружается файл или ресурс на странице
- Не загружается файл или ресурс на странице
- Не загружается файл или ресурс на странице
- Не загружается файл или ресурс на странице
- Ошибка скрипта в компьютер: «Failed to execute 'define' on 'CustomElementRegistry': the name "wc-or»
- Нет описания страницы (meta description)
- Нет картинки/заголовка для превью в соцсетях (og:image, og:title)
- Пункт меню «All guides» открывает страницу «wiki» — та ли это страница?

## Не удалось проверить (2)

- Ссылка /it/contacts-it/ — сервер не ответил (защита от частых запросов)
- Сценарий «Корзина» прервался: page.$: Execution context was destroyed, most likely because of a navigation

