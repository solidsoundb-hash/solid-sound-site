# Скорость сайта — 2026-12-08 05:40 UTC

После выкладки: 2026-12-08T05:37:40Z Add Product (владелец 08.12 «выкладывай»): без прокрутки после файлов, файлы сверху с Replace/Remove, липкая полоса прогресса. Откат: rever (медиана 3 замеров)

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /product/infinity/ (телефон): оценка упала 67 → 62

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /product/infinity/ | телефон | **62** (-5) | 9.0 с | 2.6 с | 40 мс | 0 | 1141 КБ | 77 | 6.6 с |
| /en/all-products/ | телефон | **48** (+7) | 6.2 с | 3.0 с | 695 мс | 0 | 1297 КБ | 88 | 1.7 с |

## Почему медленно (Lighthouse)

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −6605ms · Reduce unused CSS −540ms · Reduce unused JavaScript −540ms · Serve images in next-gen formats −540ms · Properly size images −540ms · Defer offscreen images −270ms
- тяжёлые файлы: /wp-content/uploads/Infinity_Logo_JPG.jpg 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 53KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 40KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB
- скрипты грузят процессор: /product/infinity/ 963ms · Unattributable 251ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 222ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 201ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 136ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 108ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1736ms · Reduce unused CSS −810ms · Defer offscreen images −540ms · Serve images in next-gen formats −540ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 1772ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1183ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1070ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 868ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 546ms · Unattributable 527ms
