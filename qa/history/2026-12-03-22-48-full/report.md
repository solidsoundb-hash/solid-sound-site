# Автотестировщик — отчёт 2026-12-03 22:48 UTC (полная проверка)

Проверено: страниц 98, кнопок 554, кнопок звука 54, файлов звука 35, ссылок 1110, роботов 23, плюс-проверок (Safari/Firefox, клавиатура, хаос, вчера↔сегодня, экраны) 106. Время: 56 мин.
Переводы не проверялись (владелец 17.11: сначала сайт на английском) — пропущено замечаний: 48.
Найдено: 🔴 Критично 5 · 🟠 Важно 37 · 🟡 Мелочь 7 · ⚪ Проверить глазами 2 · новых 36 · исправлено с прошлого раза 0

Для Claude: каждый пункт — задача. Исправить → выложить → бот перепроверит сам. Пункты «Проверить глазами» — возможные ложные срабатывания, решать по скриншоту.

## 🔴 Критично (5)

### 1. Страница /en/wiki/audio-interface-for-vocals/ не открывается (код 500) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Ожидалось:** Страница открывается
- **На деле:** Сервер ответил ошибкой 500
- **Скриншот:** [shots/16_007.jpg](../../latest/shots/16_007.jpg)

### 2. Страница /en/cancel-order/ не открывается (код 500) 🆕
- **Где:** https://solid-sound.net/en/cancel-order/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/cancel-order/
- **Ожидалось:** Страница открывается
- **На деле:** Сервер ответил ошибкой 500
- **Скриншот:** [shots/16_011.jpg](../../latest/shots/16_011.jpg)

### 3. Страница /en/free/ не открывается (код 500) 🆕
- **Где:** https://solid-sound.net/en/free/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/
- **Ожидалось:** Страница открывается
- **На деле:** Сервер ответил ошибкой 500
- **Скриншот:** [shots/17_006.jpg](../../latest/shots/17_006.jpg)

### 4. Страница /en/wiki/closed-back-headphones-for-recording/ не открывается (код 500) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Ожидалось:** Страница открывается
- **На деле:** Сервер ответил ошибкой 500
- **Скриншот:** [shots/17_010.jpg](../../latest/shots/17_010.jpg)

### 5. Страница /en/wiki/how-much-does-mixing-and-mastering-cost/ не открывается (код 500) 🆕
- **Где:** https://solid-sound.net/en/wiki/how-much-does-mixing-and-mastering-cost/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-much-does-mixing-and-mastering-cost/
- **Ожидалось:** Страница открывается
- **На деле:** Сервер ответил ошибкой 500
- **Скриншот:** [shots/17_011.jpg](../../latest/shots/17_011.jpg)

## 🟠 Важно (37)

### 6. Кнопки/ссылки слишком маленькие для пальца (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/sitemap/, https://solid-sound.net/en/forum/, https://solid-sound.net/en/wiki/record-clean-vocals-at-home/, https://solid-sound.net/en/sell/, https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ и ещё 6 (телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (телефон) 2) Где: a «Pitch» 46×23; a «Mutualism» 96×23; a «Intricate» 77×23; a «Infinity» 65×23; a «Kratos» 60×23
- **Ожидалось:** Увеличить зону нажатия (padding).
- **На деле:** Почему важно: Промахиваются и жмут соседнюю кнопку. Норма — 44×44 px (Apple), 48 px (Google).
- **Скриншот:** [shots/10_007.jpg](../../latest/shots/10_007.jpg)

### 7. Одинаковые id у разных элементов (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/music/, https://solid-sound.net/en/free-demo-feedback/, https://solid-sound.net/en/sell/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/ и ещё 2 (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (компьютер) 2) Где: templates
- **Ожидалось:** Уникальные id.
- **На деле:** Почему важно: Кнопки, якоря и подписи полей начинают работать не с тем элементом.
- **Скриншот:** [shots/10_005.jpg](../../latest/shots/10_005.jpg)

### 8. Скрипты в <head> без defer/async — тормозят показ страницы (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/forum/, https://solid-sound.net/forum/, https://solid-sound.net/en/my-account/edit-account/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ (компьютер) 2) Где: https://solid-sound.net/wp-content/uploads/wpforo/assets/phrases.js,qver=3.2.2.56ca56b977786945ca64b6e0e5548eed.pagespeed.ce.VspWuXd4aU.js
- **Ожидалось:** defer (правило проекта в CLAUDE.md).
- **На деле:** Почему важно: Браузер ждёт скачивания скрипта, страница белая.
- **Скриншот:** [shots/11_003.jpg](../../latest/shots/11_003.jpg)

### 9. Ссылка-пустышка: href="#" или пусто, ничего не происходит (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/forum/, https://solid-sound.net/forum/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ (компьютер) 2) Где: a «Forums»
- **Ожидалось:** Настоящий адрес или кнопка с действием.
- **На деле:** Почему важно: Человек нажимает — и ничего.
- **Скриншот:** [shots/11_004.jpg](../../latest/shots/11_004.jpg)

### 10. Слишком мелкий текст на телефоне (меньше 12 px) (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/prices/, https://solid-sound.net/en/sell/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/prices/ (телефон) 2) Где: div.absolute.top-0 «POPULAR» 10px
- **Ожидалось:** Минимум 12–13 px для подписей, 15–16 для текста.
- **На деле:** Почему важно: Нечитаемо без увеличения.
- **Скриншот:** [shots/13_003.jpg](../../latest/shots/13_003.jpg)

### 11. Текст плохо читается: слишком бледный на фоне (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/free-demo-feedback/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ (компьютер) 2) Где: a.btn «GET A FREE DEMO FEEDBACK» 1.2:1
- **Ожидалось:** Контраст не ниже 4.5:1 (мелкий текст).
- **На деле:** Почему важно: На телефоне на улице такой текст не видно.
- **Скриншот:** [shots/12_005.jpg](../../latest/shots/12_005.jpg)

### 12. Акция/таймер уже закончились, а на сайте ещё висят
- **Где:** https://solid-sound.net/en/, https://solid-sound.net/en/all-products/, https://solid-sound.net/en/music/, https://solid-sound.net/en/data-deletion/, https://solid-sound.net/en/sitemap/, https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/ и ещё 39 (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (компьютер)
- **Ожидалось:** Убирать баннеры по дате автоматически.
- **На деле:** Black Month −50% закончилась 2026-11-30, но текст на странице есть. Почему важно: Обещание скидки, которой нет, — жалобы, возвраты, в ЕС это нарушение закона о защите потребителей.
- **Скриншот:** [shots/10_002.jpg](../../latest/shots/10_002.jpg)

### 13. Ошибка скрипта в Firefox ПК: «[JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain»
- **Где:** https://solid-sound.net/en/ (Firefox ПК)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (Firefox ПК)
- **Ожидалось:** Без ошибок скриптов
- **На деле:** [JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain." {file: "https://solid-sound.net/en/" line: 0}]
- **Скриншот:** [shots/21_012_firefox_en_.jpg](../../latest/shots/21_012_firefox_en_.jpg)

### 14. Ошибка скрипта в Safari iPhone: «ResizeObserver loop completed with undelivered notifications.»
- **Где:** https://solid-sound.net/en/ (Safari iPhone)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (Safari iPhone)
- **Ожидалось:** Без ошибок скриптов
- **На деле:** ResizeObserver loop completed with undelivered notifications.
- **Скриншот:** [shots/21_001_webkit_en_.jpg](../../latest/shots/21_001_webkit_en_.jpg)

### 15. Нет заголовка страницы (title) или он слишком длинный/короткий 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/, https://solid-sound.net/en/cancel-order/, https://solid-sound.net/en/free/, https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/, https://solid-sound.net/en/wiki/how-much-does-mixing-and-mastering-cost/ (телефон, компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Ожидалось:** title 15–65 символов, свой у каждой страницы.
- **На деле:** Сейчас: «Database Error» (14 симв.). Почему важно: Заголовок — первая строка в выдаче Google. Пустой/обрезанный = меньше кликов.
- **Скриншот:** [shots/16_008.jpg](../../latest/shots/16_008.jpg)

### 16. Битая ссылка: /en/wiki/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/wiki/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/wiki/balanced-vs-unbalanced-cables/, /en/about/

### 17. Битая ссылка: /en/forum/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/forum/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/wiki/balanced-vs-unbalanced-cables/, /en/about/

### 18. Битая ссылка: /en/why-solid-sound/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/why-solid-sound/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/wiki/balanced-vs-unbalanced-cables/, /en/about/

### 19. Битая ссылка: /contacts (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /contacts
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/wiki/balanced-vs-unbalanced-cables/, /en/about/

### 20. Битая ссылка: /en/terms/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/terms/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/wiki/balanced-vs-unbalanced-cables/, /en/about/

### 21. Битая ссылка: /refund_returns/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /refund_returns/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/wiki/balanced-vs-unbalanced-cables/, /en/about/

### 22. Битая ссылка: /license/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /license/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/wiki/balanced-vs-unbalanced-cables/, /en/about/

### 23. Битая ссылка: /privacy-policy/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /privacy-policy/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/wiki/balanced-vs-unbalanced-cables/, /en/about/

### 24. Битая ссылка: /en/legal-notice/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/legal-notice/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/wiki/balanced-vs-unbalanced-cables/, /en/about/

### 25. Битая ссылка: /en/free/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/free/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/wiki/balanced-vs-unbalanced-cables/, /en/about/

### 26. Битая ссылка: /de/faq/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /de/faq/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/

### 27. Битая ссылка: /fr/faq/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /fr/faq/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/

### 28. Битая ссылка: /es/faq/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /es/faq/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/

### 29. Битая ссылка: /ua/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /ua/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/about/

### 30. Битая ссылка: /pt/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /pt/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/about/

### 31. Битая ссылка: /it/ (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /it/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/, /en/sell/, /en/about/

### 32. Битая ссылка: /en/faq/?currency=USD (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/faq/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/

### 33. Битая ссылка: /en/faq/?currency=EUR (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/faq/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/

### 34. Битая ссылка: /en/faq/?currency=GBP (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/faq/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/

### 35. Битая ссылка: /en/faq/?currency=CAD (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/faq/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/

### 36. Битая ссылка: /en/faq/?currency=AUD (код 500) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/faq/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 500. Ссылка есть на страницах: /en/faq/

### 37. Не загружается файл или ресурс на странице 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Ожидалось:** Все файлы загружаются
- **На деле:** 500 /en/wiki/audio-interface-for-vocals/

### 38. Не загружается файл или ресурс на странице 🆕
- **Где:** https://solid-sound.net/en/cancel-order/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/cancel-order/
- **Ожидалось:** Все файлы загружаются
- **На деле:** 500 /en/cancel-order/

### 39. Не загружается файл или ресурс на странице 🆕
- **Где:** https://solid-sound.net/en/free/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/
- **Ожидалось:** Все файлы загружаются
- **На деле:** 500 /en/free/

### 40. Не загружается файл или ресурс на странице 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Ожидалось:** Все файлы загружаются
- **На деле:** 500 /en/wiki/closed-back-headphones-for-recording/

### 41. Не загружается файл или ресурс на странице 🆕
- **Где:** https://solid-sound.net/en/wiki/how-much-does-mixing-and-mastering-cost/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-much-does-mixing-and-mastering-cost/
- **Ожидалось:** Все файлы загружаются
- **На деле:** 500 /en/wiki/how-much-does-mixing-and-mastering-cost/

### 42. Ошибка скрипта в компьютер: «Failed to execute 'define' on 'CustomElementRegistry': the name "wc-or» 🆕
- **Где:** https://solid-sound.net/en/studio-calculator/ (компьютер)
- **Шаги:** 1) Нажать label «Music» 2) Нажать button «Queue» 3) Нажать button «Queue» 4) Esc 5) Нажать button «Previous» 6) Нажать button «Queue» 7) Прокрутить вниз 8) Нажать button «Find»
- **Ожидалось:** Без ошибок скриптов
- **На деле:** Failed to execute 'define' on 'CustomElementRegistry': the name "wc-order-attribution-inputs" has already been used with this registry
- **Скриншот:** [shots/22_009_monkey_en_studio_calculator_.jpg](../../latest/shots/22_009_monkey_en_studio_calculator_.jpg)

## 🟡 Мелочь (7)

### 43. Превью «01-Before.mp3» начинается с тишины (4.4 с)
- **Где:** https://solid-sound.net/en/all-products/ (звук)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ 2) Нажать ▶ у трека «01-Before.mp3»
- **Ожидалось:** Музыка с первой секунды — покупатель слушает 2–3 секунды
- **На деле:** Первые 4.4 с тишина

### 44. Не видно, где фокус клавиатуры (нет рамки)
- **Где:** https://solid-sound.net/en/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «BPM»; input «on»
- **Скриншот:** [shots/22_001_keys_en_.jpg](../../latest/shots/22_001_keys_en_.jpg)

### 45. Не видно, где фокус клавиатуры (нет рамки)
- **Где:** https://solid-sound.net/en/studio-calculator/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/studio-calculator/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «12»; input «on»
- **Скриншот:** [shots/22_005_keys_en_studio_calculator_.jpg](../../latest/shots/22_005_keys_en_studio_calculator_.jpg)

### 46. Tab попадает на невидимые элементы
- **Где:** https://solid-sound.net/en/sell/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажимать Tab
- **Ожидалось:** Фокус только на видимых кнопках
- **На деле:** input «wcfmvm_custom_infos[what-do-yo»
- **Скриншот:** [shots/22_007_keys_en_sell_.jpg](../../latest/shots/22_007_keys_en_sell_.jpg)

### 47. Не видно, где фокус клавиатуры (нет рамки)
- **Где:** https://solid-sound.net/en/sell/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «first_name»; input «last_name»; input «user_email»; input «store_name»
- **Скриншот:** [shots/22_007_keys_en_sell_.jpg](../../latest/shots/22_007_keys_en_sell_.jpg)

### 48. Нет описания страницы (meta description) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/, https://solid-sound.net/en/cancel-order/, https://solid-sound.net/en/free/, https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/, https://solid-sound.net/en/wiki/how-much-does-mixing-and-mastering-cost/ (телефон, компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Ожидалось:** Описание 70–160 символов.
- **На деле:** Описания нет. Почему важно: Google сам вырезает кусок текста — часто неудачный.
- **Скриншот:** [shots/16_009.jpg](../../latest/shots/16_009.jpg)

### 49. Нет картинки/заголовка для превью в соцсетях (og:image, og:title) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/, https://solid-sound.net/en/cancel-order/, https://solid-sound.net/en/free/, https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/, https://solid-sound.net/en/wiki/how-much-does-mixing-and-mastering-cost/ (телефон, компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Ожидалось:** og:title + og:image 1200×630.
- **На деле:** og:title: нет, og:image: нет. Почему важно: Ссылка в Telegram/Facebook/Instagram без картинки — по ней почти не кликают.
- **Скриншот:** [shots/16_010.jpg](../../latest/shots/16_010.jpg)

## ⚪ Проверить глазами (2)

### 50. Страница весит больше 3 МБ
- **Где:** https://solid-sound.net/en/my-account/edit-account/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/my-account/edit-account/ (компьютер)
- **Ожидалось:** Смотреть, что самое тяжёлое.
- **На деле:** Скачано 3.1 МБ. Почему важно: На 3G/4G в дороге — долго и дорого.
- **Скриншот:** [shots/19_005.jpg](../../latest/shots/19_005.jpg)

### 51. Пункт меню «All guides» открывает страницу «wiki» — та ли это страница? 🆕
- **Где:** https://solid-sound.net/en/
- **Шаги:** 1) Открыть главную 2) Нажать в меню «All guides»
- **Ожидалось:** Страница про «All guides»
- **На деле:** Открывается /en/wiki/

## Не удалось проверить (1)

- Сценарий «Корзина» прервался: page.$: Execution context was destroyed, most likely because of a navigation

