# 5 черновиков честных ответов для Reddit (Маркетолог, 22.12.2026)

Задача: `docs/plan-marketing-from-23-12.md` п.6. **Публикует владелец**, со своего аккаунта, в ответ на свежий вопрос по теме (робот reddit-watch пока без ключа — искать вручную в r/ableton, r/edmproduction по словам из заголовка).
**Для кого и зачем:** продюсер-новичок и опытный техно-продюсер — получить настоящий ответ; нам — доверие и редкие переходы.
**Правила:** ответ полезен сам по себе; ссылка — максимум одна, только если правила сабреддита разрешают, и **с честной пометкой**, что это наш сайт (без пометки — нарушение правил Reddit о саморекламе). В r/edmproduction ссылки на своё — только в еженедельной ветке «Feedback/Self-promo»; в обычных ответах — без ссылки.

---

### 1. «My kick and bass are fighting / muddy low end»
```
Usually it's both of them living in the same 50–80 Hz. Three things that fix it most of the time:
1. Pick who owns the sub. In techno it's usually the kick below ~60 Hz; high-pass the bass around 40–50 Hz.
2. Sidechain the bass to the kick, but short: fast attack, release ~80–120 ms so it breathes with the groove, not pumps.
3. Check in mono. If the low end gets weaker in mono, something below 150 Hz is wide; make it mono.
Then A/B against a reference track at the same loudness, not louder.
```

### 2. «Why is my track so much quieter than commercial tracks?»
```
Two different questions hide here: loud on streaming vs loud in the club.
Streaming normalizes to around −14 LUFS, so a −7 LUFS master just gets turned down and sounds flatter. For club play people go louder: roughly −9 to −6 LUFS integrated, with the drop around −6 to −5 LUFS short-term. Keep true peak at −1 dBTP.
If yours is quiet even after a limiter, it's usually the mix: too much low-mid (200–400 Hz) or a kick with no click. Fix the balance first, then limit. Compare with a reference at equal loudness, otherwise louder always "wins".
```

### 3. «How do I make that rumbling techno kick?»
```
Stock Ableton is enough:
1. Send the kick to a return with a long reverb (Hybrid Reverb in Live 11+ works great, try different IRs; plain Reverb works too).
2. EQ Eight after the reverb: low-pass around 150 Hz, cut below ~30 Hz.
3. Compressor on that return, sidechained to the dry kick, so the rumble ducks on every hit.
4. A bit of Saturator (or Roar in Live 12) on the return for grit.
Different reverb lengths give a completely different groove, so tweak decay to the tempo.
(If links are allowed here: we wrote this up step by step on our wiki — disclosure, it's our site: https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/?utm_source=reddit&utm_medium=community&utm_campaign=answers&utm_content=rumble)
```

### 4. «I can't finish tracks, stuck in an 8-bar loop»
```
What worked for me and the producers I mix for:
- Drag the loop out to 6–7 minutes first, then delete. Subtracting is easier than building.
- Copy the arrangement of a track you love: drop it into the project, mark where things come in and out, follow the map.
- Set a deadline and a "good enough" bar: the 10th finished track teaches more than the 1st perfect loop.
- Bounce to audio once the loop is done, so you stop tweaking sounds.
```

### 5. «Are stock Ableton devices enough for techno?»
```
Yes. Operator (FM kicks and metallic hats), Wavetable, Drum Buss, Glue Compressor, Hybrid Reverb and Roar cover most of a modern techno track (some of these need Live Suite or a newer version: Hybrid Reverb is Live 11+, Roar is Live 12). The limit is usually arrangement and mixing, not plugins.
A good way to learn is opening finished projects made with stock devices only and soloing tracks to see what each one does.
```

---
_Вычитка Копирайтера 24.12:_ №2 — громкость приведена к нашей вики (−9…−6 LUFS integrated, дроп −6…−5 short-term, −1 dBTP), раньше было «−6…−9 short-term» — противоречило статье. №3, №5 — отметил версии Live (Hybrid Reverb 11+, Roar 12), иначе владельцу на Live 10/11 ответят «у меня нет». №3 — ссылка на конкретную статью о rumble, а не на корень вики. Остальное — ок, тон живой, без рекламы.
