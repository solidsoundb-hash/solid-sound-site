# Автотестировщик — отчёт 2026-12-07 16:01 UTC (полная проверка)

Проверено: страниц 98, кнопок 710, кнопок звука 54, файлов звука 27, ссылок 600. Время: 88 мин.
Переводы не проверялись (владелец 17.11: сначала сайт на английском) — пропущено замечаний: 50.
Найдено: 🔴 Критично 0 · 🟠 Важно 392 · 🟡 Мелочь 0 · ⚪ Проверить глазами 4 · новых 386 · исправлено с прошлого раза 9

Для Claude: каждый пункт — задача. Исправить → выложить → бот перепроверит сам. Пункты «Проверить глазами» — возможные ложные срабатывания, решать по скриншоту.

## 🟠 Важно (392)

### 1. Кнопки/ссылки слишком маленькие для пальца (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/forum/, https://solid-sound.net/en/sell/, https://solid-sound.net/en/creator-terms/, https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ и ещё 7 (телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (телефон) 2) Где: a «Pitch» 46×23; a «Mutualism» 96×23; a «Intricate» 77×23; a «Infinity» 65×23; a «Kratos» 60×23
- **Ожидалось:** Увеличить зону нажатия (padding).
- **На деле:** Почему важно: Промахиваются и жмут соседнюю кнопку. Норма — 44×44 px (Apple), 48 px (Google).
- **Скриншот:** [shots/007.jpg](../../latest/shots/007.jpg)

### 2. Одинаковые id у разных элементов (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/, https://solid-sound.net/en/music/, https://solid-sound.net/en/free-demo-feedback/, https://solid-sound.net/en/sell/ и ещё 2 (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (компьютер) 2) Где: templates
- **Ожидалось:** Уникальные id.
- **На деле:** Почему важно: Кнопки, якоря и подписи полей начинают работать не с тем элементом.
- **Скриншот:** [shots/004.jpg](../../latest/shots/004.jpg)

### 3. Скрипты в <head> без defer/async — тормозят показ страницы (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/forum/, https://solid-sound.net/forum/, https://solid-sound.net/en/my-account/edit-account/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ (компьютер) 2) Где: https://solid-sound.net/wp-content/uploads/wpforo/assets/phrases.js,qver=3.2.2.56ca56b977786945ca64b6e0e5548eed.pagespeed.ce.VspWuXd4aU.js
- **Ожидалось:** defer (правило проекта в CLAUDE.md).
- **На деле:** Почему важно: Браузер ждёт скачивания скрипта, страница белая.
- **Скриншот:** [shots/009.jpg](../../latest/shots/009.jpg)

### 4. Ссылка-пустышка: href="#" или пусто, ничего не происходит (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/forum/, https://solid-sound.net/forum/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ (компьютер) 2) Где: a «Forums»
- **Ожидалось:** Настоящий адрес или кнопка с действием.
- **На деле:** Почему важно: Человек нажимает — и ничего.
- **Скриншот:** [shots/010.jpg](../../latest/shots/010.jpg)

### 5. Слишком мелкий текст на телефоне (меньше 12 px) (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/prices/, https://solid-sound.net/en/sell/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/prices/ (телефон) 2) Где: div.absolute.top-0 «POPULAR» 10px
- **Ожидалось:** Минимум 12–13 px для подписей, 15–16 для текста.
- **На деле:** Почему важно: Нечитаемо без увеличения.
- **Скриншот:** [shots/014.jpg](../../latest/shots/014.jpg)

### 6. Текст плохо читается: слишком бледный на фоне (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/free-demo-feedback/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ (компьютер) 2) Где: a.btn «GET A FREE DEMO FEEDBACK» 1.2:1
- **Ожидалось:** Контраст не ниже 4.5:1 (мелкий текст).
- **На деле:** Почему важно: На телефоне на улице такой текст не видно.
- **Скриншот:** [shots/013.jpg](../../latest/shots/013.jpg)

### 7. ↩ вернулся после исправления: Меню на UA (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/ua/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/ua/
- **Ожидалось:** Все пункты меню на UA
- **На деле:** На английском: Products, All products, Services and Prices, Mixing and Mastering Calculator, Mastering Album Calculator, Get your set heard, Examples, How it works, All guides, Recording, Studio Gear and Connections, Mixing and Mastering, Ableton Live, Promotion and DJ Gigs, Forum, Why Solid Sound, Common Questions, Contact Us, Terms of Sale, Refund Policy, License Agreement, Legal Notice, Sell
- **Скриншот:** [shots/019.jpg](../../latest/shots/019.jpg)

### 8. ↩ вернулся после исправления: Меню на UA (телефон) частично не переведено 🆕
- **Где:** https://solid-sound.net/ua/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/ua/
- **Ожидалось:** Все пункты меню на UA
- **На деле:** На английском: Shop, Studio, Sell, Saved
- **Скриншот:** [shots/020.jpg](../../latest/shots/020.jpg)

### 9. ↩ вернулся после исправления: Меню на DE (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/de/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/de/
- **Ожидалось:** Все пункты меню на DE
- **На деле:** На английском: Products, All products, Templates, Presets, Services and Prices, Mixing and Mastering Calculator, Mastering Album Calculator, Get your set heard, Examples, How it works, All guides, Recording, Studio Gear and Connections, Mixing and Mastering, Ableton Live, Promotion and DJ Gigs, Forum, Why Solid Sound, Common Questions, Contact Us, Terms of Sale, Refund Policy, License Agreement, Legal Notice, Sell
- **Скриншот:** [shots/022.jpg](../../latest/shots/022.jpg)

### 10. ↩ вернулся после исправления: Меню на DE (телефон) частично не переведено 🆕
- **Где:** https://solid-sound.net/de/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/de/
- **Ожидалось:** Все пункты меню на DE
- **На деле:** На английском: Shop, Studio, Sell, Saved
- **Скриншот:** [shots/023.jpg](../../latest/shots/023.jpg)

### 11. ↩ вернулся после исправления: Меню на FR (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/fr/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/fr/
- **Ожидалось:** Все пункты меню на FR
- **На деле:** На английском: Products, All products, Templates, Presets, Services, Services and Prices, Mixing and Mastering Calculator, Mastering Album Calculator, Get your set heard, Examples, How it works, All guides, Recording, Studio Gear and Connections, Mixing and Mastering, Ableton Live, Promotion and DJ Gigs, Forum, Why Solid Sound, Common Questions, Contact Us, Terms of Sale, Refund Policy, License Agreement, Legal Notice, Sell
- **Скриншот:** [shots/025.jpg](../../latest/shots/025.jpg)

### 12. ↩ вернулся после исправления: Меню на FR (телефон) частично не переведено 🆕
- **Где:** https://solid-sound.net/fr/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/fr/
- **Ожидалось:** Все пункты меню на FR
- **На деле:** На английском: Shop, Studio, Sell, Saved
- **Скриншот:** [shots/026.jpg](../../latest/shots/026.jpg)

### 13. ↩ вернулся после исправления: Меню на PT (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/pt/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/pt/
- **Ожидалось:** Все пункты меню на PT
- **На деле:** На английском: Products, All products, Templates, Presets, Services and Prices, Mixing and Mastering Calculator, Mastering Album Calculator, Get your set heard, Examples, How it works, All guides, Recording, Studio Gear and Connections, Mixing and Mastering, Ableton Live, Promotion and DJ Gigs, Forum, Why Solid Sound, Common Questions, Contact Us, Terms of Sale, Refund Policy, License Agreement, Legal Notice, Sell
- **Скриншот:** [shots/028.jpg](../../latest/shots/028.jpg)

### 14. ↩ вернулся после исправления: Меню на PT (телефон) частично не переведено 🆕
- **Где:** https://solid-sound.net/pt/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/pt/
- **Ожидалось:** Все пункты меню на PT
- **На деле:** На английском: Shop, Studio, Sell, Saved
- **Скриншот:** [shots/029.jpg](../../latest/shots/029.jpg)

### 15. ↩ вернулся после исправления: Меню на ES (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/es/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/es/
- **Ожидалось:** Все пункты меню на ES
- **На деле:** На английском: Home, Products, All products, Templates, Presets, Music, Services, Services and Prices, Mixing and Mastering Calculator, Mastering Album Calculator, Get your set heard, Examples, Reviews, How it works, All guides, Recording, Studio Gear and Connections, Mixing and Mastering, Ableton Live, Promotion and DJ Gigs, Forum, Why Solid Sound, Common Questions, Contact Us, Terms of Sale, Refund Policy, License Agreement, Privacy Policy, Legal Notice, Sell
- **Скриншот:** [shots/031.jpg](../../latest/shots/031.jpg)

### 16. ↩ вернулся после исправления: Меню на ES (телефон) частично не переведено 🆕
- **Где:** https://solid-sound.net/es/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/es/
- **Ожидалось:** Все пункты меню на ES
- **На деле:** На английском: Home, Shop, Studio, Sell, Saved
- **Скриншот:** [shots/032.jpg](../../latest/shots/032.jpg)

### 17. ↩ вернулся после исправления: Меню на IT (компьютер) частично не переведено 🆕
- **Где:** https://solid-sound.net/it/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/it/
- **Ожидалось:** Все пункты меню на IT
- **На деле:** На английском: Home, Products, All products, Templates, Presets, Music, Services, Services and Prices, Mixing and Mastering Calculator, Mastering Album Calculator, Get your set heard, Examples, Reviews, How it works, All guides, Recording, Studio Gear and Connections, Mixing and Mastering, Ableton Live, Promotion and DJ Gigs, Forum, Why Solid Sound, Common Questions, Contact Us, Terms of Sale, Refund Policy, License Agreement, Privacy Policy, Legal Notice, Sell
- **Скриншот:** [shots/034.jpg](../../latest/shots/034.jpg)

### 18. ↩ вернулся после исправления: Меню на IT (телефон) частично не переведено 🆕
- **Где:** https://solid-sound.net/it/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/it/
- **Ожидалось:** Все пункты меню на IT
- **На деле:** На английском: Home, Shop, Studio, Sell, Saved
- **Скриншот:** [shots/035.jpg](../../latest/shots/035.jpg)

### 19. Битая ссылка: /en/license/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/license/
- **Шаги:** 1) Открыть https://solid-sound.net/en/license/ 2) Нажать ссылку на /en/license/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/license/

### 20. Битая ссылка: /en/license/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/license/
- **Шаги:** 1) Открыть https://solid-sound.net/en/license/ 2) Нажать ссылку на /en/license/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/license/

### 21. Битая ссылка: /en/license/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/license/
- **Шаги:** 1) Открыть https://solid-sound.net/en/license/ 2) Нажать ссылку на /en/license/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/license/

### 22. Битая ссылка: /en/license/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/license/
- **Шаги:** 1) Открыть https://solid-sound.net/en/license/ 2) Нажать ссылку на /en/license/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/license/

### 23. Битая ссылка: /en/license/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/license/
- **Шаги:** 1) Открыть https://solid-sound.net/en/license/ 2) Нажать ссылку на /en/license/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/license/

### 24. Битая ссылка: /ua/kontakty/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /ua/kontakty/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 25. Битая ссылка: /de/kontakt/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /de/kontakt/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 26. Битая ссылка: /fr/contact/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /fr/contact/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 27. Битая ссылка: /pt/contactos/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /pt/contactos/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 28. Битая ссылка: /es/contacts-es/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /es/contacts-es/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 29. Битая ссылка: /it/contacts-it/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /it/contacts-it/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 30. Битая ссылка: /en/contacts/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 31. Битая ссылка: /en/contacts/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 32. Битая ссылка: /en/contacts/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 33. Битая ссылка: /en/contacts/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 34. Битая ссылка: /en/contacts/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 35. Битая ссылка: /en/contacts/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 36. Битая ссылка: /en/contacts/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 37. Битая ссылка: /en/contacts/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 38. Битая ссылка: /en/contacts/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 39. Битая ссылка: /en/contacts/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 40. Битая ссылка: /en/contacts/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 41. Битая ссылка: /en/contacts/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 42. Битая ссылка: /en/contacts/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 43. Битая ссылка: /en/contacts/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 44. Битая ссылка: /en/contacts/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 45. Битая ссылка: /en/contacts/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /en/contacts/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 46. Битая ссылка: /services-prices/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/contacts/
- **Шаги:** 1) Открыть https://solid-sound.net/en/contacts/ 2) Нажать ссылку на /services-prices/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/contacts/

### 47. ↩ вернулся после исправления: Битая ссылка: /de/faq/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /de/faq/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/faq/

### 48. ↩ вернулся после исправления: Битая ссылка: /fr/faq/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /fr/faq/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/faq/

### 49. ↩ вернулся после исправления: Битая ссылка: /es/faq/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /es/faq/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/faq/

### 50. ↩ вернулся после исправления: Битая ссылка: /en/faq/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/faq/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/faq/

### 51. ↩ вернулся после исправления: Битая ссылка: /en/faq/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/faq/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/faq/

### 52. ↩ вернулся после исправления: Битая ссылка: /en/faq/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/faq/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/faq/

### 53. ↩ вернулся после исправления: Битая ссылка: /en/faq/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/faq/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/faq/

### 54. ↩ вернулся после исправления: Битая ссылка: /en/faq/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/faq/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/faq/

### 55. Битая ссылка: /en/faq/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/faq/
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/ 2) Нажать ссылку на /en/faq/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/faq/

### 56. Битая ссылка: /ua/shablony/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /ua/shablony/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 57. Битая ссылка: /de/vorlagen/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /de/vorlagen/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 58. Битая ссылка: /fr/modeles/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /fr/modeles/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 59. Битая ссылка: /pt/modelos/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /pt/modelos/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 60. Битая ссылка: /es/templates-es/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /es/templates-es/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 61. Битая ссылка: /it/templates-it/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /it/templates-it/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 62. Битая ссылка: /en/templates/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 63. Битая ссылка: /en/templates/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 64. Битая ссылка: /en/templates/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 65. Битая ссылка: /en/templates/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 66. Битая ссылка: /en/templates/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 67. Битая ссылка: /en/templates/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 68. Битая ссылка: /en/templates/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 69. Битая ссылка: /en/templates/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 70. Битая ссылка: /en/templates/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 71. Битая ссылка: /en/templates/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 72. Битая ссылка: /en/templates/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 73. Битая ссылка: /en/templates/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 74. Битая ссылка: /en/templates/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 75. Битая ссылка: /en/templates/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 76. Битая ссылка: /en/templates/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 77. Битая ссылка: /en/templates/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/templates/
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/ 2) Нажать ссылку на /en/templates/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/templates/

### 78. Битая ссылка: /ua/presety/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /ua/presety/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 79. Битая ссылка: /de/voreinstellungen/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /de/voreinstellungen/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 80. Битая ссылка: /fr/prereglages/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /fr/prereglages/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 81. Битая ссылка: /pt/predefinicoes/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /pt/predefinicoes/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 82. Битая ссылка: /es/presets-es/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /es/presets-es/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 83. Битая ссылка: /it/presets-it/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /it/presets-it/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 84. Битая ссылка: /en/presets/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /en/presets/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 85. Битая ссылка: /en/presets/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /en/presets/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 86. Битая ссылка: /en/presets/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /en/presets/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 87. Битая ссылка: /en/presets/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /en/presets/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 88. Битая ссылка: /en/presets/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /en/presets/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 89. Битая ссылка: /en/presets/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /en/presets/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 90. Битая ссылка: /en/presets/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /en/presets/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 91. Битая ссылка: /en/presets/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /en/presets/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 92. Битая ссылка: /en/presets/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /en/presets/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 93. Битая ссылка: /en/presets/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /en/presets/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 94. Битая ссылка: /en/presets/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /en/presets/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 95. Битая ссылка: /en/presets/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/presets/
- **Шаги:** 1) Открыть https://solid-sound.net/en/presets/ 2) Нажать ссылку на /en/presets/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/presets/

### 96. Битая ссылка: /en/music/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 97. Битая ссылка: /en/music/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 98. Битая ссылка: /en/music/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 99. Битая ссылка: /en/music/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 100. Битая ссылка: /en/music/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 101. Битая ссылка: /en/music/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 102. Битая ссылка: /en/music/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 103. Битая ссылка: /en/music/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 104. Битая ссылка: /en/music/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 105. Битая ссылка: /en/music/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 106. Битая ссылка: /en/music/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 107. Битая ссылка: /en/music/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 108. Битая ссылка: /en/music/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/music/
- **Шаги:** 1) Открыть https://solid-sound.net/en/music/ 2) Нажать ссылку на /en/music/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/music/

### 109. Битая ссылка: /en/forum/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 110. Битая ссылка: /en/forum/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 111. Битая ссылка: /en/forum/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 112. Битая ссылка: /en/forum/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 113. Битая ссылка: /en/forum/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 114. Битая ссылка: /en/forum/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 115. Битая ссылка: /en/forum/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 116. Битая ссылка: /en/forum/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 117. Битая ссылка: /en/forum/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 118. Битая ссылка: /en/forum/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 119. Битая ссылка: /en/forum/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 120. Битая ссылка: /en/forum/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 121. Битая ссылка: /en/forum/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 122. Битая ссылка: /en/community/ableton-help/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/community/ableton-help/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/, /forum/

### 123. Битая ссылка: /en/community/sound-design-presets/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/community/sound-design-presets/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/, /forum/

### 124. Битая ссылка: /en/community/collabs-vocals/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/community/collabs-vocals/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/, /forum/

### 125. Битая ссылка: /en/community/releasing-promo/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/community/releasing-promo/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/, /forum/

### 126. Битая ссылка: /en/community/lounge/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/community/lounge/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/, /forum/

### 127. Битая ссылка: /en/participant/andrew-graviton/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/participant/andrew-graviton/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/, /forum/

### 128. Битая ссылка: /en/community/tags/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/community/tags/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/, /forum/

### 129. Битая ссылка: /en/forum/?foro=allread&foro_n=323ca3c32a (код 508) 🆕
- **Где:** https://solid-sound.net/en/forum/
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать ссылку на /en/forum/?foro=allread&foro_n=323ca3c32a
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/forum/

### 130. Битая ссылка: /de/free-demo-feedback/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /de/free-demo-feedback/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 131. Битая ссылка: /fr/free-demo-feedback/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /fr/free-demo-feedback/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 132. Битая ссылка: /es/free-demo-feedback/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /es/free-demo-feedback/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 133. Битая ссылка: /en/free-demo-feedback/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 134. Битая ссылка: /en/free-demo-feedback/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 135. Битая ссылка: /en/free-demo-feedback/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 136. Битая ссылка: /en/free-demo-feedback/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 137. Битая ссылка: /en/free-demo-feedback/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 138. Битая ссылка: /en/free-demo-feedback/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 139. Битая ссылка: /en/free-demo-feedback/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 140. Битая ссылка: /en/free-demo-feedback/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 141. Битая ссылка: /en/free-demo-feedback/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 142. Битая ссылка: /en/free-demo-feedback/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 143. Битая ссылка: /en/free-demo-feedback/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 144. Битая ссылка: /en/free-demo-feedback/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 145. Битая ссылка: /en/free-demo-feedback/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 146. Битая ссылка: /en/free-demo-feedback/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 147. Битая ссылка: /en/free-demo-feedback/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 148. Битая ссылка: /en/free-demo-feedback/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать ссылку на /en/free-demo-feedback/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free-demo-feedback/

### 149. Битая ссылка: /en/prices/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/prices/ 2) Нажать ссылку на /en/prices/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/prices/

### 150. Битая ссылка: /en/prices/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/prices/ 2) Нажать ссылку на /en/prices/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/prices/

### 151. Битая ссылка: /en/prices/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/prices/ 2) Нажать ссылку на /en/prices/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/prices/

### 152. Битая ссылка: /en/prices/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/prices/ 2) Нажать ссылку на /en/prices/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/prices/

### 153. Битая ссылка: /en/prices/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/prices/ 2) Нажать ссылку на /en/prices/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/prices/

### 154. Битая ссылка: /en/prices/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/prices/ 2) Нажать ссылку на /en/prices/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/prices/

### 155. Битая ссылка: /en/services-prices/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 156. Битая ссылка: /en/services-prices/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 157. Битая ссылка: /en/services-prices/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 158. Битая ссылка: /en/services-prices/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 159. Битая ссылка: /en/services-prices/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 160. Битая ссылка: /en/services-prices/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 161. Битая ссылка: /en/services-prices/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 162. Битая ссылка: /en/services-prices/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 163. Битая ссылка: /en/services-prices/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 164. Битая ссылка: /en/services-prices/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 165. Битая ссылка: /en/services-prices/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 166. Битая ссылка: /en/services-prices/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 167. Битая ссылка: /en/services-prices/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 168. Битая ссылка: /en/services-prices/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 169. Битая ссылка: /en/services-prices/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 170. Битая ссылка: /en/services-prices/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /en/services-prices/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 171. Битая ссылка: /services-calculator/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /services-calculator/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 172. Битая ссылка: /contacts/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /contacts/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/, /en/sell/, /en/creator-terms/, /en/sitemap/, /product/infinity/

### 173. Битая ссылка: /contacts/?subject=Release (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /contacts/?subject=Release
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 174. Битая ссылка: /contacts/?subject=Release%20Kit (код 508) 🆕
- **Где:** https://solid-sound.net/en/services-prices/
- **Шаги:** 1) Открыть https://solid-sound.net/en/services-prices/ 2) Нажать ссылку на /contacts/?subject=Release%20Kit
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/services-prices/

### 175. Битая ссылка: /de/sell/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /de/sell/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 176. Битая ссылка: /fr/sell/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /fr/sell/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 177. Битая ссылка: /es/sell/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /es/sell/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 178. Битая ссылка: /en/sell/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /en/sell/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 179. Битая ссылка: /en/sell/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /en/sell/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 180. Битая ссылка: /en/sell/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /en/sell/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 181. Битая ссылка: /en/sell/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /en/sell/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 182. Битая ссылка: /en/sell/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /en/sell/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 183. Битая ссылка: /en/sell/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /en/sell/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 184. Битая ссылка: /en/sell/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /en/sell/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 185. Битая ссылка: /en/sell/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /en/sell/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 186. Битая ссылка: /en/sell/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /en/sell/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 187. Битая ссылка: /en/sell/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /en/sell/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 188. Битая ссылка: /en/sell/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/sell/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sell/ 2) Нажать ссылку на /en/sell/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sell/

### 189. Битая ссылка: /en/creator-terms/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 190. Битая ссылка: /en/creator-terms/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 191. Битая ссылка: /en/creator-terms/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 192. Битая ссылка: /en/creator-terms/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 193. Битая ссылка: /en/creator-terms/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 194. Битая ссылка: /en/creator-terms/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 195. Битая ссылка: /en/creator-terms/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 196. Битая ссылка: /en/creator-terms/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 197. Битая ссылка: /en/creator-terms/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 198. Битая ссылка: /en/creator-terms/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 199. Битая ссылка: /en/creator-terms/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 200. Битая ссылка: /en/creator-terms/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 201. Битая ссылка: /en/creator-terms/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 202. Битая ссылка: /en/creator-terms/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 203. Битая ссылка: /en/creator-terms/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/creator-terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/creator-terms/ 2) Нажать ссылку на /en/creator-terms/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/creator-terms/

### 204. Битая ссылка: /de/free/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /de/free/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 205. Битая ссылка: /fr/free/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /fr/free/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 206. Битая ссылка: /es/free/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /es/free/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 207. Битая ссылка: /en/free/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 208. Битая ссылка: /en/free/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 209. Битая ссылка: /en/free/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 210. Битая ссылка: /en/free/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 211. Битая ссылка: /en/free/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 212. Битая ссылка: /en/free/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 213. Битая ссылка: /en/free/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 214. Битая ссылка: /en/free/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 215. Битая ссылка: /en/free/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 216. Битая ссылка: /en/free/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 217. Битая ссылка: /en/free/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 218. Битая ссылка: /en/free/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 219. Битая ссылка: /en/free/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 220. Битая ссылка: /en/free/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 221. Битая ссылка: /en/free/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 222. Битая ссылка: /en/free/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/free/
- **Шаги:** 1) Открыть https://solid-sound.net/en/free/ 2) Нажать ссылку на /en/free/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/free/

### 223. Битая ссылка: /en/data-deletion/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/data-deletion/
- **Шаги:** 1) Открыть https://solid-sound.net/en/data-deletion/ 2) Нажать ссылку на /en/data-deletion/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/data-deletion/

### 224. Битая ссылка: /en/data-deletion/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/data-deletion/
- **Шаги:** 1) Открыть https://solid-sound.net/en/data-deletion/ 2) Нажать ссылку на /en/data-deletion/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/data-deletion/

### 225. Битая ссылка: /en/data-deletion/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/data-deletion/
- **Шаги:** 1) Открыть https://solid-sound.net/en/data-deletion/ 2) Нажать ссылку на /en/data-deletion/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/data-deletion/

### 226. Битая ссылка: /en/data-deletion/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/data-deletion/
- **Шаги:** 1) Открыть https://solid-sound.net/en/data-deletion/ 2) Нажать ссылку на /en/data-deletion/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/data-deletion/

### 227. Битая ссылка: /en/data-deletion/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/data-deletion/
- **Шаги:** 1) Открыть https://solid-sound.net/en/data-deletion/ 2) Нажать ссылку на /en/data-deletion/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/data-deletion/

### 228. Битая ссылка: /en/data-deletion/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/data-deletion/
- **Шаги:** 1) Открыть https://solid-sound.net/en/data-deletion/ 2) Нажать ссылку на /en/data-deletion/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/data-deletion/

### 229. Битая ссылка: /en/data-deletion/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/data-deletion/
- **Шаги:** 1) Открыть https://solid-sound.net/en/data-deletion/ 2) Нажать ссылку на /en/data-deletion/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/data-deletion/

### 230. Битая ссылка: /en/data-deletion/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/data-deletion/
- **Шаги:** 1) Открыть https://solid-sound.net/en/data-deletion/ 2) Нажать ссылку на /en/data-deletion/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/data-deletion/

### 231. Битая ссылка: /en/data-deletion/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/data-deletion/
- **Шаги:** 1) Открыть https://solid-sound.net/en/data-deletion/ 2) Нажать ссылку на /en/data-deletion/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/data-deletion/

### 232. Битая ссылка: /ua/wiki-ua/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /ua/wiki-ua/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/, /ua/

### 233. Битая ссылка: /de/wiki-de/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /de/wiki-de/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/, /de/

### 234. Битая ссылка: /fr/wiki-fr/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /fr/wiki-fr/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/, /fr/

### 235. Битая ссылка: /pt/wiki-pt/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /pt/wiki-pt/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/, /pt/

### 236. Битая ссылка: /es/wiki-es/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /es/wiki-es/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/, /es/

### 237. Битая ссылка: /it/wiki-it/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /it/wiki-it/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/, /it/

### 238. Битая ссылка: /en/wiki/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 239. Битая ссылка: /en/wiki/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 240. Битая ссылка: /en/wiki/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 241. Битая ссылка: /en/wiki/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 242. Битая ссылка: /en/wiki/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 243. Битая ссылка: /en/wiki/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 244. Битая ссылка: /en/wiki/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 245. Битая ссылка: /en/wiki/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 246. Битая ссылка: /en/wiki/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 247. Битая ссылка: /en/wiki/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 248. Битая ссылка: /en/wiki/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 249. Битая ссылка: /en/wiki/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 250. Битая ссылка: /en/wiki/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 251. Битая ссылка: /en/wiki/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 252. Битая ссылка: /en/wiki/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 253. Битая ссылка: /en/wiki/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ 2) Нажать ссылку на /en/wiki/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/

### 254. Битая ссылка: /ua/wiki-ua/iak-zapysaty-chystyi-vokal-udoma-3-pravyla-mikrofona/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /ua/wiki-ua/iak-zapysaty-chystyi-vokal-udoma-3-pravyla-mikrofona/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 255. Битая ссылка: /de/wiki-de/so-machst-du-saubere-vocals-zu-hause-3-mikrofon-regeln-die-einen/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /de/wiki-de/so-machst-du-saubere-vocals-zu-hause-3-mikrofon-regeln-die-einen/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 256. Битая ссылка: /fr/wiki-fr/comment-enregistrer-des-voix-propres-a-la-maison-3-regles-de-micro/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /fr/wiki-fr/comment-enregistrer-des-voix-propres-a-la-maison-3-regles-de-micro/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 257. Битая ссылка: /pt/wiki-pt/como-gravar-vocais-limpos-em-casa-3-regras-de-microfone-que-superam/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /pt/wiki-pt/como-gravar-vocais-limpos-em-casa-3-regras-de-microfone-que-superam/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 258. Битая ссылка: /es/wiki-es/como-grabar-voces-limpias-en-casa-3-reglas-de-microfono-que-superan/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /es/wiki-es/como-grabar-voces-limpias-en-casa-3-reglas-de-microfono-que-superan/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 259. Битая ссылка: /it/wiki-it/come-registrare-voci-pulite-a-casa-3-regole-per-il-microfono-che/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /it/wiki-it/come-registrare-voci-pulite-a-casa-3-regole-per-il-microfono-che/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 260. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 261. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 262. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 263. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 264. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 265. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 266. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 267. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 268. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 269. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 270. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 271. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 272. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 273. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 274. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 275. Битая ссылка: /en/wiki/record-clean-vocals-at-home/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/wiki/record-clean-vocals-at-home/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 276. Битая ссылка: /en/free-demo-feedback/?utm_source=wiki&utm_medium=article&utm_campaign=record-clean-vocals-at-home&utm_content=cta1 (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/free-demo-feedback/?utm_source=wiki&utm_medium=article&utm_campaign=record-clean-vocals-at-home&utm_content=cta1
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 277. Битая ссылка: /en/services-prices/?utm_source=wiki&utm_medium=article&utm_campaign=record-clean-vocals-at-home&utm_content=cta2 (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать ссылку на /en/services-prices/?utm_source=wiki&utm_medium=article&utm_campaign=record-clean-vocals-at-home&utm_content=cta2
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/record-clean-vocals-at-home/

### 278. Битая ссылка: /de/terms/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/terms/ 2) Нажать ссылку на /de/terms/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/terms/

### 279. Битая ссылка: /fr/terms/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/terms/ 2) Нажать ссылку на /fr/terms/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/terms/

### 280. Битая ссылка: /es/terms/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/terms/ 2) Нажать ссылку на /es/terms/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/terms/

### 281. Битая ссылка: /en/terms/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/terms/ 2) Нажать ссылку на /en/terms/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/terms/

### 282. Битая ссылка: /en/terms/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/terms/ 2) Нажать ссылку на /en/terms/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/terms/

### 283. Битая ссылка: /en/terms/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/terms/ 2) Нажать ссылку на /en/terms/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/terms/

### 284. Битая ссылка: /en/terms/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/terms/
- **Шаги:** 1) Открыть https://solid-sound.net/en/terms/ 2) Нажать ссылку на /en/terms/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/terms/

### 285. Битая ссылка: /de/legal-notice/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /de/legal-notice/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 286. Битая ссылка: /fr/legal-notice/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /fr/legal-notice/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 287. Битая ссылка: /es/legal-notice/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /es/legal-notice/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 288. Битая ссылка: /en/legal-notice/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 289. Битая ссылка: /en/legal-notice/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 290. Битая ссылка: /en/legal-notice/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 291. Битая ссылка: /en/legal-notice/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 292. Битая ссылка: /en/legal-notice/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 293. Битая ссылка: /en/legal-notice/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 294. Битая ссылка: /en/legal-notice/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 295. Битая ссылка: /en/legal-notice/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 296. Битая ссылка: /en/legal-notice/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 297. Битая ссылка: /en/legal-notice/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 298. Битая ссылка: /en/legal-notice/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 299. Битая ссылка: /en/legal-notice/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 300. Битая ссылка: /en/legal-notice/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 301. Битая ссылка: /en/legal-notice/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 302. Битая ссылка: /en/legal-notice/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 303. Битая ссылка: /en/legal-notice/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/legal-notice/
- **Шаги:** 1) Открыть https://solid-sound.net/en/legal-notice/ 2) Нажать ссылку на /en/legal-notice/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/legal-notice/

### 304. Битая ссылка: /ua/wiki-ua/balansni-nebalansni-kabeli-ua/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /ua/wiki-ua/balansni-nebalansni-kabeli-ua/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 305. Битая ссылка: /de/wiki-de/symmetrische-unsymmetrische-kabel-de/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /de/wiki-de/symmetrische-unsymmetrische-kabel-de/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 306. Битая ссылка: /fr/wiki-fr/cables-symetriques-asymetriques-fr/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /fr/wiki-fr/cables-symetriques-asymetriques-fr/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 307. Битая ссылка: /pt/wiki-pt/cabos-balanceados-nao-balanceados-pt/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /pt/wiki-pt/cabos-balanceados-nao-balanceados-pt/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 308. Битая ссылка: /es/wiki-es/cables-balanceados-no-balanceados-es/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /es/wiki-es/cables-balanceados-no-balanceados-es/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 309. Битая ссылка: /it/wiki-it/cavi-bilanciati-sbilanciati-it/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /it/wiki-it/cavi-bilanciati-sbilanciati-it/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 310. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 311. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 312. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 313. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 314. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 315. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 316. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 317. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 318. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 319. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 320. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 321. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 322. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 323. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 324. Битая ссылка: /en/wiki/balanced-vs-unbalanced-cables/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать ссылку на /en/wiki/balanced-vs-unbalanced-cables/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/balanced-vs-unbalanced-cables/

### 325. Битая ссылка: /ua/wiki-ua/audiointerfeis-dlia-zapysu-vokalu-ua/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /ua/wiki-ua/audiointerfeis-dlia-zapysu-vokalu-ua/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 326. Битая ссылка: /de/wiki-de/audio-interface-fuer-gesangsaufnahmen-de/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /de/wiki-de/audio-interface-fuer-gesangsaufnahmen-de/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 327. Битая ссылка: /fr/wiki-fr/interface-audio-pour-enregistrer-la-voix-fr/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /fr/wiki-fr/interface-audio-pour-enregistrer-la-voix-fr/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 328. Битая ссылка: /pt/wiki-pt/interface-de-audio-para-gravar-voz-pt/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /pt/wiki-pt/interface-de-audio-para-gravar-voz-pt/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 329. Битая ссылка: /es/wiki-es/interfaz-de-audio-para-grabar-voz-es/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /es/wiki-es/interfaz-de-audio-para-grabar-voz-es/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 330. Битая ссылка: /it/wiki-it/interfaccia-audio-per-registrare-la-voce-it/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /it/wiki-it/interfaccia-audio-per-registrare-la-voce-it/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 331. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 332. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 333. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 334. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 335. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 336. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 337. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 338. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 339. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 340. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 341. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 342. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 343. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 344. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 345. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 346. Битая ссылка: /en/wiki/audio-interface-for-vocals/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать ссылку на /en/wiki/audio-interface-for-vocals/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/audio-interface-for-vocals/

### 347. Битая ссылка: /ua/wiki-ua/zakryti-navushnyky-dlia-zapysu-vokalu-ua/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /ua/wiki-ua/zakryti-navushnyky-dlia-zapysu-vokalu-ua/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 348. Битая ссылка: /de/wiki-de/geschlossene-kopfhoerer-gesangsaufnahmen-de/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /de/wiki-de/geschlossene-kopfhoerer-gesangsaufnahmen-de/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 349. Битая ссылка: /fr/wiki-fr/casque-ferme-pour-enregistrer-la-voix-fr/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /fr/wiki-fr/casque-ferme-pour-enregistrer-la-voix-fr/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 350. Битая ссылка: /pt/wiki-pt/auscultadores-fechados-para-gravar-voz-pt/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /pt/wiki-pt/auscultadores-fechados-para-gravar-voz-pt/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 351. Битая ссылка: /es/wiki-es/auriculares-cerrados-para-grabar-voz-es/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /es/wiki-es/auriculares-cerrados-para-grabar-voz-es/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 352. Битая ссылка: /it/wiki-it/cuffie-chiuse-per-registrare-la-voce-it/ (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /it/wiki-it/cuffie-chiuse-per-registrare-la-voce-it/
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 353. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 354. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 355. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 356. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 357. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 358. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 359. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 360. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 361. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 362. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 363. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 364. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 365. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 366. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 367. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 368. Битая ссылка: /en/wiki/closed-back-headphones-for-recording/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать ссылку на /en/wiki/closed-back-headphones-for-recording/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/closed-back-headphones-for-recording/

### 369. Битая ссылка: /en/sitemap/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 370. Битая ссылка: /en/sitemap/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 371. Битая ссылка: /en/sitemap/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 372. Битая ссылка: /en/sitemap/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 373. Битая ссылка: /en/sitemap/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 374. Битая ссылка: /en/sitemap/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 375. Битая ссылка: /en/sitemap/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 376. Битая ссылка: /en/sitemap/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 377. Битая ссылка: /en/sitemap/?currency=INR (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=INR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 378. Битая ссылка: /en/sitemap/?currency=JPY (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=JPY
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 379. Битая ссылка: /en/sitemap/?currency=NOK (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=NOK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 380. Битая ссылка: /en/sitemap/?currency=NZD (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=NZD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 381. Битая ссылка: /en/sitemap/?currency=PLN (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=PLN
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 382. Битая ссылка: /en/sitemap/?currency=SEK (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=SEK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 383. Битая ссылка: /en/sitemap/?currency=UAH (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=UAH
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 384. Битая ссылка: /en/sitemap/?currency=ZAR (код 508) 🆕
- **Где:** https://solid-sound.net/en/sitemap/
- **Шаги:** 1) Открыть https://solid-sound.net/en/sitemap/ 2) Нажать ссылку на /en/sitemap/?currency=ZAR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/sitemap/

### 385. Битая ссылка: /en/wiki/how-much-do-djs-get-paid/?currency=USD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/ 2) Нажать ссылку на /en/wiki/how-much-do-djs-get-paid/?currency=USD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/how-much-do-djs-get-paid/

### 386. Битая ссылка: /en/wiki/how-much-do-djs-get-paid/?currency=EUR (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/ 2) Нажать ссылку на /en/wiki/how-much-do-djs-get-paid/?currency=EUR
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/how-much-do-djs-get-paid/

### 387. Битая ссылка: /en/wiki/how-much-do-djs-get-paid/?currency=GBP (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/ 2) Нажать ссылку на /en/wiki/how-much-do-djs-get-paid/?currency=GBP
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/how-much-do-djs-get-paid/

### 388. Битая ссылка: /en/wiki/how-much-do-djs-get-paid/?currency=CAD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/ 2) Нажать ссылку на /en/wiki/how-much-do-djs-get-paid/?currency=CAD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/how-much-do-djs-get-paid/

### 389. Битая ссылка: /en/wiki/how-much-do-djs-get-paid/?currency=AUD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/ 2) Нажать ссылку на /en/wiki/how-much-do-djs-get-paid/?currency=AUD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/how-much-do-djs-get-paid/

### 390. Битая ссылка: /en/wiki/how-much-do-djs-get-paid/?currency=CHF (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/ 2) Нажать ссылку на /en/wiki/how-much-do-djs-get-paid/?currency=CHF
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/how-much-do-djs-get-paid/

### 391. Битая ссылка: /en/wiki/how-much-do-djs-get-paid/?currency=DKK (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/ 2) Нажать ссылку на /en/wiki/how-much-do-djs-get-paid/?currency=DKK
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/how-much-do-djs-get-paid/

### 392. Битая ссылка: /en/wiki/how-much-do-djs-get-paid/?currency=HKD (код 508) 🆕
- **Где:** https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/ 2) Нажать ссылку на /en/wiki/how-much-do-djs-get-paid/?currency=HKD
- **Ожидалось:** Страница открывается
- **На деле:** Ошибка 508. Ссылка есть на страницах: /en/wiki/how-much-do-djs-get-paid/

## ⚪ Проверить глазами (4)

### 393. Круглая кнопка-значок «+» — нужна ли квадратная со скруглёнными углами?
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/, https://solid-sound.net/en/music/, https://solid-sound.net/product/infinity/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/
- **Ожидалось:** Квадратная кнопка со скруглёнными углами 8–12px
- **На деле:** Круг (радиус 50px, размер 30px)
- **Скриншот:** [shots/002.jpg](../../latest/shots/002.jpg)

### 394. Слишком много элементов на странице (>3000)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/services-prices/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (компьютер)
- **Ожидалось:** Меньше вложенности, подгружать по частям.
- **На деле:** Элементов: 3768. Почему важно: Телефон тормозит при прокрутке и нажатиях. · Элементов: 3751. Почему важно: Телефон тормозит при прокрутке и нажатиях. · Элементов: 3284. Почему важно: Телефон тормозит при прокрутке и нажатиях. · Элементов: 3223. Почему важно: Телефон тормозит при прокрутке и нажатиях. · Элементов: 3747. Почему важно: Телефон тормозит при прокрутке и нажатиях.
- **Скриншот:** [shots/005.jpg](../../latest/shots/005.jpg)

### 395. Круглая кнопка-значок «Watch video» — нужна ли квадратная со скруглёнными углами?
- **Где:** https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/templates/
- **Ожидалось:** Квадратная кнопка со скруглёнными углами 8–12px
- **На деле:** Круг (радиус 50px, размер 30px)
- **Скриншот:** [shots/008.jpg](../../latest/shots/008.jpg)

### 396. Кнопка «Watch video» скруглена не так, как остальные
- **Где:** https://solid-sound.net/en/all-products/ (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/
- **Ожидалось:** Скругление углов 8–12px
- **На деле:** Радиус 0px
- **Скриншот:** [shots/003.jpg](../../latest/shots/003.jpg)

## 🔇 Не показано — робот помнит, что это не баг или отложено (13)

Память: `qa/learned.json` (как пополнять — `docs/bots.md`).

- Круглая кнопка-значок «Questions? Ask here» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- После нажатия «Product 2» — ошибка в коде — не баг: сообщение браузера о встроенном YouTube/Google (Permissions policy), на работу сайта не влияет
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

## ✅ Исправлено с прошлой проверки (9)

- Ошибка скрипта в Firefox ПК: «[JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain»
- Кнопку ▶ «Play Kratos» невозможно нажать (её что-то закрывает)
- Играющий трек «Play Infinity» нельзя поставить на паузу той же кнопкой
- ↩ вернулся после исправления: Страница сильно изменилась со вчера (телефон) — так задумано?
- Превью «01-Before.mp3» начинается с тишины (4.4 с)
- Не видно, где фокус клавиатуры (нет рамки)
- Не видно, где фокус клавиатуры (нет рамки)
- Tab попадает на невидимые элементы
- Не видно, где фокус клавиатуры (нет рамки)

