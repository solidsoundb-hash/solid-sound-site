<!--
Черновик вики №2 месяца (Копирайтер, 23.12.2026), выбран вручную по ТЗ docs/copy/wiki-from-questions.md, пока нет робота.
Тема: «Вокал: обработка, сидит в миксе» — 66 вопросов, ~171 тыс. просмотров (reports/analyst/pains.json); примеры: «Live rock band having issues with vocals being buried» (SE, 16,9 тыс.), «How to give more depth to vocals when mixing?» (SE Music, 16,1 тыс.). В вики есть запись вокала, но нет сведения вокала.
Балл: 66×3 + 5 источников×2 + log10(170940+1)≈5,2 + 3 (есть услуга) ≈ 216.
Для кого и зачем: артист без продакшна, которому нужно сведение, и продюсер с вокалом в треке (docs/clients/personas.md) — вокал «тонет» или «лежит сверху». Ответ + порядок обработки + честный выход: бесплатный разбор или сведение.
Наши ссылки: запись чистого вокала, компрессия, ревер и глубина, mixing vs mastering, цены сведения (через страницу, цены меняет автоцена — только «from»), бесплатный разбор.
Slug: how-to-make-vocals-sit-in-the-mix · Тема вики: mixing · Время чтения ≈ 5 мин.
Title (≤60): How to Make Vocals Sit in the Mix: 7 Steps That Work
Ключ (SEO 24.12): how to make vocals sit in the mix; доп.: vocal mixing tips, vocal EQ compression (раздел 2–3)
Description (≤155): Vocals buried or sitting on top of the beat? Fix them in 7 steps: clean-up, EQ, two-stage compression, de-essing, space and automation. Settings included.
Карточка: «Make vocals sit in the mix» / «7 steps from clean-up to automation.»
Числа с [check] — сверить перед публикацией (Тестировщик или владелец).
Сверка [check] 25.12: −12…−6 dBFS, HPF 80–120, 2–5 кГц, 5–9 кГц, pre-delay 20–40 — подтверждены. 200–500 → 200–350 Гц (источники); последовательная компрессия → 2–3 дБ на каждом (iZotope/др.), ratio 2:1 у второго убран (источники дают 4:1–8:1).
-->

# How to Make Vocals Sit in the Mix: 7 Steps That Work

A vocal sits in the mix when its level stays steady, it has its own frequency space and it shares the same room as the beat. Clean the recording, cut what clashes with EQ, control level with two gentle compressors, tame the "s" sounds, then add space and automate.

These vocal mixing tips follow the order we use in the studio.

## 7 steps, in order

### 1. Start with a clean recording

Processing can't remove room echo or a clipped take. Record dry, at a safe level, with peaks around −12 to −6 dBFS. Our guide to [recording clean vocals at home](https://solid-sound.net/en/wiki/record-clean-vocals-at-home/) covers mic distance and position.

Then clean up: cut breaths you don't want, remove noise between phrases and fix any pops before you add a single effect.

### 2. High-pass and cut what clashes

On the vocal, add an EQ with a high-pass filter. For most voices you can start around 80–120 Hz and raise it until the voice gets thin, then back off a little.

Next, look for problem areas instead of boosting. Boxy or muddy voices often have too much energy around 200–350 Hz; a harsh voice may need a narrow cut around 2–5 kHz. Cut a few dB, listen in the mix, not solo.

### 3. Compress in two stages

One compressor working hard makes a vocal sound squashed. Two gentle ones keep it natural:
- **First compressor**: catches the loud peaks. Fast attack, ratio around 4:1, 2–3 dB of gain reduction on the loudest words.
- **Second compressor**: smooths the overall level. Slower attack, a steady 2–3 dB of gain reduction most of the time.

The goal is a vocal that never jumps out and never disappears. Our guide on [compression](https://solid-sound.net/en/wiki/compression-sidechain-explained/) explains attack and release in detail.

### 4. Tame the "s" sounds

Compression and bright EQ make "s", "sh" and "t" sounds sharper. A de-esser turns down only that range, often somewhere between 5 and 9 kHz. Set it so the "s" sounds are softer but still clear; too much and the singer sounds like they have a lisp.

### 5. Make room in the beat

If the vocal is still buried, the problem is often the music, not the voice. Synths, guitars and pads usually share the vocal's middle range. Try a small cut in that range on the busiest parts, or duck them slightly with sidechain compression from the vocal, so they step back only while the singer is singing.

### 6. Add space without pushing it back

Put reverb and delay on return tracks, not on the vocal channel. A short pre-delay, around 20–40 ms, keeps the words clear before the reverb tail starts. Cut the low end and some top end on the return so the reverb doesn't cloud the mix.

A tempo-synced delay, quiet and filtered, often gives more depth than a bigger reverb. Our guide to [reverb, width and depth](https://solid-sound.net/en/wiki/reverb-width-stereo-depth/) shows the settings.

### 7. Automate the level

Compressors react; automation decides. Ride the vocal level phrase by phrase: lift quiet words, lower loud ones and push the chorus slightly. This last step is what makes a vocal feel finished.

## Common mistakes

- **Mixing the vocal in solo.** It only has to sound right with the beat.
- **Boosting high end to make it "clear".** Usually it just gets harsh. Cut the mud first.
- **One compressor doing all the work.** It pumps and flattens the performance.
- **Too much reverb on the vocal channel.** The voice moves back and the words blur.
- **Turning the vocal up instead of making space.** Louder isn't clearer if other parts sit in the same range.

## When to get help

If you've tried these steps and the vocal still doesn't sit, an outside ear helps. [Send us your track for free feedback](https://solid-sound.net/en/free-demo-feedback/) and an engineer will tell you what's holding the vocal back. If you want the whole track mixed, see our [mixing and mastering prices](https://solid-sound.net/en/services-prices/) — mixing starts from €69 with stereo mastering included. Not sure which one you need? Read [mixing vs mastering](https://solid-sound.net/en/wiki/mixing-vs-mastering/).

## FAQ

**Why do my vocals sound like they're on top of the beat?**
Usually the vocal is too dry and too bright compared with the music. The beat has room and depth, the voice doesn't. Send the vocal to the same reverb as the music at a low level, use a short delay, and check that the vocal isn't brighter than everything else. Then lower it slightly and compare with a reference track.

**Why are my vocals buried in the mix?**
Other parts are masking them, or the vocal level jumps too much. Synths, pads and guitars often share the vocal's middle range. Cut a little space for the voice in those parts, control the vocal with two gentle compressors, and automate quiet words up. Turning the whole vocal louder usually makes it harsh before it makes it clear.

**What order should vocal effects go in?**
A common order is clean-up, EQ cuts, first compressor, de-esser, second compressor, then any tone EQ or saturation. Reverb and delay go on return tracks. There's no single correct chain: if the de-esser works better before compression on your voice, keep it there. What matters is listening in the mix.

**How loud should vocals be in a mix?**
There's no fixed number. In pop and vocal-led music the vocal is usually the loudest part; in electronic music it often sits closer to the beat. Listen at a low volume: you should still understand the words. Compare with a reference track in your genre at the same loudness.

Sources: [Ask.Audio: mistakes when recording vocals](https://ask.audio/articles/6-mistakes-to-avoid-when-recording-vocals) · [iZotope: how to EQ vocals](https://www.izotope.com/en/learn/how-to-eq-vocals) · [LANDR: how to EQ vocals](https://blog.landr.com/how-to-eq-vocals) · [iZotope: serial compression](https://www.izotope.com/en/learn/serial-compression) · [Gearnews: reverb pre-delay](https://www.gearnews.com/reverb-pre-delay-techniques-studio/)
