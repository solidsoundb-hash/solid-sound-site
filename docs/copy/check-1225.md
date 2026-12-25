# Сверка [check] в 9 статьях — 25.12.2026

Кто сверял: Копирайтер (7 статей) и SEO (2 DE о ценах). Задача от «Задач» по слову владельца: подтвердилось — ставим источник, нет — убираем цифру. Ничего не выдумывать.
Источники стоят в блоке Sources / Quellen / Джерела внизу каждой статьи. Коммиты: 61f052e5 (Копирайтер), 4060b509 (SEO).

Для кого и зачем: продюсер техно в Ableton и автор перед релизом (docs/clients/personas.md). Им нужны цифры, которым можно верить и которые можно проверить.

| Статья | Цифра | Итог | Источник |
|---|---|---|---|
| Drums EN + UA | attack Glue 10/30 ms, ratio 2:1/4:1, 2–4 dB GR | подтверждено | NI glue compressor, Unison drum bus |
| | параллельная компрессия 10 dB+ GR | подтверждено | Slate Digital |
| | «fast attack» в параллели | убрано | источники расходятся |
| | кик −6 dBFS | заменено на «well below 0 dBFS» | нет источника |
| | Boom 45–60 Гц | заменено: «control runs from 30 to 90 Hz; Force To Note» | Cycling '74 Drum Buss |
| | HPF хетов 300–500 Гц, педов 100–150 Гц | хеты «around 300 Hz»; педы — «sweep up until thin, then back off» | iZotope hi-hats |
| Vocals EN | пики −12…−6 dBFS, HPF 80–120, 2–5 кГц, 5–9 кГц, pre-delay 20–40 мс | подтверждено | Ask.Audio, iZotope EQ, LANDR, Gearnews |
| | грязь 200–500 Гц | → 200–350 Гц | iZotope, LANDR |
| | компрессия 2 ступени, ratio 2:1 у второй | 2–3 dB на каждой ступени, ratio второй убран | iZotope serial compression |
| Stems EN | All Individual Tracks, одна длина | подтверждено | мануал Ableton, Ableton Help 360000843404 |
| | 44,1/48 кГц, ниже 0 dBFS | оставлено (общеизвестно) | — |
| | «15–30 стемов» | убрано | нет источника |
| Melodic EN | 120–126 BPM | → 120–128, медиана ~125 | Mixgraph |
| | Am–F–C–G (i–VI–III–VII) | верно по теории | — |
| | gate 50–70 %, «ниже 150 Гц» | убрано | нет источника |
| | длина трека | «наши шаблоны 6:06–7:34» | наш каталог |
| | редакции Live (Wavetable, Operator) | «Drift есть во всех; Wavetable/Operator — сравни редакции» | Ableton compare editions |
| Arrangement EN | 125–135 BPM | → «about 125–140» | Mixgraph (медиана 133), audio.com |
| | длина 6–8 мин | по нашим шаблонам | наш каталог |
| | брейкдаун 16–32, фразы 8/16 | подтверждено | MusicRadar ×2 |
| | интро 16/32/64 | «16 or 32», 64 убрано | MusicRadar |
| DE LUFS | Spotify −14 LUFS / −1 dBTP | подтверждено | Spotify for Artists |
| | YouTube ~−14 | подтверждено | Production Advice |
| | Apple ~−16 (Sound Check) | подтверждено | Production Expert |
| | клуб −9…−6 LUFS | подтверждено | iZotope dance analysis |
| | Tidal; дроп −6…−5 short-term | убрано | не проверено / нет источника |
| DE Mastering (SEO) | рыночные цены в € | пересчитаны от EN 2640 по курсу ЕЦБ 18.12.2026 (1 € = 1,0704 $) | ЕЦБ, источники 2640 |
| | Fascination Street 49 € | это надбавка, Standard от 149 € — текст и FAQ исправлены | сайт студии |
| | Emil Berliner 130 €/7"-Seite, Half-Speed +120 € | подтверждено (прайс 01.01.2024) | сайт студии |
| | наши цены: ab 35 € | подтверждено | /de/services-prices/ |
| DE Mixing oder Mastering (SEO) | −6 dBFS, 24 бита | оставлено: это наши требования к файлам | /services-prices/, EN 2718 |
| | ab 69/35/99 €, стерео-мастеринг в каждом пакете сведения | подтверждено | /de/services-prices/ (24.12) |

Итог: во всех 9 черновиках `[check]` больше нет. Сверстанный HTML лежит в `site-content/wiki-*/draft-{en,ua,de}.html` (собирает `tools/wiki-md2html.py`).
