# Скорость сайта — 2026-12-23 03:56 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/ (телефон): оценка упала 44 → 38

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **38** (-6) | 8.2 с | 2.6 с | 2546 мс | 0.024 | 1189 КБ | 65 | 0.3 с |
| /en/ | компьютер | **79** (+2) | 2.4 с | 1.4 с | 14 мс | 0.004 | 1194 КБ | 69 | 0.3 с |
| /en/all-products/ | телефон | **60** (+1) | 4.5 с | 3.0 с | 571 мс | 0.082 | 1437 КБ | 92 | 0.3 с |
| /en/all-products/ | компьютер | **88** (-1) | 1.6 с | 1.4 с | 48 мс | 0.014 | 1185 КБ | 95 | 0.3 с |
| /product/infinity/ | телефон | **69** (+4) | 8.7 с | 2.7 с | 6 мс | 0 | 1030 КБ | 76 | 0.3 с |
| /product/infinity/ | компьютер | **81** (+0) | 2.4 с | 1.3 с | 0 мс | 0.02 | 1030 КБ | 80 | 0.3 с |
| /en/studio-calculator/ | телефон | **83** (+6) | 3.3 с | 2.4 с | 18 мс | 0 | 1172 КБ | 60 | 1.2 с |
| /en/studio-calculator/ | компьютер | **82** (-3) | 1.5 с | 1.5 с | 0 мс | 0.075 | 1172 КБ | 60 | 1.1 с |
| /en/wiki/ | телефон | **91** (+6) | 2.6 с | 2.6 с | 0 мс | 0 | 716 КБ | 57 | 0.3 с |
| /en/wiki/ | компьютер | **91** (+0) | 1.4 с | 1.4 с | 0 мс | 0.002 | 663 КБ | 55 | 0.3 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce unused CSS −560ms · Reduce unused JavaScript −560ms · Serve images in next-gen formats −440ms · Initial server response time was short −307ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 57KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.27273c67fb.js.pagespeed.ce.Tf 50KB
- скрипты грузят процессор: /en/ 3617ms · Unattributable 1098ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.3f223e88d8.js.pagespeed.ce._tw 825ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 755ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.8bd7d3bf37.js.pagespee 689ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 567ms

### /en/ — desktop
- можно выиграть: Initial server response time was short −281ms · Efficiently encode images −180ms · Properly size images −180ms · Serve images in next-gen formats −170ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 57KB · /wp-content/uploads/Intricate_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.27273c67fb.js.pagespeed.ce.Tf 50KB
- скрипты грузят процессор: /en/ 345ms · Unattributable 130ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 77ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 74ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 73ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.8bd7d3bf37.js.pagespee 69ms

### /en/all-products/ — mobile
- можно выиграть: Defer offscreen images −1180ms · Reduce unused CSS −890ms · Serve images in next-gen formats −890ms · Initial server response time was short −318ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/uploads/techno-christmas-synthwave-cover.jpg 143KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png 90KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 61KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB
- скрипты грузят процессор: /en/all-products/ 1724ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.8bd7d3bf37.js.pagespee 1228ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 1192ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 717ms · Unattributable 498ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 272ms

### /en/all-products/ — desktop
- можно выиграть: Reduce unused CSS −300ms · Initial server response time was short −280ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 61KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · /wp-content/uploads/0621-%D0%9E%D0%B1%D0%BB%D0%BE%D0%B6%D0%BA%D0%B0-e1755551043214-400x433 41KB
- скрипты грузят процессор: /en/all-products/ 424ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.8bd7d3bf37.js.pagespee 289ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 232ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 181ms · Unattributable 126ms

### /product/infinity/ — mobile
- можно выиграть: Reduce unused CSS −290ms · Reduce unused JavaScript −290ms · Efficiently encode images −290ms · Properly size images −290ms · Initial server response time was short −281ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/xInfinity_Logo_JPG.jpg.pagespeed.ic.B0gJsE2BOS.webp 116KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 57KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 760ms · Unattributable 374ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 270ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 164ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 125ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 106ms

### /product/infinity/ — desktop
- можно выиграть: Initial server response time was short −280ms · Reduce unused JavaScript −180ms · Serve images in next-gen formats −180ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 57KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /product/infinity/ 223ms · Unattributable 76ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 52ms

### /en/studio-calculator/ — mobile
- можно выиграть: Avoid multiple page redirects −1182ms · Reduce initial server response time −1155ms · Defer offscreen images −290ms · Reduce unused CSS −290ms · Serve images in next-gen formats −290ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_497_0/static/js/chunk-WidgetIframe-5ce3133963429841.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 45KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 533ms · Unattributable 355ms · https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 182ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 142ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 141ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 88ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1140ms · Avoid multiple page redirects −765ms · Reduce unused CSS −180ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 235KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · https://code.tidio.co/widget-v4/1_497_0/static/js/chunk-WidgetIframe-5ce3133963429841.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /studio-calculator/ 45KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /studio-calculator/ 141ms · Unattributable 76ms · https://code.tidio.co/widget-v4/1_497_0/static/js/widget.5ce3133963429841.js 65ms

### /en/wiki/ — mobile
- можно выиграть: Reduce unused CSS −580ms · Initial server response time was short −282ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/templates/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 47KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /en/wiki/ 514ms · Unattributable 265ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 213ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 145ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.8892e47ff8.js.pagespeed.ce.x 109ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 86ms

### /en/wiki/ — desktop
- можно выиграть: Initial server response time was short −278ms · Reduce unused CSS −180ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 181KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 47KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 131ms
