# Скорость сайта — 2026-12-02 04:55 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/all-products/ (телефон): страница стала тяжелее 1288 → 1567 КБ
- /product/infinity/ (телефон): оценка упала 61 → 55

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **37** (-2) | 8.3 с | 3.3 с | 1124 мс | 0.06 | 1097 КБ | 65 | 1.4 с |
| /en/ | компьютер | **78** (+4) | 2.4 с | 1.2 с | 41 мс | 0.002 | 1173 КБ | 72 | 1.7 с |
| /en/all-products/ | телефон | **43** (+0) | 6.2 с | 3.0 с | 946 мс | 0.002 | 1567 КБ | 86 | 3.5 с |
| /en/all-products/ | компьютер | **83** (+6) | 1.7 с | 1.2 с | 113 мс | 0.013 | 1329 КБ | 92 | 1.5 с |
| /product/infinity/ | телефон | **55** (-6) | 11.4 с | 3.4 с | 206 мс | 0.069 | 5205 КБ | 214 | 1.7 с |
| /product/infinity/ | компьютер | **79** (+4) | 2.6 с | 1.2 с | 0 мс | 0.029 | 5078 КБ | 220 | 1.3 с |
| /en/studio-calculator/ | телефон | **88** (+5) | 3.0 с | 2.2 с | 25 мс | 0 | 1174 КБ | 65 | 1.2 с |
| /en/studio-calculator/ | компьютер | **91** (+6) | 1.2 с | 1.0 с | 0 мс | 0.077 | 1178 КБ | 65 | 1.0 с |
| /en/wiki/ | телефон | **89** (+8) | 3.1 с | 2.3 с | 76 мс | 0 | 654 КБ | 54 | 1.0 с |
| /en/wiki/ | компьютер | **90** (+13) | 1.5 с | 1.2 с | 0 мс | 0.003 | 646 КБ | 54 | 1.0 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce initial server response time −1406ms · Reduce unused CSS −530ms · Serve images in next-gen formats −530ms · Reduce unused JavaScript −270ms · Efficiently encode images −270ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/style.min.css?ver=8.7 68KB · /en/ 58KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.0df1893f10.js.pagespeed.ce.Sw 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 1627ms · /en/ 1602ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0a2f895600.js.pagespeed.ce.pVT 834ms · Unattributable 823ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 577ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 537ms

### /en/ — desktop
- можно выиграть: Reduce initial server response time −1745ms · Reduce unused CSS −160ms · Serve images in next-gen formats −160ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.0df1893f10.js.pagespeed.ce.Sw 50KB
- скрипты грузят процессор: Unattributable 283ms · /en/ 239ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 136ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 95ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 60ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0a2f895600.js.pagespeed.ce.pVT 51ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −3478ms · Defer offscreen images −800ms · Reduce unused CSS −800ms · Serve images in next-gen formats −800ms · Properly size images −270ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 55KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB
- скрипты грузят процессор: /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1366ms · /en/all-products/ 1286ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1162ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 961ms · Unattributable 434ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 354ms

### /en/all-products/ — desktop
- можно выиграть: Reduce initial server response time −1519ms · Reduce unused CSS −300ms · Defer offscreen images −290ms · Serve images in next-gen formats −290ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-600x600.png.pagespeed.ic.LMmsGBS 173KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 364ms · /en/all-products/ 363ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 306ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 250ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 239ms · Unattributable 121ms

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1726ms · Reduce unused JavaScript −1140ms · Properly size images −920ms · Serve images in next-gen formats −680ms · Reduce unused CSS −530ms · Defer offscreen images −270ms
- тяжёлые файлы: https://newassets.hcaptcha.com/c/756bfa4ed3e9661f617f1ec7d2d0ac86e4215e08b9b40936a700de8a9 690KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-accessory-render-de641955af57acee 653KB · https://pay.google.com/gp/p/ui/pay 423KB · https://js.stripe.com/v3/fingerprinted/js/controller-with-preconnect-54563a00bbeb3898ae020 385KB · https://newassets.hcaptcha.com/captcha/v1/5709b5d202568c64611af441c4b884400a142a07/static/ 328KB · https://js.stripe.com/v3/?ver=3.0 271KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-payment-method-messaging-17475c68 246KB · /wp-content/uploads/Infinity_Logo_JPG.jpg 233KB
- скрипты грузят процессор: /product/infinity/ 1266ms · https://js.stripe.com/v3/?ver=3.0 740ms · Unattributable 607ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 370ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 296ms · /wp-content/plugins/woocommerce-payments/dist/product-details.js?ver=11.2.1 255ms

### /product/infinity/ — desktop
- можно выиграть: Reduce initial server response time −1300ms · Reduce unused JavaScript −180ms
- тяжёлые файлы: https://newassets.hcaptcha.com/c/756bfa4ed3e9661f617f1ec7d2d0ac86e4215e08b9b40936a700de8a9 690KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-accessory-render-de641955af57acee 653KB · https://pay.google.com/gp/p/ui/pay 423KB · https://js.stripe.com/v3/fingerprinted/js/controller-with-preconnect-54563a00bbeb3898ae020 385KB · https://newassets.hcaptcha.com/captcha/v1/a7305732738ccf3b7862eab7fe6d8f7b136a48f4/static/ 321KB · https://js.stripe.com/v3/?ver=3.0 271KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-payment-method-messaging-17475c68 246KB · https://hcaptcha.com/1/api.js?onload=captchaLoad&render=explicit 219KB
- скрипты грузят процессор: /product/infinity/ 432ms · https://js.stripe.com/v3/?ver=3.0 143ms · Unattributable 120ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 56ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 55ms · /wp-content/plugins/woocommerce-payments/dist/product-details.js?ver=11.2.1 55ms

### /en/studio-calculator/ — mobile
- можно выиграть: Reduce initial server response time −1155ms · Defer offscreen images −270ms · Reduce unused CSS −270ms · Serve images in next-gen formats −270ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_488_0/static/js/widget.5f078add2abea76693a3.js 241KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://code.tidio.co/widget-v4/1_488_0/static/js/chunk-WidgetIframe-5f078add2abea76693a3. 137KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/themes/Impreza/css/style.min.css?ver=8.7 68KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 520ms · Unattributable 288ms · https://code.tidio.co/widget-v4/1_488_0/static/js/widget.5f078add2abea76693a3.js 233ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 211ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 196ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 108ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −963ms · Reduce unused CSS −170ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_488_0/static/js/widget.5f078add2abea76693a3.js 241KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://code.tidio.co/widget-v4/1_488_0/static/js/chunk-WidgetIframe-5f078add2abea76693a3. 137KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 136ms · Unattributable 93ms · https://code.tidio.co/widget-v4/1_488_0/static/js/widget.5f078add2abea76693a3.js 57ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 54ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1041ms · Reduce unused CSS −340ms · Defer offscreen images −270ms · Serve images in next-gen formats −270ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 41KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 507ms · Unattributable 236ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 223ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 216ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 114ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 101ms

### /en/wiki/ — desktop
- можно выиграть: Reduce initial server response time −1003ms · Reduce unused CSS −320ms · Serve images in next-gen formats −280ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 41KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · https://fonts.gstatic.com/l/font?kit=7cHAv4okm5zmbvwkAx_sfcEuiD8jvvL-NfhOdgdoow1KVvIp4hYku 32KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 121ms · Unattributable 64ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 54ms
