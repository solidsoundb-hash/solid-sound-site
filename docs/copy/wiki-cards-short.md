# Вики: короткие заголовки и описания карточек (под макет Дизайнера)

Копирайтер, 22.12.2026. Макет: `reports/designer/forum-wiki/README.md` (19.12) — вики списком строк: иконка, заголовок, одна строка описания целиком, справа минуты.

**Для кого и зачем.** Новичок или продюсер (`docs/clients/personas.md`) открывает /en/wiki/ с телефона и за пару секунд видит, где его ответ. Длинные SEO-заголовки и обрезанные «…» описания мешают это сделать.

**Правила.**
- Меняется только текст карточки на /en/wiki/ и /ua/. H1, title и description статей (SEO) не трогаем.
- Заголовок карточки — до 40 знаков, описание — до 55 знаков, одна строка, без «…». В описании — цифра или конкретика из статьи (сверено с excerpt статей 22.12).
- Фактически: заголовок EN ≤ 39, описание EN ≤ 55, UA ≤ 39 / 53 знаков.
- «New» — только у статей младше 30 дней (решает код).

**Для Разработчика.** В `ss_wiki_cards()` (`src/modules/wiki.php`) добавить короткий заголовок: `slug => [icon, summary, minutes, step, short_title]`, UA — через `ss_wiki_t()`. Без короткого заголовка — как сейчас, полный title. Описание заменить в поле summary. Нагрузки на сервер не добавляет (те же 12 ч в transient).

| slug | Заголовок EN | Описание EN | Заголовок UA | Описание UA |
|---|---|---|---|---|
| ableton-cpu-latency-routing | CPU overload and latency: 9 fixes | Stop crackles and CPU spikes in Ableton. | Перевантаження CPU і затримка: 9 рішень | Без тріску і стрибків процесора в Ableton. |
| techno-rumble-kick-ableton | Techno rumble kick in Ableton | A deep rumble with stock devices, in 6 steps. | Румбл-бочка для техно в Ableton | Глибокий румбл на штатних пристроях за 6 кроків. |
| compression-sidechain-explained | Compression and sidechain explained | Attack, release, ratio, and kick vs bass. | Компресія і сайдчейн простими словами | Атака, відновлення, ratio і бочка проти баса. |
| how-loud-should-techno-master-be | How loud should a techno master be? | −14 LUFS for streaming, −9 to −6 for the club. | Якою гучною має бути техно-мастер? | −14 LUFS для стримінгу, від −9 до −6 для клубу. |
| how-to-recreate-a-sound-synth | Recreate any sound on a synth | 5 steps from reference to patch, Serum or Ableton. | Як відтворити будь-який звук на синті | 5 кроків від референсу до пресета: Serum чи Ableton. |
| reverb-width-stereo-depth | Reverb, width and depth | Place sounds front to back and left to right. | Реверб, ширина і глибина | Розставте звуки вперед-назад і вліво-вправо. |
| how-much-does-mixing-and-mastering-cost | Mixing and mastering prices in 2026 | Real prices per song and what each tier gets you. | Ціни на зведення і мастеринг у 2026 | Реальні ціни за трек і що дає кожен рівень. |
| mixing-vs-mastering | Mixing vs mastering: which do you need? | What each step fixes and what to send. | Зведення чи мастеринг: що вам потрібно? | Що виправляє кожен етап і що надсилати. |
| audio-interface-for-vocals | Audio interface for vocals | Gain, 48V and latency: set it up once, right. | Аудіоінтерфейс для запису вокалу | Гейн, 48V і затримка: налаштуйте раз і правильно. |
| balanced-vs-unbalanced-cables | Balanced vs unbalanced cables | XLR, TRS or TS: what goes where, and no hum. | Балансні і небалансні кабелі | XLR, TRS чи TS: що куди і як прибрати фон. |
| closed-back-headphones-for-recording | Closed-back headphones for vocals | Stop bleed: models, fit, levels, click track. | Закриті навушники для запису вокалу | Без протікання: моделі, посадка, рівні, клік. |
| record-clean-vocals-at-home | Record clean vocals at home | 6 free steps, no vocal booth. | Чистий вокал удома | 6 безкоштовних кроків без вокальної кабіни. |
| how-much-do-djs-get-paid | How much DJs get paid | Fees from bar gigs to festivals, and what moves you up. | Скільки заробляють діджеї | Гонорари від бару до фестивалю і що піднімає ціну. |
| how-to-promote-yourself-as-a-dj | Promote yourself as a DJ: 90 days | One set, one press kit, your first gigs. | Просування діджея: перші 90 днів | Один сет, один прес-кит, перші виступи. |
| how-to-get-booked-as-a-dj | Get booked at clubs and festivals | Who books, when to write, and a message that works. | Як потрапити в лайнап клубу | Хто бронює, коли писати і лист, на який відповідають. |
| why-labels-ignore-your-techno-demo | Why labels ignore your demo | 3 mistakes, an email template and a checklist. | Чому лейбли ігнорують ваше демо | 3 помилки, шаблон листа і чек-лист. |

Разделы и вводный текст — как в макете: «Short, practical guides from our studio: Ableton, mixing and mastering, recording at home, promotion and DJ gigs.» UA: «Короткі практичні поради від нашої студії: Ableton, зведення і мастеринг, запис удома, просування і DJ-виступи.»
