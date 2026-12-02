# Оплата картой на сайте + ПРРО — выбор и пошаговая инструкция (02.12.2026)

Задачи, по просьбе владельца. Статус: решение владельца. Оплату не включаем без его «да».
Токены и ключи вставляет только владелец, не в чат и не в репозиторий: репозиторий публичный.

## 1. Сравнение (цены из открытых источников на 02.12.2026, перед подключением сверить в кабинете)

| Вариант | Эквайринг | ПРРО | Фикс. в месяц | Плюсы | Минусы |
|---|---|---|---|---|---|
| **A. WayForPay** (ПРРО встроен) | ~2% иностранные карты (в обзорах встречается 2,8–3,5%, уточнить) | **0 грн** | **0** | платишь только % с продаж; чек и Z-отчёт делает сам; счёт ФОП в любом банке, в т.ч. mono | % по иностранным картам нужно подтвердить в договоре; плагин WooCommerce без фискализации, чек делает сам WayForPay |
| **B. mono + check by mono** | 1,3% укр. / 2% иностр. | check by mono | ~180 грн (цифра 2023 г., уточнить) | всё в одном приложении; связка в кабинете mono | абонплата даже при нуле продаж |
| **C. mono + Checkbox** | 1,3% / 2% | Checkbox | **348 грн** (с 19.10.2026, с НДС), 30 дней бесплатно | самый распространённый, есть плагин WooCommerce | дороже всех |
| **D. mono + ПРРО за чек** (PRRO.cloud) | 1,3% / 2% | 0,15 грн за чек | 0 | почти бесплатно | mono с ним не связан, нужна своя доработка сайта (вебхук → API), больше риска |
| **E. LiqPay (Приват)** | 1,3–1,5% / 2% | 0 грн | 0 | ПРРО бесплатный | нужен счёт в Привате; **фискализирует только платежи в гривне**, а сайт в EUR |
| **F. ПРРО ДПС «Каса»** | любой | 0 грн | 0 | бесплатно по закону | чеки вручную после каждой оплаты; не связан с эквайрингом. Только как временный вариант при единичных продажах |

**ПРРО «за процент» в чистом виде нет.** Ближе всего — WayForPay: касса бесплатна, ты платишь только % с успешных оплат. Второе по дешевизне — оплата за чек (PRRO.cloud), но там нужна доработка.

## 2. Рекомендация
1. **Старт — WayForPay (A)**, если в заявке подтвердят ~2% по иностранным картам. Нет продаж — нет расходов.
2. **Когда продаж станет много — mono + check by mono (B).** Точка перехода: разница ~0,5–1% по комиссии против ~180 грн в месяц, то есть примерно от 20–35 тыс. грн оборота в месяц mono выгоднее.
3. Если WayForPay откажет или % по иностранным картам выше 2,5% — сразу B.

Как работать с mono: рекомендованный вариант A принимает деньги на счёт ФОП в mono, счёт остаётся в mono.

## 3. Документы (общие для любого варианта, до ~16.12.2026)
ФОП оформлен на жену, всё оформляем на её ФОП.
1. **3 группа ЕН.** Заявление о переходе подать не позднее чем за 15 дней до начала квартала (п. 298.1.4 ПКУ), то есть до ~16.12.2026. Тогда 3 группа действует с 01.01.2027. Подаётся в Дие или в [кабинете налогоплательщика](https://cabinet.tax.gov.ua).
2. **КВЭДы:** 47.91, 58.29, по желанию 59.20. Добавить в Дие ([diia.gov.ua](https://diia.gov.ua)), бесплатно.
3. **КЭП** (электронная подпись) — в Дие или в приложении mono.
4. По желанию — письменная консультация бухгалтера (500–1500 грн): «3 группа, цифровые товары нерезидентам, карта на сайте, ПРРО <выбранный>».

## 4. Вариант A — WayForPay (пошагово)
1. Заявка: [wayforpay.com](https://wayforpay.com/uk) → «Підключитися». Сайт solid-sound.net, тип — цифровые товары (шаблоны и проекты Ableton), счёт для выплат — гривневый счёт ФОП в mono.
2. Попросить в заявке тариф письменно: % для украинских и иностранных карт, приём в EUR и курс конвертации.
3. После одобрения: личный кабинет → «пРРО» → подключить ([описание](https://wayforpay.com/uk/rro), [база знаний](https://help.wayforpay.com/view/446189895)). Понадобится КЭП ФОП. Касса регистрируется в ДПС, Z-отчёты сдаются автоматически.
4. В кабинете взять Merchant account и Secret key. Вставляешь их сам в плагин (шаг 6).
5. Мне — «WayForPay одобрен». Дальше сайт (раздел 6).

## 5. Вариант B — mono + check by mono (пошагово)
1. Счёт ФОП в приложении mono (на жену).
2. Заявка на эквайринг: [monobank.ua/e-comm](https://monobank.ua/e-comm) (сравнение тарифов: [monobank.ua/compare/internet-acquiring](https://monobank.ua/compare/internet-acquiring)).
3. ПРРО: в приложении mono → ФОП → «check by mono» → подключить (нужен КЭП) ([обзор](https://kosht.media/servis-prohramnykh-rro-dlia-fopiv-vid-monobank-vsi-umovy/)).
4. Связать эквайринг с кассой: [web.monobank.ua](https://web.monobank.ua) → «Інтеграції» → ПРРО → check by mono (или Checkbox: [checkbox.ua](https://checkbox.ua)).
5. Там же → «Оплата на сайті» → «Створити токен». Вставляешь сам в плагин.
6. Документация API, если понадобится: [monobank.ua/api-docs/acquiring](https://monobank.ua/api-docs/acquiring).

## 6. Сайт (Задачи / разработчик, после «да» владельца)
1. Бэкап (deploy.yml делает сам) → staging.
2. Плагин **выключенным**:
   - A: [CatCode Card Payments with WayForPay](https://wordpress.org/plugins/?p=351437) или официальный модуль из кабинета WayForPay; чек делает сам WayForPay.
   - B: [morkva Plata by Mono](https://wordpress.org/plugins/mrkv-monobank-extended) или [monopay](https://wordpress.org/plugins/monopay/); при Checkbox — [morkva Checkbox Integration](https://wordpress.org/plugins/checkbox).
3. Владелец вставляет ключ или токен.
4. Настройки: название метода «Card / Apple Pay / Google Pay», язык английский, после оплаты «Completed» (цифровой товар — сразу ссылка на скачивание).
5. Тест: метод виден только админу → скрытый товар за 1 € → оплата своей картой → заказ Completed, файл скачивается, фискальный чек на email → возврат (чек возврата).
6. Скрины до и после (ПК + A31 412×780), Lighthouse.
7. **Включает оплату для всех только владелец.**

## 7. После запуска
- Раз в квартал — декларация 3 группы (5% от дохода в гривне) и ЕСВ.
- Сверка: заказы WooCommerce = фискальные чеки.
- Возвраты — только через кабинет провайдера, чтобы был чек возврата.

## Источники
- check by mono 180 грн, mono 1,3%/2%: [ain.ua](https://ain.ua/2023/09/21/monobank-zapustyv-programne-rro-check-by/), [miisoft.com.ua](https://miisoft.com.ua/product/check-by-mono/), [pay.mbnk.biz](https://pay.mbnk.biz/), [monobank.ua/compare/internet-acquiring](https://monobank.ua/compare/internet-acquiring)
- Checkbox 348 грн с 19.10.2026: [checkbox.ua](https://checkbox.ua/), [businessidea.com.ua](https://businessidea.com.ua/checkbox-prro-oglyad/), [speka.ua](https://speka.ua/news/rro-ci-prro-shho-obrati-i-skilki-kostuje-u-2026-9dm131)
- WayForPay ПРРО 0 грн: [wayforpay.com/uk/rro](https://wayforpay.com/uk/rro), [help.wayforpay.com](https://help.wayforpay.com/view/446189895); тарифы: [wallnut.digital](https://wallnut.digital/shops/shopify/payments/integrations/), [businessidea.com.ua](https://businessidea.com.ua/ekvayring-dlya-fop-fondy-liqpay-wayforpay/), [depositfix.com](https://www.depositfix.com/payment-gateways/wayforpay)
- LiqPay ПРРО бесплатно, только гривна: [privatbank.ua/business/handbook/prro_liqpay](https://privatbank.ua/business/handbook/prro_liqpay), [liqpay.ua](https://www.liqpay.ua/information/handbook/ppo)
- ПРРО за чек: [prro.cloud](https://prro.cloud/); бессрочная лицензия: [smpospartners.com.ua](https://smpospartners.com.ua/); ПРРО ДПС бесплатно: [kassa.zp.ua](https://kassa.zp.ua/bezkoshtovnyi-prro-dps-checkbox-vchasno-kasa-chy-cashalot-shcho-vybraty-pid-stsenarii/)
- Карта на сайте → нужен ПРРО: [murashko-accounting.com.ua](https://murashko-accounting.com.ua/blog/fop-internet-magazyn-rro-2026/)
