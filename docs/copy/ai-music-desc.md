# AI-описание для формата Music — правила, промпт, образцы

Копирайтер, 16.12.2026. Задача «Задач» (разбор `docs/authors/wavachop-journey.md`, п. 5). Для Разработчика: встроить в `modules/ai-creator.php` (`wp_ajax_ss_aic_desc`) — ветка для `format = Music`. Текст 2792 на сайте **не менять** без «да».

**Для кого и зачем.**
- Покупатель готового трека: видеоблогер, подкастер, бизнес (`docs/clients/personas.md`). Ему за 5 секунд нужно понять, как трек звучит и подойдёт ли он под его ролик.
- Автор, который не умеет писать о себе (WavaChop). Он нажимает кнопку и получает живой текст, а не «It has a distinct sound».

**Что сейчас не так (2792):**
- «It has a distinct sound» — пустая фраза.
- «for producers who need high-quality royalty-free music» — не тот покупатель: трек покупают видеомейкеры, а не продюсеры.
- «ready-to-use audio asset» — канцелярит.
- В «What's inside» строка «- Music» ничего не сообщает.

Причина: общий промпт написан под шаблоны («who it is for» → модель подставляет «producers»), и в нём нет ни сцен, ни запретов.

---

## (а) Правила для Music

1. **Покупатель — тот, кто ставит трек под картинку или голос**: видео, подкаст, реклама, презентация. Слово «producer» в описании трека не используется.
2. **2–4 предложения, 35–70 слов, только проза.** Список «What's inside» собирает код (см. ниже), не модель.
3. **Порядок:**
   1) как звучит: жанр + настроение из фактов + темп словами или BPM из фактов;
   2) где работает: 2–3 конкретные сцены («a fast montage», «a product reveal», «under documentary narration»), а не «any project»;
   3) по желанию — одна практичная причина: «stays under a voice», «steady energy for cutting to the beat». Только если её поддерживает настроение.
4. **Только факты.**
   - Не описывать строение трека (intro, drop, breakdown, build-up, outro), инструменты и вокал, если этого нет в фактах.
   - Числа — только BPM и длина, ровно как в фактах. Проверку `ss_aic_invented` оставить.
5. **Только то, что даёт лицензия.**
   - Сцены — только внутри списка «Licensed for» с карточки (сейчас: videos, documentaries, storytelling; ads, presentations, business projects; YouTube, podcasts, social media).
   - DJ-сет, стрим, игра, релиз под своим именем, монетизация, Content ID — **не писать**, пока этого нет в лицензии (вопрос владельцу в owner-tasks: что разрешено для музыки).
   - Поэтому в образцах ниже нет «DJ-сета», хотя он был в задаче.
6. **Ключевые слова — один раз и естественно.** «royalty-free» в прозе не нужен: он есть в строке лицензии в «What's inside». Никаких цепочек вроде «royalty free music no copyright music for youtube».
7. **Название трека в тексте не повторять** — оно уже в заголовке карточки. Тему из названия (Christmas и т. п.) не раздувать: настроение берётся из поля Mood.

### Сцены по настроению (подсказка для кода)

Код передаёт модели готовый список сцен (факт `Fits`). Модель выбирает из него, а не выдумывает — для llama-3.3-70b так надёжнее.

| Mood (поле товара) | Сцены (EN, для подстановки) |
|---|---|
| driving, energetic, uplifting, upbeat | a fast montage, a product reveal, a sports or workout clip, an intro |
| hypnotic, dark, deep | a night-city sequence, a tech or gaming video, a teaser |
| calm, reflective, serene, peaceful | documentary narration, an interview background, a slow travel sequence |
| hopeful, inspiring, emotional | a brand story, a charity or explainer video, a closing scene |
| happy, playful, fun | a vlog, a social media ad, a tutorial |
| epic, cinematic, dramatic | a trailer, a title sequence, a reveal |
| (нет совпадений) | a YouTube video, a podcast intro, a presentation |

Если настроений несколько, взять сцены первых двух и обрезать до 4–5 вариантов.

### Промпт (system) для format = Music

```
You write the description of ONE royalty-free music track for Solid Sound.
The buyer is a video maker, podcaster or business that needs music under their pictures or voice — NOT a music producer. Never use the word "producer".
Write 2-4 short sentences, 35-70 words in total, prose only:
1) How it sounds: genre and the mood words from the facts, plus the tempo (the BPM from the facts or a plain word like "steady", "slow", "fast").
2) Where it works: name 2-3 concrete scenes, chosen ONLY from "Fits" in the facts.
3) Optional: one practical reason it is easy to use (it stays under a voice, steady energy for cutting to the beat) — only if the mood supports it.
STRICT RULES:
- Use ONLY the facts. Do not describe intro, drop, breakdown, build-up, outro, instruments or vocals unless the facts name them.
- No numbers except the BPM and the length exactly as in the facts.
- Do not mention DJ sets, live performance, streaming platforms, games, releasing the track, monetisation or Content ID.
- Do not repeat the track title. Do not write "royalty-free", "high-quality", "unique", "distinct", "versatile", "asset", "perfect for any project".
- No emojis, hashtags, headings or lists. Output only the description text.
```

Факты, которые передаёт код (к тем, что есть сейчас): `Genre`, `Mood`, `BPM`, `Length`, `Fits` (сцены из таблицы), `Licensed for` (строка с карточки).

### «What's inside» для Music (собирает код, не модель)

```
What's inside:
- Full-length track, 3:18
- 130 BPM, key D
- Audio file: MP3            ← формат из загруженного файла; WAV — если загружен
- Royalty-free license for videos, podcasts and business projects
- Personal license certificate after purchase
```

Строку «- Music» (сейчас её даёт `ss_aic_inside` из `format`) для Music заменить на «Full-length track, <length>».

### Проверка после модели (код)

Если в тексте есть фраза из списка (в) (регулярка без учёта регистра), один раз переписать: «Your last draft used banned phrases: …». Если не помогло — вырезать предложения с ними, как сейчас с выдуманными числами.

---

## (б) Образцы (EN)

### 1. Techno Christmas Synthwave (2792, WavaChop)
Факты: Melodic Techno / Techno · mood driving, energetic, hypnotic · 130 BPM · D · 3:18 · MP3 · Licensed for: videos, podcasts and business projects.

> Driving, hypnotic melodic techno at 130 BPM with steady, high energy. It carries a fast montage, a product reveal or a night-city sequence and keeps the pace up without pulling focus from the picture. The even pulse makes it easy to cut to the beat.
>
> What's inside:
> - Full-length track, 3:18
> - 130 BPM, key D
> - Audio file: MP3
> - Royalty-free license for videos, podcasts and business projects
> - Personal license certificate after purchase

(45 слов в прозе. Чисел, которых нет в фактах, нет; «producer», «royalty-free» и название в прозе не встречаются.)

### 2. Выдуманный трек «Northern Glass» (для проверки шаблона)
Факты: Cinematic / Piano · mood calm, reflective, hopeful · 72 BPM · A minor · 2:40 · WAV + MP3 · Licensed for: videos, podcasts and business projects.

> A calm, reflective piano piece at 72 BPM with a quiet, hopeful lift. It sits well under documentary narration, an interview or a slow travel sequence, and stays soft enough that every word of the voice-over comes through.
>
> What's inside:
> - Full-length track, 2:40
> - 72 BPM, key A minor
> - Audio files: WAV and MP3
> - Royalty-free license for videos, podcasts and business projects
> - Personal license certificate after purchase

(38 слов в прозе.)

---

## (в) Запрещённые фразы (для промпта и регулярки)

**Пустые и «рекламные»:**
- distinct sound, unique sound, one-of-a-kind, high-quality, top-notch, premium quality, professional-grade, studio-quality
- versatile, perfect for any project, suitable for a wide range of, ready-to-use audio asset, audio asset, music asset
- captivating, mesmerizing, stunning, breathtaking, masterpiece, sonic journey, sonic landscape, take your listeners on a journey, immerse
- elevate, unleash, take … to the next level, game-changer, ultimate, cutting-edge, state-of-the-art
- look no further, whether you're … or …, in today's world, if you're looking for

**Не тот покупатель:**
- for producers, producers who need, music producers, beatmakers (в описании трека)

**Обещания сверх лицензии (Юрист):**
- copyright-free, no copyright, no copyright strikes, Content ID safe, safe for monetization, monetize
- free to use anywhere, unlimited use, use it however you want
- release it as your own, perfect for your next release, DJ set, Twitch, stream, game soundtrack (пока нет в лицензии)

**Шаблонные начала:**
- "This track is …", "It has a …", "<Title> is a royalty-free music track …"

Регулярка (для кода, без учёта регистра):
```
/\b(distinct|unique) sound|one-of-a-kind|high[- ]quality|top-notch|premium quality|professional[- ]grade|studio[- ]quality|versatile|perfect for any|wide range of|(audio|music) asset|ready-to-use audio|captivating|mesmeri[sz]ing|stunning|breathtaking|masterpiece|sonic (journey|landscape)|immerse|elevate|unleash|next level|game[- ]changer|ultimate|cutting[- ]edge|state[- ]of[- ]the[- ]art|look no further|whether you'?re|in today'?s world|producers?\b|beatmakers?|copyright[- ]free|no copyright|content id|monetiz|unlimited use|free to use anywhere|as your own|dj set|twitch|game soundtrack|^this track is|^it has a/im
```

---

## Вопросы
- **Владельцу (уже в owner-tasks, музыкальная лицензия):** разрешены ли для музыки DJ-сет, стрим, игры, релиз? Пока нет — в описаниях не пишем. Если разрешит — добавлю сцены в таблицу.
- **Текст 2792 на сайте.** Образец 1 готов. Менять — только после «да» (и лучше с согласия автора WavaChop: это его товар).

**Проверено (16.12):** регулярка из (в) на образцах 1 и 2 — 0 совпадений; на нынешнем тексте 2792 — 5 (distinct sound, This track is, producers, high-quality, ready-to-use audio).
