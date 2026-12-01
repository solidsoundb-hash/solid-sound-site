# Instagram: сильные ролики блогеров и 3 темы для нас — 2026-12-01 (llmtest)

Каждое утро. «Сила» = (лайки + 3 × комментарии) ролика, делённые на медиану последних 25 постов того же блогера; берём ролики за 3 дня с силой ≥ 2. Просмотры чужих роликов Instagram по API не отдаёт — только лайки и комментарии.

## 3 темы для нас (формат эталона «Why labels ignore your demo — 3 mistakes»)

1. **Your demo email gets deleted in 5 seconds — 3 reasons** — No private link, just an attachment · Subject line says nothing · Sent to the wrong label for your genre. Конец: FOLLOW • LIKE • SAVE. _Почему:_ тема «Лейбл и демо» — 1 сигн. (вопросы артистов + подписи сильных роликов).
2. **Before you hit “release” — 3 things to check** — Master checked at Spotify loudness (−14 LUFS) · Metadata and ISRC are right · Pitch 4 weeks ahead. Конец: FOLLOW • LIKE • SAVE. _Почему:_ запас по умолчанию.
3. **Promo that actually sells a track — 3 moves** — Show the drop, not the artwork · One clip, three platforms · Same hook for 2 weeks. Конец: FOLLOW • LIKE • SAVE. _Почему:_ запас по умолчанию.

## Выжимки

Самые сильные свежие ролики ниши, по одному шаблону. Цифры — на дату сбора. Ничего не копируем: берём структуру и приём, тема и слова — наши. Ссылки владельца (`.github/refs.txt`) — первыми.

### 1. 🔥 [3 mistakes that kill your techno drop](https://www.youtube.com/shorts/llmtest0001)
- **Где / кто / цифры на 2026-12-01:** YouTube Shorts · учебный пример · опубликован 2026-12-01 · просмотры 120 000 (120 000 в сутки) · лайки 6 000 · комментарии 400
- **Хук (0–3 с):** нет текста — по названию «3 mistakes that kill your techno drop». Приём: число в заголовке, запрет / ошибка.
- **Структура по секундам:** нет текста и кадров (учебный пример, без видео) — по описанию: Stop doing this in your drop. Mistake 1: no tension. Mistake 2: too long. Mistake 3: weak kick.
- **Приём подачи:** нет кадров — по названию и описанию.
- **Чем цепляет:** крючок: число в заголовке, запрет / ошибка; короткий — досматривают до конца; много комментариев на лайк — зовёт спорить или ответить; 120 000 просмотров в сутки.
- **Длина:** 24 с.
- **Перевод в нашу тему** (Первый трек, с чего начать): **Why your first track never gets finished — 3 mistakes**
  - хук 0–2 с (приём «число в заголовке», наши слова): «3 mistakes behind your first track.»
  - 1) 8-bar loop forever
  - 2) Mixing before arranging
  - 3) Too many plugins, not enough decisions
  - концовка: FOLLOW • LIKE • SAVE
  - _ответ локальной модели не прошёл проверку (тема не по-английски) — тема по правилам_
  - ответ модели (проверка): `{"technique":"Во первых же секунду вопрос: ваш трек не создает достаточного напряжения? Это важно для привлечения внимания зрителя.","why":"Этот хакатонный тезис на первый взгляд кажется банальным, но в контексте короткого видео он помогает сразу задать тему и вызвать интерес у аудитории. Видео демонстрирует три ошибки, которые могут привести к тому, что ваш трек не будет услышан.","topic":{"title":"3 сигнала, которые делают ваш трек невидимым","points":["Недостаточная напряженность в drop","Слишком длинное продолжение","Маленький ударный клапан"],"hook":"Вот три ошибки, которые делают ваш трек невидимым"}}`

**Для владельца (очень сильная тема):** 3 mistakes that kill your techno drop. Иначе — только в субботней сводке.

_Смысл (приём, чем цепляет, наша тема): локальная модель Qwen2.5-3B в GitHub Actions — 0 из 1; остальное — правила робота. Claude не тратится._

_Источники: YouTube: ⏸ ждёт ключ YOUTUBE_KEY · Instagram: ⏸ ждёт ключ IG_TOKEN (или ig-watch не запускался) · Ссылка владельца https://www.instagram.com/reel/DfwxcrZIdvt/: API Instagram её не отдаёт — разбирает Комбайн на ПК → docs/marketing/refs/DfwxcrZIdvt.md, подхватим автоматически._

## Ролики блогеров

⏸ Ждёт ключ от владельца: секреты IG_TOKEN и IG_USER_ID (инструкция — docs/team/ig-token.md). Список блогеров — reports/analyst/ig-creators.md.

_Запросов к Graph API: 0._
