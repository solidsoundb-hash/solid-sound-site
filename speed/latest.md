# Скорость сайта — 2026-12-03 04:45 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /en/studio-calculator/ (телефон): оценка упала 87 → 82
- /en/wiki/ (телефон): главный блок появляется позже 2.9 → 3.4 с

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **32** (+0) | 7.6 с | 3.6 с | 2457 мс | 0.024 | 1138 КБ | 67 | 1.5 с |
| /en/ | компьютер | **75** (+2) | 2.5 с | 1.5 с | 104 мс | 0.005 | 1144 КБ | 71 | 1.1 с |
| /en/all-products/ | телефон | **41** (+2) | 6.5 с | 3.1 с | 1217 мс | 0.036 | 1289 КБ | 86 | 1.4 с |
| /en/all-products/ | компьютер | **68** (-4) | 2.1 с | 1.5 с | 267 мс | 0.015 | 1328 КБ | 92 | 1.4 с |
| /product/infinity/ | телефон | **65** (+3) | 8.6 с | 2.8 с | 122 мс | 0.007 | 1023 КБ | 76 | 1.2 с |
| /product/infinity/ | компьютер | **79** (+3) | 2.2 с | 1.5 с | 0 мс | 0.034 | 1023 КБ | 80 | 1.2 с |
| /en/studio-calculator/ | телефон | **82** (-5) | 3.4 с | 2.5 с | 163 мс | 0 | 1177 КБ | 65 | 1.1 с |
| /en/studio-calculator/ | компьютер | **86** (+1) | 1.5 с | 1.3 с | 0 мс | 0.078 | 1177 КБ | 65 | 1.1 с |
| /en/wiki/ | телефон | **85** (-3) | 3.4 с | 2.5 с | 62 мс | 0 | 700 КБ | 55 | 1.1 с |
| /en/wiki/ | компьютер | **88** (+2) | 1.5 с | 1.3 с | 0 мс | 0.002 | 655 КБ | 54 | 1.1 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce initial server response time −1466ms · Reduce unused CSS −630ms · Serve images in next-gen formats −310ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.0df1893f10.js.pagespeed.ce.Sw 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 2749ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1618ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0a2f895600.js.pagespeed.ce.pVT 1355ms · Unattributable 857ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 823ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 823ms

### /en/ — desktop
- можно выиграть: Reduce initial server response time −1091ms · Reduce unused CSS −400ms · Reduce unused JavaScript −200ms · Serve images in next-gen formats −190ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/uploads/Protos_Logo_JPG-400x400.jpg 74KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 54KB · /wp-content/uploads/Mutualism_Logo_JPG-400x400.jpg 50KB · /wp-content/plugins/solid-sound-custom/build/assets/home-app.0df1893f10.js.pagespeed.ce.Sw 50KB · /wp-content/uploads/Infinity_Logo_JPG-400x400.jpg 48KB
- скрипты грузят процессор: /en/ 362ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 140ms · /wp-content/plugins/solid-sound-custom/build/assets/react.d949f1c368.js.pagespeed.ce.6RsmF 123ms · Unattributable 121ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 106ms · /wp-content/plugins/solid-sound-custom/build/assets/home-js.0a2f895600.js.pagespeed.ce.pVT 69ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1412ms · Defer offscreen images −930ms · Reduce unused CSS −620ms · Serve images in next-gen formats −620ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 1753ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1629ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1480ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 1180ms · Unattributable 470ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 440ms

### /en/all-products/ — desktop
- можно выиграть: Reduce initial server response time −1441ms · Reduce unused CSS −370ms · Defer offscreen images −360ms · Serve images in next-gen formats −360ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-600x600.png.pagespeed.ic.LMmsGBS 173KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 508ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 448ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 327ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 312ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 302ms · Unattributable 107ms

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1180ms · Reduce unused CSS −620ms · Reduce unused JavaScript −620ms · Properly size images −310ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/xInfinity_Logo_JPG.jpg.pagespeed.ic.B0gJsE2BOS.webp 116KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 1320ms · Unattributable 364ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 271ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 246ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 238ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 168ms

### /product/infinity/ — desktop
- можно выиграть: Reduce initial server response time −1170ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /product/infinity/ 306ms · Unattributable 84ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 68ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 66ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 63ms

### /en/studio-calculator/ — mobile
- можно выиграть: Reduce initial server response time −1051ms · Reduce unused CSS −620ms · Defer offscreen images −310ms · Serve images in next-gen formats −310ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_489_0/static/js/widget.a91313039e12b11d9c5a.js 241KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://code.tidio.co/widget-v4/1_489_0/static/js/chunk-WidgetIframe-a91313039e12b11d9c5a. 137KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 666ms · Unattributable 408ms · https://code.tidio.co/widget-v4/1_489_0/static/js/widget.a91313039e12b11d9c5a.js 311ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 215ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 215ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 192ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −1081ms · Reduce unused CSS −200ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_489_0/static/js/widget.a91313039e12b11d9c5a.js 241KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://code.tidio.co/widget-v4/1_489_0/static/js/chunk-WidgetIframe-a91313039e12b11d9c5a. 137KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/studio-calculator/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB
- скрипты грузят процессор: /en/studio-calculator/ 170ms · Unattributable 89ms · https://code.tidio.co/widget-v4/1_489_0/static/js/widget.a91313039e12b11d9c5a.js 70ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 63ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 60ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1086ms · Defer offscreen images −310ms · Reduce unused CSS −310ms · Serve images in next-gen formats −310ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/record-clean-vocals-at-home/ 45KB · /en/wiki/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB
- скрипты грузят процессор: /en/wiki/ 640ms · Unattributable 263ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 223ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 221ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 207ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 128ms

### /en/wiki/ — desktop
- можно выиграть: Reduce initial server response time −1100ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /en/wiki/ 42KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB
- скрипты грузят процессор: /en/wiki/ 162ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 55ms
