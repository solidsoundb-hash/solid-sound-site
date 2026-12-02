# Передача дел — Разработчик (облако), 02.12.2026

Сессия закрывается владельцем. Здесь всё, что нужно, чтобы продолжить.

## Сделано и выложено
- 24.11 — мобильное меню: языки и валюта свёрнуты (`src/ss-global.js`, `details.s-dd`). Проверено на живом сайте.
- 25.11 — воронка покупки в статистике (`src/modules/site-stats.php`): add_to_cart → checkout_start → pay_click → pay_error → order; роботы (tz UTC, HeadlessChrome) не считаются. Проба `tools/probe/fnl.js`.
- 25.11 — робот «скорость после выкладки»: `speed.yml` срабатывает после каждого «Deploy plugin» → `speed/deploy/latest.md` (телефон, /product/infinity/ и /en/all-products/, медиана 3 замеров, не чаще раза в час). Работает, последний замер 02.12 14:26. Записан в `docs/team/bots.md`.
- 02.12 — ES: «Main menu» и баннер Black Month оставались английскими (задача «Задач» 28.11). Причина: старый ES/IT-заменитель `ss_esit_map` (strtr по всему HTML в `src/custom.php`) портил ключи словаря `<script id="ss-vp-js">` (ключ "Main menu" превращался в "Menú principal"). Правка: strtr не трогает этот скрипт. Коммит 42a46b70, выкладка — success.

## НЕ ДОДЕЛАНО — проверить
1. **Проверка ES после выкладки.** Робот `esm` запущен (строка в `.github/probe.txt`, 16:44 UTC). Результат: `git fetch -q origin +shots-ab:refs/remotes/origin/shots-ab && git show origin/shots-ab:probe-esm/report.txt`. Ждём на /es/: `t1` = «Menú principal», в `en` пусто, баннер по-испански; ошибок нет. Скрины в `probe-esm/` (телефон 412×780 + ПК 1366). Если ок — запись в `docs/SYNC.md` «Сделано», сообщение «→ Задачи» в SYNC, урок в `docs/lessons.md` → «Разработчик» («strtr по всему HTML ломает JSON-словари в странице — вырезать скрипт перед заменой»).
2. **Остальное из задач 28.11:** на `/services-prices/` строки «client track», Play, Before/after печатаются скриптом и не переводятся; ES — alt у картинок товаров и описание Pitch.
3. **От Тестировщика (SYNC):** проверка после выкладки «слепая», когда все 4 адреса отвечают 429; JS-ошибки `g is not defined` (WCFM, добавление товара) и `scrollDuration` на главной; страница отмены заказа — язык через `pll_set_post_language($id,'en')`.
4. Баннер cookie перекрывает низ мобильного меню — не моё, согласовать с хозяином баннера.

## Связь с «Задачами»
- Сессия «Задачи» не принимает сообщения от этой сессии (ошибка `elevated_session_untrusted_device`). Запасной канал — `docs/SYNC.md` → «Сообщения», строка «→ Разработчику» / «→ Задачи».

## Как тут всё делается (кратко)
- Сборка: `node tools/build.mjs` (src → build). Перед выкладкой проверь `git status`: в build только своё.
- Выкладка: строка в `.github/deploy.txt` + push в main → «Deploy plugin».
- Пробы: `tools/probe/<имя>.js` + строка «дата имя» в `.github/probe.txt` → ветка `shots-ab`, папка `probe-<имя>/`. Workflow называется «Probe» (с большой буквы).
- Ожидание GitHub: цикл `until gh run list … | grep -q completed; do sleep 15; done` в фоне.
- Push иногда отклоняется из‑за чужих коммитов: `git pull --rebase` и снова push.
- Команды Bash с содержимым `custom.php` может блокировать хук приватности — используй Grep/Edit.
