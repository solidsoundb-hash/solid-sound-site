# Скорость сайта — 2026-12-02 17:02 UTC

После выкладки: 2026-12-02T16:51:44Z Вики: вариант Б (липкое меню + слайдеры, выкл. ?ss_wiki_nav=0) + форум: автоприветствие только авторам с товаром. Откат: revert (медиана 3 замеров)

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ✅ Скорость не ухудшилась

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /product/infinity/ | телефон | **62** (+7) | 10.3 с | 2.9 с | 115 мс | 0.071 | 5060 КБ | 213 | 1.3 с |
| /en/all-products/ | телефон | **48** (+8) | 5.1 с | 3.2 с | 880 мс | 0.051 | 1288 КБ | 86 | 1.4 с |

## Почему медленно (Lighthouse)

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1274ms · Reduce unused JavaScript −1230ms · Serve images in next-gen formats −470ms · Properly size images −470ms · Defer offscreen images −320ms · Reduce unused CSS −320ms
- тяжёлые файлы: https://newassets.hcaptcha.com/c/d38a67b2a1deea21bb64da888a0888e1eadab5fbc0d11b37aa61569e7 688KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-accessory-render-de641955af57acee 653KB · https://pay.google.com/gp/p/ui/pay 423KB · https://js.stripe.com/v3/fingerprinted/js/controller-with-preconnect-54563a00bbeb3898ae020 385KB · https://newassets.hcaptcha.com/captcha/v1/a7305732738ccf3b7862eab7fe6d8f7b136a48f4/static/ 322KB · https://js.stripe.com/v3/?ver=3.0 271KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-payment-method-messaging-17475c68 246KB · https://hcaptcha.com/1/api.js?onload=captchaLoad&render=explicit 219KB
- скрипты грузят процессор: /product/infinity/ 1527ms · Unattributable 788ms · https://js.stripe.com/v3/?ver=3.0 637ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 311ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 244ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 210ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1449ms · Defer offscreen images −950ms · Reduce unused CSS −950ms · Serve images in next-gen formats −630ms · Reduce unused JavaScript −200ms · Properly size images −200ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 1498ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1379ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1244ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 787ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 469ms · Unattributable 418ms
