# Автотестировщик — отчёт 2026-12-08 08:56 UTC (полная проверка)

Проверено: страниц 98, кнопок 564, кнопок звука 54, файлов звука 35, ссылок 1152, роботов 23, плюс-проверок (Safari/Firefox, клавиатура, хаос, вчера↔сегодня, экраны) 106. Время: 63 мин.
Переводы не проверялись (владелец 17.11: сначала сайт на английском) — пропущено замечаний: 50.
Найдено: 🔴 Критично 0 · 🟠 Важно 12 · 🟡 Мелочь 0 · ⚪ Проверить глазами 4

Для Claude: каждый пункт — задача. Исправить → выложить → бот перепроверит сам. Пункты «Проверить глазами» — возможные ложные срабатывания, решать по скриншоту.

## 🟠 Важно (12)

### 1. Кнопки/ссылки слишком маленькие для пальца (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/forum/, https://solid-sound.net/en/wiki/record-clean-vocals-at-home/, https://solid-sound.net/forum/, https://solid-sound.net/en/my-account/ (телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ (телефон) 2) Где: a «Forums» 18×13
- **Ожидалось:** Увеличить зону нажатия (padding).
- **На деле:** Почему важно: Промахиваются и жмут соседнюю кнопку. Норма — 44×44 px (Apple), 48 px (Google).
- **Скриншот:** [shots/11_002.jpg](../../latest/shots/11_002.jpg)

### 2. Одинаковые id у разных элементов (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/free-demo-feedback/, https://solid-sound.net/en/sell/, https://solid-sound.net/en/my-account/, https://solid-sound.net/en/my-account/edit-account/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ (компьютер) 2) Где: contact
- **Ожидалось:** Уникальные id.
- **На деле:** Почему важно: Кнопки, якоря и подписи полей начинают работать не с тем элементом.
- **Скриншот:** [shots/12_004.jpg](../../latest/shots/12_004.jpg)

### 3. Скрипты в <head> без defer/async — тормозят показ страницы (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/my-account/edit-account/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/my-account/edit-account/ (компьютер) 2) Где: https://solid-sound.net/wp-includes/js/zxcvbn-async.min.js; https://solid-sound.net/wp-includes/js/dist/hooks.min.js; https://solid-sound.net/wp-includes/js/dist/i18n.min.js; https://solid-sound.net/wp-admin/js/password-strength-meter.min.js
- **Ожидалось:** defer (правило проекта в CLAUDE.md).
- **На деле:** Почему важно: Браузер ждёт скачивания скрипта, страница белая.
- **Скриншот:** [shots/19_003.jpg](../../latest/shots/19_003.jpg)

### 4. ↩ вернулся после исправления: Круглая кнопка-значок «Watch video» — нужна ли квадратная со скруглёнными углами?
- **Где:** https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/
- **Ожидалось:** Квадратная кнопка со скруглёнными углами 8–12px
- **На деле:** Круг (радиус 50px, размер 30px)
- **Скриншот:** [shots/16_002.jpg](../../latest/shots/16_002.jpg)

### 5. ↩ вернулся после исправления: Ошибка в коде страницы (JavaScript)
- **Где:** https://solid-sound.net/en/wiki/mixing-vs-mastering/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/mixing-vs-mastering/ 2) Посмотреть консоль браузера
- **Ожидалось:** Без ошибок
- **На деле:** console: Permissions policy violation: compute-pressure is not allowed in this document.

### 6. ↩ вернулся после исправления: Превью «01-Before.mp3» начинается с тишины (4.4 с)
- **Где:** https://solid-sound.net/en/all-products/ (звук)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ 2) Нажать ▶ у трека «01-Before.mp3»
- **Ожидалось:** Музыка с первой секунды — покупатель слушает 2–3 секунды
- **На деле:** Первые 4.4 с тишина

### 7. ↩ вернулся после исправления: Ошибка скрипта в Safari iPhone: «ResizeObserver loop completed with undelivered notifications.»
- **Где:** https://solid-sound.net/en/ (Safari iPhone)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (Safari iPhone)
- **Ожидалось:** Без ошибок скриптов
- **На деле:** ResizeObserver loop completed with undelivered notifications.
- **Скриншот:** [shots/21_001_webkit_en_.jpg](../../latest/shots/21_001_webkit_en_.jpg)

### 8. ↩ вернулся после исправления: Ошибка скрипта в Firefox ПК: «[JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain»
- **Где:** https://solid-sound.net/en/ (Firefox ПК)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (Firefox ПК)
- **Ожидалось:** Без ошибок скриптов
- **На деле:** [JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain." {file: "https://solid-sound.net/en/" line: 0}]
- **Скриншот:** [shots/21_012_firefox_en_.jpg](../../latest/shots/21_012_firefox_en_.jpg)

### 9. ↩ вернулся после исправления: Не видно, где фокус клавиатуры (нет рамки)
- **Где:** https://solid-sound.net/en/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «BPM»; input «on»
- **Скриншот:** [shots/22_001_keys_en_.jpg](../../latest/shots/22_001_keys_en_.jpg)

### 10. ↩ вернулся после исправления: Не видно, где фокус клавиатуры (нет рамки)
- **Где:** https://solid-sound.net/en/studio-calculator/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/studio-calculator/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «12»; input «on»
- **Скриншот:** [shots/22_005_keys_en_studio_calculator_.jpg](../../latest/shots/22_005_keys_en_studio_calculator_.jpg)

### 11. ↩ вернулся после исправления: Tab попадает на невидимые элементы
- **Где:** https://solid-sound.net/en/sell/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажимать Tab
- **Ожидалось:** Фокус только на видимых кнопках
- **На деле:** input «wcfmvm_custom_infos[what-do-yo»
- **Скриншот:** [shots/22_007_keys_en_sell_.jpg](../../latest/shots/22_007_keys_en_sell_.jpg)

### 12. ↩ вернулся после исправления: Не видно, где фокус клавиатуры (нет рамки)
- **Где:** https://solid-sound.net/en/sell/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «first_name»; input «last_name»; input «user_email»; input «store_name»
- **Скриншот:** [shots/22_007_keys_en_sell_.jpg](../../latest/shots/22_007_keys_en_sell_.jpg)

## ⚪ Проверить глазами (4)

### 13. Круглая кнопка-значок «+» — нужна ли квадратная со скруглёнными углами?
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/music/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/, https://solid-sound.net/product/infinity/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/
- **Ожидалось:** Квадратная кнопка со скруглёнными углами 8–12px
- **На деле:** Круг (радиус 50px, размер 30px)
- **Скриншот:** [shots/10_002.jpg](../../latest/shots/10_002.jpg)

### 14. Слишком много элементов на странице (>3000)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/services-prices/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (компьютер)
- **Ожидалось:** Меньше вложенности, подгружать по частям.
- **На деле:** Элементов: 3749. Почему важно: Телефон тормозит при прокрутке и нажатиях. · Элементов: 3751. Почему важно: Телефон тормозит при прокрутке и нажатиях.
- **Скриншот:** [shots/10_004.jpg](../../latest/shots/10_004.jpg)

### 15. Кнопка «Watch video» скруглена не так, как остальные
- **Где:** https://solid-sound.net/en/all-products/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/
- **Ожидалось:** Скругление углов 8–12px
- **На деле:** Радиус 0px
- **Скриншот:** [shots/10_003.jpg](../../latest/shots/10_003.jpg)

### 16. Страница весит больше 3 МБ
- **Где:** https://solid-sound.net/en/my-account/edit-account/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/my-account/edit-account/ (компьютер)
- **Ожидалось:** Смотреть, что самое тяжёлое.
- **На деле:** Скачано 3.1 МБ. Почему важно: На 3G/4G в дороге — долго и дорого.
- **Скриншот:** [shots/19_004.jpg](../../latest/shots/19_004.jpg)

## Не удалось проверить (1)

- Сценарий «Корзина» прервался: page.$: Execution context was destroyed, most likely because of a navigation

