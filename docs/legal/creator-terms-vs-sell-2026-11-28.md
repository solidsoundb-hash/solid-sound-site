# Creator Terms и страница Sell: где расходятся (Юрист, 28.11.2026)

Задача от «Задач»: в Creator Terms до сих пор обещаны 70 % / 85 % на 12 месяцев, а на Sell это уже убрано. Сайт не менял, решает владелец.
Снимки «до» лежат на ветке `shots-legal`, папка `sell-before/`.

## Что расходится

| # | Creator Terms (/en/creator-terms/, стр. 1972) | Sell (/sell/, код `src/custom.php` ~1500) | Насколько важно |
|---|---|---|---|
| 1 | §4: «Standard rate: 70 % of the net sale price» | «Revenue share: Being finalised — sent to you in writing before your products go on sale» | **Важно.** При регистрации автор ставит галочку «I agree to the Creator Terms», значит в договоре 70 %. Сайт обещает в договоре одно, а в рекламе другое |
| 2 | §4: «Founding Creators: first 20 … receive 85 % for 12 months» | FAQ: «Founding Creator = badge + priority promotion» | **Важно.** Одно и то же слово означает разные обещания |
| 3 | §4: «We may change rates … with 30 days' notice» | — | Связан с п. 1 |
| 4 | §9: «Your remaining balance above the payout minimum will be paid out» | «Payouts start once our payment setup is live» | Мелочь: «минимум выплаты» пока не задан |
| 5 | §2: «We review applications within 24 hours on business days» | «Open your dashboard — it opens right away» | Мелочь, не юридическая |

Сейчас от этого вреда нет: у сторонних авторов 0 товаров и 0 продаж [точно: `docs/authors/start-2026-11-25.md`]. Но первый же автор, который загрузит товар, получит договор с 70 % / 85 % [вероятно, суд или спор опирался бы на Creator Terms, а не на рекламный текст].

## Почему лучше пока не писать проценты (рекомендация — вариант А)

Доля автора зависит от схемы оплаты, а она ещё не выбрана. Почему (подробно в `oplata-i-vyplaty-avtoram-2026-11-24.md`):
- ФОП платит единый налог со всей суммы, включая долю автора.
- При выплате автору-нерезиденту удерживается 15 % [вероятно].
- Через Stripe Connect автору могут добавиться комиссии.

70 % «после налогов и комиссий» при одной схеме и при другой — это разные деньги.

## Вариант А (рекомендую): убрать проценты из Creator Terms, как на Sell

Замены в Creator Terms (EN, для сайта):

§4 «Your share» — заменить три пункта на:
> - Your revenue share is set out in a written offer we send you before any of your products go on sale. Nothing is sold until you accept it.
> - Once agreed, your share applies to every sale while the offer is in force. We may change it for future sales only with 30 days' notice by email; sales already made never change.

Founding Creators (тоже в §4, отдельной строкой):
> - Founding Creators: the first 20 approved Creators get a Founding Creator badge and priority promotion on our homepage and social media.

§9 — заменить предложение о балансе:
> Earnings from sales already made will be paid out under the terms of your revenue-share offer.

§2 — привести в соответствие с Sell:
> Your Creator dashboard opens right after you apply. New products are checked before they go live.

«Last updated» поставить на дату выкладки.

Дальше: когда схема будет выбрана, автору уходит письменное предложение (готовый текст — `dokumenty-saita-2026-11-25.md` §4, лицензионный договор с роялти). В нём проценты и указываются.

## Вариант Б: оставить 70 / 85 и вернуть их на Sell

- Плюс: цифры привлекают авторов.
- Минус: обещание, которое при выбранной схеме может стать убыточным или невыполнимым. Менять его потом можно только с уведомлением за 30 дней.
- Если выбрать этот вариант, на Sell надо вернуть строки «70 % / 85 % для первых 20» и убрать «Being finalised».

## Что сделать после решения

- Юрист: правка страницы 1972 через `wp_alter_post`, снимки до и после.
- Копирайтер: словари DE / FR / ES.
- Робот `legal-weekly`: добавить правило «на Sell и в Creator Terms одинаковые условия».
