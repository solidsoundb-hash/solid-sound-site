# Автотестировщик — отчёт 2026-12-14 11:30 UTC (полная проверка)

Проверено: страниц 122, кнопок 1040, кнопок звука 102, файлов звука 35, ссылок 1583, роботов 23, плюс-проверок (Safari/Firefox, клавиатура, хаос, вчера↔сегодня, экраны) 106. Время: 74 мин.
Переводы не проверялись (владелец 17.11: сначала сайт на английском) — пропущено замечаний: 54.
Найдено: 🔴 Критично 0 · 🟠 Важно 7 · 🟡 Мелочь 6 · ⚪ Проверить глазами 7 · новых 7 · исправлено с прошлого раза 3

Для Claude: каждый пункт — задача. Исправить → выложить → бот перепроверит сам. Пункты «Проверить глазами» — возможные ложные срабатывания, решать по скриншоту.

## 🟠 Важно (7)

### 1. Кнопки/ссылки слишком маленькие для пальца (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/product/protos/, https://solid-sound.net/en/forum/, https://solid-sound.net/product/kratos/, https://solid-sound.net/en/wiki/record-clean-vocals-at-home/, https://solid-sound.net/product/infinity/ и ещё 6 (телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (телефон) 2) Где: button «Product 1» 24×8; button «Product 2» 8×8; button «Product 3» 8×8; button «Product 4» 8×8; button «Product 5» 8×8
- **Ожидалось:** Увеличить зону нажатия (padding).
- **На деле:** Почему важно: Промахиваются и жмут соседнюю кнопку. Норма — 44×44 px (Apple), 48 px (Google).
- **Скриншот:** [shots/10_007.jpg](../../latest/shots/10_007.jpg)

### 2. Одинаковые id у разных элементов (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/music/, https://solid-sound.net/en/free-demo-feedback/, https://solid-sound.net/en/sell/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/ и ещё 2 (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (компьютер) 2) Где: templates
- **Ожидалось:** Уникальные id.
- **На деле:** Почему важно: Кнопки, якоря и подписи полей начинают работать не с тем элементом.
- **Скриншот:** [shots/10_004.jpg](../../latest/shots/10_004.jpg)

### 3. Скрипты в <head> без defer/async — тормозят показ страницы (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/my-account/edit-account/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/my-account/edit-account/ (компьютер) 2) Где: https://solid-sound.net/wp-includes/js/zxcvbn-async.min.js; https://solid-sound.net/wp-includes/js/dist/hooks.min.js; https://solid-sound.net/wp-includes/js/dist/i18n.min.js; https://solid-sound.net/wp-admin/js/password-strength-meter.min.js
- **Ожидалось:** defer (правило проекта в CLAUDE.md).
- **На деле:** Почему важно: Браузер ждёт скачивания скрипта, страница белая.
- **Скриншот:** [shots/19_003.jpg](../../latest/shots/19_003.jpg)

### 4. Ошибка скрипта в Safari iPhone: «ResizeObserver loop completed with undelivered notifications.»
- **Где:** https://solid-sound.net/en/ (Safari iPhone)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (Safari iPhone)
- **Ожидалось:** Без ошибок скриптов
- **На деле:** ResizeObserver loop completed with undelivered notifications.
- **Скриншот:** [shots/21_001_webkit_en_.jpg](../../latest/shots/21_001_webkit_en_.jpg)

### 5. Ошибка скрипта в Firefox ПК: «[JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain»
- **Где:** https://solid-sound.net/en/ (Firefox ПК)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (Firefox ПК)
- **Ожидалось:** Без ошибок скриптов
- **На деле:** [JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain." {file: "https://solid-sound.net/en/" line: 0}]
- **Скриншот:** [shots/21_012_firefox_en_.jpg](../../latest/shots/21_012_firefox_en_.jpg)

### 6. ↩ вернулся после исправления: Текст плохо читается: слишком бледный на фоне 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ (компьютер) 2) Где: a.btn «GET A FREE DEMO FEEDBACK» 1.2:1
- **Ожидалось:** Контраст не ниже 4.5:1 (мелкий текст).
- **На деле:** Почему важно: На телефоне на улице такой текст не видно.
- **Скриншот:** [shots/12_004.jpg](../../latest/shots/12_004.jpg)

### 7. ↩ вернулся после исправления: Слишком мелкий текст на телефоне (меньше 12 px) 🆕
- **Где:** https://solid-sound.net/en/prices/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/prices/ (телефон) 2) Где: div.absolute.top-0 «POPULAR» 10px
- **Ожидалось:** Минимум 12–13 px для подписей, 15–16 для текста.
- **На деле:** Почему важно: Нечитаемо без увеличения.
- **Скриншот:** [shots/13_002.jpg](../../latest/shots/13_002.jpg)

## 🟡 Мелочь (6)

### 8. Превью «01-Before.mp3» начинается с тишины (4.4 с)
- **Где:** https://solid-sound.net/en/all-products/ (звук)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ 2) Нажать ▶ у трека «01-Before.mp3»
- **Ожидалось:** Музыка с первой секунды — покупатель слушает 2–3 секунды
- **На деле:** Первые 4.4 с тишина

### 9. Не видно, где фокус клавиатуры (нет рамки)
- **Где:** https://solid-sound.net/en/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «BPM»; input «on»
- **Скриншот:** [shots/22_001_keys_en_.jpg](../../latest/shots/22_001_keys_en_.jpg)

### 10. Не видно, где фокус клавиатуры (нет рамки)
- **Где:** https://solid-sound.net/en/studio-calculator/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/studio-calculator/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «12»; input «on»
- **Скриншот:** [shots/22_005_keys_en_studio_calculator_.jpg](../../latest/shots/22_005_keys_en_studio_calculator_.jpg)

### 11. Кнопка «Play demo» круглая («таблетка»), а не в стиле сайта 🆕
- **Где:** https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/, https://solid-sound.net/en/wiki/how-loud-should-techno-master-be/, https://solid-sound.net/en/wiki/record-clean-vocals-at-home/, https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/, https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/, https://solid-sound.net/en/wiki/how-to-promote-yourself-as-a-dj/ и ещё 10 (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/ 2) Найти кнопку «Play demo»
- **Ожидалось:** Прямоугольная кнопка со скруглёнными углами 8–12px, как остальные кнопки сайта
- **На деле:** Углы скруглены полностью (радиус 999px при высоте 44px)
- **Скриншот:** [shots/10_008.jpg](../../latest/shots/10_008.jpg)

### 12. Картинки без размеров — страница «прыгает» при загрузке 🆕
- **Где:** https://solid-sound.net/product/protos/, https://solid-sound.net/product/kratos/, https://solid-sound.net/product/infinity/, https://solid-sound.net/product/intricate/, https://solid-sound.net/product/mutualism/, https://solid-sound.net/product/pitch/ и ещё 1 (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/product/protos/ (компьютер) 2) Где: hqdefault.jpg
- **Ожидалось:** width/height или aspect-ratio.
- **На деле:** Почему важно: Пока грузится картинка, текст и кнопки съезжают — промахи, плохая оценка Google (CLS).
- **Скриншот:** [shots/10_009.jpg](../../latest/shots/10_009.jpg)

### 13. Кнопка «Listen · 5 min» круглая («таблетка»), а не в стиле сайта 🆕
- **Где:** https://solid-sound.net/en/wiki/compression-sidechain-explained/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/compression-sidechain-explained/ 2) Найти кнопку «Listen · 5 min»
- **Ожидалось:** Прямоугольная кнопка со скруглёнными углами 8–12px, как остальные кнопки сайта
- **На деле:** Углы скруглены полностью (радиус 999px при высоте 47px)
- **Скриншот:** [shots/17_006.jpg](../../latest/shots/17_006.jpg)

## ⚪ Проверить глазами (7)

### 14. Круглая кнопка-значок «+» — нужна ли квадратная со скруглёнными углами?
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/music/, https://solid-sound.net/product/protos/, https://solid-sound.net/product/kratos/, https://solid-sound.net/product/infinity/, https://solid-sound.net/product/intricate/ и ещё 6 (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/
- **Ожидалось:** Квадратная кнопка со скруглёнными углами 8–12px
- **На деле:** Круг (радиус 50px, размер 30px)
- **Скриншот:** [shots/10_002.jpg](../../latest/shots/10_002.jpg)

### 15. Слишком много элементов на странице (>3000)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/services-prices/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (компьютер)
- **Ожидалось:** Меньше вложенности, подгружать по частям.
- **На деле:** Элементов: 3789. Почему важно: Телефон тормозит при прокрутке и нажатиях. · Элементов: 3772. Почему важно: Телефон тормозит при прокрутке и нажатиях.
- **Скриншот:** [shots/10_005.jpg](../../latest/shots/10_005.jpg)

### 16. Круглая кнопка-значок «Watch video» — нужна ли квадратная со скруглёнными углами?
- **Где:** https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/
- **Ожидалось:** Квадратная кнопка со скруглёнными углами 8–12px
- **На деле:** Круг (радиус 50px, размер 30px)
- **Скриншот:** [shots/16_002.jpg](../../latest/shots/16_002.jpg)

### 17. Кнопка «Watch video» скруглена не так, как остальные
- **Где:** https://solid-sound.net/en/all-products/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/
- **Ожидалось:** Скругление углов 8–12px
- **На деле:** Радиус 0px
- **Скриншот:** [shots/10_003.jpg](../../latest/shots/10_003.jpg)

### 18. Страница весит больше 3 МБ
- **Где:** https://solid-sound.net/product/time-goes-fast-documentary-piano/, https://solid-sound.net/en/my-account/edit-account/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/product/time-goes-fast-documentary-piano/ (компьютер)
- **Ожидалось:** Смотреть, что самое тяжёлое.
- **На деле:** Скачано 7.5 МБ. Почему важно: На 3G/4G в дороге — долго и дорого.
- **Скриншот:** [shots/17_007.jpg](../../latest/shots/17_007.jpg)

### 19. Страница сильно изменилась со вчера (компьютер) — так задумано? 🆕
- **Где:** https://solid-sound.net/en/sell/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/
- **Ожидалось:** Изменения только те, что делали
- **На деле:** Изменилось 9% картинки, высота 60% (слева вчера, справа сегодня)
- **Скриншот:** [shots/23_001_visual_pc_en_sell.jpg](../../latest/shots/23_001_visual_pc_en_sell.jpg)

### 20. Страница сильно изменилась со вчера (телефон) — так задумано? 🆕
- **Где:** https://solid-sound.net/en/sell/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/
- **Ожидалось:** Изменения только те, что делали
- **На деле:** Изменилось 13% картинки, высота 63% (слева вчера, справа сегодня)
- **Скриншот:** [shots/23_002_visual_phone_en_sell.jpg](../../latest/shots/23_002_visual_phone_en_sell.jpg)

## ✅ Исправлено с прошлой проверки (3)

- ↩ вернулся после исправления: Ошибка в коде страницы (JavaScript)
- ↩ вернулся после исправления: Tab попадает на невидимые элементы
- ↩ вернулся после исправления: Не видно, где фокус клавиатуры (нет рамки)

## Не удалось проверить (1)

- Сценарий «Корзина» прервался: page.$: Execution context was destroyed, most likely because of a navigation

