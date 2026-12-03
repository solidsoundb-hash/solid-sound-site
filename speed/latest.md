# Скорость сайта — 2026-12-03 04:52 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/ (компьютер): оценка упала 75 → 70
- /en/all-products/ (телефон): главный блок появляется позже 6.5 → 8.4 с
- /product/infinity/ (компьютер): оценка упала 79 → 72
- /product/infinity/ (компьютер): главный блок появляется позже 2.2 → 2.9 с

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **37** (+5) | 8.6 с | 3.0 с | 1401 мс | 0.002 | 1138 КБ | 67 | 1.3 с |
| /en/ | компьютер | **70** (-5) | 2.9 с | 1.8 с | 108 мс | 0.006 | 1144 КБ | 71 | 1.1 с |
| /en/all-products/ | телефон | **42** (+1) | 8.4 с | 3.3 с | 899 мс | 0.002 | 1289 КБ | 86 | 1.5 с |
| /en/all-products/ | компьютер | **78** (+10) | 1.9 с | 1.7 с | 71 мс | 0.013 | 1303 КБ | 94 | 1.4 с |
| /product/infinity/ | телефон | **63** (-2) | 8.8 с | 3.0 с | 32 мс | 0.073 | 1023 КБ | 76 | 1.2 с |
| /product/infinity/ | компьютер | **72** (-7) | 2.9 с | 1.8 с | 0 мс | 0.013 | 1023 КБ | 80 | 1.2 с |
| /en/studio-calculator/ | телефон | **80** (-2) | 3.7 с | 2.6 с | 15 мс | 0 | 1177 КБ | 65 | 1.1 с |
| /en/studio-calculator/ | компьютер | **82** (-4) | 1.7 с | 1.4 с | 0 мс | 0.077 | 1171 КБ | 65 | 1.2 с |
| /en/wiki/ | телефон | **83** (-2) | 3.4 с | 2.7 с | 24 мс | 0 | 700 КБ | 55 | 1.2 с |
| /en/wiki/ | компьютер | **84** (-4) | 1.7 с | 1.5 с | 0 мс | 0.003 | 649 КБ | 54 | 1.3 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce initial server response time −1252ms · Reduce unused JavaScript −340ms · Serve images in next-gen formats −340ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.0df1893f10.js.pagespeed.ce.Sw 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 1683ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0a2f895600.js.pagespeed.ce.pVT 1097ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1078ms · Unattributable 1039ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 665ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 536ms

### /en/ — desktop
- можно выиграть: Reduce initial server response time −1109ms · Reduce unused CSS −290ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.0df1893f10.js.pagespeed.ce.Sw 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 270ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 259ms · Unattributable 119ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 79ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 56ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1465ms · Defer offscreen images −1010ms · Reduce unused CSS −1010ms · Reduce unused JavaScript −670ms · Serve images in next-gen formats −670ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 1145ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 994ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 990ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 778ms · Unattributable 440ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 367ms

### /en/all-products/ — desktop
- можно выиграть: Reduce initial server response time −1428ms · Defer offscreen images −230ms · Reduce unused CSS −230ms · Serve images in next-gen formats −230ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-600x600.png.pagespeed.ic.LMmsGBS 173KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 451ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 446ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 170ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 159ms · Unattributable 99ms

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1214ms · Reduce unused CSS −670ms · Reduce unused JavaScript −670ms · Defer offscreen images −340ms · Serve images in next-gen formats −340ms · Properly size images −340ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/xInfinity_Logo_JPG.jpg.pagespeed.ic.B0gJsE2BOS.webp 116KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 927ms · Unattributable 319ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 210ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 207ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 112ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 104ms

### /product/infinity/ — desktop
- можно выиграть: Reduce initial server response time −1236ms · Reduce unused JavaScript −230ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /product/infinity/ 232ms · Unattributable 77ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 58ms

### /en/studio-calculator/ — mobile
- можно выиграть: Reduce initial server response time −1137ms · Reduce unused CSS −330ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_489_0/static/js/widget.a91313039e12b11d9c5a.js 241KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://code.tidio.co/widget-v4/1_489_0/static/js/chunk-WidgetIframe-a91313039e12b11d9c5a. 137KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 501ms · Unattributable 276ms · https://code.tidio.co/widget-v4/1_489_0/static/js/widget.a91313039e12b11d9c5a.js 215ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 186ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 167ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 104ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1229ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_489_0/static/js/widget.a91313039e12b11d9c5a.js 241KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://code.tidio.co/widget-v4/1_489_0/static/js/chunk-WidgetIframe-a91313039e12b11d9c5a. 137KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 119ms · Unattributable 72ms · https://code.tidio.co/widget-v4/1_489_0/static/js/widget.a91313039e12b11d9c5a.js 56ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1237ms · Reduce unused CSS −330ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/record-clean-vocals-at-home/ 45KB · /en/wiki/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /en/wiki/ 446ms · Unattributable 254ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 204ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 167ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 98ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 91ms

### /en/wiki/ — desktop
- можно выиграть: Reduce initial server response time −1282ms · Reduce unused CSS −230ms · Serve images in next-gen formats −230ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/l/font?kit=KFOBCnqEu92Fr1ME7kSn66aGLdTylUAMQXC89YmC2DPNWubEbQuYo 30KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 106ms · Unattributable 54ms
