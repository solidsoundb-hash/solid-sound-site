# Скорость сайта — 2026-12-15 15:07 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/all-products/ (телефон): оценка упала 49 → 40
- /en/all-products/ (компьютер): страница стала тяжелее 1376 → 5900 КБ

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **40** (-4) | 7.2 с | 2.4 с | 2187 мс | 0.029 | 1186 КБ | 65 | 0.3 с |
| /en/ | компьютер | **78** (+2) | 2.6 с | 1.3 с | 78 мс | 0.003 | 1191 КБ | 69 | 0.3 с |
| /en/all-products/ | телефон | **40** (-9) | 6.2 с | 3.1 с | 1330 мс | 0.015 | 1207 КБ | 88 | 2.1 с |
| /en/all-products/ | компьютер | **76** (+0) | 1.5 с | 1.3 с | 306 мс | 0.018 | 5900 КБ | 98 | 0.3 с |
| /product/infinity/ | телефон | **68** (+4) | 8.3 с | 2.6 с | 168 мс | 0 | 1026 КБ | 76 | 0.3 с |
| /product/infinity/ | компьютер | **82** (+5) | 2.4 с | 1.3 с | 0 мс | 0.036 | 1026 КБ | 80 | 0.3 с |
| /en/studio-calculator/ | телефон | **84** (+6) | 3.5 с | 2.3 с | 100 мс | 0 | 1170 КБ | 65 | 1.2 с |
| /en/studio-calculator/ | компьютер | **88** (+5) | 1.3 с | 1.3 с | 0 мс | 0.075 | 1170 КБ | 65 | 1.2 с |
| /en/wiki/ | телефон | **86** (+4) | 3.2 с | 2.6 с | 76 мс | 0 | 704 КБ | 56 | 1.3 с |
| /en/wiki/ | компьютер | **90** (+4) | 1.5 с | 1.3 с | 0 мс | 0.002 | 660 КБ | 55 | 0.3 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce unused CSS −760ms · Initial server response time was short −287ms · Serve images in next-gen formats −250ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.f88b8a58c9.js.pagespeed.ce.1l 50KB
- скрипты грузят процессор: /en/ 2869ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.17f4931df1.js.pagespeed.ce.f 1569ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0f670ca291.js.pagespeed.ce.Ymi 1106ms · Unattributable 1024ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.335751d0c3.js.pagespee 926ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 792ms

### /en/ — desktop
- можно выиграть: Initial server response time was short −262ms · Serve images in next-gen formats −170ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.f88b8a58c9.js.pagespeed.ce.1l 50KB
- скрипты грузят процессор: /en/ 345ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 172ms · Unattributable 157ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 110ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 80ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0f670ca291.js.pagespeed.ce.Ymi 66ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −2112ms · Defer offscreen images −800ms · Reduce unused CSS −800ms · Serve images in next-gen formats −520ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 57KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · /wp-content/uploads/0621-%D0%9E%D0%B1%D0%BB%D0%BE%D0%B6%D0%BA%D0%B0-e1755551043214-400x433 41KB
- скрипты грузят процессор: /en/all-products/ 1930ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.335751d0c3.js.pagespee 1581ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1578ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 1155ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.17f4931df1.js.pagespeed.ce.f 500ms · Unattributable 454ms

### /en/all-products/ — desktop
- можно выиграть: Initial server response time was short −263ms · Reduce unused CSS −240ms
- тяжёлые файлы: /wp-content/uploads/Techno_Christmas_Synthwave-wm.mp3 4665KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 57KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.335751d0c3.js.pagespee 558ms · /en/all-products/ 521ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 324ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 311ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.17f4931df1.js.pagespeed.ce.f 294ms · Unattributable 175ms

### /product/infinity/ — mobile
- можно выиграть: Reduce unused CSS −280ms · Reduce unused JavaScript −280ms · Properly size images −280ms · Initial server response time was short −262ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/xInfinity_Logo_JPG.jpg.pagespeed.ic.B0gJsE2BOS.webp 116KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 54KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 1181ms · Unattributable 421ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 320ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 301ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.17f4931df1.js.pagespeed.ce.f 172ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 139ms

### /product/infinity/ — desktop
- можно выиграть: Initial server response time was short −262ms · Reduce unused CSS −170ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /product/infinity/ 293ms · Unattributable 109ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 78ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 76ms

### /en/studio-calculator/ — mobile
- можно выиграть: Reduce initial server response time −1242ms · Reduce unused CSS −560ms · Defer offscreen images −280ms · Reduce unused JavaScript −280ms · Serve images in next-gen formats −280ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_494_0/static/js/widget.1f1fce74ed71f42b.js 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_494_0/static/js/chunk-WidgetIframe-1f1fce74ed71f42b.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 679ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 346ms · https://code.tidio.co/widget-v4/1_494_0/static/js/widget.1f1fce74ed71f42b.js 304ms · Unattributable 250ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 240ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.17f4931df1.js.pagespeed.ce.f 151ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1190ms · Reduce unused CSS −170ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_494_0/static/js/widget.1f1fce74ed71f42b.js 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_494_0/static/js/chunk-WidgetIframe-1f1fce74ed71f42b.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 176ms · https://code.tidio.co/widget-v4/1_494_0/static/js/widget.1f1fce74ed71f42b.js 73ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 69ms · Unattributable 65ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 64ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1256ms · Defer offscreen images −280ms · Reduce unused CSS −280ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 44KB · /en/wiki/techno-rumble-kick-ableton/ 44KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /en/wiki/ 767ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 276ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 231ms · Unattributable 229ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 140ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.17f4931df1.js.pagespeed.ce.f 126ms

### /en/wiki/ — desktop
- можно выиграть: Initial server response time was short −262ms · Reduce unused CSS −170ms · Reduce unused JavaScript −160ms · Serve images in next-gen formats −160ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 44KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 201ms · Unattributable 74ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 68ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 55ms
