# Контент Комбайн — сборка роликов 1080×1920 (правило 10 в `docs/SYNC.md`)

Код Комбайна, который раньше жил только на ПК владельца (`D:\AI\video`), теперь здесь. Оба Claude (облако и ПК) собирают ролики одинаково. Схема всего конвейера: `docs/team/content-pipeline.md`, раздел «Видео-конвейер» (шаг V4 «Сборка»).

Ключей, паролей и токенов здесь нет и быть не должно.

## Что внутри

| Папка | Что | Для чего |
|---|---|---|
| `motion/` | `3-mic-rules.html` — шаблон моушн-ролика (SVG + `render(t)`), `render-frames.js` — кадры через Playwright, `build-reel.sh` — ffmpeg: кадры + логотип + музыка + голос + громкость | ролики **без съёмки** (рубрика SOLID WIKI и т. п.) |
| `engine/` | `kraft-montazher` — автомонтажёр съёмки с телефона и записей экрана (Python, faster-whisper, ffmpeg); `config.example.json` — настройки владельца | ролики **из съёмки**: лучшие дубли, без пауз и «ээ», субтитры, CTA |
| `voice/` | `settings.json` (голос `am_michael`, скорость 0.95), `lines.example.txt`, `voice.sh` (Linux/облако), `voice.bat` (ПК владельца) | озвучка Kokoro через `hyperframes tts`, бесплатно |
| `assets/fonts/` | Inter Display Black/Bold + `OFL.txt` (свободная лицензия) | шрифт всех роликов |
| `assets/logo.png`, `assets/music/` | логотип (в репо с 01.12); музыка владельца — пока только на ПК `D:\AI\video\assets\music\` (репо публичный, ждёт решения владельца) | подложка ролика |

**Эталон (владелец 01.12: «он мне понравился — запушь»):** `examples/3-mic-rules.mp4` — «3 MIC RULES», голос `am_michael`, 44,6 с, 1080×1920, −14,6 LUFS, сжат до 9 МБ для Meta; обложка `examples/3-mic-rules-cover.jpg`. Новые ролики равняем на него. Остальные видео в репо не кладём (релиз GitHub; облаку релизы запрещены — загружает B или владелец).

## Моушн-ролик (без съёмки) — как запустить

Нужно: Node 18+, `npm i playwright` (в облаке Claude уже стоит), ffmpeg, python3.

```bash
cd tools/content/combine
# 1) голос: строки в формате имя|текст
mkdir -p work out && cp voice/lines.example.txt work/lines.txt              # поправить тексты
bash voice/voice.sh work/lines.txt work/voice am_michael 0.95
# 2) сборка: кадры 30 fps → mp4 с музыкой, голосом и логотипом; в конце печатает громкость (I и Peak)
bash motion/build-reel.sh motion/3-mic-rules.html work/voice out/3-mic-rules.mp4
# 3) быстрый просмотр кадров (обложка, проверка текста) без рендера всего ролика
node motion/render-frames.js motion/3-mic-rules.html work/stills 30 5.2,22,42
```

На ПК владельца голос: `voice\voice.bat work\lines.txt am_michael 0.95` → `D:\AI\video\assets\voice\am_michael\`.

Настройки сборки — переменные окружения (описаны в начале `build-reel.sh`): `LOGO`, `MUSIC`, `MUSIC_SS` (с какой секунды трека, чтобы сильная доля попала в 0), `MUSIC_VOL` (0.22 — музыка под голосом), `STARTS` (когда начинается каждая фраза), `TEMPO` (1.06 — ускорить длинные фразы правил), `CRF`.

**Файл для Meta (≤ 10 МБ):** `ffmpeg -i out/3-mic-rules.mp4 -c:v libx264 -b:v 1550k -maxrate 2500k -bufsize 3000k -c:a copy -movflags +faststart out/reel_meta.mp4`
**Обложка:** кадр с заголовком (`render-frames.js … 5.2`) + логотип.

### Новый ролик по шаблону
Скопировать `motion/3-mic-rules.html`, поменять тексты сцен и `T` (начало сцен в тактах; музыка 129,2 BPM, смена сцен — на сильную долю, `BAR = 60/129.2*4`). Голос каждой сцены должен уложиться в её такты (иначе `TEMPO` или длиннее сцена).

## Ролик из съёмки — автомонтажёр

```bash
pip install faster-whisper numpy                       # один раз; ffmpeg в PATH
cp engine/config.example.json config.json              # в папке KRAFT_BASE
KRAFT_BASE=/path/to/video python3 engine/kraft-montazher            # все новые видео из in/
KRAFT_BASE=/path/to/video python3 engine/kraft-montazher --preview  # быстрый черновик
KRAFT_BASE=/path/to/video python3 engine/kraft-montazher --final    # чистовик
```
`KRAFT_BASE` — папка с `in/` (исходники), `out/` (ролики), `assets/` (логотип, музыка), `work/` (кэш, review). На ПК владельца это `D:\AI\video` (кнопки `Нарезать.bat`, `Превью.bat`, `Чистовик сейчас.bat`). Без `KRAFT_BASE` движок берёт родительскую папку `engine/`.

## Правила владельца (не нарушать)
- Только английская речь и тексты на экране; лучшие дубли, без «ээ», повторов и обрезанных слов.
- Текст не на лице; внизу CTA `FOLLOW • LIKE • SAVE`; без упоминаний «шаблон».
- Звук как у PML: музыка владельца, **без сайдчейна**, без whoosh и треска; −14 LUFS, пик ≤ −1.
- Без перебивок (b-roll). Один вариант на рендер, каждый — в своей папке с датой. Сначала превью, потом чистовик.
- Монтажёр и звукорежиссёр проверяют собранное **до** рендера. Публикует только владелец.

## Проверка перед сдачей
- Громкость: `ffmpeg -i out.mp4 -af ebur128=peak=true -f null -` → I от −15,5 до −13,5 LUFS, Peak ≤ −1 dBFS.
- Кадры: контакт-лист каждые 2 с — текст не вылезает за карточки, CTA читается, нет пустых кадров.
- Голос не налезает на следующую сцену.
