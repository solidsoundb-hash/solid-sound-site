# Скорость сайта — 2026-11-29 04:45 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/all-products/ (телефон): оценка упала 54 → 44
- /en/all-products/ (компьютер): оценка упала 85 → 75
- /product/infinity/ (телефон): оценка упала 64 → 54

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **34** (-2) | 7.0 с | 3.5 с | 2031 мс | 0.004 | 1154 КБ | 67 | 1.2 с |
| /en/ | компьютер | **75** (-3) | 2.7 с | 1.4 с | 71 мс | 0.002 | 1158 КБ | 71 | 1.1 с |
| /en/all-products/ | телефон | **44** (-10) | 5.1 с | 3.0 с | 1426 мс | 0.064 | 1289 КБ | 86 | 1.4 с |
| /en/all-products/ | компьютер | **75** (-10) | 1.9 с | 1.4 с | 201 мс | 0.017 | 1373 КБ | 92 | 1.3 с |
| /product/infinity/ | телефон | **54** (-10) | 10.2 с | 2.7 с | 447 мс | 0 | 5326 КБ | 212 | 1.2 с |
| /product/infinity/ | компьютер | **77** (+1) | 2.6 с | 1.4 с | 0 мс | 0.031 | 5347 КБ | 218 | 1.1 с |
| /en/studio-calculator/ | телефон | **89** (-1) | 2.7 с | 2.4 с | 93 мс | 0 | 1177 КБ | 65 | 1.0 с |
| /en/studio-calculator/ | компьютер | **88** (+0) | 1.4 с | 1.2 с | 0 мс | 0.078 | 1177 КБ | 65 | 1.3 с |
| /en/wiki/ | телефон | **90** (+0) | 2.7 с | 2.4 с | 63 мс | 0 | 654 КБ | 54 | 1.1 с |
| /en/wiki/ | компьютер | **88** (-2) | 1.4 с | 1.2 с | 0 мс | 0.002 | 654 КБ | 54 | 1.2 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce initial server response time −1197ms · Reduce unused CSS −600ms · Reduce unused JavaScript −300ms · Serve images in next-gen formats −300ms · Properly size images −160ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.4a94d68697.js.pagespeed.ce.-h 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 2891ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.d748abc7f5.js.pagespeed.ce.S 1778ms · Unattributable 1129ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 844ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 829ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0edfd39d07.js.pagespeed.ce.MGT 749ms

### /en/ — desktop
- можно выиграть: Reduce initial server response time −1066ms · Serve images in next-gen formats −380ms · Reduce unused CSS −190ms · Efficiently encode images −190ms · Properly size images −190ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.4a94d68697.js.pagespeed.ce.-h 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 343ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 141ms · Unattributable 135ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 121ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 91ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1372ms · Reduce unused CSS −1190ms · Defer offscreen images −1030ms · Serve images in next-gen formats −740ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 1678ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1607ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1590ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 907ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.d748abc7f5.js.pagespeed.ce.S 788ms · Unattributable 456ms

### /en/all-products/ — desktop
- можно выиграть: Reduce initial server response time −1307ms · Reduce unused CSS −340ms · Defer offscreen images −330ms · Serve images in next-gen formats −330ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-600x600.png.pagespeed.ic.LMmsGBS 173KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 622ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 405ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 351ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.d748abc7f5.js.pagespeed.ce.S 310ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 294ms · Unattributable 138ms

### /product/infinity/ — mobile
- можно выиграть: Reduce unused JavaScript −1260ms · Reduce initial server response time −1236ms · Reduce unused CSS −660ms · Properly size images −380ms · Defer offscreen images −360ms · Serve images in next-gen formats −360ms
- тяжёлые файлы: https://js.stripe.com/v3/fingerprinted/js/elements-inner-accessory-render-e614396dc94b5762 768KB · https://newassets.hcaptcha.com/c/b6a717a7a5334c6a9b28f2444df7edd80fc8075069c38a3f51da9a49d 702KB · https://js.stripe.com/v3/fingerprinted/js/controller-with-preconnect-f2a26be5952c5bcf14a6b 483KB · https://pay.google.com/gp/p/ui/pay 423KB · https://newassets.hcaptcha.com/captcha/v1/a7305732738ccf3b7862eab7fe6d8f7b136a48f4/static/ 321KB · https://js.stripe.com/v3/?ver=3.0 294KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-payment-method-messaging-fe505415 251KB · https://hcaptcha.com/1/api.js?onload=captchaLoad&render=explicit 219KB
- скрипты грузят процессор: /product/infinity/ 1891ms · https://js.stripe.com/v3/?ver=3.0 855ms · Unattributable 745ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.d748abc7f5.js.pagespeed.ce.S 407ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 363ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 243ms

### /product/infinity/ — desktop
- можно выиграть: Reduce initial server response time −1133ms · Reduce unused CSS −190ms · Reduce unused JavaScript −190ms · Serve images in next-gen formats −190ms
- тяжёлые файлы: https://js.stripe.com/v3/fingerprinted/js/elements-inner-accessory-render-e614396dc94b5762 768KB · https://newassets.hcaptcha.com/c/b6a717a7a5334c6a9b28f2444df7edd80fc8075069c38a3f51da9a49d 702KB · https://js.stripe.com/v3/fingerprinted/js/controller-with-preconnect-f2a26be5952c5bcf14a6b 482KB · https://pay.google.com/gp/p/ui/pay 423KB · https://newassets.hcaptcha.com/captcha/v1/a7305732738ccf3b7862eab7fe6d8f7b136a48f4/static/ 321KB · https://js.stripe.com/v3/?ver=3.0 318KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-payment-method-messaging-fe505415 251KB · https://hcaptcha.com/1/api.js?onload=captchaLoad&render=explicit 219KB
- скрипты грузят процессор: /product/infinity/ 525ms · Unattributable 215ms · https://js.stripe.com/v3/?ver=3.0 199ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 89ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 73ms · /wp-content/plugins/woocommerce-payments/dist/product-details.js?ver=11.2.1 58ms

### /en/studio-calculator/ — mobile
- можно выиграть: Reduce initial server response time −998ms · Defer offscreen images −300ms · Reduce unused CSS −300ms · Serve images in next-gen formats −300ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_488_0/static/js/widget.5f078add2abea76693a3.js 241KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://code.tidio.co/widget-v4/1_488_0/static/js/chunk-WidgetIframe-5f078add2abea76693a3. 137KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 809ms · https://code.tidio.co/widget-v4/1_488_0/static/js/widget.5f078add2abea76693a3.js 298ms · Unattributable 262ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 261ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 223ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 123ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1250ms · Reduce unused CSS −190ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_488_0/static/js/widget.5f078add2abea76693a3.js 241KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://code.tidio.co/widget-v4/1_488_0/static/js/chunk-WidgetIframe-5f078add2abea76693a3. 137KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 193ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 89ms · Unattributable 84ms · https://code.tidio.co/widget-v4/1_488_0/static/js/widget.5f078add2abea76693a3.js 74ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1089ms · Defer offscreen images −300ms · Reduce unused CSS −300ms · Serve images in next-gen formats −300ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 41KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 511ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 379ms · Unattributable 247ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 239ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 199ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.d748abc7f5.js.pagespeed.ce.S 166ms

### /en/wiki/ — desktop
- можно выиграть: Reduce initial server response time −1160ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 41KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 188ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 69ms · Unattributable 61ms
