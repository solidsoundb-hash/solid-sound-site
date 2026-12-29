# Скорость сайта — 2026-12-29 05:45 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/all-products/ (телефон): страница «прыгает» при загрузке (CLS 0.111, норма до 0.1)
- /en/all-products/ (компьютер): главный блок появляется позже 1.4 → 1.8 с
- /en/all-products/ (компьютер): страница «прыгает» при загрузке (CLS 0.893, норма до 0.1)
- /product/infinity/ (компьютер): оценка упала 84 → 78
- /product/infinity/ (компьютер): главный блок появляется позже 2.2 → 2.6 с
- /en/wiki/ (компьютер): оценка упала 90 → 85

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **35** (-4) | 7.6 с | 3.5 с | 2882 мс | 0.018 | 1196 КБ | 65 | 0.4 с |
| /en/ | компьютер | **76** (-1) | 2.6 с | 1.6 с | 24 мс | 0.014 | 1201 КБ | 69 | 0.3 с |
| /en/all-products/ | телефон | **53** (+13) | 3.9 с | 3.2 с | 793 мс | 0.111 | 1062 КБ | 88 | 2.2 с |
| /en/all-products/ | компьютер | **52** (-4) | 1.8 с | 1.6 с | 223 мс | 0.893 | 1192 КБ | 97 | 0.3 с |
| /product/infinity/ | телефон | **66** (+1) | 9.5 с | 3.0 с | 71 мс | 0 | 1037 КБ | 77 | 0.3 с |
| /product/infinity/ | компьютер | **78** (-6) | 2.6 с | 1.6 с | 0 мс | 0.015 | 1037 КБ | 81 | 0.3 с |
| /en/studio-calculator/ | телефон | **82** (-2) | 3.2 с | 2.6 с | 21 мс | 0 | 1177 КБ | 60 | 1.2 с |
| /en/studio-calculator/ | компьютер | **81** (+0) | 1.7 с | 1.6 с | 0 мс | 0.075 | 1177 КБ | 60 | 1.3 с |
| /en/wiki/ | телефон | **85** (-1) | 3.3 с | 2.9 с | 75 мс | 0 | 669 КБ | 57 | 0.3 с |
| /en/wiki/ | компьютер | **85** (-5) | 1.8 с | 1.6 с | 0 мс | 0.002 | 669 КБ | 56 | 0.3 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Serve images in next-gen formats −920ms · Initial server response time was short −380ms · Reduce unused CSS −310ms · Reduce unused JavaScript −310ms · Properly size images −310ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 62KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.dff9321cfa.js.pagespeed.ce.MU 50KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB
- скрипты грузят процессор: /en/ 4417ms · Unattributable 1863ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 930ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 510ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.23fcea2af9.js.pagespee 476ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4d5e65fd7c.js.pagespeed.ce.f 288ms

### /en/ — desktop
- можно выиграть: Initial server response time was short −339ms · Reduce unused CSS −210ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 62KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.dff9321cfa.js.pagespeed.ce.MU 50KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB
- скрипты грузят процессор: /en/ 359ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.bf56a495a8.js.pagespeed.ce.-MQ 138ms · Unattributable 122ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 122ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.23fcea2af9.js.pagespee 115ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 76ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −2236ms · Reduce unused CSS −960ms · Defer offscreen images −600ms · Serve images in next-gen formats −320ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 66KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/all-products/ 1628ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.23fcea2af9.js.pagespee 1465ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 931ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 879ms · Unattributable 563ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4d5e65fd7c.js.pagespeed.ce.f 532ms

### /en/all-products/ — desktop
- можно выиграть: Reduce unused CSS −400ms · Initial server response time was short −339ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 65KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · /wp-content/uploads/0621-%D0%9E%D0%B1%D0%BB%D0%BE%D0%B6%D0%BA%D0%B0-e1755551043214-400x433 41KB
- скрипты грузят процессор: /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.23fcea2af9.js.pagespee 493ms · /en/all-products/ 418ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 301ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 208ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4d5e65fd7c.js.pagespeed.ce.f 97ms · Unattributable 86ms

### /product/infinity/ — mobile
- можно выиграть: Properly size images −490ms · Initial server response time was short −339ms · Defer offscreen images −320ms · Reduce unused CSS −320ms · Reduce unused JavaScript −320ms · Serve images in next-gen formats −320ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/xInfinity_Logo_JPG.jpg.pagespeed.ic.B0gJsE2BOS.webp 116KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 63KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 1093ms · Unattributable 331ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 270ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 210ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4d5e65fd7c.js.pagespeed.ce.f 180ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 112ms

### /product/infinity/ — desktop
- можно выиграть: Initial server response time was short −339ms · Reduce unused JavaScript −210ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 63KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /product/infinity/ 261ms · Unattributable 126ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 60ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 51ms

### /en/studio-calculator/ — mobile
- можно выиграть: Avoid multiple page redirects −1264ms · Reduce initial server response time −1241ms · Defer offscreen images −320ms · Reduce unused CSS −320ms · Reduce unused JavaScript −320ms · Serve images in next-gen formats −320ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_497_0/static/js/chunk-WidgetIframe-5ce3133963429841.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 49KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 570ms · Unattributable 254ms · https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 237ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4d5e65fd7c.js.pagespeed.ce.f 200ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 194ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 170ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1272ms · Avoid multiple page redirects −716ms · Reduce unused CSS −200ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_497_0/static/js/chunk-WidgetIframe-5ce3133963429841.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 49KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 167ms · Unattributable 84ms · https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 58ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 53ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 50ms

### /en/wiki/ — mobile
- можно выиграть: Reduce unused CSS −640ms · Initial server response time was short −339ms · Defer offscreen images −320ms · Serve images in next-gen formats −320ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/wiki/ 52KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 661ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 274ms · Unattributable 264ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 208ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4d5e65fd7c.js.pagespeed.ce.f 141ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 99ms

### /en/wiki/ — desktop
- можно выиграть: Initial server response time was short −338ms · Reduce unused CSS −210ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/wiki/ 52KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 146ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 58ms · Unattributable 55ms
