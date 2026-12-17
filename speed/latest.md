# Скорость сайта — 2026-12-17 23:52 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/all-products/ (телефон): страница стала тяжелее 1207 → 1582 КБ
- /en/studio-calculator/ (телефон): оценка упала 84 → 77

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **44** (+4) | 7.2 с | 2.6 с | 1149 мс | 0.003 | 1097 КБ | 63 | 0.3 с |
| /en/ | компьютер | **77** (-1) | 2.7 с | 1.5 с | 11 мс | 0.004 | 1199 КБ | 69 | 0.3 с |
| /en/all-products/ | телефон | **59** (+19) | 4.9 с | 2.9 с | 446 мс | 0 | 1582 КБ | 83 | 1.8 с |
| /en/all-products/ | компьютер | **89** (+13) | 1.5 с | 1.4 с | 40 мс | 0.017 | 1211 КБ | 90 | 0.3 с |
| /product/infinity/ | телефон | **65** (-3) | 8.5 с | 2.7 с | 24 мс | 0.008 | 1147 КБ | 76 | 1.3 с |
| /product/infinity/ | компьютер | **81** (-1) | 2.5 с | 1.3 с | 0 мс | 0.011 | 1030 КБ | 80 | 0.3 с |
| /en/studio-calculator/ | телефон | **77** (-7) | 3.7 с | 2.8 с | 97 мс | 0 | 1171 КБ | 60 | 1.2 с |
| /en/studio-calculator/ | компьютер | **85** (-3) | 1.4 с | 1.4 с | 0 мс | 0.075 | 1171 КБ | 60 | 1.2 с |
| /en/wiki/ | телефон | **85** (-1) | 3.3 с | 2.7 с | 11 мс | 0 | 711 КБ | 56 | 1.2 с |
| /en/wiki/ | компьютер | **91** (+1) | 1.4 с | 1.3 с | 0 мс | 0.002 | 663 КБ | 55 | 0.3 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce unused CSS −840ms · Serve images in next-gen formats −840ms · Reduce unused JavaScript −560ms · Initial server response time was short −306ms · Efficiently encode images −280ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/style.min.css?ver=8.7 68KB · /en/ 57KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.27273c67fb.js.pagespeed.ce.Tf 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 2391ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1117ms · Unattributable 954ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0f670ca291.js.pagespeed.ce.Ymi 881ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.8bd7d3bf37.js.pagespee 618ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 596ms

### /en/ — desktop
- можно выиграть: Serve images in next-gen formats −360ms · Efficiently encode images −330ms · Initial server response time was short −273ms · Reduce unused CSS −180ms · Reduce unused JavaScript −180ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 62KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.27273c67fb.js.pagespeed.ce.Tf 50KB
- скрипты грузят процессор: /en/ 246ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 73ms · Unattributable 70ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 63ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 57ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1756ms · Defer offscreen images −1400ms · Serve images in next-gen formats −860ms · Reduce unused CSS −580ms · Properly size images −580ms · Efficiently encode images −290ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/techno-christmas-synthwave-cover.jpg 143KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 59KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB
- скрипты грузят процессор: /en/all-products/ 1077ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1034ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.8bd7d3bf37.js.pagespee 803ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 709ms · Unattributable 342ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 281ms

### /en/all-products/ — desktop
- можно выиграть: Initial server response time was short −277ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 59KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · /wp-content/uploads/0621-%D0%9E%D0%B1%D0%BB%D0%BE%D0%B6%D0%BA%D0%B0-e1755551043214-400x433 41KB
- скрипты грузят процессор: /en/all-products/ 346ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 218ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.8bd7d3bf37.js.pagespee 218ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 150ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 149ms · Unattributable 100ms

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1306ms · Serve images in next-gen formats −570ms · Properly size images −570ms · Defer offscreen images −290ms · Reduce unused CSS −290ms · Reduce unused JavaScript −290ms
- тяжёлые файлы: /wp-content/uploads/Infinity_Logo_JPG.jpg 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 57KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 804ms · Unattributable 346ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 202ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 163ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 152ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 121ms

### /product/infinity/ — desktop
- можно выиграть: Initial server response time was short −273ms · Reduce unused CSS −180ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 58KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /product/infinity/ 183ms · Unattributable 97ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 51ms

### /en/studio-calculator/ — mobile
- можно выиграть: Avoid multiple page redirects −1310ms · Reduce initial server response time −1153ms · Defer offscreen images −290ms · Reduce unused CSS −290ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_496_0/static/js/widget.2846ea6f9b49f255.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_496_0/static/js/chunk-WidgetIframe-2846ea6f9b49f255.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 45KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 451ms · Unattributable 348ms · https://code.tidio.co/widget-v4/1_496_0/static/js/widget.2846ea6f9b49f255.js 270ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 172ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 147ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 111ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1192ms · Avoid multiple page redirects −626ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_496_0/static/js/widget.2846ea6f9b49f255.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_496_0/static/js/chunk-WidgetIframe-2846ea6f9b49f255.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 45KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 126ms · https://code.tidio.co/widget-v4/1_496_0/static/js/widget.2846ea6f9b49f255.js 58ms · Unattributable 53ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1243ms · Defer offscreen images −290ms · Reduce unused CSS −290ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ableton-cpu-latency-routing/ 48KB · /en/wiki/ 47KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /en/wiki/ 517ms · Unattributable 255ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 173ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 144ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 143ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 90ms

### /en/wiki/ — desktop
- можно выиграть: Initial server response time was short −269ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 47KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 144ms
