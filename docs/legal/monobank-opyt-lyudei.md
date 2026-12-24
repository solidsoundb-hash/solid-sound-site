# monobank (plata by mono) для сайта на WooCommerce — опыт людей (Аналитик, 24.12.2026)

Задача «Задач» для Юриста: собрать опыт людей, которые подключали интернет-эквайринг monobank к WordPress/WooCommerce. Только факты со ссылками.
**Для кого и зачем:** покупатель из Европы (продюсер, диджей) должен спокойно оплатить шаблон картой, а владелец — не потерять счёт ФОП из-за блокировки.
Связанные документы Юриста: `mono-pidkliuchennia-2026-12-09.md`, `instrukciya-oplata-dlya-fop-2026-12.md`, `svodka-mono-vs-stripe-2026-11-24.md`.

**Надёжность источников:**
- **оф.** — официальный сайт monobank или госпортал;
- **отзыв** — один человек, не проверено;
- **блог** — сторонний сайт, может устареть.

Reddit, 4PDA и Telegram-чаты поиск не нашёл (закрытые или не индексируются). Видео на YouTube по этой теме с реальным опытом не нашлось — только рекламные обзоры.

## 1. Плагины для WooCommerce
| Плагин | Что известно | Источник |
|---|---|---|
| **Monobank WP Payment** (от monobank, бесплатный) | работает только с WooCommerce | [hostiq](https://hostiq.ua/blog/payment-plugins-for-wordpress/) (блог), [softonic](https://monobank-wp-payment.en.softonic.com/wordpress) |
| **Plata by Mono Extended** (Morkva, есть бесплатная и Pro) | оплата картами через эквайринг; Mono Checkout убран, потому что monobank перестал его поддерживать в API; подписки — только в Pro; ключ для теста — api.monobank.ua | [GitHub morkva](https://github.com/morkva-webstudio/mrkv-monobank-extended), [Pro](https://morkva.co.ua/shop/woocommerce-plata-by-mono-extended-pro/), [инструкция hostiq](https://hostiq.ua/wiki/ukr/woocommerce-morkva-plata-by-mono/) |
| Свой код по API | API создания счёта принимает поле `ccy` (код валюты ISO 4217, по умолчанию 980 — гривна) | [API monobank](https://monobank.ua/en/api-docs/acquiring/methods/ia/post--api--merchant--invoice--create) (оф.) |

На фрилансе есть заказы «подключить monobank к WooCommerce» — значит, у части людей плагины сразу не заработали ([freelancehunt 1](https://freelancehunt.com/en/project/integration-monobank-installment-payments/1509764.html), [freelancehunt 2](https://freelancehunt.com/en/project/developing-and-connecting-wordpress-from-woocommerce/1231572.html)).

## 2. Иностранные карты и евро
- Принимаются Visa и Mastercard любого банка, в том числе иностранного, плюс Apple Pay и Google Pay ([monobank — сравнение эквайринга](https://monobank.ua/compare/internet-acquiring), оф.).
- Комиссия: 1,3 % — украинские карты, **2 % — иностранные**:
  - [Дія.Бізнес](https://business.diia.gov.ua/finance/torgoviy-ekvayring-terminal-vid-monobank) (оф., для терминала);
  - [stexsoft](https://stexsoft.com/blog/monobank-liqpay-wayforpay) (блог);
  - [monobankfan](https://monobankfan.com.ua/ekvairynh/) (блог).
- При запуске сервиса для иностранных карт называли 1,8 % ([visitukraine](https://visitukraine.today/blog/416/monobank-launches-online-acquiring-service)). Неофициальный [monobanker](https://monobanker.com.ua/uk/internet-ekvairing/) пишет 2,5–3,5 % — противоречит остальным. **Точную ставку смотреть в кабинете.**
- **Валюта.**
  - Блог пишет: на странице оплаты сумма может быть в USD, EUR или UAH, но с карты покупателя по законодательству Украины спишут гривны ([rates.fm](https://rates.fm/ua-uk/banks/onlajn-oplata-cherez-plata-by-mono/), блог).
  - Сторонний SDK пишет: API принимает UAH (980), USD (840) и EUR (978), но удержание средств (hold) работает только в гривне; неверный код даёт ошибку 1001 ([monobank-kotlin-sdk](https://github.com/damienmiheev/monobank-kotlin-sdk), не оф.).
  - Чужой проект на GitHub выставляет счета в EUR и USD (978/840) ([OneCompany PR #199](https://github.com/SASCYT9/OneCompany/pull/199)).
  - Официального подтверждения, что **деньги придут на счёт в EUR**, не нашёл. Вопрос в банк: «в какой валюте спишут с карты покупателя из ЕС и в какой валюте придёт возмещение» (риск двойной конвертации EUR → UAH у покупателя).

## 3. Проблемы, о которых пишут люди
| Что случилось | Источник |
|---|---|
| Через несколько недель после подключения эквайринг отключили: «на рахунок ФОП надходять платежі не за заявлені товари/послуги», потом расторгли договор | [minfin 1](https://minfin.com.ua/ua/company/monobank/review/396702/) (отзыв) |
| Заблокировали ФОП и личный счёт на 60 дней, потом расторгли договор (по договору банк может держать отдельный платёж до 60 дней) | [minfin 2](https://minfin.com.ua/ua/company/monobank/review/339016/) (отзыв) |
| Продавали онлайн-курсы и обучение — эквайринг закрыли без предупреждения | [minfin 3](https://minfin.com.ua/ua/company/monobank/review/408186/) (отзыв) |
| Отказ в подключении эквайринга без объяснения причин | [minfin 4](https://minfin.com.ua/ua/company/monobank/review/371117/) (отзыв) |
| «Эквайринг ненадёжный» — внезапное отключение, ответы поддержки по шаблону со ссылкой на правила банка | [minfin 5](https://minfin.com.ua/ua/company/monobank/review/396446/) (отзыв) |
| Платежи из США на ФОП «на проверке» больше месяца | [DOU](https://dou.ua/forums/topic/39425/) (форум) |
| Сайты на Tilda monobank перестал подключать (кибербезопасность; статья старая, проверить) | [IT Ukraine](https://itukraine.org.ua/biznesam-chiyi-sajti-pratsyuyut-na-tildi-ne-pidklyuchayut-poslugi-monobank/) |

**Вывод из отзывов (не доказательство, но риск повторяется):** цифровые товары и услуги и деньги из-за границы — то, на что банк реагирует блокировкой. У нас как раз цифровые товары иностранцам. Поэтому важно сразу заявить вид деятельности «продажа цифровых товаров (шаблоны, сэмплы, музыка) иностранцам» и держать подтверждения: договор-оферту, лицензию, описания товаров.

## 4. Требования к сайту (официально)
По [базе знаний monobank](https://monobank.ua/en/knowledge-base/acquiring) (оф.), банк проверяет:
- украинскую версию сайта;
- «О нас» или оферту;
- контакты или форму связи;
- фото, описание и цену товаров;
- сайт без ошибок, все ссылки открываются;
- деятельность совпадает с той, что заявлена при подключении.

Договор: [договор эквайринга, PDF](https://monobank.ua/pdf/acquiring-main-agreement-2023-08-01.pdf) (оф.). Несоблюдение технических требований к платёжной странице — основание для отказа.

У нас UA-страницы для mono уже готовились (`mono-ua-stranitsy-2026-12-09.md`), и по решению владельца 23.12 UA — язык уровня 1.

## 5. ПРРО (фискальный чек)
- monobank: ФОП 2–3 группы должны фискализировать оплаты на карту ФОП, кроме исключений ([база знаний](https://monobank.ua/en/knowledge-base/fop/sposoby-pryimannia-oplat-na-fop-bezhotivkovi-ta-hotivkovi-rozrakhunky), оф.).
- Оплата через форму на сайте, в том числе plata by mono, требует ПРРО ([murashko-accounting](https://murashko-accounting.com.ua/blog/fop-3-grupa-rro-koly-potriben/), блог; [stexsoft](https://stexsoft.com/blog/monobank-liqpay-wayforpay), блог — Checkbox, связанный с эквайрингом).
- Противоположное мнение: ФОП-услуги, оплачиваемые только через интернет-эквайринг, могут не применять РРО ([7eminar](https://7eminar.ua/news/20185-internet-ekvairing-monobank-dlya-fopci-potriben-rro-pri-oplati-onlain), блог).
- Эквайринг mono интегрируется с Checkbox, e-check, Cashalot, Вчасно.Каса ([monobankfan](https://monobankfan.com.ua/ekvairynh/), блог); передача данных ПРРО в monopay — [sendpulse](https://sendpulse.ua/knowledge-base/landing-page/website-builder/rro-monopay).
- **Для Юриста:** продажа цифровых товаров нерезидентам — нужен ли ПРРО, решает бухгалтер или ДПС. Источники расходятся, официального разъяснения ДПС не нашёл.

## 6. Сроки подключения
- Официально: обычно до 10 минут, доставка QR-стойки — до 2 дней, терминала — 2–3 рабочих дня ([база знаний](https://monobank.ua/en/knowledge-base/acquiring), оф.); терминал — до 1 суток ([Дія.Бізнес](https://business.diia.gov.ua/finance/torgoviy-ekvayring-terminal-vid-monobank), оф.).
- Для интернет-эквайринга неофициально пишут 3–7 рабочих дней ([monobanker](https://monobanker.com.ua/uk/internet-ekvairing/), блог).
- Порядок: счёт ФОП (monobank.ua/fop) → заявка на эквайринг (monobank.ua/acquiring) → ключ API в web.monobank.ua → ключ в плагин ([hostiq](https://hostiq.ua/wiki/ukr/woocommerce-morkva-plata-by-mono/)). Возвраты и chargeback по эквайрингу mono — практических историй не нашёл.

## 7. Альтернативы, которые люди называют
- Stripe в Украине напрямую недоступен (на июнь 2026). ФОП 2–3 группы может получать валюту от нерезидентов на валютный счёт ([kompanion](https://kompanion.online/en/accept-international-payments-fop-ukraine-2026/), блог).
- Для цифровых товаров советуют merchant of record (они сами продавец и сами платят налоги): Paddle, Lemon Squeezy (~5 % с продажи) ([alignlabs](https://alignlabs.dev/guides/stripe-alternatives-for-non-us-companies), [hynogo](https://hynogo.com/stripe-alternatives-non-residents), блоги).
- Сравнения украинских эквайрингов: [bullrun](https://bullrun.top/en/payment-acquiring-ukraine/), [stexsoft](https://stexsoft.com/en/blog/monobank-liqpay-wayforpay), [mmix](https://mmix.ua/ua/pryiom-oplat-na-saiti-liqpay-wayforpay-monobank/).

## 8. Вопросы в monobank до подключения (для Юриста)
1. Можно ли продавать цифровые товары (шаблоны, сэмплы, музыка, лицензия) покупателям из ЕС через plata by mono? Нужен ли особый вид деятельности (КВЭД)?
2. В какой валюте спишут с карты покупателя из ЕС, если счёт в EUR (`ccy` 978)? В какой валюте придёт возмещение ФОП?
3. Комиссия для иностранных карт у нас: 2 % или другая?
4. Как делаются возвраты и chargeback, кто платит комиссию?
5. Нужен ли ПРРО для оплат нерезидентов за цифровые товары (вопрос бухгалтеру)?

_Оплату на сайте не включал и не трогал (запрет владельца). Это только сбор информации._
