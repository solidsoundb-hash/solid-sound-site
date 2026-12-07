# Скорость сайта — 2026-12-07 14:14 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/all-products/ (телефон): страница стала тяжелее 1290 → 1602 КБ
- /en/all-products/ (компьютер): страница стала тяжелее 1323 → 2485 КБ

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **36** (-3) | 8.0 с | 3.3 с | 1540 мс | 0.03 | 1186 КБ | 68 | 1.8 с |
| /en/ | компьютер | **77** (+5) | 2.5 с | 1.3 с | 68 мс | 0.002 | 1190 КБ | 72 | 1.3 с |
| /en/all-products/ | телефон | **42** (-3) | 6.6 с | 2.9 с | 1051 мс | 0.015 | 1602 КБ | 87 | 2.5 с |
| /en/all-products/ | компьютер | **79** (+1) | 1.5 с | 1.2 с | 196 мс | 0.012 | 2485 КБ | 101 | 2.0 с |
| /product/infinity/ | телефон | **62** (-2) | 9.2 с | 2.7 с | 236 мс | 0 | 1140 КБ | 77 | 1.5 с |
| /product/infinity/ | компьютер | **79** (+5) | 2.5 с | 1.2 с | 0 мс | 0.035 | 1023 КБ | 80 | 1.6 с |
| /en/studio-calculator/ | телефон | **88** (+6) | 2.9 с | 2.1 с | 94 мс | 0 | 1166 КБ | 65 | 1.3 с |
| /en/studio-calculator/ | компьютер | **90** (+6) | 1.2 с | 1.0 с | 0 мс | 0.075 | 1166 КБ | 65 | 1.3 с |
| /en/wiki/ | телефон | **89** (+4) | 3.0 с | 2.1 с | 65 мс | 0 | 700 КБ | 55 | 1.3 с |
| /en/wiki/ | компьютер | **92** (+6) | 1.2 с | 1.0 с | 0 мс | 0.002 | 655 КБ | 54 | 1.3 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce initial server response time −1812ms · Reduce unused CSS −260ms · Reduce unused JavaScript −260ms · Serve images in next-gen formats −260ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.0df1893f10.js.pagespeed.ce.Sw 50KB
- скрипты грузят процессор: /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 2200ms · /en/ 1856ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0a2f895600.js.pagespeed.ce.pVT 1114ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 701ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 701ms · Unattributable 687ms

### /en/ — desktop
- можно выиграть: Reduce initial server response time −1285ms · Serve images in next-gen formats −420ms · Reduce unused CSS −160ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.0df1893f10.js.pagespeed.ce.Sw 50KB
- скрипты грузят процессор: /en/ 350ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 165ms · Unattributable 148ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 119ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 88ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0a2f895600.js.pagespeed.ce.pVT 75ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −2549ms · Reduce unused CSS −790ms · Defer offscreen images −530ms · Serve images in next-gen formats −530ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 55KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB
- скрипты грузят процессор: /en/all-products/ 2322ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1616ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1345ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 1172ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 600ms · Unattributable 559ms

### /en/all-products/ — desktop
- можно выиграть: Reduce initial server response time −1985ms · Defer offscreen images −280ms · Reduce unused CSS −160ms · Serve images in next-gen formats −160ms
- тяжёлые файлы: https://www.youtube-nocookie.com/s/player/05692067/player_embed_es6_tcl.vflset/en_US/base. 564KB · https://www.youtube-nocookie.com/s/_/ytembeds/_/js/k=ytembeds.base.en_US.f3e0FUiibJ4.2021. 225KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-600x600.png.pagespeed.ic.LMmsGBS 173KB · https://www.youtube-nocookie.com/s/_/ytembeds/_/js/k=ytembeds.base.en_US.f3e0FUiibJ4.2021. 158KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB
- скрипты грузят процессор: /en/all-products/ 706ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 552ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 444ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 342ms · Unattributable 140ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 63ms

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1515ms · Reduce unused CSS −1050ms · Serve images in next-gen formats −790ms · Reduce unused JavaScript −530ms · Properly size images −530ms · Defer offscreen images −260ms
- тяжёлые файлы: /wp-content/uploads/Infinity_Logo_JPG.jpg 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 1304ms · Unattributable 419ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 315ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 270ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 176ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 156ms

### /product/infinity/ — desktop
- можно выиграть: Reduce initial server response time −1551ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /product/infinity/ 286ms · Unattributable 108ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 99ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 89ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 62ms

### /en/studio-calculator/ — mobile
- можно выиграть: Reduce initial server response time −1252ms · Defer offscreen images −260ms · Reduce unused CSS −260ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_491_0/static/js/widget.137810cfb58db278.js 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://code.tidio.co/widget-v4/1_491_0/static/js/chunk-WidgetIframe-137810cfb58db278.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 722ms · Unattributable 384ms · https://code.tidio.co/widget-v4/1_491_0/static/js/widget.137810cfb58db278.js 293ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 260ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 240ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 195ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1336ms · Reduce unused CSS −160ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_491_0/static/js/widget.137810cfb58db278.js 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://code.tidio.co/widget-v4/1_491_0/static/js/chunk-WidgetIframe-137810cfb58db278.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 192ms · https://code.tidio.co/widget-v4/1_491_0/static/js/widget.137810cfb58db278.js 75ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 71ms · Unattributable 66ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 55ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1299ms · Defer offscreen images −260ms · Reduce unused CSS −260ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/record-clean-vocals-at-home/ 45KB · /en/wiki/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /en/wiki/ 723ms · Unattributable 365ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 330ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 224ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 143ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 118ms

### /en/wiki/ — desktop
- можно выиграть: Reduce initial server response time −1336ms · Reduce unused CSS −170ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 192ms · Unattributable 71ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 66ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 58ms
