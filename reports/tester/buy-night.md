# 🛒 Ночная покупка — 2026-12-25 16:49 UTC

✅ Путь покупки работает.

Робот проходит покупку как клиент (без оплаты). ❌ — здесь путь ломается, снимок в `reports/tester/shots/`.

**компьютер** — ✅ весь путь пройден

| Шаг | Время | Итог |
|---|---|---|
| Главная | 2.7 с | ✅  |
| Каталог | 3.0 с | ✅ первый товар: /product/techno-christmas-synthwave/ |
| Страница товара | 3.7 с | ✅ Techno Christmas Synthwave – Melodic Techno Royalty-Free Mus |
| Добавить в корзину | 3.9 с | ✅ товар добавлен за 3.8 с ⚠️ медленно (покупатель видит паузу) |
| Корзина | 5.6 с | ✅ товаров: 1, итого €24.00 |
| Оформление (форма видна) | 2.1 с | ✅ есть блок оплаты, быстрые кнопки оплаты есть. Саму оплату робот не делает — проходит ли она, видно только по реальному заказу |

**Samsung A31** — ✅ весь путь пройден

| Шаг | Время | Итог |
|---|---|---|
| Главная | 1.8 с | ✅  |
| Каталог | 1.0 с | ✅ первый товар: /product/techno-christmas-synthwave/ |
| Страница товара | 0.7 с | ✅ Techno Christmas Synthwave – Melodic Techno Royalty-Free Mus |
| Добавить в корзину | 3.4 с | ✅ товар добавлен за 3.3 с ⚠️ медленно (покупатель видит паузу) |
| Корзина | 5.4 с | ✅ товаров: 1, итого €24.00 |
| Оформление (форма видна) | 2.2 с | ✅ есть блок оплаты, быстрые кнопки оплаты есть. Саму оплату робот не делает — проходит ли она, видно только по реальному заказу |


## ↩️ Отмена заказа (2 шага)

- ✅ Шаг 1: кнопка есть; чужой номер заказа → ошибка, шаг 2 не открылся, письма нет
- ✅ Шаг 2 (ПК 1366): «Confirm withdrawal here» видна, радиус 10px — [снимок](cancel-step2-pc.jpg)
- ✅ Шаг 2 (A31 412×780): «Confirm withdrawal here» видна, радиус 10px — [снимок](cancel-step2-a31.jpg)

## 🎧 Демо ↔ товар (9 товаров, ✅ всё совпадает)

Слово из названия товара должно быть в имени аудио и в названии видео; карточки в каталоге и на главной играют тот же файл, что страница товара.

| Товар | Аудио на странице | Видео YouTube | Итог |
|---|---|---|---|
| ✅ Techno Christmas Synthwave | Techno_Christmas_Synthwave-wm-norm.mp3 | — | совпадает |
| ✅ Time Goes Fast Documentary Piano | Time-Goes-Fast-Documentary-Piano-Watermark-sold.mp3 | — | совпадает |
| ✅ Melodic Techno Presets | Solid-Sound-Presets-Melodic-Techno-Demo-norm.mp3 | «Solid Sound Presets - Melodic Techno Video» | совпадает |
| ✅ Pitch | Pitch_128_kbps-norm.mp3 | «Pitch» | совпадает |
| ✅ Mutualism | Mutualism_Dark_Techno_128kbps-norm.mp3 | «Mutualism   Grenor» | совпадает |
| ✅ Intricate | Intricate_Dark-Techno_128kbps-norm.mp3 | «Intricate» | совпадает |
| ✅ Infinity | Infinity_Tech_House_128Kbps-norm.mp3 | «Infinity» | совпадает |
| ✅ Kratos | Kratos_Dark_Techno_128kbps-norm.mp3 | «Ableton Live Template - Techno - Kratos (www.wemakedancemusic.com)» | совпадает |
| ✅ Protos | Protos_128kbps-norm.mp3 | «Ableton Live Template - Techno - Protos (www.wemakedancemusic.com)» | совпадает |

## 👁 ИИ — снимки пути покупки

- 👁 ИИ `buyer-a31.png`: пропущено (нет ключа ИИ)
- 👁 ИИ `buyer-pc.png`: пропущено (нет ключа ИИ)
- 👁 ИИ `step-cart-a31-full.jpg`: пропущено (нет ключа ИИ)
- 👁 ИИ `step-cart-pc-full.jpg`: пропущено (нет ключа ИИ)
- 👁 ИИ `step-checkout-a31-full.jpg`: пропущено (нет ключа ИИ)
- 👁 ИИ `step-checkout-pc-full.jpg`: пропущено (нет ключа ИИ)
- запросов к ИИ: 0

---
Робот `tools/sitebots/buy-night.js`, каждую ночь 02:37 UTC; вручную — строка в `.github/buy-night.txt`.
