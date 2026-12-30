# Цепочки Brevo по группам радара (EN) · Копирайтер, 30.12.2026

Задача «Задач» от 30.12, идея владельца № 55 в `docs/ideas.md`. Это второй слой после `radar-replies.md`.

**Кому.** Только тем, кто **сам оставил почту с согласием**: бесплатный разбор (/en/free-demo-feedback/), подписка на бесплатную зону (/en/free/), демо мастеринга, регистрация. Людей из радара без согласия в эти списки не добавляем (GDPR, бан Brevo).

**Для кого и зачем.** Человек пришёл за бесплатной вещью. Письма помогают ему получить результат, показывают пример нашей работы и потом мягко называют цену. Так он сам решает, нужна ли ему платная услуга.

## Механика (Разработчику / Маркетологу)
- Группа берётся из метки `utm_campaign=radar-<группа>` при подписке, или из того, что человек заказал бесплатно. Сохраняется в атрибут контакта, например `RADAR_GROUP`: mixing, mastering, mixmaster, remake, ghost, templates, presets, music-video, feedback (как в `crm-radar.php`). Разработчик уже сделал: человек с согласием из визита `utm_campaign=radar-<группа>` попадает в список Brevo «CRM · <группа>» — цепочку вешать на этот список.
- В Brevo → Automations одна цепочка на группу: письмо 1 сразу, письмо 2 через 3 дня, письмо 3 через 7 дней. Если человек уже купил или ответил — цепочку остановить.
- Ссылки в письмах без ручных меток: их ставит brevo-utm (`utm-links.md`).
- В каждом письме: обращение `{{ contact.FIRSTNAME | default : "there" }}`, подпись «The Solid Sound team», ссылка отписки `{{ unsubscribe }}`, строка «почему вы получили это письмо».
- **Включать цепочки — только после «ок» владельца** (CLAUDE.md: без «ок» ничего не публикуем). Перед включением — тестовое письмо себе.

## Лид-магниты и стратегии
Те же, что в `radar-replies.md` (раздел «Наши лид-магниты и стратегии»): каждое письмо 1 даёт обещанную бесплатную вещь или ведёт к ней, письмо 2 — пример и польза, письмо 3 — цена «от …». Новогодний подарок упоминать только пока блок виден на /en/free/ (до 6.01). **На 30.12 файлов на /en/free/ нет («first free drop is coming soon»)** — письма 6.1 и 7.1 написаны как «ты в списке, первая раздача придёт тебе первому». Когда пак выложат — переписать их под пак. «Первого трека со скидкой» и «теста 30 секунд» на сайте нет.

## Правила текста
- Цены — только «от …» с /en/services-prices/ и из каталога (сверено 30.12.2026, таблица в `radar-replies.md`). Скидок нет, сроков «только до пятницы» нет.
- **Отзывы не выдумываем.** `{{REVIEW}}` — только настоящая цитата клиента, который разрешил её публиковать (из CRM или с сайта), с именем или ником так, как он разрешил. Если такой цитаты нет — убрать абзац с отзывом целиком.
- **До/после** — только настоящий пример с сайта или из работ, которые клиент разрешил показывать. Ссылка по умолчанию — блок до/после на /en/services-prices/.
- Не обещаем выступления, лейблы, плейлисты и «гарантированный результат».

Общий подвал всех писем:
```
Best,
The Solid Sound team
solid-sound.net

You're getting this because you signed up at solid-sound.net. Unsubscribe: {{ unsubscribe }}
```

---

## 1. Mixing

**1.1 — сразу.** Subject: Your free mix notes are on the way · Preheader: Three checks to run while you wait.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Thanks for sending your track. An engineer will listen to the whole thing and send you written notes.

While you wait, three checks that catch most mix problems:
1. Mono: if the bass or the lead disappears, something is too wide.
2. Reference: put a released track you love next to yours at the same loudness. Louder always "wins", so match levels first.
3. Low-mids: 200–400 Hz is where home mixes get muddy. Try a small, wide cut on the busiest tracks.

Talk soon.
```

**1.2 — +3 дня.** Subject: What a mix actually changes (before/after) · Preheader: Same track, same arrangement, just mixed.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

People often ask what mixing changes if the track already sounds "fine". The quickest answer is to hear it: same song, same arrangement, before and after the mix.
→ Listen to before/after: https://solid-sound.net/en/services-prices/

{{REVIEW: "…" — client name}}

Hope our notes on your track helped. Reply to this email if anything wasn't clear.
```

**1.3 — +7 дней.** Subject: If you want us to mix it · Preheader: From €69, mastering included.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

If you'd rather hand the mix over, here's how it works with us:
- Mixing starts at €69, and stereo mastering is already included.
- You pay 50% to start and the rest only when you approve the result.
- You comment on your private page, right on the second you want changed.

→ See packages: https://solid-sound.net/en/services-prices/

No pressure. If you're mixing it yourself, we're happy you got something useful from the notes.
```

## 2. Mastering

**2.1 — сразу.** Subject: Your mastering demo: how to get the best result · Preheader: One minute of prep makes a big difference.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Thanks for asking for a mastering demo. To get the most out of it, send a mix that has:
- 4–6 dB of headroom (peaks around −6 dBFS),
- no limiter on the master bus,
- a WAV at the same sample rate as your session.

If you have a reference track you love, send it too. It tells us the sound you're after faster than words.
```

**2.2 — +3 дня.** Subject: Loud vs. clean: what mastering really does · Preheader: Hear the difference before/after.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Good mastering isn't only "louder". It makes a track sound balanced on every system: club, car, earbuds. Streaming turns everything down to around −14 LUFS anyway, so a clean master beats a squashed one.
→ Before/after examples: https://solid-sound.net/en/services-prices/

{{REVIEW: "…" — client name}}
```

**2.3 — +7 дней.** Subject: Master your release with us · Preheader: From €35 per track.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

If you liked the demo, full mastering works like this:
- Stereo Mastering Pro: €35 per track, 2 revisions.
- Stem Mastering: €59 per track, up to 8 stems.
- EP or album of 5+ tracks: −20% on each track (as shown on our price page).

→ Order or ask a question: https://solid-sound.net/en/services-prices/
```

## 3. Mix + Master

**3.1 — сразу.** Subject: How to prepare stems (saves a revision) · Preheader: A 5-minute checklist.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Thanks for getting in touch. If you plan to get a mix and master, this checklist saves time and money:
1. Export every track from bar 1, so they line up.
2. Print effects that are part of the sound; leave the master bus clean.
3. Name files clearly: "Kick", "Bass", "Lead Vox"…
4. Add a short note: tempo, key, and a reference track.
```

**3.2 — +3 дня.** Subject: From demo to finished track · Preheader: Before/after on a real project.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Here's what a full mix and master does to the same track, start to finish:
→ Before/after: https://solid-sound.net/en/services-prices/

{{REVIEW: "…" — client name}}
```

**3.3 — +7 дней.** Subject: Mix + master in one package · Preheader: From €99.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

If you want both done in one go, our Mix + Master bundles start at €99. You pay 50% to start and the rest when you're happy with the result.
→ Compare bundles: https://solid-sound.net/en/services-prices/

Not sure which one fits? Just reply with a link to your track.
```

## 4. Remake / recreation

**4.1 — сразу.** Subject: What we need for your remake · Preheader: Three things decide the package.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Thanks for your interest in a remake. Three things decide which package fits:
1. Track length (up to 3, 4 or 5 minutes).
2. How many instrument parts it has.
3. What it's for: cover, live show, vocal recording or practice.

Reply with a link to the original and these details, and we'll tell you which package fits.
```

**4.2 — +3 дня.** Subject: How a remake is made · Preheader: Replayed from scratch, sounds matched.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

A remake isn't a copy of the file. We replay every part from scratch and match the sounds, so you get a clean backing track you can use live or record over.

One honest note: if you plan to release a cover, you'll need a license for the original composition. We can advise you on that.

{{REVIEW: "…" — client name}}
```

**4.3 — +7 дней.** Subject: Remake packages and prices · Preheader: From €120.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Remake Basic starts at €120 (simple arrangements), Standard at €200 (most pop and dance tracks), and Full at €350 (dense, layered productions).
→ Order or ask a question: https://solid-sound.net/en/services-prices/
```

## 5. Ghost production

**5.1 — сразу.** Subject: How a custom track works with us · Preheader: Anonymous, full rights, your name.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Thanks for reaching out. Here's how custom production works with us:
- We make a track exclusively for you.
- It's 100% anonymous, and full rights are included: you release it under your own name.
- To start, send two or three reference tracks, the BPM and a few words about the vibe.

Have a demo or a rough idea already? Your first review is free, so you'll get honest notes before anything else: https://solid-sound.net/en/free-demo-feedback/
```

**5.2 — +3 дня.** Subject: References make the first draft land · Preheader: How to brief a producer.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

The best briefs are short: references, BPM and key, and one line on where the track will be played (club peak time, warm-up, streaming). That gets the first draft much closer to what you hear in your head.

{{REVIEW: "…" — client name}}
```

**5.3 — +7 дней.** Subject: Custom production packages · Preheader: From €350.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Custom production starts at €350 (Start), €650 (Pro) and €990 (Ultra). You pay 50% to start and the rest when you approve the track.
→ Details: https://solid-sound.net/en/services-prices/
```

## 6. Ableton templates

**6.1 — сразу.** Subject: You're on the list for our first free drop · Preheader: Plus three things to try with any template.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Thanks for joining the Solid Sound free zone. Our first free drop is on its way, and you'll get it before anyone else.

Three things to try with any template you open:
1. Solo the kick and the bass. That's where most of the weight comes from.
2. Mute everything except drums and bass. That's the backbone of the track.
3. Swap one sound for your own and rebuild the drop around it.

Working on a track right now? Your first review from our engineers is free: https://solid-sound.net/en/free-demo-feedback/
```

**6.2 — +3 дня.** Subject: Learn arrangement by taking a track apart · Preheader: The fastest way to finish more tracks.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Most unfinished tracks are 8-bar loops. A full project shows you how a track moves from intro to break to drop. Open the arrangement view of a finished project, look at where each element comes in and out, then copy that structure into your own loop.

{{REVIEW: "…" — client name}}
```

**6.3 — +7 дней.** Subject: Full templates, ready to make your own · Preheader: €24 per template.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

If you want a full project to learn from, our Ableton templates (like Pitch or Kratos) are €24 each, with a license to release what you make with them.
→ Browse templates: https://solid-sound.net/en/all-products/
```

## 7. Presets

**7.1 — сразу.** Subject: You're on the list for our first free drop · Preheader: And one tip for any preset.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Thanks for joining the Solid Sound free zone. Our first free drop is on its way, and you'll get it first.

One tip for any preset: to make it fit your track, start with the macros and the filter envelope. Small changes there do more than swapping the whole preset.

Working on a track right now? Your first review from our engineers is free: https://solid-sound.net/en/free-demo-feedback/
```

**7.2 — +3 дня.** Subject: One hero sound per drop · Preheader: Why fewer presets sound bigger.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

A common trap: three "hero" presets in one drop, all fighting for the same space. Pick one lead, keep the rest simple, and give the lead room with EQ. It sounds bigger with less.

{{REVIEW: "…" — client name}}
```

**7.3 — +7 дней.** Subject: Melodic techno presets for Serum · Preheader: €9 for the pack.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Our Melodic Techno Presets for Serum are €9, fully editable.
→ https://solid-sound.net/product/melodic-techno-presets/
```

## 8. Music for YouTube / podcasts / games (music-video)

**8.1 — сразу.** Subject: Music for your videos, without copyright worries · Preheader: What the license lets you do.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Thanks for checking out our music. Our royalty-free tracks let you:
- use them in YouTube videos, Shorts, Reels, TikTok, podcasts, films and games,
- monetize those projects,
- pay once and use the track forever, with no yearly fees and no credit required.

Full license: https://solid-sound.net/en/license/
```

**8.2 — +3 дня.** Subject: Picking music for a scene · Preheader: Mood first, genre second.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

A quick rule editors use: choose music by the mood of the scene, not by genre, and keep it 4–6 dB under the voice. If the music fights the voice, viewers leave. You can preview every track on our site before you buy.

{{REVIEW: "…" — client name}}
```

**8.3 — +7 дней.** Subject: Royalty-free tracks from €15 · Preheader: Or sound for your whole video.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Our tracks start at €15. If you need more than music, we also do post production: podcast cleanup from €40 and video sound from €90.
→ Tracks: https://solid-sound.net/en/all-products/
→ Post production: https://solid-sound.net/en/services-prices/
```

## 9. Feedback («is my mix ok?»)

**9.1 — сразу.** Subject: We got your track · Preheader: What happens next.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

Thanks for sending your track. An engineer will listen to it in full and send you honest notes on the mix and the arrangement. Your first review is free.

Meanwhile, a quick self-check: listen in mono and on phone speakers. If the bass disappears, it's too wide or too low.
```

**9.2 — +3 дня.** Subject: How to use your notes · Preheader: Fix the biggest thing first.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

A tip for using feedback: fix the single biggest issue first, bounce, and listen again the next day. Fixing everything at once usually creates new problems.
→ Before/after examples: https://solid-sound.net/en/services-prices/

{{REVIEW: "…" — client name}}
```

**9.3 — +7 дней.** Subject: Next step for your track · Preheader: Review, mix or master — your call.
```
Hi {{ contact.FIRSTNAME | default : "there" }},

If you want to keep going with us:
- another detailed review is €29,
- mixing starts at €69 (mastering included),
- mastering starts at €35 per track.

→ https://solid-sound.net/en/services-prices/
Or just reply with your next track. We'd love to hear how it turned out.
```
