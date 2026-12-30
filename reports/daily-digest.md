# Сводка роботов за сутки — 30.12.2026 13:11 UTC

Роботы работают в течение дня по одному (очередь .github/scripts/lane.sh). ✅ готово · ❌ ошибка · ⏹ отменён (сайт не отвечал / ждал больше 90 мин) · ⏳ идёт.

| Робот | Старт (UTC) | Итог | Ссылка |
|---|---|---|---|
| Intel robot | 12-29T15:57 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52558056182) |
| Legal weekly | 12-29T17:26 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52574585781) |
| Night buyer | 12-29T17:29 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52575191894) |
| Tester round | 12-29T18:20 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52584411152) |
| Tester round | 12-29T18:57 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52591117196) |
| pain-watch robot | 12-29T20:44 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52609960863) |
| Untranslated | 12-29T20:57 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52612302173) |
| genre-watch robot | 12-29T22:49 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52630870092) |
| ig-watch robot | 12-29T22:51 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52631152529) |
| Tester round | 12-29T23:57 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52641318770) |
| Tester round | 12-30T00:50 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52649340455) |
| Wiki voice | 12-30T01:49 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52657753718) |
| Night tester | 12-30T06:01 | ⏹ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52691270605) |
| Tester round | 12-30T07:24 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52702686002) |
| Tester round | 12-30T08:01 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52707970997) |
| Wiki voice | 12-30T08:38 | ⏹ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52713534421) |
| wiki-questions robot | 12-30T10:41 | ⏹ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52732962517) |
| Stats daily | 12-30T11:50 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52743976097) |
| Support morning | 12-30T11:59 | ✅ | [запуск](https://github.com/solidsoundb-hash/solid-sound-site/actions/runs/52745411166) |

## 🧪 Тестировщик за сутки: нашли 4 багов · проверок по кругу: 30
- /en/links/: кнопки Music, Presets, Ableton templates ведут через лишний редирект — исправлено 29.12 (соцсети буквами убраны, в подвале значки) → docs/bugs/2026-12-29-en-links-lishnii-redirect-music-presets-templates.md
- /en/links/: вместо значков соцсетей — буквы «In», «Yo», «Ti», «Fa» — исправлено 29.12 (соцсети буквами убраны, в подвале значки) → docs/bugs/2026-12-29-en-links-znachki-socsetei-bukvy.md
- iPad альбом 1024 px: на главной в подборе кнопки жанров уходят под карточку с превью — исправлено 30.12 (Разработчик): на ширине 1001–1279 / 761–1180 px — см. SYNC. Проверено iPad 1024×768, ноутбук 1366×768 (без изменений), A31 (без изменений). Тестировщику — перепроверить. → docs/bugs/2026-12-29-ipad-albom-glavnaya-zhanry-pod-prevyu.md
- iPad альбом 1024 px: в шапке кнопку «Find» перекрывает переключатель языка — исправлено 30.12 (Разработчик): на ширине 1001–1279 / 761–1180 px — см. SYNC. Проверено iPad 1024×768, ноутбук 1366×768 (без изменений), A31 (без изменений). Тестировщику — перепроверить. → docs/bugs/2026-12-29-ipad-albom-shapka-find-pod-language.md
- 08:20 UTC · устройство: ipad-p (главная, каталог, товар) — iPadOS 18 · Safari (iPad 768×1024) → багов: 1; ❌ /en/all-products/: шапка, плеер и нижняя панель закрывают 36% экрана (#ssg 73, #templates 250, #ssp 72)
- 09:06 UTC · устройство: ipad-l (главная, каталог, товар) — iPad 1024×768 (альбом) → багов: 3; ❌ /en/: в шапке элементы наезжают друг на друга: «Find» и «Language» (34×40 px); ❌ /en/all-products/: в шапке элементы наезжают друг на друга: «Find» и «Language» (34×40 px); ❌ /product/kratos/: в шапке элементы наезжают друг на друга: «Find» и «Language» (34×40 px)

🪶 Оптимизатор: топ-1 — JS не используется (−834.8 КБ на страницу (1 стр., a31)); PHP на каждом посетителе без проверки: 45; миграций: 26; лишний JS/CSS: 15808 КБ
Подробно: reports/optimize/latest.md
