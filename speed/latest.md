# Скорость сайта — 2027-01-01 01:39 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/all-products/ (телефон): страница стала тяжелее 1062 → 3258 КБ
- /en/all-products/ (компьютер): страница «прыгает» при загрузке (CLS 0.895, норма до 0.1)

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **54** (+19) | 8.1 с | 2.6 с | 518 мс | 0.016 | 1107 КБ | 63 | 0.3 с |
| /en/ | компьютер | **77** (+1) | 2.4 с | 1.3 с | 26 мс | 0.015 | 1201 КБ | 69 | 1.5 с |
| /en/all-products/ | телефон | **59** (+6) | 4.2 с | 3.0 с | 571 мс | 0.038 | 3258 КБ | 89 | 1.8 с |
| /en/all-products/ | компьютер | **63** (+11) | 1.4 с | 1.4 с | 134 мс | 0.895 | 1192 КБ | 97 | 0.3 с |
| /product/infinity/ | телефон | **65** (-1) | 9.7 с | 2.6 с | 44 мс | 0 | 1155 КБ | 77 | 1.4 с |
| /product/infinity/ | компьютер | **82** (+4) | 2.4 с | 1.3 с | 0 мс | 0.022 | 1038 КБ | 81 | 0.3 с |
| /en/studio-calculator/ | телефон | **78** (-4) | 3.7 с | 2.5 с | 31 мс | 0 | 1177 КБ | 60 | 1.3 с |
| /en/studio-calculator/ | компьютер | **84** (+3) | 1.4 с | 1.3 с | 0 мс | 0.075 | 1178 КБ | 60 | 1.2 с |
| /en/wiki/ | телефон | **84** (-1) | 3.4 с | 2.7 с | 8 мс | 0 | 670 КБ | 56 | 1.4 с |
| /en/wiki/ | компьютер | **90** (+5) | 1.5 с | 1.3 с | 0 мс | 0.002 | 669 КБ | 56 | 0.3 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce unused JavaScript −580ms · Serve images in next-gen formats −580ms · Initial server response time was short −314ms · Reduce unused CSS −290ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/style.min.css?ver=8.7 68KB · /en/ 67KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.dff9321cfa.js.pagespeed.ce.MU 50KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 1676ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 714ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 485ms · Unattributable 454ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.cff1fbb35d.js.pagespeed.ce.ksR 382ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.0e23494956.js.pagespee 358ms

### /en/ — desktop
- можно выиграть: Reduce initial server response time −1537ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 62KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.dff9321cfa.js.pagespeed.ce.MU 50KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB
- скрипты грузят процессор: /en/ 284ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.0e23494956.js.pagespee 206ms · Unattributable 141ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.cff1fbb35d.js.pagespeed.ce.ksR 100ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 73ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 69ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1751ms · Defer offscreen images −1120ms · Reduce unused CSS −870ms · Serve images in next-gen formats −580ms · Efficiently encode images −290ms
- тяжёлые файлы: /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007.png 1910KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/techno-christmas-synthwave-cover.jpg 143KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 66KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB
- скрипты грузят процессор: /en/all-products/ 2367ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.0e23494956.js.pagespee 1433ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 994ms · Unattributable 521ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 499ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.7306a1c3b1.js.pagespeed.ce.4 448ms

### /en/all-products/ — desktop
- можно выиграть: Initial server response time was short −279ms · Reduce unused CSS −180ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 65KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · /wp-content/uploads/0621-%D0%9E%D0%B1%D0%BB%D0%BE%D0%B6%D0%BA%D0%B0-e1755551043214-400x433 41KB
- скрипты грузят процессор: /en/all-products/ 431ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.0e23494956.js.pagespee 413ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 236ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 216ms · Unattributable 110ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.7306a1c3b1.js.pagespeed.ce.4 51ms

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1409ms · Properly size images −1160ms · Serve images in next-gen formats −870ms · Reduce unused CSS −580ms · Reduce unused JavaScript −580ms · Defer offscreen images −290ms
- тяжёлые файлы: /wp-content/uploads/Infinity_Logo_JPG.jpg 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 63KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 1129ms · Unattributable 387ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 268ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 177ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.7306a1c3b1.js.pagespeed.ce.4 137ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 109ms

### /product/infinity/ — desktop
- можно выиграть: Reduce unused CSS −360ms · Initial server response time was short −279ms · Serve images in next-gen formats −180ms · Properly size images −180ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 63KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /product/infinity/ 292ms · Unattributable 65ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 63ms

### /en/studio-calculator/ — mobile
- можно выиграть: Avoid multiple page redirects −1313ms · Reduce initial server response time −1295ms · Defer offscreen images −290ms · Reduce unused CSS −290ms · Serve images in next-gen formats −290ms · Reduce unused JavaScript −230ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_497_0/static/js/chunk-WidgetIframe-5ce3133963429841.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 49KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 532ms · Unattributable 359ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 243ms · https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 232ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 190ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.7306a1c3b1.js.pagespeed.ce.4 187ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1195ms · Avoid multiple page redirects −630ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_497_0/static/js/chunk-WidgetIframe-5ce3133963429841.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 49KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 173ms · Unattributable 110ms · https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 54ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1355ms · Reduce unused CSS −290ms · Defer offscreen images −250ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/wiki/ 52KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 589ms · Unattributable 301ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 236ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 165ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.7306a1c3b1.js.pagespeed.ce.4 117ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 103ms

### /en/wiki/ — desktop
- можно выиграть: Reduce unused CSS −310ms · Initial server response time was short −278ms · Serve images in next-gen formats −180ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/wiki/ 52KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 159ms · Unattributable 57ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 55ms
