# План GEO — видимость в ChatGPT, Perplexity, Gemini, Google AI Overviews, Copilot (SEO, 15.12.2026)

Владелец 15.12: «нам нужно продвигаться в GEO — клиенты пришли из ChatGPT; GEO нужно очень хорошо проработать, чтобы мы там были».
Методы и источники — `docs/team/seo.md` → «GEO». Запросы ролей в Google — `docs/clients/personas.md`. ТЗ текстов — `docs/seo/geo-copy-tz.md`.

**Как ИИ выбирает, кого назвать** (коротко): 1) ищет в обычном индексе (ChatGPT/Copilot — Bing, Gemini/AI Overviews — Google, Perplexity — свой + Bing); 2) берёт страницы, где есть прямой ответ на вопрос, цифры и факты; 3) чаще называет бренды, которые упоминаются на других сайтах (YouTube, Reddit, форумы, каталоги). Значит три фронта: **индекс** (Bing/IndexNow, боты не заблокированы), **ответ на странице** (короткий ответ + FAQ), **упоминания вне сайта**.

## 1. Вопросы ролей к ИИ → какая наша страница должна быть лучшим ответом
| Роль | Что спрашивает ИИ (так и пишут) | Лучший ответ — наша страница | Что не хватает |
|---|---|---|---|
| Продюсер-новичок | «Where can I get free feedback on my track?» · «My track sounds amateur — what should I improve?» · «Free Ableton templates to learn techno» | `/en/free-demo-feedback/`, `/en/free/`, вики | короткий ответ + FAQ (ТЗ A1, A2); статья «How to finish your first track» |
| Опытный техно-продюсер | «Where to buy professional techno Ableton project files with stock devices?» · «dark techno Ableton template download» | `/en/templates/`, товары | короткий ответ + FAQ в каталоге (A5), подборка Dark Techno (B1) |
| Диджей со своими треками | «How loud should a techno master be for club play?» · «Why do labels ignore my demo?» · «Where to get my DJ set heard?» · «Online mastering for techno, price?» | 2665, 2712, `/en/get-heard/`, `/en/services-prices/` | FAQ на услугах (A4); get-heard нет в карте сайта — проверить |
| Вокалист / артист | «Who can produce a full track around my vocals online?» · «Is ghost production legal?» | — (раздел на /services-prices/) | страница Custom Production (B2) |
| Автор-продавец | «Best marketplace to sell Ableton templates — what commission?» | `/en/sell/` (FAQPage есть) | дописать вопросы про комиссию/выплаты (A3) |
| Видеоблогер | «Royalty-free documentary piano music for YouTube» | Time Goes Fast, `/en/music/` | текст + FAQ на /en/music/ (B3); факт про Content ID — сверить |
| Лейбл / менеджер | «How much does album mastering cost per track?» | `/en/services-prices/`, 2640 | FAQ (A4) |
| Немецкоязычный | «Was kostet Mastering?» | `/de/services-prices/` | статья DE (сетка №22) |
| Украиноязычный | «Де зробити мастеринг онлайн?» | `/ua/` | проверить UA title/description |

## 2. Сделано / в работе
| # | Что | Статус | Кто |
|---|---|---|---|
| 1 | `/llms.txt`, `/llms-full.txt` (факты, цены «от», лицензия, ключевые страницы) | ✅ код e5fee9a2, ждёт выкладки | SEO → «Задачи» |
| 2 | Organization + WebSite schema, sameAs (Instagram, Facebook, YouTube, TikTok), одно описание бренда | ✅ уже на главной; то же описание — в llms.txt | — |
| 3 | robots.txt: GPTBot, OAI-SearchBot, ChatGPT-User, PerplexityBot, Google-Extended, Bingbot не закрыты | ✅ проверено 15.12 | — |
| 4 | IndexNow (Bing, Yandex) после публикаций — строка в `.github/indexnow.txt` | ✅ 09.12: 156 адресов, 200 | SEO |
| 5 | Короткий ответ + FAQ на 5 страницах, подборка Dark Techno, Custom Production, /en/music/ | ✏️ ТЗ отдано 15.12 | Копирайтер → SEO (сверка) → Разработчик (FAQPage) |
| 6 | Bing Webmaster Tools: добавить сайт (импорт из Search Console), карта сайта, отчёт **AI Performance** (цитаты в Copilot/Bing) | ⏳ вход владельца | `docs/owner-tasks.md` |
| 7 | Защита хостинга (капча «Перевірка безпеки»): с облака на ботов OAI-SearchBot/PerplexityBot/bingbot — 429 + капча (обычный браузер — 200). Если настоящих ботов тоже режет — ИИ нас не видит | ⏳ проверить в adm.tools | владелец (строка в owner-tasks) |

## 3. Упоминания вне сайта (честно, без спама)
ИИ чаще всего цитирует Reddit, YouTube, Википедию и форумы; у Ahrefs самая сильная связь видимости бренда в ИИ — с упоминаниями на YouTube (0,74). Правило: **полезный ответ человеку, бренд — только где уместно и с пометкой «I run Solid Sound»**. Публикации от имени владельца — только с его «ок».
| Площадка | Что делать | Кто |
|---|---|---|
| YouTube (наш канал) | ролики «до/после» сведения, разбор шаблона; в описании — ссылка и одна фраза о том, что мы делаем | SMM, владелец («ок») |
| Reddit r/edmproduction, r/ableton, r/Techno | отвечать на вопросы по сведению/мастерингу по делу; в еженедельных ветках обратной связи — дать разбор по делу; соблюдать правила саба (самопромо ≤10 %) | владелец или SMM от его аккаунта, только с «ок» |
| KVR Audio, Gearspace | профиль студии, ответы в ветках про мастеринг техно | то же |
| Каталоги услуг: SoundBetter, AirGigs | профиль студии с ценами «от» и ссылкой | владелец (регистрация) |
| Discord-сообщества Ableton/техно | помощь в каналах обратной связи | SMM |
| Наши авторы | на их страницах/соцсетях — «also on Solid Sound» | Менеджер авторов |
Не делать: массовые посты, накрутки, фейковые отзывы, чужие аккаунты, ссылки в каждом ответе.

## 4. Измерение
- **Факт:** `utm_source=chatgpt.com` ставит сам ChatGPT; perplexity / copilot / gemini — по referrer (lead-source уже пишет). Еженедельно — число заявок и визитов из ИИ.
- **Bing AI Performance** (бесплатно, после пункта 6) — сколько раз нас цитировали Copilot/Bing и по каким запросам.
- **Робот «нас называют?»** — раз в неделю 10 запросов (free mix feedback, ableton techno template download, where to get my DJ set heard, online mastering techno price, dark techno ableton project, sell ableton templates, …) в ChatGPT с поиском, отчёт «упомянут / ссылка / кто вместо нас». Бесплатного честного способа нет (сайты ChatGPT/Perplexity роботам закрыты). Нужен ключ OpenAI API: ~40 запросов в месяц с веб-поиском — порядка **$1–2 в месяц** (точную цену назову по прайсу перед включением). Решение владельца — строка в owner-tasks. Пока ключа нет — считаем заявки из ИИ и данные Bing.

## 5. Порядок (что даёт результат быстрее)
1. Выкладка llms.txt (готово) → 2. владелец: капча для ботов + Bing Webmaster Tools → 3. тексты A (5 страниц) → FAQPage → IndexNow → 4. B (Dark Techno, Custom Production, music) → 5. упоминания вне сайта (с «ок» владельца) → 6. робот-измеритель (после решения о ключе).
