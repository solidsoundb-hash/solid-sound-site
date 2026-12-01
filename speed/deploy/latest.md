# Скорость сайта — 2026-12-01 14:56 UTC

После выкладки: 2026-12-01T14:50:24Z Time Goes Fast: архив WAV+MP3 в закрытой папке назван TimeGoesFast_Masters_Wav_Mp3.zip; тестовый заказ проверки скачиваний — только по флаг (медиана 3 замеров)

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/all-products/ (телефон): оценка упала 54 → 45
- /en/all-products/ (телефон): главный блок появляется позже 4.8 → 6.4 с

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /product/infinity/ | телефон | **60** (-1) | 10.7 с | 2.9 с | 171 мс | 0.068 | 5095 КБ | 214 | 1.4 с |
| /en/all-products/ | телефон | **45** (-9) | 6.4 с | 3.2 с | 834 мс | 0.002 | 1288 КБ | 86 | 2.3 с |

## Почему медленно (Lighthouse)

### /product/infinity/ — mobile
- можно выиграть: Reduce unused JavaScript −1970ms · Reduce initial server response time −1362ms · Reduce unused CSS −700ms · Serve images in next-gen formats −470ms · Properly size images −470ms · Defer offscreen images −320ms
- тяжёлые файлы: https://newassets.hcaptcha.com/c/528e6fb77b078da263a5cf6148eb4a7a71382406ab684fc20a6a11ca4 710KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-accessory-render-e614396dc94b5762 653KB · https://pay.google.com/gp/p/ui/pay 422KB · https://js.stripe.com/v3/fingerprinted/js/controller-with-preconnect-f2a26be5952c5bcf14a6b 384KB · https://newassets.hcaptcha.com/captcha/v1/a7305732738ccf3b7862eab7fe6d8f7b136a48f4/static/ 321KB · https://js.stripe.com/v3/?ver=3.0 270KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-payment-method-messaging-fe505415 247KB · https://hcaptcha.com/1/api.js?onload=captchaLoad&render=explicit 219KB
- скрипты грузят процессор: /product/infinity/ 1477ms · Unattributable 633ms · https://js.stripe.com/v3/?ver=3.0 588ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 432ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 237ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 204ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −2341ms · Defer offscreen images −960ms · Reduce unused CSS −640ms · Serve images in next-gen formats −640ms · Properly size images −280ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 1535ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1208ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1134ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 815ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 405ms · Unattributable 354ms
