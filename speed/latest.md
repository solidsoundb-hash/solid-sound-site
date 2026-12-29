# Скорость сайта — 2026-12-29 03:12 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/ (телефон): оценка упала 55 → 39
- /en/ (компьютер): оценка упала 82 → 77
- /en/all-products/ (телефон): оценка упала 50 → 40
- /en/all-products/ (телефон): страница стала тяжелее 1058 → 1330 КБ
- /en/all-products/ (компьютер): оценка упала 67 → 56
- /en/all-products/ (компьютер): страница «прыгает» при загрузке (CLS 0.892, норма до 0.1)
- /en/studio-calculator/ (компьютер): главный блок появляется позже 1.3 → 1.7 с

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **39** (-16) | 8.4 с | 3.3 с | 911 мс | 0.027 | 1112 КБ | 63 | 0.2 с |
| /en/ | компьютер | **77** (-5) | 2.4 с | 1.3 с | 66 мс | 0.034 | 1201 КБ | 69 | 0.2 с |
| /en/all-products/ | телефон | **40** (-10) | 7.5 с | 4.0 с | 1280 мс | 0.011 | 1330 КБ | 86 | 0.3 с |
| /en/all-products/ | компьютер | **56** (-11) | 1.4 с | 1.2 с | 263 мс | 0.892 | 1245 КБ | 97 | 0.2 с |
| /product/infinity/ | телефон | **65** (-2) | 9.3 с | 2.4 с | 257 мс | 0 | 1152 КБ | 76 | 0.3 с |
| /product/infinity/ | компьютер | **84** (+0) | 2.2 с | 1.4 с | 0 мс | 0.017 | 1037 КБ | 81 | 0.2 с |
| /en/studio-calculator/ | телефон | **84** (+1) | 3.2 с | 2.4 с | 62 мс | 0 | 1177 КБ | 60 | 1.2 с |
| /en/studio-calculator/ | компьютер | **81** (-4) | 1.7 с | 1.4 с | 0 мс | 0.074 | 1177 КБ | 60 | 1.2 с |
| /en/wiki/ | телефон | **86** (+2) | 3.2 с | 2.4 с | 125 мс | 0 | 669 КБ | 56 | 1.4 с |
| /en/wiki/ | компьютер | **90** (-3) | 1.6 с | 1.2 с | 0 мс | 0.002 | 669 КБ | 56 | 0.2 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Serve images in next-gen formats −530ms · Reduce unused CSS −270ms · Reduce unused JavaScript −270ms · Initial server response time was short −231ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 67KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.dff9321cfa.js.pagespeed.ce.MU 50KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 1530ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 947ms · Unattributable 463ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 451ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.23fcea2af9.js.pagespee 444ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 318ms

### /en/ — desktop
- можно выиграть: Initial server response time was short −230ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 62KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.dff9321cfa.js.pagespeed.ce.MU 50KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB
- скрипты грузят процессор: /en/ 358ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.bf56a495a8.js.pagespeed.ce.-MQ 248ms · Unattributable 121ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 113ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.23fcea2af9.js.pagespee 110ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 67ms

### /en/all-products/ — mobile
- можно выиграть: Serve images in next-gen formats −800ms · Defer offscreen images −530ms · Reduce unused CSS −530ms · Initial server response time was short −272ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/techno-christmas-synthwave-cover.jpg 143KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 66KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.23fcea2af9.js.pagespee 2043ms · /en/all-products/ 2019ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 1367ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1294ms · Unattributable 533ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4d5e65fd7c.js.pagespeed.ce.f 520ms

### /en/all-products/ — desktop
- можно выиграть: Initial server response time was short −229ms · Defer offscreen images −160ms · Reduce unused CSS −160ms · Serve images in next-gen formats −160ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 65KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · /wp-content/uploads/0621-%D0%9E%D0%B1%D0%BB%D0%BE%D0%B6%D0%BA%D0%B0-e1755551043214-400x433 41KB
- скрипты грузят процессор: /en/all-products/ 781ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.23fcea2af9.js.pagespee 557ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 353ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 216ms · Unattributable 119ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 86ms

### /product/infinity/ — mobile
- можно выиграть: Serve images in next-gen formats −1070ms · Properly size images −1070ms · Initial server response time was short −270ms · Defer offscreen images −270ms · Reduce unused CSS −270ms · Reduce unused JavaScript −270ms
- тяжёлые файлы: /wp-content/uploads/Infinity_Logo_JPG.jpg 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 62KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 1290ms · Unattributable 336ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 334ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 294ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 242ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4d5e65fd7c.js.pagespeed.ce.f 187ms

### /product/infinity/ — desktop
- можно выиграть: Initial server response time was short −229ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 63KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /product/infinity/ 291ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 90ms · Unattributable 71ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 67ms

### /en/studio-calculator/ — mobile
- можно выиграть: Reduce initial server response time −1165ms · Avoid multiple page redirects −1109ms · Reduce unused CSS −530ms · Defer offscreen images −270ms · Serve images in next-gen formats −270ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_497_0/static/js/chunk-WidgetIframe-5ce3133963429841.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 49KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 855ms · Unattributable 343ms · https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 288ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 254ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 243ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4d5e65fd7c.js.pagespeed.ce.f 130ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1155ms · Avoid multiple page redirects −555ms · Reduce unused CSS −250ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_497_0/static/js/chunk-WidgetIframe-5ce3133963429841.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 49KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 182ms · Unattributable 89ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 84ms · https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 68ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 61ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1367ms · Reduce unused CSS −270ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/wiki/ 52KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 832ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 337ms · Unattributable 241ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 227ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 216ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.4d5e65fd7c.js.pagespeed.ce.f 165ms

### /en/wiki/ — desktop
- можно выиграть: Reduce unused CSS −290ms · Initial server response time was short −229ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/wiki/ 52KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 227ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 98ms · Unattributable 65ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 57ms
