# Скорость сайта — 2026-12-02 21:22 UTC

После выкладки: 2026-12-02T21:20:35Z Форум: язык по адресу, Ideas в палитре, меню Wiki с разделами; скрыты 32 мусорные темы Say hi (бэкап в опции ss_forum_cleanup_0212). Откат: (медиана 3 замеров)

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/all-products/ (телефон): главный блок появляется позже 5.7 → 7.4 с

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /product/infinity/ | телефон | **55** (+4) | 10.8 с | 2.8 с | 345 мс | 0.072 | 5067 КБ | 211 | 1.3 с |
| /en/all-products/ | телефон | **40** (-1) | 7.4 с | 3.2 с | 1177 мс | 0.036 | 1288 КБ | 86 | 1.4 с |

## Почему медленно (Lighthouse)

### /product/infinity/ — mobile
- можно выиграть: Reduce unused JavaScript −1570ms · Reduce initial server response time −1285ms · Reduce unused CSS −640ms · Defer offscreen images −320ms · Properly size images −320ms
- тяжёлые файлы: https://newassets.hcaptcha.com/c/70bcc78260a4fbb9c32aea20bc2717df9acd84ae07e65eef1a15818f7 685KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-accessory-render-1a4496f454938693 654KB · https://pay.google.com/gp/p/ui/pay 426KB · https://js.stripe.com/v3/fingerprinted/js/controller-with-preconnect-3a96fe28a71c025415062 386KB · https://newassets.hcaptcha.com/captcha/v1/a7305732738ccf3b7862eab7fe6d8f7b136a48f4/static/ 322KB · https://js.stripe.com/v3/?ver=3.0 272KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-payment-method-messaging-2257a085 247KB · https://hcaptcha.com/1/api.js?onload=captchaLoad&render=explicit 219KB
- скрипты грузят процессор: /product/infinity/ 1572ms · https://js.stripe.com/v3/?ver=3.0 914ms · Unattributable 669ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c4e02c79d2.js.pagespeed.ce.F 466ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 358ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 323ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1375ms · Reduce unused CSS −950ms · Defer offscreen images −900ms · Serve images in next-gen formats −630ms · Reduce unused JavaScript −320ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1726ms · /en/all-products/ 1711ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1378ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 943ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c4e02c79d2.js.pagespeed.ce.F 704ms · Unattributable 415ms
