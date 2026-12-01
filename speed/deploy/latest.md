# Скорость сайта — 2026-12-01 16:40 UTC

После выкладки: 2026-12-01T16:37:55Z п.22 шаг 3: гостям на кэшируемых страницах не ставится cookie pll_language (язык и так в адресе); корзина/оформление/кабинет/wc-ajax — как  (медиана 3 замеров)

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /product/infinity/ (телефон): оценка упала 60 → 51

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /product/infinity/ | телефон | **51** (-9) | 11.3 с | 2.7 с | 520 мс | 0.005 | 5412 КБ | 215 | 1.8 с |
| /en/all-products/ | телефон | **41** (-4) | 6.9 с | 2.9 с | 1231 мс | 0.036 | 1289 КБ | 86 | 2.1 с |

## Почему медленно (Lighthouse)

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1814ms · Reduce unused JavaScript −1460ms · Reduce unused CSS −530ms · Serve images in next-gen formats −530ms · Properly size images −530ms · Defer offscreen images −260ms
- тяжёлые файлы: https://js.stripe.com/v3/fingerprinted/js/elements-inner-accessory-render-e614396dc94b5762 768KB · https://newassets.hcaptcha.com/c/7c741ed332fe5a147c405fb4a7625d5975d46edffc1d41d1bf734bfd4 712KB · https://js.stripe.com/v3/fingerprinted/js/controller-with-preconnect-f2a26be5952c5bcf14a6b 482KB · https://pay.google.com/gp/p/ui/pay 424KB · https://newassets.hcaptcha.com/captcha/v1/a7305732738ccf3b7862eab7fe6d8f7b136a48f4/static/ 321KB · https://js.stripe.com/v3/?ver=3.0 318KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-payment-method-messaging-fe505415 273KB · https://hcaptcha.com/1/api.js?onload=captchaLoad&render=explicit 219KB
- скрипты грузят процессор: /product/infinity/ 2458ms · https://js.stripe.com/v3/?ver=3.0 898ms · Unattributable 509ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 378ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 339ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 324ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −2099ms · Defer offscreen images −790ms · Reduce unused CSS −790ms · Serve images in next-gen formats −620ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 1799ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1571ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1547ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 1306ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 576ms · Unattributable 494ms
