# Скорость сайта — 2026-12-23 06:04 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/ (компьютер): оценка упала 79 → 74
- /en/all-products/ (компьютер): оценка упала 88 → 79
- /product/infinity/ (телефон): оценка упала 69 → 63
- /product/infinity/ (компьютер): оценка упала 81 → 75
- /en/studio-calculator/ (телефон): оценка упала 83 → 77
- /en/wiki/ (телефон): оценка упала 91 → 78
- /en/wiki/ (телефон): главный блок появляется позже 2.6 → 3.8 с
- /en/wiki/ (компьютер): оценка упала 91 → 85

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **42** (+4) | 8.3 с | 3.7 с | 922 мс | 0.024 | 1189 КБ | 65 | 0.4 с |
| /en/ | компьютер | **74** (-5) | 2.6 с | 1.7 с | 18 мс | 0.003 | 1194 КБ | 69 | 0.4 с |
| /en/all-products/ | телефон | **60** (+0) | 4.0 с | 3.3 с | 519 мс | 0 | 1212 КБ | 87 | 2.5 с |
| /en/all-products/ | компьютер | **79** (-9) | 1.9 с | 1.7 с | 106 мс | 0.014 | 1179 КБ | 87 | 0.4 с |
| /product/infinity/ | телефон | **63** (-6) | 9.9 с | 3.1 с | 35 мс | 0 | 1029 КБ | 76 | 1.4 с |
| /product/infinity/ | компьютер | **75** (-6) | 2.8 с | 1.7 с | 0 мс | 0.022 | 1030 КБ | 80 | 0.4 с |
| /en/studio-calculator/ | телефон | **77** (-6) | 3.7 с | 3.0 с | 12 мс | 0 | 1172 КБ | 60 | 1.3 с |
| /en/studio-calculator/ | компьютер | **79** (-3) | 1.7 с | 1.7 с | 0 мс | 0.075 | 1172 КБ | 60 | 1.2 с |
| /en/wiki/ | телефон | **78** (-13) | 3.8 с | 3.1 с | 49 мс | 0 | 716 КБ | 57 | 1.3 с |
| /en/wiki/ | компьютер | **85** (-6) | 1.7 с | 1.7 с | 0 мс | 0.002 | 663 КБ | 55 | 0.4 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce unused JavaScript −650ms · Initial server response time was short −402ms · Reduce unused CSS −340ms · Serve images in next-gen formats −340ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 57KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.27273c67fb.js.pagespeed.ce.Tf 50KB
- скрипты грузят процессор: /en/ 2017ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.3f223e88d8.js.pagespeed.ce._tw 817ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.8bd7d3bf37.js.pagespee 719ms · Unattributable 693ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 645ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 581ms

### /en/ — desktop
- можно выиграть: Initial server response time was short −377ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 57KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.27273c67fb.js.pagespeed.ce.Tf 50KB
- скрипты грузят процессор: /en/ 316ms · Unattributable 139ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 70ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 70ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 53ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −2512ms · Reduce unused CSS −680ms · Defer offscreen images −340ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 61KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · /wp-content/uploads/0621-%D0%9E%D0%B1%D0%BB%D0%BE%D0%B6%D0%BA%D0%B0-e1755551043214-400x433 41KB
- скрипты грузят процессор: /en/all-products/ 1338ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.8bd7d3bf37.js.pagespee 1164ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 845ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 555ms · Unattributable 481ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 355ms

### /en/all-products/ — desktop
- можно выиграть: Initial server response time was short −374ms · Reduce unused CSS −230ms · Defer offscreen images −220ms · Serve images in next-gen formats −220ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 61KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · /wp-content/uploads/0621-%D0%9E%D0%B1%D0%BB%D0%BE%D0%B6%D0%BA%D0%B0-e1755551043214-400x433 41KB
- скрипты грузят процессор: /en/all-products/ 361ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.8bd7d3bf37.js.pagespee 336ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 227ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 208ms · Unattributable 133ms

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1371ms · Reduce unused JavaScript −690ms · Reduce unused CSS −350ms · Serve images in next-gen formats −350ms · Properly size images −250ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/xInfinity_Logo_JPG.jpg.pagespeed.ic.B0gJsE2BOS.webp 116KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 58KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 817ms · Unattributable 400ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 257ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 184ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 103ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 103ms

### /product/infinity/ — desktop
- можно выиграть: Initial server response time was short −375ms · Reduce unused CSS −190ms · Reduce unused JavaScript −190ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 57KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /product/infinity/ 231ms · Unattributable 64ms

### /en/studio-calculator/ — mobile
- можно выиграть: Avoid multiple page redirects −1320ms · Reduce initial server response time −1252ms · Reduce unused CSS −680ms · Defer offscreen images −300ms · Serve images in next-gen formats −300ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_497_0/static/js/chunk-WidgetIframe-5ce3133963429841.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 45KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 571ms · Unattributable 442ms · https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 210ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 159ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 143ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 102ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1229ms · Avoid multiple page redirects −782ms · Reduce unused CSS −240ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_497_0/static/js/chunk-WidgetIframe-5ce3133963429841.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 45KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 130ms · Unattributable 64ms · https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 55ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1333ms · Defer offscreen images −340ms · Reduce unused CSS −340ms · Serve images in next-gen formats −340ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/templates/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 47KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /en/wiki/ 576ms · Unattributable 367ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 219ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 198ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 116ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 93ms

### /en/wiki/ — desktop
- можно выиграть: Initial server response time was short −401ms · Reduce unused CSS −230ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 47KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 143ms · Unattributable 55ms
