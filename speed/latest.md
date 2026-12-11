# Скорость сайта — 2026-12-11 10:37 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/ (телефон): главный блок появляется позже 0.0 → 8.6 с
- /en/ (телефон): страница стала тяжелее 438 → 1179 КБ
- /en/ (компьютер): главный блок появляется позже 0.0 → 2.6 с
- /en/ (компьютер): страница стала тяжелее 429 → 1184 КБ
- /en/all-products/ (телефон): оценка упала 85 → 49
- /en/all-products/ (телефон): главный блок появляется позже 3.3 → 14.0 с
- /en/all-products/ (телефон): страница стала тяжелее 501 → 3314 КБ
- /en/all-products/ (компьютер): оценка упала 92 → 76
- /en/all-products/ (компьютер): главный блок появляется позже 1.2 → 2.5 с
- /en/all-products/ (компьютер): страница стала тяжелее 579 → 1376 КБ
- /product/infinity/ (телефон): оценка упала 91 → 64
- /product/infinity/ (телефон): главный блок появляется позже 2.7 → 9.6 с
- /product/infinity/ (телефон): страница стала тяжелее 450 → 1140 КБ
- /product/infinity/ (компьютер): оценка упала 90 → 77
- /product/infinity/ (компьютер): главный блок появляется позже 1.4 → 2.6 с
- /product/infinity/ (компьютер): страница стала тяжелее 467 → 1025 КБ
- /en/studio-calculator/ (телефон): страница стала тяжелее 958 → 1168 КБ
- /en/studio-calculator/ (компьютер): оценка упала 92 → 83
- /en/studio-calculator/ (компьютер): страница стала тяжелее 875 → 1168 КБ
- /en/wiki/ (телефон): оценка упала 93 → 82
- /en/wiki/ (телефон): главный блок появляется позже 2.5 → 3.6 с
- /en/wiki/ (телефон): страница стала тяжелее 386 → 697 КБ
- /en/wiki/ (компьютер): оценка упала 93 → 86
- /en/wiki/ (компьютер): главный блок появляется позже 1.2 → 1.7 с
- /en/wiki/ (компьютер): страница стала тяжелее 447 → 659 КБ

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **44** (+44) | 8.6 с | 2.8 с | 1003 мс | 0.025 | 1179 КБ | 65 | 0.4 с |
| /en/ | компьютер | **76** (+76) | 2.6 с | 1.6 с | 8 мс | 0.004 | 1184 КБ | 69 | 0.3 с |
| /en/all-products/ | телефон | **49** (-36) | 14.0 с | 3.2 с | 479 мс | 0.032 | 3314 КБ | 86 | 0.4 с |
| /en/all-products/ | компьютер | **76** (-16) | 2.5 с | 1.7 с | 67 мс | 0.011 | 1376 КБ | 92 | 0.3 с |
| /product/infinity/ | телефон | **64** (-27) | 9.6 с | 2.9 с | 35 мс | 0 | 1140 КБ | 75 | 1.4 с |
| /product/infinity/ | компьютер | **77** (-13) | 2.6 с | 1.6 с | 0 мс | 0.015 | 1025 КБ | 80 | 0.3 с |
| /en/studio-calculator/ | телефон | **78** (+9) | 3.6 с | 2.6 с | 228 мс | 0 | 1168 КБ | 67 | 1.3 с |
| /en/studio-calculator/ | компьютер | **83** (-9) | 1.6 с | 1.6 с | 0 мс | 0.075 | 1168 КБ | 65 | 1.2 с |
| /en/wiki/ | телефон | **82** (-11) | 3.6 с | 2.9 с | 11 мс | 0 | 697 КБ | 56 | 1.3 с |
| /en/wiki/ | компьютер | **86** (-7) | 1.7 с | 1.6 с | 0 мс | 0.002 | 659 КБ | 55 | 0.4 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce unused JavaScript −940ms · Serve images in next-gen formats −940ms · Reduce unused CSS −630ms · Initial server response time was short −355ms · Properly size images −210ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.f88b8a58c9.js.pagespeed.ce.1l 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 1443ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 973ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0f670ca291.js.pagespeed.ce.Ymi 719ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.335751d0c3.js.pagespee 560ms · Unattributable 475ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 459ms

### /en/ — desktop
- можно выиграть: Initial server response time was short −333ms · Reduce unused CSS −170ms · Serve images in next-gen formats −160ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.f88b8a58c9.js.pagespeed.ce.1l 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 287ms · Unattributable 86ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0f670ca291.js.pagespeed.ce.Ymi 78ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 74ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 68ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 61ms

### /en/all-products/ — mobile
- можно выиграть: Defer offscreen images −10790ms · Serve images in next-gen formats −9840ms · Properly size images −9240ms · Reduce unused CSS −960ms · Initial server response time was short −371ms
- тяжёлые файлы: /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007.png 1910KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 55KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB
- скрипты грузят процессор: /en/all-products/ 1514ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 980ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.335751d0c3.js.pagespee 917ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 633ms · Unattributable 433ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.17f4931df1.js.pagespeed.ce.f 395ms

### /en/all-products/ — desktop
- можно выиграть: Initial server response time was short −333ms · Defer offscreen images −210ms · Reduce unused CSS −210ms · Serve images in next-gen formats −210ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-600x600.png.pagespeed.ic.LMmsGBS 173KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 55KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 352ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 345ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.335751d0c3.js.pagespee 297ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 190ms · Unattributable 98ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 54ms

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1380ms · Reduce unused JavaScript −950ms · Serve images in next-gen formats −950ms · Reduce unused CSS −640ms · Properly size images −640ms · Defer offscreen images −320ms
- тяжёлые файлы: /wp-content/uploads/Infinity_Logo_JPG.jpg 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 778ms · Unattributable 326ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 185ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 174ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 141ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.17f4931df1.js.pagespeed.ce.f 130ms

### /product/infinity/ — desktop
- можно выиграть: Initial server response time was short −335ms · Reduce unused CSS −210ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /product/infinity/ 193ms · Unattributable 81ms

### /en/studio-calculator/ — mobile
- можно выиграть: Reduce initial server response time −1254ms · Reduce unused CSS −640ms · Defer offscreen images −320ms · Serve images in next-gen formats −320ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_492_0/static/js/widget.8158a6208eebf126.js 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_492_0/static/js/chunk-WidgetIframe-8158a6208eebf126.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 484ms · Unattributable 358ms · https://code.tidio.co/widget-v4/1_492_0/static/js/widget.8158a6208eebf126.js 350ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 193ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 155ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.17f4931df1.js.pagespeed.ce.f 89ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1209ms · Reduce unused CSS −170ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_492_0/static/js/widget.8158a6208eebf126.js 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_492_0/static/js/chunk-WidgetIframe-8158a6208eebf126.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 126ms · Unattributable 91ms · https://code.tidio.co/widget-v4/1_492_0/static/js/widget.8158a6208eebf126.js 52ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1278ms · Reduce unused CSS −640ms · Defer offscreen images −320ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 44KB · /en/wiki/techno-rumble-kick-ableton/ 43KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/l/font?kit=KFOBCnqEu92Fr1ME7kSn66aGLdTylUAMQXC89YmC2DPNWubEbQuYo 30KB
- скрипты грузят процессор: /en/wiki/ 536ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 210ms · Unattributable 204ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 156ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 92ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.17f4931df1.js.pagespeed.ce.f 90ms

### /en/wiki/ — desktop
- можно выиграть: Initial server response time was short −361ms · Reduce unused CSS −210ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 43KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 137ms · Unattributable 83ms
