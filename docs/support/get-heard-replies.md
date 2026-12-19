# Get heard — шаблоны ответов (EN) · «Продажи и поддержка», 16.12.2026

**Для кого и зачем:** диджей со своими треками или сетом (роль из `docs/clients/personas.md`). Он хочет, чтобы его услышали клубы.
Честный тёплый ответ в срок держит доверие, а подсказки «что доработать» мягко ведут к бесплатному разбору, сведению и мастерингу.

**Отправляет только владелец.** Я готовлю черновики и клиентам сам не пишу. Обещания берём только со страницы /get-heard/:
бесплатно; бронирования не обещаем; перед передачей спрашиваем согласие; ответ «обычно в течение двух недель».
Нельзя: называть клуб или менеджера, если владелец не разрешил; обещать выступление; давить продажей.
Срок: 14 дней с даты заявки. Кто ждёт — утренняя сводка, блок «Get heard» (⚠ при ≤ 3 днях).

Подпись:
> Best,
> Grenor — Solid Sound
> solid-sound.net

---

## А. «Сет сильный — передаём менеджеру»
Subject: Your set is going to {{venue / city}} 🎧

> Hi {{artist name}},
>
> Thanks for sending us "{{set / track title}}" — we listened to the whole thing. {{One honest, specific line: e.g. "The transition into the second hour is great, and the low end hits hard without getting muddy."}}
>
> We think it's a strong fit for {{venue / city}}, so we'd like to pass it to their manager. {{If consent is needed for this venue: "Before we do — are you happy for us to share the link and your contact email with them? Just reply "yes".}}{{If consent was already given on the form: "You already agreed to this on the form, so we're sending it this week."}}
>
> To be clear: we can't promise a booking — that's the venue's call — but your set will be heard by the right person. We'll let you know if they get back to us.
>
> Keep it up!

## Б. «Послушали — вот что доработать»
Subject: Feedback on your set

> Hi {{artist name}},
>
> Thanks for trusting us with "{{set / track title}}". We listened carefully, and before we pass it on to venue managers, a few things would make it much stronger:
>
> 1. {{Concrete point, e.g. "The kick and bass clash around 60–80 Hz, so the low end gets blurry on a big system."}}
> 2. {{Concrete point, e.g. "Two transitions (at 18:40 and 41:10) drop the energy — a longer blend or an EQ swap would keep the floor moving."}}
> 3. {{Optional: e.g. "The overall level is about 4 dB quieter than other club sets — managers often skip quiet sets in the first minute."}}
>
> None of this is hard to fix, and the core of the set is {{honest positive: e.g. "a really good track selection"}}. Send us the updated version anytime and we'll listen again.
>
> If it helps: you can get free feedback on any single track here → solid-sound.net/free-demo-feedback/. And if you'd rather have an engineer do the mix or master for you, prices are here → solid-sound.net/studio-calculator/?s=mixing. No pressure at all — the free route works too.
>
> Looking forward to the next version!

## В. «Получили, слушаем — ответим до …»
Subject: We got your set — reply by {{date}}

> Hi {{artist name}},
>
> Just a quick note: we got "{{set / track title}}" and it's in our listening queue. Our engineer listens to every submission in full, so it takes a little time — you'll hear from us by **{{date = submission + 14 days}}**.
>
> Meanwhile, if you're preparing for gigs, this guide might help: solid-sound.net/en/wiki/how-to-get-booked-as-a-dj/
>
> Talk soon!

---

### Подсказки владельцу (по-русски)
- В «А» — одна конкретная похвала, а не «great set». Город называть, только если площадка согласна.
- В «Б» — максимум 3 пункта, и в каждом время в сете или частота. Ссылки на бесплатное идут первыми, платное — вторым и без нажима.
- «В» — если не успеваем послушать за 10 дней: письмо держит обещание и даёт новую дату.
- После отправки отметь заявку: её номер в `reports/support/get-heard-done.json`, и робот перестанет её напоминать. Можно сказать мне номер, я запишу сам.

---

## Г. Автоответ на каждую заявку (решение владельца 19.12.2026)
Отправляется автоматически сразу после заявки (делаем со вт 23.12). Трём старым заявкам (Mhlungu, Kerf, BRUGGIO) — тот же текст вручную, вариант «без согласия».

Subject: Thanks for your submission — your set is on our list 🎧

**Если галочка согласия стоит:**
> Hi {{artist name}},
>
> Thank you for sending us "{{set / track title}}".
>
> Your {{set / track}} has been added to our artist list, which is reviewed by the club and festival managers and bookers we work with. If one of them is interested, we'll get in touch with you — your contact details are never shared without your OK.
>
> Please note: we can't promise a booking or a reply from every manager — that's always their decision. But your music will be in front of the right people.
>
> Best of luck, and thanks for trusting us!
> Grenor — Solid Sound
> solid-sound.net

**Если галочки нет (и для трёх старых заявок):**
> (тот же текст, но 2-й абзац:)
> We'd like to add your {{set / track}} to our artist list, which is reviewed by the club and festival managers and bookers we work with. Just reply "yes" and we'll add it — your contact details are never shared without your OK.
