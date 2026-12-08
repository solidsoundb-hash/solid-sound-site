# Скорость сайта — 2026-12-08 11:37 UTC

После выкладки: 2026-12-08T11:35:47Z Add Product: галочка водяного знака — своя нарисованная метка (стили WCFM её больше не перекрашивают). Откат: revert (медиана 3 замеров)

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /product/infinity/ (телефон): оценка упала 62 → 47

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /product/infinity/ | телефон | **47** (-15) | 3.6 с | 3.6 с | 4062 мс | 0.005 | 481 КБ | 75 | 1.2 с |
| /en/all-products/ | телефон | **82** (+34) | 3.4 с | 2.8 с | 79 мс | 0 | 575 КБ | 80 | 2.7 с |

## Почему медленно (Lighthouse)

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1192ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 54KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · https://fonts.gstatic.com/s/jura/v34/z7NbdRfiaC4VXcRJUQZA3Jw.woff2 24KB · https://cdn.jsdelivr.net/npm/meta-capi-param-builder-clientjs@1.3.2/dist/clientParamBuilde 18KB · https://i.ytimg.com/vi/zWJqFa0f9UA/hqdefault.jpg 16KB · /wp-content/themes/Impreza/common/css/plugins/woocommerce.min.css,qver=8.7.pagespeed.ce.e6 9KB
- скрипты грузят процессор: /product/infinity/ 7499ms · Unattributable 1581ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 344ms · https://cdn.jsdelivr.net/npm/meta-capi-param-builder-clientjs@1.3.2/dist/clientParamBuilde 114ms · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 114ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −2683ms · Reduce unused CSS −780ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · https://fonts.gstatic.com/s/sora/v17/xMQ9uFFYT72X5wkB_18qmnndmSdSnh2BAfO5mnuyOo1lfiQwV6-xo 25KB · https://fonts.gstatic.com/s/jura/v34/z7NbdRfiaC4VXcRJUQZA3Jw.woff2 24KB · https://cdn.jsdelivr.net/npm/meta-capi-param-builder-clientjs@1.3.2/dist/clientParamBuilde 18KB
- скрипты грузят процессор: /en/all-products/ 1923ms · Unattributable 472ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 258ms
