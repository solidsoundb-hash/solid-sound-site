# Скорость сайта — 2026-12-08 18:27 UTC

После выкладки: 2026-12-08T18:20:05Z WP-cron больше не запускается с запросов посетителей (робот wp-cron.yml раз в 15 мин, страховка 30 мин), favicon.ico файлом. Выкл. ss_light (медиана 3 замеров)

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ✅ Скорость не ухудшилась

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /product/infinity/ | телефон | **87** (+40) | 3.1 с | 2.7 с | 11 мс | 0 | 484 КБ | 75 | 1.3 с |
| /en/all-products/ | телефон | **83** (+1) | 3.5 с | 3.0 с | 57 мс | 0 | 633 КБ | 82 | 1.4 с |

## Почему медленно (Lighthouse)

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1273ms · Reduce unused CSS −230ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 54KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · https://fonts.gstatic.com/s/jura/v34/z7NbdRfiaC4VXcRJUQZA3Jw.woff2 24KB · https://cdn.jsdelivr.net/npm/meta-capi-param-builder-clientjs@1.3.2/dist/clientParamBuilde 18KB · https://i.ytimg.com/vi/zWJqFa0f9UA/hqdefault.jpg 16KB · /wp-content/themes/Impreza/common/css/plugins/woocommerce.min.css,qver=8.7.pagespeed.ce.e6 9KB
- скрипты грузят процессор: /product/infinity/ 781ms · Unattributable 364ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 176ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1364ms · Reduce unused CSS −850ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · https://fonts.gstatic.com/s/exo2/v26/7cHmv4okm5zmbtYoK-4W4nIp.woff2 40KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · https://fonts.gstatic.com/s/sora/v17/xMQ9uFFYT72X5wkB_18qmnndmSdSnh2BAfO5mnuyOo1lfiQwV6-xo 25KB · https://fonts.gstatic.com/s/jura/v34/z7NbdRfiaC4VXcRJUQZA3Jw.woff2 24KB
- скрипты грузят процессор: /en/all-products/ 1194ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.def2319092.js.pagespeed.ce.k 366ms · Unattributable 255ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179ms
