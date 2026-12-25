# Скорость сайта — 2026-12-25 00:43 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/all-products/ (телефон): оценка упала 60 → 50
- /en/all-products/ (телефон): главный блок появляется позже 4.0 → 7.7 с
- /en/all-products/ (компьютер): оценка упала 79 → 67
- /en/all-products/ (компьютер): страница «прыгает» при загрузке (CLS 0.893, норма до 0.1)

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **55** (+13) | 8.0 с | 3.3 с | 425 мс | 0.016 | 1192 КБ | 65 | 0.2 с |
| /en/ | компьютер | **82** (+8) | 2.3 с | 1.2 с | 10 мс | 0.014 | 1197 КБ | 69 | 0.2 с |
| /en/all-products/ | телефон | **50** (-10) | 7.7 с | 2.8 с | 630 мс | 0 | 1058 КБ | 86 | 1.7 с |
| /en/all-products/ | компьютер | **67** (-12) | 1.4 с | 1.2 с | 61 мс | 0.893 | 1149 КБ | 95 | 0.2 с |
| /product/infinity/ | телефон | **67** (+4) | 8.4 с | 2.5 с | 38 мс | 0 | 1032 КБ | 76 | 1.4 с |
| /product/infinity/ | компьютер | **84** (+9) | 2.2 с | 1.2 с | 0 мс | 0.02 | 1024 КБ | 80 | 0.2 с |
| /en/studio-calculator/ | телефон | **83** (+6) | 3.2 с | 2.5 с | 8 мс | 0 | 1174 КБ | 60 | 1.1 с |
| /en/studio-calculator/ | компьютер | **85** (+6) | 1.3 с | 1.2 с | 0 мс | 0.075 | 1174 КБ | 60 | 1.4 с |
| /en/wiki/ | телефон | **84** (+6) | 3.5 с | 2.5 с | 28 мс | 0 | 666 КБ | 56 | 1.3 с |
| /en/wiki/ | компьютер | **93** (+8) | 1.3 с | 1.2 с | 0 мс | 0.002 | 665 КБ | 56 | 0.2 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce unused CSS −810ms · Reduce unused JavaScript −270ms · Serve images in next-gen formats −270ms · Properly size images −270ms · Initial server response time was short −233ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 59KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.af70756a43.js.pagespeed.ce.eo 50KB
- скрипты грузят процессор: /en/ 1428ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 530ms · Unattributable 451ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 445ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.50844f9266.js.pagespee 280ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4a2ac5c8e6.js.pagespeed.ce.G 233ms

### /en/ — desktop
- можно выиграть: Initial server response time was short −234ms · Reduce unused CSS −160ms · Serve images in next-gen formats −160ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 59KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.af70756a43.js.pagespeed.ce.eo 50KB
- скрипты грузят процессор: /en/ 259ms · Unattributable 88ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 75ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 72ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.3f223e88d8.js.pagespeed.ce._tw 60ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 56ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1681ms · Reduce unused CSS −800ms · Reduce unused JavaScript −800ms · Serve images in next-gen formats −800ms · Defer offscreen images −660ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 63KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/all-products/ 1287ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.50844f9266.js.pagespee 1227ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 922ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 681ms · Unattributable 428ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4a2ac5c8e6.js.pagespeed.ce.G 264ms

### /en/all-products/ — desktop
- можно выиграть: Initial server response time was short −234ms · Defer offscreen images −160ms · Reduce unused CSS −160ms · Serve images in next-gen formats −160ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 63KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · /wp-content/uploads/0621-%D0%9E%D0%B1%D0%BB%D0%BE%D0%B6%D0%BA%D0%B0-e1755551043214-400x433 41KB
- скрипты грузят процессор: /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.50844f9266.js.pagespee 371ms · /en/all-products/ 315ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 198ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 177ms · Unattributable 142ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4a2ac5c8e6.js.pagespeed.ce.G 80ms

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1402ms · Reduce unused CSS −540ms · Reduce unused JavaScript −540ms · Defer offscreen images −270ms · Properly size images −270ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/xInfinity_Logo_JPG.jpg.pagespeed.ic.B0gJsE2BOS.webp 116KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 59KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 748ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 265ms · Unattributable 238ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 186ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4a2ac5c8e6.js.pagespeed.ce.G 101ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 91ms

### /product/infinity/ — desktop
- можно выиграть: Initial server response time was short −234ms · Reduce unused CSS −160ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 59KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-content/uploads/xProtos_Logo_JPG-400x400.jpg.pagespeed.ic.dnJ2en_BHC.webp 35KB
- скрипты грузят процессор: /product/infinity/ 215ms · Unattributable 93ms

### /en/studio-calculator/ — mobile
- можно выиграть: Reduce initial server response time −1143ms · Avoid multiple page redirects −1109ms · Reduce unused CSS −530ms · Defer offscreen images −270ms · Serve images in next-gen formats −270ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_497_0/static/js/chunk-WidgetIframe-5ce3133963429841.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 47KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 477ms · Unattributable 235ms · https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 207ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 187ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 158ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4a2ac5c8e6.js.pagespeed.ce.G 109ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1386ms · Avoid multiple page redirects −566ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_497_0/static/js/chunk-WidgetIframe-5ce3133963429841.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 47KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 118ms · Unattributable 57ms · https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 53ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1303ms · Reduce unused CSS −270ms · Defer offscreen images −200ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 49KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 524ms · Unattributable 367ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 208ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 162ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 93ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4a2ac5c8e6.js.pagespeed.ce.G 89ms

### /en/wiki/ — desktop
- можно выиграть: Initial server response time was short −231ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 49KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 128ms · Unattributable 53ms
