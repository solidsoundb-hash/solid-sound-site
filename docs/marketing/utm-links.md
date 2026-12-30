# Ссылки с UTM-метками — для аналитики (Задачи, 28.12.2026)

**Зачем:** переходы из Instagram, TikTok и Telegram открываются во встроенном браузере приложения, и он часто не передаёт, откуда пришёл человек. В нашей статистике такие люди сейчас видны как «(direct)» — поэтому у нас почти весь трафик «прямой». С метками сразу видно: этот человек пришёл из Instagram, вот из этого ролика.

Наша статистика (site-stats) и письма (mail-utm, brevo-utm) метки уже читают. Нужно только **везде ставить ссылки ниже вместо голого solid-sound.net**.

## Готовые ссылки — копировать как есть

| Где | Ссылка |
|---|---|
| Instagram — ссылка в профиле | `https://solid-sound.net/en/?utm_source=instagram&utm_medium=bio` |
| Instagram — сторис (стикер «ссылка») | `https://solid-sound.net/en/?utm_source=instagram&utm_medium=story&utm_campaign=ДАТА` |
| Instagram — ролик (в описании / в ответах «Comment слово») | `https://solid-sound.net/en/?utm_source=instagram&utm_medium=reel&utm_campaign=ТЕМА-РОЛИКА` |
| Facebook — страница / пост | `https://solid-sound.net/en/?utm_source=facebook&utm_medium=post&utm_campaign=ТЕМА` |
| TikTok — ссылка в профиле | `https://solid-sound.net/en/?utm_source=tiktok&utm_medium=bio` |
| YouTube — описание видео / Shorts | `https://solid-sound.net/en/?utm_source=youtube&utm_medium=video&utm_campaign=ТЕМА` |
| Telegram — канал / чат | `https://solid-sound.net/en/?utm_source=telegram&utm_medium=post&utm_campaign=ТЕМА` |
| Reddit — ответ / пост | `https://solid-sound.net/en/?utm_source=reddit&utm_medium=comment&utm_campaign=САБРЕДДИТ` |
| Форумы (Gearspace, KVR и др.) | `https://solid-sound.net/en/?utm_source=forum&utm_medium=post&utm_campaign=НАЗВАНИЕ-ФОРУМА` |
| Радар — личный ответ на пост (30.12) | `https://solid-sound.net/<страница группы>?utm_source=<reddit|forum|bluesky|mastodon|lemmy|stackexchange>&utm_medium=reply&utm_campaign=radar-<группа>&utm_content=<сабреддит-или-форум>` — группы и страницы в `radar-replies.md` |
| Письма подписчикам | ставятся сами (mail-utm / brevo-utm) |
| QR-код (флаеры, наклейки) | `https://solid-sound.net/en/?utm_source=qr&utm_medium=print&utm_campaign=ГДЕ` |

На конкретный товар — то же, только адрес товара:
`https://solid-sound.net/product/infinity/?utm_source=instagram&utm_medium=reel&utm_campaign=infinity-drop`

## Правила
- Только маленькие латинские буквы, вместо пробелов — дефис: `3-mic-rules`, не `3 MIC Rules`.
- `utm_source` — откуда (instagram, tiktok…), `utm_medium` — тип (bio, story, reel, post…), `utm_campaign` — какой ролик/пост/акция.
- Одна и та же площадка — всегда одинаково (`instagram`, а не то `ig`, то `Instagram`).
- Метки не мешают человеку: страница та же, Google их не индексирует (canonical без меток).

## Где смотреть
Отчёт `reports/analyst/stats-daily.md`, колонка «Источники»: вместо `(direct)` будет `instagram 3`, `tiktok 1` и т. д.
