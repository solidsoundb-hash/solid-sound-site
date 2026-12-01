# Instagram: сильные ролики блогеров и 3 темы для нас — 2026-12-01 (llmtest)

Каждое утро. «Сила» = (лайки + 3 × комментарии) ролика, делённые на медиану последних 25 постов того же блогера; берём ролики за 3 дня с силой ≥ 2. Просмотры чужих роликов Instagram по API не отдаёт — только лайки и комментарии.

## 3 темы для нас (формат эталона «Why labels ignore your demo — 3 mistakes»)

1. **Why your first track never gets finished — 3 mistakes** — 8-bar loop forever · Mixing before arranging · Too many plugins, not enough decisions. Конец: FOLLOW • LIKE • SAVE. _Почему:_ запас по умолчанию.
2. **Why promoters never book you — 3 mistakes** — No short video of you playing · Mix is 2 hours, nobody listens · You ask for a gig, not offer a crowd. Конец: FOLLOW • LIKE • SAVE. _Почему:_ запас по умолчанию.
3. **Why streams don’t pay your rent — 3 better incomes** — Sell sample packs or projects · Register with a PRO and collect royalties · Gigs and merch beat streams. Конец: FOLLOW • LIKE • SAVE. _Почему:_ запас по умолчанию.

## Выжимки

Самые сильные свежие ролики ниши, по одному шаблону. Цифры — на дату сбора. Ничего не копируем: берём структуру и приём, тема и слова — наши. Ссылки владельца (`.github/refs.txt`) — первыми.

### 1. 🔥 [3 mistakes that kill your techno drop](https://www.youtube.com/shorts/llmtest0001)
- **Где / кто / цифры на 2026-12-01:** YouTube Shorts · учебный пример · опубликован 2026-12-01 · просмотры 120 000 (120 000 в сутки) · лайки 6 000 · комментарии 400
- **Хук (0–3 с):** нет текста — по названию «3 mistakes that kill your techno drop». Приём: POV.
- **Структура по секундам:** нет текста и кадров (учебный пример, без видео) — по описанию: Stop doing this in your drop. Mistake 1: no tension. Mistake 2: too long. Mistake 3: weak kick.
- **Приём подачи:** нет кадров — по названию и описанию.
- **Чем цепляет:** бьёт в боль зрителя, спорно — пишут комментарии, текст на экране — понятно без звука (факты: крючок: число в заголовке, запрет / ошибка; короткий — досматривают до конца; много комментариев на лайк — зовёт спорить или ответить; 120 000 просмотров в сутки).
- **Длина:** 24 с.
- **Перевод в нашу тему** (Диджей → продюсер: свои треки, локальная модель): **3 techno drop mistakes — why labels ignore your track**
  - хук 0–2 с (приём «POV», наши слова): «Are you making these common techno drop errors?»
  - 1) No tension ruins the drop's impact
  - 2) Too long makes it lose its edge
  - 3) Weak kick leaves listeners disappointed
  - концовка: FOLLOW • LIKE • SAVE
  - ответ модели (проверка): `{"technique":"pov","why":["pain_point","controversy","text_on_screen"],"topic_id":"djprod","title":"3 techno drop mistakes — why labels ignore your track","points":["No tension ruins the drop's impact","Too long makes it lose its edge","Weak kick leaves listeners disappointed"],"hook":"Are you making these common techno drop errors?"}`

**Для владельца (очень сильная тема):** 3 mistakes that kill your techno drop. Иначе — только в субботней сводке.

_Смысл (приём, чем цепляет, наша тема): локальная модель Qwen2.5-3B в GitHub Actions — 1 из 1; остальное — правила робота. Claude не тратится._

_Источники: YouTube: ⏸ ждёт ключ YOUTUBE_KEY · Instagram: ⏸ ждёт ключ IG_TOKEN (или ig-watch не запускался) · Ссылка владельца https://www.instagram.com/reel/DfwxcrZIdvt/: API Instagram её не отдаёт — разбирает Комбайн на ПК → docs/marketing/refs/DfwxcrZIdvt.md, подхватим автоматически._

## Ролики блогеров

⏸ Ждёт ключ от владельца: секреты IG_TOKEN и IG_USER_ID (инструкция — docs/team/ig-token.md). Список блогеров — reports/analyst/ig-creators.md.

_Запросов к Graph API: 0._
