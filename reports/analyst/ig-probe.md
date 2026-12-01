# Instagram: сильные ролики блогеров и 3 темы для нас — 2026-12-01 (llmtest)

Каждое утро. «Сила» = (лайки + 3 × комментарии) ролика, делённые на медиану последних 25 постов того же блогера; берём ролики за 3 дня с силой ≥ 2. Просмотры чужих роликов Instagram по API не отдаёт — только лайки и комментарии.

## 3 темы для нас (формат эталона «Why labels ignore your demo — 3 mistakes»)

1. **Before you sign — 3 lines to read twice** — Term and territory · Who owns the masters · How and when you get paid. Конец: FOLLOW • LIKE • SAVE. _Почему:_ запас по умолчанию.
2. **DJ to producer in 30 days — 3 steps** — Make edits of tracks you play · Rebuild one track you love · Test it in your set. Конец: FOLLOW • LIKE • SAVE. _Почему:_ запас по умолчанию.
3. **Track selection like a headliner — 3 habits** — Dig weekly, not before the gig · Know the 3 best bars of every track · Plan the peak, improvise the rest. Конец: FOLLOW • LIKE • SAVE. _Почему:_ запас по умолчанию.

## Выжимки

Самые сильные свежие ролики ниши, по одному шаблону. Цифры — на дату сбора. Ничего не копируем: берём структуру и приём, тема и слова — наши. Ссылки владельца (`.github/refs.txt`) — первыми.

### 1. 🔥 [3 mistakes that kill your techno drop](https://www.youtube.com/shorts/llmtest0001)
- **Где / кто / цифры на 2026-12-01:** YouTube Shorts · учебный пример · опубликован 2026-12-01 · просмотры 120 000 (120 000 в сутки) · лайки 6 000 · комментарии 400
- **Хук (0–3 с):** нет текста — по названию «3 mistakes that kill your techno drop». Приём: число в заголовке.
- **Структура по секундам:** нет текста и кадров (учебный пример, без видео) — по описанию: Stop doing this in your drop. Mistake 1: no tension. Mistake 2: too long. Mistake 3: weak kick.
- **Приём подачи:** нет кадров — по названию и описанию.
- **Чем цепляет:** бьёт в боль зрителя, практическая польза — сохраняют (факты: крючок: число в заголовке, запрет / ошибка; короткий — досматривают до конца; много комментариев на лайк — зовёт спорить или ответить; 120 000 просмотров в сутки).
- **Длина:** 24 с.
- **Перевод в нашу тему** (Диджей-сеты: подбор треков, переходы, локальная модель): **Why your DJ set falls flat — 3 mistakes**
  - хук 0–2 с (приём «число в заголовке», наши слова): «DJ sets that fall flat? Here are 3 common mistakes.»
  - 1) No build-up in transitions
  - 2) Tracks too similar to the crowd's favorites
  - 3) Lack of variety in BPM
  - концовка: FOLLOW • LIKE • SAVE
  - ответ модели (проверка): `{"technique":"number","why":["pain_point","practical_value"],"title":"Why your DJ set falls flat — 3 mistakes","points":["No build-up in transitions","Tracks too similar to the crowd's favorites","Lack of variety in BPM"],"hook":"DJ sets that fall flat? Here are 3 common mistakes."}`

**Для владельца (очень сильная тема):** 3 mistakes that kill your techno drop. Иначе — только в субботней сводке.

_Смысл (приём, чем цепляет, наша тема): локальная модель Qwen2.5-3B в GitHub Actions — 1 из 1; остальное — правила робота. Claude не тратится._

_Источники: YouTube: ⏸ ждёт ключ YOUTUBE_KEY · Instagram: ⏸ ждёт ключ IG_TOKEN (или ig-watch не запускался) · Ссылка владельца https://www.instagram.com/reel/DfwxcrZIdvt/: API Instagram её не отдаёт — разбирает Комбайн на ПК → docs/marketing/refs/DfwxcrZIdvt.md, подхватим автоматически._

## Ролики блогеров

⏸ Ждёт ключ от владельца: секреты IG_TOKEN и IG_USER_ID (инструкция — docs/team/ig-token.md). Список блогеров — reports/analyst/ig-creators.md.

_Запросов к Graph API: 0._
