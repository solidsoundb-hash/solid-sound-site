# 🛒 Ночная покупка — 2026-12-08 13:44 UTC

❌ **ПУТЬ ПОКУПКИ СЛОМАН** — тревога: задача «🛒 Покупка сломалась» на GitHub.

- Покупка ломается (компьютер) на шаге «Каталог»
- Покупка ломается (Samsung A31) на шаге «Каталог»

Робот проходит покупку как клиент (без оплаты). ❌ — здесь путь ломается, снимок в `reports/tester/shots/`.

**компьютер** — ❌ сломано на шаге «Каталог»

| Шаг | Время | Итог |
|---|---|---|
| Главная | 3.9 с | ✅  |
| Каталог | 31.2 с | ❌ locator.waitFor: Timeout 30000ms exceeded. |
| Страница товара | — | пропущено |
| Добавить в корзину | — | пропущено |
| Корзина | — | пропущено |
| Оформление (форма видна) | — | пропущено |

Ошибки скриптов: `mod_pagespeed_UU5zw2d9g8 is not defined`, `mod_pagespeed_MDH2wGa1id is not defined`, `mod_pagespeed_soqXUdYZ$R is not defined`, `mod_pagespeed_KtEmnv1bn4 is not defined`, `mod_pagespeed_f6Gqt5sJh9 is not defined`, `mod_pagespeed_KgLFyvB3bu is not defined`

**Samsung A31** — ❌ сломано на шаге «Каталог»

| Шаг | Время | Итог |
|---|---|---|
| Главная | 2.2 с | ✅  |
| Каталог | 31.2 с | ❌ locator.waitFor: Timeout 30000ms exceeded. |
| Страница товара | — | пропущено |
| Добавить в корзину | — | пропущено |
| Корзина | — | пропущено |
| Оформление (форма видна) | — | пропущено |

Ошибки скриптов: `mod_pagespeed_UU5zw2d9g8 is not defined`, `mod_pagespeed_MDH2wGa1id is not defined`, `mod_pagespeed_soqXUdYZ$R is not defined`, `mod_pagespeed_KtEmnv1bn4 is not defined`, `mod_pagespeed_f6Gqt5sJh9 is not defined`, `mod_pagespeed_KgLFyvB3bu is not defined`


- ⚠️ Отмена заказа: неверный заказ обработан не так
- ⚠️ Отмена заказа: шаг 2 не показался (ПК 1366)
- ⚠️ Отмена заказа: шаг 2 не показался (A31 412×780)

## ↩️ Отмена заказа (2 шага)

- ❌ Шаг 1: неверный заказ — ошибка НЕТ, шаг 2 нет
- ❌ Шаг 2 (ПК 1366): нет «Confirm withdrawal here» (вход админа не прошёл?)
- ❌ Шаг 2 (A31 412×780): нет «Confirm withdrawal here» (вход админа не прошёл?)

## 🎧 Демо ↔ товар

- ⚠️ список товаров не получен (хостинг) — не проверял

---
Робот `tools/sitebots/buy-night.js`, каждую ночь 02:37 UTC; вручную — строка в `.github/buy-night.txt`.
