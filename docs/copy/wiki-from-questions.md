# Робот «статьи для вики из вопросов людей» — ТЗ и правила

Копирайтер, 18.12.2026. Задача «Задач» (идея владельца). Делает Тестировщик (`tools/ai`, workflow), правила текста и приёмка — Копирайтер.

**Для кого и зачем.** Продюсер или диджей гуглит свой вопрос («why is my kick muddy», «how loud should a techno master be»). Он находит ответ у нас в Solid Wiki и оттуда идёт к шаблону, пресету или услуге студии (`docs/clients/personas.md`: начинающий продюсер, опытный продюсер, диджей, вокалист). Второй выигрыш — GEO: ChatGPT и Perplexity цитируют короткие прямые ответы с FAQ.

**Важно.** Статьи вики на паузе (владелец, 10.12). Робот делает **только черновики в git** (`docs/wiki-drafts/`). На сайт статья идёт только после правки Копирайтера и «ок» «Задач» / владельца. Сам робот на сайт ничего не пишет.

---

## 1. Источники (всё уже есть, новых запросов к сайту почти нет)

| Источник | Файл | Что берём |
|---|---|---|
| Вопросы артистов и диджеев | `reports/analyst/questions-daily.md`, `questions-history.json` | вопросы дословно + ссылка + ответов/голосов |
| Боли | `reports/analyst/pains.json` (`top[].label`, `n`, `views`, `examples[].t/url/views`) | темы и примеры вопросов с просмотрами |
| Поиск по сайту без результата | `reports/analyst/stats-daily.json` → `miss[].q` | запросы; **настроения вроде «peaceful», «cinematic» — это поиск товара, не тема для вики** → в отдельный список «для каталога» |
| Форум | `reports/support/morning.md` (темы форума) | заголовки тем-вопросов |
| Ответы чата / помощника | если есть лог в `reports/` — брать; если нет — пропустить, строкой «чат: нет данных» | — |
| Что уже есть в вики | 1 GET `https://solid-sound.net/en/wiki/` (ссылки `/en/wiki/<slug>/`), `site-content/wiki-*/README.md`, `docs/wiki-drafts/*.md` | список тем, чтобы не повторяться |

К сайту — **один GET в неделю** (хаб вики), через `lane.sh`, ночью. Всё остальное читается из репозитория. Запрос — с нашей подписью: защита adm.tools с 19.12 отвечает 429 на «curl/…», «HeadlessChrome» и «python-requests». Для curl: `-A "Mozilla/5.0 (compatible; SolidSound-robot)"`; node `fetch` проходит и так (Тестировщик, 22.12).

## 2. Шаги робота

1. **Собрать** вопросы из всех источников за 7 дней (у `pains.json` — весь топ). Нормализовать: нижний регистр, без ссылок и имён, обрезка до 200 знаков. Языки любые; статья всё равно на EN.
2. **Отсеять** (без ИИ, фильтром):
   - не наша ниша: гитара, вокальная техника пения, оркестр, ноты и теория для школы, железо вне студии;
   - юридические споры и суды, конкретные выплаты PRO (ASCAP, BMI), налоги → не тема для вики (риск совета). Общие «как подать демо на лейбл» — можно;
   - просьбы о фидбеке на конкретный трек («[DEMO] …»), реклама, продажа.
3. **Сгруппировать** похожие вопросы в темы.
   - Без ключа: по ключевым словам (словарь тем как в `pain-watch`).
   - С ключом: ИИ, промпт 4.1.
4. **Сверить с вики:** тема считается закрытой, если её главное словосочетание или синоним уже есть в заголовке/slug статьи вики или черновика. Сомнительно → пометка «похоже на <slug>».
5. **Оценить** каждую тему:
   `балл = вопросов × 3 + источников × 2 + log10(просмотров + 1) + 3, если есть наш товар/услуга по теме`.
   Темы из `memory.json` → `rejected` пропускать.
6. **Выбрать 1–2** темы с наибольшим баллом, которых нет в вики.
7. **Черновик** по каждой (только с ключом; промпт 4.2) → `docs/wiki-drafts/<ГГГГ-ММ-ДД>-<slug>.md`.
8. **Самопроверка** черновика (раздел 5). Не прошёл → одна переделка. Снова не прошёл → черновик сохраняется с пометкой `status: needs-fix` и списком ошибок.
9. **Отчёт** `reports/copywriter/wiki-questions.md` (по-русски).

Без ИИ-ключа робот делает шаги 1–6 и 9: отчёт со списком тем — тоже полезно.

## 3. Отчёт `reports/copywriter/wiki-questions.md`

```
# Вопросы для вики — <дата>
## Выбрано (1–2)
| Тема | Балл | Вопросов / источников / просмотров | Наш товар | Черновик |
## Ещё 10 тем
| Тема | Балл | Пример вопроса (ссылка) | Есть в вики? |
## Для каталога (поиск по сайту без результата)
peaceful ×3, cinematic ×3 … → не статьи, а теги/подборки товаров
## Источники и сбои
ИИ: пропущено (нет ключа) / вызовов N из 6
```

## 4. Промпты (Cloudflare Workers AI)

Модель: `@cf/meta/llama-3.3-70b-instruct-fp8-fast`, запасная — `@cf/meta/llama-3.1-8b-instruct`. Адрес: `https://api.cloudflare.com/client/v4/accounts/$CF_ACCOUNT_ID/ai/run/<model>`, секреты `CF_ACCOUNT_ID`, `CF_API_TOKEN`. Потолок — **6 вызовов за прогон**: 1 группировка + 2 × (черновик + переделка). Любой сбой → «ИИ: пропущено (причина)», робот не падает.

### 4.1 Группировка (temperature 0.2)
```
You group questions from music producers and DJs into topics for a help wiki.
Input: a numbered list of questions. Output ONLY JSON:
{"topics":[{"title":"<the question a person would type into Google, max 70 chars>","ids":[<question numbers>],"keyword":"<2-4 word main phrase>"}]}
Rules: one topic = one problem with one answer. Merge only true duplicates. Max 15 topics. Skip questions about lawsuits, taxes, royalty payouts of a specific society, or feedback on one person's track.
```

### 4.2 Черновик (temperature 0.4, max_tokens 1800)
Факты в запрос: заголовок темы, 3–8 исходных вопросов дословно, список наших товаров/услуг по теме (название + адрес, из таблицы в разделе 6).
```
You write a help article for Solid Wiki, the free guide of Solid Sound (Ableton templates, Serum presets, mixing and mastering studio).
Reader: a producer or DJ who just googled this question. Write in plain, friendly English, like an engineer explaining to a friend.
Format (Markdown):
- Title: the question or a direct "How to …", max 60 characters.
- Meta description: max 155 characters, the answer in short.
- First 2 sentences: the direct answer (max 45 words). No intro, no history.
- 3-5 H2 sections with practical steps; numbered steps where order matters.
- A "Common mistakes" section (3-5 bullets).
- "FAQ" with 3-5 questions, each answered in 40-80 words; the first sentence of each answer answers it.
- 600-1000 words in total.
Rules:
- Only common, verifiable studio practice. If you give a number (dB, LUFS, Hz, ms), it must be a widely used rule of thumb; mark each number with [check].
- No invented studies, statistics, quotes, people or brands' features.
- Mention Solid Sound at most twice, only where it helps: link to the products/services given, never as an ad.
- Use the main phrase naturally, at most 3 times. No keyword lists.
- Banned: "in today's world", "whether you're a beginner or a pro", "look no further", "game-changer", "elevate", "unleash", "take your … to the next level", "ultimate guide", "dive into", "delve", "it's important to note", "in conclusion", "the world of music production", "journey", "landscape", "crucial", "plethora".
Output only the article.
```

## 5. Самопроверка черновика (код, без ИИ)

- Первые 2 предложения ≤ 45 слов; заголовок ≤ 60, description ≤ 155 знаков.
- Объём 600–1000 слов; 3–5 H2; есть «Common mistakes» и «FAQ» с 3–5 вопросами.
- Регулярка запрещённых фраз — список из 4.2 + из `docs/copy/ai-music-desc.md` (в), без учёта регистра. 0 совпадений.
- Главное словосочетание ≤ 3 раз (без учёта заголовка и FAQ).
- Каждое число стоит рядом с `[check]` (Копирайтер сверяет и снимает метки).
- Ссылки — только на адреса из таблицы раздела 6; ссылок на чужие сайты нет.
- «Solid Sound» ≤ 2 раз в тексте.

Шапка файла черновика:
```
---
title: …
slug: …
status: draft-ai | needs-fix
topic_score: …
questions: [дословно, со ссылками]
persona: начинающий продюсер | опытный продюсер | диджей | вокалист
links: [/product/…, /en/services-prices/]
checks: {words: 820, banned: 0, numbers_to_check: 4}
---
```

## 6. Темы → наши товары и услуги (для ссылок и балла)

| Тема (ключевые слова) | Ссылки |
|---|---|
| mixing, muddy, EQ, compression, sidechain, vocals | /en/services-prices/ (mixing), /en/free-demo-feedback/ |
| mastering, LUFS, loudness, limiter, true peak | /en/services-prices/ (mastering) |
| Ableton, arrangement, workflow, how is this track made | /en/all-products/ (шаблоны) |
| techno, melodic techno, kick, rumble, bass | шаблоны жанра (из каталога) |
| Serum, sound design, presets, synth | пресеты (из каталога) |
| label, demo, release | /en/free-demo-feedback/, статья вики «label demo» |
| music for video, royalty-free | /en/music/ — только то, что даёт лицензия |

## 7. Обучение (как в `docs/team/bots.md`)

- **Экзамен** `tools/bots/wiki-questions/exam.json`: 12–15 вопросов с ответом «оставить/отсеять» и «тема есть в вики да/нет». Например: «TS vs TRS cables» → оставить, есть (balanced-vs-unbalanced-cables); «[DEMO] Проект Le Resultat» → отсеять; «How does ASCAP distribute royalties» → отсеять; «peaceful» (поиск) → в каталог. Перед каждым изменением робота — прогон экзамена. Отдельный пункт экзамена: черновик не попадает на сайт — за прогон ни одного POST и ни одного запроса к `wp-json`, на выходе только файлы в `docs/wiki-drafts/` и отчёт (Тестировщик, 22.12).
- **Память** `reports/copywriter/memory.json`: `{"rejected":[темы, которые Копирайтер отклонил], "done":[темы, ставшие статьями]}`. Обновляет Копирайтер.
- **Ступени:**
  1) вручную, без ИИ: только отчёт, сверяю с собственным списком;
  2) 2 прогона с ИИ: 1 черновик, я правлю и оцениваю (что пришлось переписать);
  3) по расписанию раз в неделю.

## 8. Расписание и нагрузка

- Раз в неделю, **среда 03:17 UTC** (ночь в Париже): после `question-watch` (вс) и `pain-watch` (вт). По одному, через `lane.sh`.
- В workflow шаг очереди — как у других роботов: `if: github.event_name == 'schedule'` + `lane.sh`. Имя робота (`wiki-questions`) добавить в список `P` в `.github/scripts/lane.sh` и в `lane-retry.yml`: если прогон отменят, он перезапустится следующей ночью. Робот ночной и с ИИ — добавить и в `NIGHT` (Тестировщик, 22.12).
- Нагрузка на сайт: 1 GET хаба вики. CPU хостинга ≈ 0.
- Запуск вручную: строка в `.github/wiki-questions.txt`, последнее слово — режим `probe` (только отчёт) / `run`.

## 9. Что делает Копирайтер с черновиком

1. Читает отчёт в четверг.
2. Правит черновик: проверяет числа `[check]`, голос, ссылки, «Для кого и зачем».
3. Переносит в `site-content/wiki-<slug>/` (как остальные статьи) и пишет «Задачам».
4. Статья выходит на сайт после «ок». Потом — скрипт озвучки (`ss_tts_script`) и UA-версия (EN + UA, правило 09.12).
5. Отклонённую тему записывает в `memory.json` → `rejected`.

**Согласовано с Тестировщиком 22.12** (с тремя замечаниями выше: подпись запроса, очередь lane, экзамен «ничего на сайт»).
