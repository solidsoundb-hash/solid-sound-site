# Автотестировщик — отчёт 2026-12-23 06:04 UTC (полная проверка)

Проверено: страниц 114, кнопок 1128, кнопок звука 106, файлов звука 35, ссылок 457. Время: 115 мин.
Переводы не проверялись (владелец 17.11: сначала сайт на английском) — пропущено замечаний: 24.
Найдено: 🔴 Критично 0 · 🟠 Важно 6 · 🟡 Мелочь 8 · ⚪ Проверить глазами 1 · новых 7 · исправлено с прошлого раза 8

Для Claude: каждый пункт — задача. Исправить → выложить → бот перепроверит сам. Пункты «Проверить глазами» — возможные ложные срабатывания, решать по скриншоту.

## 🟠 Важно (6)

### 1. Кнопки/ссылки слишком маленькие для пальца (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/forum/, https://solid-sound.net/en/wiki/record-clean-vocals-at-home/, https://solid-sound.net/product/protos/, https://solid-sound.net/product/kratos/, https://solid-sound.net/product/infinity/ и ещё 6 (телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (телефон) 2) Где: button «Product 1» 24×8; button «Product 2» 8×8; button «Product 3» 8×8; button «Product 4» 8×8; button «Product 5» 8×8
- **Ожидалось:** Увеличить зону нажатия (padding).
- **На деле:** Почему важно: Промахиваются и жмут соседнюю кнопку. Норма — 44×44 px (Apple), 48 px (Google).
- **Скриншот:** [shots/006.jpg](../../latest/shots/006.jpg)

### 2. Одинаковые id у разных элементов (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/, https://solid-sound.net/en/music/, https://solid-sound.net/en/free-demo-feedback/, https://solid-sound.net/en/sell/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (компьютер) 2) Где: templates
- **Ожидалось:** Уникальные id.
- **На деле:** Почему важно: Кнопки, якоря и подписи полей начинают работать не с тем элементом.
- **Скриншот:** [shots/004.jpg](../../latest/shots/004.jpg)

### 3. После нажатия «Wiki» — ошибка в коде 🆕
- **Где:** https://solid-sound.net/en/terms/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/terms/ 2) Нажать «Wiki»
- **Ожидалось:** Без ошибок
- **На деле:** Failed to execute 'define' on 'CustomElementRegistry': the name "wc-order-attribution-inputs" has already been used with this registry
- **Скриншот:** [shots/016.jpg](../../latest/shots/016.jpg)

### 4. ↩ вернулся после исправления: Меню на FR (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/fr/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/fr/
- **Ожидалось:** Все пункты меню на FR
- **На деле:** На английском: Services
- **Скриншот:** [shots/025.jpg](../../latest/shots/025.jpg)

### 5. ↩ вернулся после исправления: Меню на ES (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/es/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/es/
- **Ожидалось:** Все пункты меню на ES
- **На деле:** На английском: Contact Us
- **Скриншот:** [shots/028.jpg](../../latest/shots/028.jpg)

### 6. ↩ вернулся после исправления: Меню на IT (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/it/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/it/
- **Ожидалось:** Все пункты меню на IT
- **На деле:** На английском: Contact Us
- **Скриншот:** [shots/030.jpg](../../latest/shots/030.jpg)

## 🟡 Мелочь (8)

### 7. Кнопка «Play demo» круглая («таблетка»), а не в стиле сайта
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/, https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/, https://solid-sound.net/en/wiki/audio-interface-for-vocals/, https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/, https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/, https://solid-sound.net/en/wiki/how-to-promote-yourself-as-a-dj/ и ещё 10 (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Найти кнопку «Play demo»
- **Ожидалось:** Прямоугольная кнопка со скруглёнными углами 8–12px, как остальные кнопки сайта
- **На деле:** Углы скруглены полностью (радиус 999px при высоте 44px)
- **Скриншот:** [shots/015.jpg](../../latest/shots/015.jpg)

### 8. Картинки без размеров — страница «прыгает» при загрузке
- **Где:** https://solid-sound.net/product/protos/, https://solid-sound.net/product/kratos/, https://solid-sound.net/product/infinity/, https://solid-sound.net/product/intricate/, https://solid-sound.net/product/mutualism/, https://solid-sound.net/product/pitch/ и ещё 2 (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/product/protos/ (компьютер) 2) Где: hqdefault.jpg
- **Ожидалось:** width/height или aspect-ratio.
- **На деле:** Почему важно: Пока грузится картинка, текст и кнопки съезжают — промахи, плохая оценка Google (CLS).
- **Скриншот:** [shots/018.jpg](../../latest/shots/018.jpg)

### 9. Слишком мелкий текст на телефоне (меньше 12 px)
- **Где:** https://solid-sound.net/en/prices/, https://solid-sound.net/ua/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/prices/ (телефон) 2) Где: div.absolute.top-0 «POPULAR» 10px
- **Ожидалось:** Минимум 12–13 px для подписей, 15–16 для текста.
- **На деле:** Почему важно: Нечитаемо без увеличения.
- **Скриншот:** [shots/012.jpg](../../latest/shots/012.jpg)

### 10. Текст плохо читается: слишком бледный на фоне
- **Где:** https://solid-sound.net/en/free-demo-feedback/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ (компьютер) 2) Где: a.btn «GET A FREE DEMO FEEDBACK» 1.2:1
- **Ожидалось:** Контраст не ниже 4.5:1 (мелкий текст).
- **На деле:** Почему важно: На телефоне на улице такой текст не видно.
- **Скриншот:** [shots/010.jpg](../../latest/shots/010.jpg)

### 11. Кнопка «Listen · 5 min» круглая («таблетка»), а не в стиле сайта
- **Где:** https://solid-sound.net/en/wiki/compression-sidechain-explained/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/compression-sidechain-explained/ 2) Найти кнопку «Listen · 5 min»
- **Ожидалось:** Прямоугольная кнопка со скруглёнными углами 8–12px, как остальные кнопки сайта
- **На деле:** Углы скруглены полностью (радиус 999px при высоте 47px)
- **Скриншот:** [shots/017.jpg](../../latest/shots/017.jpg)

### 12. Очень тяжёлая картинка (больше 400 КБ) 🆕
- **Где:** https://solid-sound.net/product/melodic-techno-presets/, https://solid-sound.net/product/time-goes-fast-documentary-piano/, https://solid-sound.net/product/techno-christmas-synthwave/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/product/melodic-techno-presets/ (компьютер) 2) Где: https://solid-sound.net/wp-content/uploads/x64d92b5c939ce.png.pagespeed.ic.LNls-UyLeC.png 405 КБ
- **Ожидалось:** WebP/AVIF, сжать, нужный размер.
- **На деле:** Почему важно: На мобильном интернете страница грузится секунды; Google ставит ниже.
- **Скриншот:** [shots/021.jpg](../../latest/shots/021.jpg)

### 13. Картинки без подписи (alt) 🆕
- **Где:** https://solid-sound.net/product/melodic-techno-presets/, https://solid-sound.net/product/time-goes-fast-documentary-piano/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/product/melodic-techno-presets/ (компьютер) 2) Где: x64d92b5c939ce.png.pagespeed.ic.LNls-UyLeC.png
- **Ожидалось:** alt с названием товара/смыслом.
- **На деле:** Почему важно: Google Картинки не понимают картинку; незрячий покупатель слышит «изображение».
- **Скриншот:** [shots/020.jpg](../../latest/shots/020.jpg)

### 14. Картинка загружается намного больше, чем показывается 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ (компьютер) 2) Где: P1_3.jpg 1080px → 218px
- **Ожидалось:** srcset / миниатюра нужного размера.
- **На деле:** Почему важно: Лишние мегабайты на каждой загрузке.
- **Скриншот:** [shots/011.jpg](../../latest/shots/011.jpg)

## ⚪ Проверить глазами (1)

### 15. Страница весит больше 3 МБ
- **Где:** https://solid-sound.net/product/protos/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/product/protos/ (компьютер)
- **Ожидалось:** Смотреть, что самое тяжёлое.
- **На деле:** Скачано 7.5 МБ. Почему важно: На 3G/4G в дороге — долго и дорого.
- **Скриншот:** [shots/019.jpg](../../latest/shots/019.jpg)

## 🔇 Не показано — робот помнит, что это не баг или отложено (15)

Память: `qa/learned.json` (как пополнять — `docs/bots.md`).

- Круглая кнопка-значок «Questions? Ask here» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «+» — нужна ли квадратная со скруглёнными углами? — отложено на 14 дней (повторяется 5 проверок подряд)
- Кнопка «Watch video» скруглена не так, как остальные — отложено на 14 дней (повторяется 5 проверок подряд)
- Слишком много элементов на странице (>3000) — отложено на 14 дней (повторяется 5 проверок подряд)
- Круглая кнопка-значок «Watch video» — нужна ли квадратная со скруглёнными углами? — отложено на 14 дней (повторяется 5 проверок подряд)
- Круглая кнопка-значок «❮» — нужна ли квадратная со скруглёнными углами? — не баг: стрелки листания отзывов — круглые по дизайну
- Круглая кнопка-значок «❯» — нужна ли квадратная со скруглёнными углами? — не баг: стрелки листания отзывов — круглые по дизайну
- Кнопка «Marco L.» скруглена не так, как остальные — не баг: это аватарки авторов отзывов, а не кнопки
- Кнопка «Hector M.» скруглена не так, как остальные — не баг: это аватарки авторов отзывов, а не кнопки
- Круглая кнопка-значок «Є питання? Пишіть» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «Fragen? Hier fragen» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «Une question ? Demande ici» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «Dúvidas? Pergunte aqui» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «¿Dudas? Pregunta aquí» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «Domande? Chiedi qui» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)

## ✅ Исправлено с прошлой проверки (8)

- Скрипты в <head> без defer/async — тормозят показ страницы (висит 16 проверок подряд)
- Ошибка скрипта в Safari iPhone: «ResizeObserver loop completed with undelivered notifications.»
- Ошибка скрипта в Firefox ПК: «[JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain»
- Превью «01-Before.mp3» начинается с тишины (4.4 с)
- Не видно, где фокус клавиатуры (нет рамки)
- Не видно, где фокус клавиатуры (нет рамки)
- Страница сильно изменилась со вчера (компьютер) — так задумано?
- Страница сильно изменилась со вчера (телефон) — так задумано?

## Не удалось проверить (12)

- Сценарий «Корзина» прервался: page.$: Execution context was destroyed, most likely because of a navigation
- /en/my-account/ (компьютер) — не хватило времени
- /en/my-account/orders/ (компьютер) — не хватило времени
- /en/my-account/edit-account/ (компьютер) — не хватило времени
- /en/my-account/ (телефон) — не хватило времени
- /en/my-account/orders/ (телефон) — не хватило времени
- /en/my-account/edit-account/ (телефон) — не хватило времени
- /en/store-manager/ (компьютер) — не хватило времени
- /en/store-manager/ (телефон) — не хватило времени
- Ссылки: проверено 457 из 600 — не хватило времени

