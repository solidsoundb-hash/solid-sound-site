# Автотестировщик — отчёт 2026-11-30 15:54 UTC (полная проверка)

Проверено: страниц 90, кнопок 588, кнопок звука 54, файлов звука 27, ссылок 600. Время: 79 мин.
Переводы не проверялись (владелец 17.11: сначала сайт на английском) — пропущено замечаний: 46.
Найдено: 🔴 Критично 0 · 🟠 Важно 18 · 🟡 Мелочь 0 · ⚪ Проверить глазами 1 · новых 12 · исправлено с прошлого раза 6

Для Claude: каждый пункт — задача. Исправить → выложить → бот перепроверит сам. Пункты «Проверить глазами» — возможные ложные срабатывания, решать по скриншоту.

## 🟠 Важно (18)

### 1. Кнопки/ссылки слишком маленькие для пальца (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/, https://solid-sound.net/en/all-products/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/forum/, https://solid-sound.net/en/creator-terms/, https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ и ещё 13 (телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (телефон) 2) Где: input 18×18
- **Ожидалось:** Увеличить зону нажатия (padding).
- **На деле:** Почему важно: Промахиваются и жмут соседнюю кнопку. Норма — 44×44 px (Apple), 48 px (Google).
- **Скриншот:** [shots/003.jpg](../../latest/shots/003.jpg)

### 2. Одинаковые id у разных элементов (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/, https://solid-sound.net/en/all-products/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/, https://solid-sound.net/en/music/, https://solid-sound.net/en/free-demo-feedback/ и ещё 9 (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (компьютер) 2) Где: top-q
- **Ожидалось:** Уникальные id.
- **На деле:** Почему важно: Кнопки, якоря и подписи полей начинают работать не с тем элементом.
- **Скриншот:** [shots/002.jpg](../../latest/shots/002.jpg)

### 3. Скрипты в <head> без defer/async — тормозят показ страницы (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/forum/, https://solid-sound.net/forum/, https://solid-sound.net/en/my-account/edit-account/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ (компьютер) 2) Где: https://solid-sound.net/wp-content/uploads/wpforo/assets/phrases.js,qver=3.2.2.56ca56b977786945ca64b6e0e5548eed.pagespeed.ce.VspWuXd4aU.js
- **Ожидалось:** defer (правило проекта в CLAUDE.md).
- **На деле:** Почему важно: Браузер ждёт скачивания скрипта, страница белая.
- **Скриншот:** [shots/008.jpg](../../latest/shots/008.jpg)

### 4. Ссылка-пустышка: href="#" или пусто, ничего не происходит (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/forum/, https://solid-sound.net/forum/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ (компьютер) 2) Где: a «Forums»
- **Ожидалось:** Настоящий адрес или кнопка с действием.
- **На деле:** Почему важно: Человек нажимает — и ничего.
- **Скриншот:** [shots/009.jpg](../../latest/shots/009.jpg)

### 5. Слишком мелкий текст на телефоне (меньше 12 px) (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/prices/, https://solid-sound.net/en/sell/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/prices/ (телефон) 2) Где: div.absolute.top-0 «POPULAR» 10px
- **Ожидалось:** Минимум 12–13 px для подписей, 15–16 для текста.
- **На деле:** Почему важно: Нечитаемо без увеличения.
- **Скриншот:** [shots/013.jpg](../../latest/shots/013.jpg)

### 6. Текст плохо читается: слишком бледный на фоне (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/free-demo-feedback/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ (компьютер) 2) Где: a.btn «GET A FREE DEMO FEEDBACK» 1.2:1
- **Ожидалось:** Контраст не ниже 4.5:1 (мелкий текст).
- **На деле:** Почему важно: На телефоне на улице такой текст не видно.
- **Скриншот:** [shots/012.jpg](../../latest/shots/012.jpg)

### 7. ↩ вернулся после исправления: Меню на UA (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/ua/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/ua/
- **Ожидалось:** Все пункты меню на UA
- **На деле:** На английском: Products, All products, Services and Prices, Mixing and Mastering Calculator, Mastering Album Calculator, Get your set heard, Examples, How it works, Forum, Why Solid Sound, Common Questions, Contact Us, Terms of Sale, Refund Policy, License Agreement, Legal Notice, Sell
- **Скриншот:** [shots/018.jpg](../../latest/shots/018.jpg)

### 8. ↩ вернулся после исправления: Меню на UA (телефон) частично не переведено 🆕
- **Где:** https://solid-sound.net/ua/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/ua/
- **Ожидалось:** Все пункты меню на UA
- **На деле:** На английском: Shop, Studio, Sell, Saved
- **Скриншот:** [shots/019.jpg](../../latest/shots/019.jpg)

### 9. ↩ вернулся после исправления: Меню на DE (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/de/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/de/
- **Ожидалось:** Все пункты меню на DE
- **На деле:** На английском: Products, All products, Templates, Presets, Services and Prices, Mixing and Mastering Calculator, Mastering Album Calculator, Get your set heard, Examples, How it works, Forum, Why Solid Sound, Common Questions, Contact Us, Terms of Sale, Refund Policy, License Agreement, Legal Notice, Sell
- **Скриншот:** [shots/021.jpg](../../latest/shots/021.jpg)

### 10. ↩ вернулся после исправления: Меню на DE (телефон) частично не переведено 🆕
- **Где:** https://solid-sound.net/de/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/de/
- **Ожидалось:** Все пункты меню на DE
- **На деле:** На английском: Shop, Studio, Sell, Saved
- **Скриншот:** [shots/022.jpg](../../latest/shots/022.jpg)

### 11. ↩ вернулся после исправления: Меню на FR (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/fr/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/fr/
- **Ожидалось:** Все пункты меню на FR
- **На деле:** На английском: Products, All products, Templates, Presets, Services, Services and Prices, Mixing and Mastering Calculator, Mastering Album Calculator, Get your set heard, Examples, How it works, Forum, Why Solid Sound, Common Questions, Contact Us, Terms of Sale, Refund Policy, License Agreement, Legal Notice, Sell
- **Скриншот:** [shots/024.jpg](../../latest/shots/024.jpg)

### 12. ↩ вернулся после исправления: Меню на FR (телефон) частично не переведено 🆕
- **Где:** https://solid-sound.net/fr/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/fr/
- **Ожидалось:** Все пункты меню на FR
- **На деле:** На английском: Shop, Studio, Sell, Saved
- **Скриншот:** [shots/025.jpg](../../latest/shots/025.jpg)

### 13. ↩ вернулся после исправления: Меню на PT (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/pt/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/pt/
- **Ожидалось:** Все пункты меню на PT
- **На деле:** На английском: Products, All products, Templates, Presets, Services and Prices, Mixing and Mastering Calculator, Mastering Album Calculator, Get your set heard, Examples, How it works, Forum, Why Solid Sound, Common Questions, Contact Us, Terms of Sale, Refund Policy, License Agreement, Legal Notice, Sell
- **Скриншот:** [shots/027.jpg](../../latest/shots/027.jpg)

### 14. ↩ вернулся после исправления: Меню на PT (телефон) частично не переведено 🆕
- **Где:** https://solid-sound.net/pt/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/pt/
- **Ожидалось:** Все пункты меню на PT
- **На деле:** На английском: Shop, Studio, Sell, Saved
- **Скриншот:** [shots/028.jpg](../../latest/shots/028.jpg)

### 15. ↩ вернулся после исправления: Меню на ES (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/es/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/es/
- **Ожидалось:** Все пункты меню на ES
- **На деле:** На английском: Home, Products, All products, Templates, Presets, Music, Services, Services and Prices, Mixing and Mastering Calculator, Mastering Album Calculator, Get your set heard, Examples, Reviews, How it works, Forum, Why Solid Sound, Common Questions, Contact Us, Terms of Sale, Refund Policy, License Agreement, Privacy Policy, Legal Notice, Sell
- **Скриншот:** [shots/030.jpg](../../latest/shots/030.jpg)

### 16. ↩ вернулся после исправления: Меню на ES (телефон) частично не переведено 🆕
- **Где:** https://solid-sound.net/es/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/es/
- **Ожидалось:** Все пункты меню на ES
- **На деле:** На английском: Home, Shop, Studio, Sell, Saved
- **Скриншот:** [shots/031.jpg](../../latest/shots/031.jpg)

### 17. ↩ вернулся после исправления: Меню на IT (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/it/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/it/
- **Ожидалось:** Все пункты меню на IT
- **На деле:** На английском: Home, Products, All products, Templates, Presets, Music, Services, Services and Prices, Mixing and Mastering Calculator, Mastering Album Calculator, Get your set heard, Examples, Reviews, How it works, Forum, Why Solid Sound, Common Questions, Contact Us, Terms of Sale, Refund Policy, License Agreement, Privacy Policy, Legal Notice, Sell
- **Скриншот:** [shots/033.jpg](../../latest/shots/033.jpg)

### 18. ↩ вернулся после исправления: Меню на IT (телефон) частично не переведено 🆕
- **Где:** https://solid-sound.net/it/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/it/
- **Ожидалось:** Все пункты меню на IT
- **На деле:** На английском: Home, Shop, Studio, Sell, Saved
- **Скриншот:** [shots/034.jpg](../../latest/shots/034.jpg)

## ⚪ Проверить глазами (1)

### 19. Страница весит больше 3 МБ
- **Где:** https://solid-sound.net/en/my-account/edit-account/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/my-account/edit-account/ (компьютер)
- **Ожидалось:** Смотреть, что самое тяжёлое.
- **На деле:** Скачано 3.1 МБ. Почему важно: На 3G/4G в дороге — долго и дорого.
- **Скриншот:** [shots/035.jpg](../../latest/shots/035.jpg)

## 🔇 Не показано — робот помнит, что это не баг или отложено (16)

Память: `qa/learned.json` (как пополнять — `docs/bots.md`).

- Круглая кнопка-значок «Questions? Ask here» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «+» — нужна ли квадратная со скруглёнными углами? — отложено до 2026-12-07 («проверить глазами» 16 проверок подряд — робот отложил сам)
- Кнопка «Watch video» скруглена не так, как остальные — отложено до 2026-12-07 («проверить глазами» 14 проверок подряд — робот отложил сам)
- Слишком много элементов на странице (>3000) — отложено до 2026-12-07 («проверить глазами» 14 проверок подряд — робот отложил сам)
- Круглая кнопка-значок «Watch video» — нужна ли квадратная со скруглёнными углами? — отложено до 2026-12-07 («проверить глазами» 14 проверок подряд — робот отложил сам)
- Круглая кнопка-значок «❮» — нужна ли квадратная со скруглёнными углами? — не баг: стрелки листания отзывов — круглые по дизайну
- Круглая кнопка-значок «❯» — нужна ли квадратная со скруглёнными углами? — не баг: стрелки листания отзывов — круглые по дизайну
- Кнопка «Marco L.» скруглена не так, как остальные — не баг: это аватарки авторов отзывов, а не кнопки
- Кнопка «Hector M.» скруглена не так, как остальные — не баг: это аватарки авторов отзывов, а не кнопки
- Товар за $0 / €0 виден покупателям (не бесплатный пакет) — не баг: /sell/: «€0 to list your products» — условие для авторов (бесплатно выставить товар), а не товар за €0
- Круглая кнопка-значок «Є питання? Пишіть» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «Fragen? Hier fragen» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «Une question ? Demande ici» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «Dúvidas? Pergunte aqui» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «¿Dudas? Pregunta aquí» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «Domande? Chiedi qui» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)

## ✅ Исправлено с прошлой проверки (6)

- Битая ссылка: /en/community/main-forum/ideas-suggestions/ (код 404)
- Превью «01-Before.mp3» начинается с тишины (4.4 с)
- Не видно, где фокус клавиатуры (нет рамки)
- Не видно, где фокус клавиатуры (нет рамки)
- Tab попадает на невидимые элементы
- Не видно, где фокус клавиатуры (нет рамки)

