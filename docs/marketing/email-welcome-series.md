# Приветственная серия Brevo — 4 письма (EN, черновик)

Копирайтер, 22.12.2026. Пункт 4 из `docs/plan-marketing-from-23-12.md` (Копирайтер + Маркетолог). **Отправка и включение автоматизации — только после «ок» владельца** (`docs/owner-tasks.md`, п. 5; нужен повторный вход в Brevo).

**Для кого и зачем.** Человек оставил почту на `/en/free/` или поставил галочку на `/en/free-demo-feedback/` (список Brevo «Free Pack», id 3). В форме он выбрал, кто он: Producer / beatmaker, DJ, Learning music production, Video / content creator, Artist (need mixing & mastering), Other. Ему нужно: понять, что он получит и когда; получить пользу сразу, а не «ждите»; найти на сайте своё (шаблон, разбор трека, музыку для видео).

## Что учтено (сверено с сайтом 22.12)
1. **Пакета пока нет.** На `/en/free/` написано: «The first free drop is coming soon». Черновик E1 Маркетолога (`email-e1-welcome.md`, 28.11) обещает «Your download is here» — так отправлять нельзя. В этой серии пакет не обещан как готовый. Когда пакет выйдет — в E1 появится ссылка (строка `[если пакет готов]`).
2. **Не больше 2 писем в месяц** — это обещание есть в обеих формах. Поэтому серия растянута: день 0, 14, 30, 45.
3. **Оплата картой пока не включена** (owner-tasks, п. 1). E3 с шаблонами отправлять, только когда покупка работает. До этого E3 пропускается, серия идёт E1 → E2 → E4.
4. Бесплатный разбор трека работает уже сейчас — это главная польза в первом письме.
5. Подпись — «The Solid Sound team», без имени владельца. Цены в письмах не пишем (могут меняться).
6. Ссылки с UTM: `utm_source=brevo&utm_medium=email&utm_campaign=welcome&utm_content=e<N>_<что>`.

## Схема
| № | Когда | Кому | Цель | Главная ссылка |
|---|---|---|---|---|
| E1 | сразу | все | что будет + польза сейчас | free feedback |
| E2 | +14 дн. | по роли (3 варианта) | одна полезная статья | вики / музыка |
| E3 | +30 дн. | Producer, DJ, Learning, Other | показать шаблоны изнутри | /en/templates/ — **только если оплата работает** |
| E4 | +45 дн. | все, кто не прислал трек | вернуть к разбору трека | free feedback |

Роль — атрибут контакта Brevo из поля «I am a…». Разработчик/Маркетолог: проверить, что поле сохраняется в Brevo (если нет — E2 всем в варианте A).

---

## E1 — сразу после подписки
**Subject:** You're in. Here's what happens next
**Preheader:** Free packs by email, and free notes on your track right now.

Hi {{ contact.FIRSTNAME | default : "there" }},

Thanks for joining Solid Sound. Here's what you signed up for, so there are no surprises:

- **Free packs by email.** Ableton templates, presets and samples. The first one is still in the studio. When it's ready, it comes straight to this inbox.
- **Two emails a month, at most.** No daily promos.

`[если пакет готов: заменить первый пункт на «Your free pack is ready: [Download →](…utm_content=e1_download)»]`

**Something you can use today:** free feedback on your track. Send a link to a WIP or a finished track. Our engineers reply by email with honest notes on the arrangement, the mix and the master. You don't need an account.

**[Get free feedback on your track →](https://solid-sound.net/en/free-demo-feedback/?utm_source=brevo&utm_medium=email&utm_campaign=welcome&utm_content=e1_feedback)**

Talk soon,
The Solid Sound team

_You're getting this because you signed up at solid-sound.net. [Unsubscribe]({{ unsubscribe }})_

---

## E2 — через 14 дней, по роли

### E2-A: Producer / beatmaker, Learning music production, Other
**Subject:** The low end most techno tracks get wrong
**Preheader:** A deep rumble kick with stock Ableton devices, in 6 steps.

Hi {{ contact.FIRSTNAME | default : "there" }},

When people send us tracks for feedback, the most common problem is the low end. The kick and the bass fight each other, and the track sounds small on a club system.

We wrote a short guide on building a techno rumble kick in Ableton with stock devices only: a reverb send, saturation, EQ and sidechain, with the exact settings in 6 steps. It takes about 4 minutes to read.

**[Read: Techno rumble kick in Ableton →](https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/?utm_source=brevo&utm_medium=email&utm_campaign=welcome&utm_content=e2a_rumble)**

Then check your master: about −14 LUFS for streaming, −9 to −6 for the club. [How loud should a techno master be? →](https://solid-sound.net/en/wiki/how-loud-should-techno-master-be/?utm_source=brevo&utm_medium=email&utm_campaign=welcome&utm_content=e2a_lufs)

The Solid Sound team

_[Unsubscribe]({{ unsubscribe }})_

### E2-B: DJ
**Subject:** How DJs actually get booked
**Preheader:** Who books, when to write, and a message that gets answered.

Hi {{ contact.FIRSTNAME | default : "there" }},

Most booking messages get ignored for the same reasons: they go to the wrong person, at the wrong time, with no recorded set attached.

Our guide explains who books DJs at clubs and festivals, when to reach out, and gives a short message template you can adapt.

**[Read: How to get booked at clubs and festivals →](https://solid-sound.net/en/wiki/how-to-get-booked-as-a-dj/?utm_source=brevo&utm_medium=email&utm_campaign=welcome&utm_content=e2b_booked)**

Just starting out? Here's a 90-day plan: one recorded set, a one-page press kit, short clips every week. [Your first 90 days as a DJ →](https://solid-sound.net/en/wiki/how-to-promote-yourself-as-a-dj/?utm_source=brevo&utm_medium=email&utm_campaign=welcome&utm_content=e2b_90days)

The Solid Sound team

_[Unsubscribe]({{ unsubscribe }})_

### E2-C: Video / content creator
**Subject:** Music for your next video, licensed once
**Preheader:** Full-length tracks you can use in videos, podcasts and business projects.

Hi {{ contact.FIRSTNAME | default : "there" }},

If you make videos, here's the part of Solid Sound for you: full-length tracks licensed for videos, podcasts and business projects. You buy the license once, and there are no fees per view or per stream.

Each track page lists the mood, the tempo, the length and what the license covers, so you know before you buy whether it fits your edit.

**[Browse music for video →](https://solid-sound.net/en/music/?utm_source=brevo&utm_medium=email&utm_campaign=welcome&utm_content=e2c_music)**

The Solid Sound team

_[Unsubscribe]({{ unsubscribe }})_

### E2-D: Artist (need mixing & mastering)
**Subject:** Mixing or mastering: which one does your track need?
**Preheader:** What each step fixes, and what to send an engineer.

Hi {{ contact.FIRSTNAME | default : "there" }},

"Do I need mixing, mastering or both?" is the question we hear most from artists. The short answer: mixing fixes how the parts sit together, and mastering makes the finished mix sound right everywhere.

Our guide explains how to tell which one your track needs and what to send an engineer.

**[Read: Mixing vs mastering →](https://solid-sound.net/en/wiki/mixing-vs-mastering/?utm_source=brevo&utm_medium=email&utm_campaign=welcome&utm_content=e2d_mixmaster)**

Not sure? Send us the track. The first feedback is free. [Get free feedback →](https://solid-sound.net/en/free-demo-feedback/?utm_source=brevo&utm_medium=email&utm_campaign=welcome&utm_content=e2d_feedback)

The Solid Sound team

_[Unsubscribe]({{ unsubscribe }})_

---

## E3 — через 30 дней (только если оплата работает)
Кому: Producer / beatmaker, DJ, Learning music production, Other.

**Subject:** Open a finished techno track and see how it's built
**Preheader:** Full Ableton projects with stock devices only. No plugins to buy.

Hi {{ contact.FIRSTNAME | default : "there" }},

Tutorials show one trick at a time. A finished project shows all of them working together.

Our Ableton templates are full club tracks, 3:49 to 7:34 long, saved as open Live projects. They use Ableton's stock devices only, so they open on PC or Mac without third-party plugins. Solo any track and see how the groove is layered, how the drop builds and how the low end stays tight.

Each template page has a full preview, the BPM, the key, the track count and the Live version, so you know what you get before you buy.

**[See the templates →](https://solid-sound.net/en/templates/?utm_source=brevo&utm_medium=email&utm_campaign=welcome&utm_content=e3_templates)**

You can release your own track built from a template once you've changed all the main melodies. The details are on our [license page](https://solid-sound.net/en/license/?utm_source=brevo&utm_medium=email&utm_campaign=welcome&utm_content=e3_license).

The Solid Sound team

_[Unsubscribe]({{ unsubscribe }})_

---

## E4 — через 45 дней (кто ещё не прислал трек)
**Subject:** What's holding your track back?
**Preheader:** Send one link. Get honest notes from our engineers, free.

Hi {{ contact.FIRSTNAME | default : "there" }},

A quick reminder that our free track feedback is still open.

Send a link to one track: SoundCloud, Google Drive, Dropbox, anything we can play. Tell us what bothers you, or leave it to us. Our engineers reply by email with notes on the arrangement, the mix and the master: what works, what doesn't, and what to try first.

**[Send your track →](https://solid-sound.net/en/free-demo-feedback/?utm_source=brevo&utm_medium=email&utm_campaign=welcome&utm_content=e4_feedback)**

The Solid Sound team

_[Unsubscribe]({{ unsubscribe }})_

---

## Перед отправкой (Маркетолог / Тестировщик)
- Все ссылки ведут на живые страницы: вики, формы, /en/music/, /en/templates/, /en/license/ — 200 (проверено 22.12).
- Роль «I am a…» доходит до Brevo как атрибут? Если нет — E2-A всем, кроме тех, кто пришёл с формы разбора трека (им E2-D).
- E4: условие «не отправлял трек» — по списку/атрибуту из формы разбора. Если его нет — E4 всем.
- Тест каждого письма себе в Brevo, ПК + телефон, ссылки кликаются, UTM доходят.
- Старый E1 (`email-e1-welcome.md`) заменить этим E1 или поправить его первый абзац: пакета пока нет.
