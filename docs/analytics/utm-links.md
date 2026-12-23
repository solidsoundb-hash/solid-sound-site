# Ссылки с метками UTM — для соцсетей и писем (Разработчик, 23.12.2026)

Зачем: в GA4 видно, откуда пришёл человек и что он купил: Instagram, TikTok, YouTube, Reddit, письмо. Без меток такие переходы попадают в «direct» или «(not set)».

Правило одно: `utm_source` — где стоит ссылка, `utm_medium` — тип канала, `utm_campaign` — что за публикация. Всё латиницей, маленькими буквами, через дефис.

| Где ссылка | utm_source | utm_medium | utm_campaign (пример) |
|---|---|---|---|
| Ссылка в профиле Instagram | instagram | social | bio |
| Пост / Reels / сторис Instagram | instagram | social | reels-2026-12-23 (дата или тема) |
| Профиль TikTok | tiktok | social | bio |
| Видео TikTok | tiktok | social | <тема-видео> |
| Описание видео YouTube | youtube | video | <slug-видео> |
| Reddit (пост или ответ) | reddit | community | <сабреддит> |
| Telegram | telegram | social | <канал-или-пост> |
| Рассылка Brevo | brevo | email | <название-кампании> |
| Письма сайта (заказ, приветствие) | site-email | email | тема письма — **ставится сама** (modules/mail-utm.php) |

## Готовые ссылки (копировать как есть)

- Instagram, профиль: `https://solid-sound.net/en/?utm_source=instagram&utm_medium=social&utm_campaign=bio`
- TikTok, профиль: `https://solid-sound.net/en/?utm_source=tiktok&utm_medium=social&utm_campaign=bio`
- YouTube, описание (каталог): `https://solid-sound.net/en/all-products/?utm_source=youtube&utm_medium=video&utm_campaign=<slug-видео>`
- Бесплатный пак: `https://solid-sound.net/en/free/?utm_source=<источник>&utm_medium=social&utm_campaign=<тема>`
- Get heard: `https://solid-sound.net/en/get-heard/?utm_source=<источник>&utm_medium=social&utm_campaign=<тема>`
- Товар: `https://solid-sound.net/product/<slug>/?utm_source=<источник>&utm_medium=social&utm_campaign=<тема>`

## Где смотреть в GA4
«Отчёты» → «Привлечение» → «Привлечение трафика» → столбец «Источник / канал сеанса». Покупки по источнику: там же, колонка «Ключевые события» → `purchase`.

Заявки с сайта (Get heard, форма, бесплатный пак) уже пишут источник в письмо владельцу (modules/lead-source.php) — метки попадут и туда.
