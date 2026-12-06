# Скорость сайта — 2026-12-06 12:38 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ✅ Скорость не ухудшилась

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **39** (+9) | 8.6 с | 2.9 с | 1187 мс | 0.026 | 1211 КБ | 73 | 1.4 с |
| /en/ | компьютер | **72** (+1) | 2.8 с | 1.6 с | 99 мс | 0.008 | 1185 КБ | 72 | 1.3 с |
| /en/all-products/ | телефон | **45** (+6) | 6.8 с | 3.2 с | 809 мс | 0.002 | 1290 КБ | 87 | 1.7 с |
| /en/all-products/ | компьютер | **78** (+7) | 2.0 с | 1.6 с | 94 мс | 0.013 | 1323 КБ | 92 | 1.8 с |
| /product/infinity/ | телефон | **64** (+3) | 9.5 с | 2.9 с | 65 мс | 0 | 1024 КБ | 77 | 1.5 с |
| /product/infinity/ | компьютер | **74** (-2) | 2.8 с | 1.6 с | 0 мс | 0.027 | 1024 КБ | 80 | 1.4 с |
| /en/studio-calculator/ | телефон | **82** (+6) | 3.5 с | 2.5 с | 21 мс | 0 | 1178 КБ | 65 | 1.3 с |
| /en/studio-calculator/ | компьютер | **84** (+0) | 1.6 с | 1.3 с | 0 мс | 0.078 | 1178 КБ | 65 | 1.4 с |
| /en/wiki/ | телефон | **85** (-1) | 3.2 с | 2.6 с | 35 мс | 0 | 701 КБ | 55 | 1.4 с |
| /en/wiki/ | компьютер | **86** (+1) | 1.6 с | 1.3 с | 0 мс | 0.002 | 655 КБ | 54 | 1.4 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce initial server response time −1450ms · Reduce unused JavaScript −640ms · Serve images in next-gen formats −510ms · Reduce unused CSS −320ms · Defer offscreen images −190ms · Properly size images −190ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.0df1893f10.js.pagespeed.ce.Sw 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 2131ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 1824ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0a2f895600.js.pagespeed.ce.pVT 916ms · Unattributable 718ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 659ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 615ms

### /en/ — desktop
- можно выиграть: Reduce initial server response time −1290ms · Serve images in next-gen formats −250ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.0df1893f10.js.pagespeed.ce.Sw 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 296ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 278ms · Unattributable 205ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 93ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0a2f895600.js.pagespeed.ce.pVT 56ms · /wp-content/plugins/solid-sound-custom/build/assets/react-dom.35f4f974f4.js.pagespeed.ce.f 55ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1669ms · Defer offscreen images −950ms · Reduce unused CSS −640ms · Serve images in next-gen formats −640ms · Reduce unused JavaScript −200ms · Properly size images −200ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 1562ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1290ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1083ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 698ms · Unattributable 420ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 406ms

### /en/all-products/ — desktop
- можно выиграть: Reduce initial server response time −1809ms · Reduce unused CSS −190ms · Defer offscreen images −180ms · Serve images in next-gen formats −180ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-600x600.png.pagespeed.ic.LMmsGBS 173KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 420ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 319ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 261ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 225ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 224ms · Unattributable 108ms

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1501ms · Reduce unused JavaScript −960ms · Defer offscreen images −320ms · Reduce unused CSS −320ms · Serve images in next-gen formats −320ms · Properly size images −320ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/xInfinity_Logo_JPG.jpg.pagespeed.ic.B0gJsE2BOS.webp 116KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 986ms · Unattributable 269ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 269ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 224ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 144ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 126ms

### /product/infinity/ — desktop
- можно выиграть: Reduce initial server response time −1449ms · Reduce unused CSS −210ms · Reduce unused JavaScript −210ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /product/infinity/ 229ms · Unattributable 110ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 59ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 58ms

### /en/studio-calculator/ — mobile
- можно выиграть: Reduce initial server response time −1272ms · Defer offscreen images −320ms · Reduce unused CSS −320ms · Serve images in next-gen formats −320ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_490_0/static/js/widget.cc04284d65c9e589766a.js 241KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://code.tidio.co/widget-v4/1_490_0/static/js/chunk-WidgetIframe-cc04284d65c9e589766a. 137KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 562ms · Unattributable 363ms · https://code.tidio.co/widget-v4/1_490_0/static/js/widget.cc04284d65c9e589766a.js 236ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 186ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 174ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 101ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1359ms · Reduce unused CSS −210ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_490_0/static/js/widget.cc04284d65c9e589766a.js 241KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://code.tidio.co/widget-v4/1_490_0/static/js/chunk-WidgetIframe-cc04284d65c9e589766a. 137KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 148ms · Unattributable 76ms · https://code.tidio.co/widget-v4/1_490_0/static/js/widget.cc04284d65c9e589766a.js 59ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 53ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1406ms · Reduce unused CSS −320ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/record-clean-vocals-at-home/ 45KB · /en/wiki/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /en/wiki/ 529ms · Unattributable 215ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 186ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 174ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 167ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 105ms

### /en/wiki/ — desktop
- можно выиграть: Reduce initial server response time −1396ms · Reduce unused CSS −210ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 126ms · Unattributable 53ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 51ms
