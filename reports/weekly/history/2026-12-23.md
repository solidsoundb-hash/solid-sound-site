# Еженедельный отчёт ботов — 2026-12-23

Что делать: ⚠️ и 💡 — задачи; ⏸ — бот ждёт доступа (см. `docs/bots.md`). Скорость — `speed/latest.md`, баги — `qa/latest/report.md`.

## 🛍 Товары: готовность для Google и покупателей

Товаров в магазине: **9**. С замечаниями: **8**.

| Товар | Что поправить |
|---|---|
| [Techno Christmas Synthwave](https://solid-sound.net/product/techno-christmas-synthwave/) | короткое описание на странице (299 знаков, нужно от 300 — Google и покупателю мало) |
| [Melodic Techno Presets](https://solid-sound.net/product/melodic-techno-presets/) | нет категории |
| [Pitch](https://solid-sound.net/product/pitch/) | нет категории |
| [Mutualism](https://solid-sound.net/product/mutualism/) | нет категории |
| [Intricate](https://solid-sound.net/product/intricate/) | нет категории |
| [Infinity](https://solid-sound.net/product/infinity/) | нет категории |
| [Kratos](https://solid-sound.net/product/kratos/) | нет категории |
| [Protos](https://solid-sound.net/product/protos/) | нет категории |

🆕 Новые товары за неделю: [Techno Christmas Synthwave](https://solid-sound.net/product/techno-christmas-synthwave/) — повод для письма подписчикам и поста в соцсетях.


## 🕵️ Конкуренты: что изменилось за неделю

- **Scraps Audio (Ableton templates)**: товаров 57, цены 2–30 (медиана 15), со скидкой 0
  - товары без изменений
  - главная: акционные слова — sale, christmas
- **Production Music Live**: товаров 250, цены 24.9–997 (медиана 57), со скидкой 17
  - товары без изменений
  - главная: акционные слова — sale, bundle, 40% off, 30% off, 50% off, cyber monday, free download
- **Cymatics**: товаров 250, цены 1–497 (медиана 27), со скидкой 29
  - 🆕 новые: [MAP - Music Accelerator Program - Payment Plan](https://cymatics.fm/products/map-music-accelerator-program-payment-plan) (197), [MAP - Music Accelerator Program](https://cymatics.fm/products/map-music-accelerator-program) (497), [2027 Hitmaker Collection - 30GB Version](https://cymatics.fm/products/2027-hitmaker-collection-30gb) (67), [2027 Hitmaker Collection - 10GB Version](https://cymatics.fm/products/2027-hitmaker-collection-10gb) (0), [PULSE (Pick One Plugin)](https://cymatics.fm/products/pulse-pick-one) (0), [CRT (Pick One Plugin)](https://cymatics.fm/products/crt-pick-one) (0), [VOXITY (Pick One Plugin)](https://cymatics.fm/products/voxity-pick-one) (0), [QUAKE (Pick One Plugin)](https://cymatics.fm/products/quake-pick-one) (0) и ещё 22
  - убрали: 30
  - главная: акционные слова — free download, bundle
- **Abletunes**
  - главная: акционные слова — holiday, sale
- **Black Octopus Sound**
  - главная: акционные слова — bundle, sale, christmas, holiday
- **Sample Tools by Cr2**
  - главная: акционные слова — free samples, sale, bundle, 70% off, 80% off, 50% off, 75% off, christmas
- **WeMakeDanceMusic**
  - главная: акционные слова — sale, xmas, 45% off, 50% off, bundle

_Для решения: если конкуренты массово снижают цены или запускают акцию — подумать о своей акции или бандле. Выжимка ИИ — когда будет ключ (tools/ai)._

## 📅 Акции и поводы на ближайшие 5 недель

- **26.12** — Boxing Day / итоги года — распродажа остатков (через 3 дн.)
- **01.01** — Новый год — подборки «старт года», скидка на бандлы (через 9 дн.)

Сейчас на сайте акция: «SALE».

## 🔐 Безопасность: плагины

⏸ Проверка уязвимостей не подключена (нужен бесплатный ключ WPScan — `docs/bots.md`). Ниже — только устаревшие версии.

**Устарели (есть новая версия):**

| Плагин | Стоит | Новая |
|---|---|---|
| Advanced Custom Fields | 6.8.10 | 6.8.13.1 |
| AI Engine | 3.9.0 | 4.0.4 |
| Amazon Pay for WooCommerce | 2.6.2 | 2.7.0 |
| Brevo | 3.3.5 | 3.4.0 |
| Category Order and Taxonomy Terms Order | 2.0 | 2.1 |
| FileBird | 4.9.3 | 6.6.0 |
| FluentSMTP | 2.4.1 | 2.5.0 |
| Google for WooCommerce | 3.9.6 | 3.14.0 |
| Jetpack CRM | 6.8.5 | 6.8.8 |
| Meta for WooCommerce | 3.7.8 | 3.7.10 |
| Polylang | 3.8.11 | 3.9.3 |
| Tidio Chat | 8.0.1 | 8.0.3 |
| TikTok | 1.4.2 | 1.4.5 |
| WCFM - WooCommerce Frontend Manager | 6.8.1 | 6.8.2 |
| WCFM - WooCommerce Multivendor Marketplace | 3.8.3 | 3.8.4 |
| WCFM - WooCommerce Multivendor Membership | 2.12.0 | 2.12.1 |
| WooCommerce | 11.2.3 | 11.4.1 |
| WooCommerce PayPal Payments | 4.1.3 | 4.2.3 |
| WooPayments | 11.2.1 | 11.3.1 |
| wpForo | 3.2.2 | 3.2.7 |
| WP Super Cache | 3.1.5 | 3.1.7 |

_Обновлять по одному, после бэкапа; после обновления — короткая проверка ботом._

Платные/не с WordPress.org (проверять вручную в админке): plata by mono, Ultimate Addons for WPBakery Page Builder, UpSolution Core (Impreza), WPBakery Page Builder, WP Media folder, WP Media folder Addon.

_Список версий: tools/bots/plugins.json, обновлён 2026-11-13 (из админки сайта через AI Engine)._
