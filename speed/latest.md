# Скорость сайта — 2026-12-08 14:55 UTC

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ✅ Скорость не ухудшилась

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /en/ | телефон | **0** | 0.0 с | 2.5 с | 0 мс | 0 | 438 КБ | 52 | 1.0 с |
| /en/ | компьютер | **0** | 0.0 с | 1.4 с | 0 мс | 0 | 429 КБ | 52 | 1.0 с |
| /en/all-products/ | телефон | **85** | 3.3 с | 2.8 с | 8 мс | 0 | 501 КБ | 73 | 1.5 с |
| /en/all-products/ | компьютер | **92** | 1.2 с | 1.2 с | 0 мс | 0.015 | 579 КБ | 80 | 1.4 с |
| /product/infinity/ | телефон | **91** | 2.7 с | 2.5 с | 27 мс | 0 | 450 КБ | 74 | 1.1 с |
| /product/infinity/ | компьютер | **90** | 1.4 с | 1.4 с | 0 мс | 0.012 | 467 КБ | 78 | 1.1 с |
| /en/studio-calculator/ | телефон | **69** | 4.8 с | 3.5 с | 15 мс | 0 | 958 КБ | 63 | 2.1 с |
| /en/studio-calculator/ | компьютер | **92** | 1.2 с | 1.2 с | 0 мс | 0 | 875 КБ | 61 | 1.0 с |
| /en/wiki/ | телефон | **93** | 2.5 с | 2.3 с | 21 мс | 0 | 386 КБ | 51 | 1.1 с |
| /en/wiki/ | компьютер | **93** | 1.2 с | 1.1 с | 0 мс | 0 | 447 КБ | 52 | 1.2 с |

## Почему медленно (Lighthouse)

### /en/ — mobile
- можно выиграть: Reduce initial server response time −1041ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 55KB · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 29KB · https://fonts.gstatic.com/s/jura/v34/z7NbdRfiaC4VXcRJUQZA3Jw.woff2 24KB · https://cdn.jsdelivr.net/npm/meta-capi-param-builder-clientjs@1.3.2/dist/clientParamBuilde 18KB · /wp-content/themes/Impreza/common/css/plugins/woocommerce.min.css,qver=8.7.pagespeed.ce.e6 9KB · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-css.c723279b0e.css.pagesp 7KB
- скрипты грузят процессор: Unattributable 878ms · /en/ 853ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 218ms

### /en/ — desktop
- можно выиграть: Reduce initial server response time −983ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/ 55KB · https://fonts.gstatic.com/s/jura/v34/z7NbdRfiaC4VXcRJUQZA3Jw.woff2 24KB · /wp-content/uploads/xInfinity_Logo_JPG-400x400.jpg.pagespeed.ic.qbqgeTmuqa.webp 19KB · https://cdn.jsdelivr.net/npm/meta-capi-param-builder-clientjs@1.3.2/dist/clientParamBuilde 18KB · /wp-content/themes/Impreza/common/css/plugins/woocommerce.min.css,qver=8.7.pagespeed.ce.e6 9KB · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-css.c723279b0e.css.pagesp 7KB
- скрипты грузят процессор: /en/ 82ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1452ms · Reduce unused CSS −750ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · https://cdn.jsdelivr.net/npm/meta-capi-param-builder-clientjs@1.3.2/dist/clientParamBuilde 18KB · /wp-content/themes/Impreza/common/css/plugins/woocommerce.min.css,qver=8.7.pagespeed.ce.e6 9KB · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-css.c723279b0e.css.pagesp 7KB
- скрипты грузят процессор: /en/all-products/ 1073ms · Unattributable 415ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 209ms

### /en/all-products/ — desktop
- можно выиграть: Reduce initial server response time −1380ms · Reduce unused CSS −160ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · https://fonts.gstatic.com/s/sora/v17/xMQ9uFFYT72X5wkB_18qmnndmSdSnh2BAfO5mnuyOo1lfiQwV6-xo 25KB · https://fonts.gstatic.com/s/jura/v34/z7NbdRfiaC4VXcRJUQZA3Jw.woff2 24KB · https://cdn.jsdelivr.net/npm/meta-capi-param-builder-clientjs@1.3.2/dist/clientParamBuilde 18KB
- скрипты грузят процессор: /en/all-products/ 359ms · Unattributable 108ms

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −1150ms · Reduce unused CSS −320ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 54KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · https://cdn.jsdelivr.net/npm/meta-capi-param-builder-clientjs@1.3.2/dist/clientParamBuilde 18KB · https://i.ytimg.com/vi/zWJqFa0f9UA/hqdefault.jpg 16KB · /wp-content/themes/Impreza/common/css/plugins/woocommerce.min.css,qver=8.7.pagespeed.ce.e6 9KB · /wp-content/uploads/smile_fonts/Defaults/A.Defaults.css,qver=3.19.10.pagespeed.cf.gE8rGhmL 5KB
- скрипты грузят процессор: /product/infinity/ 746ms · Unattributable 284ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 237ms

### /product/infinity/ — desktop
- можно выиграть: Reduce initial server response time −1095ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /product/infinity/ 54KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · https://cdn.jsdelivr.net/npm/meta-capi-param-builder-clientjs@1.3.2/dist/clientParamBuilde 18KB · https://i.ytimg.com/vi/zWJqFa0f9UA/hqdefault.jpg 16KB · /wp-content/themes/Impreza/common/css/plugins/woocommerce.min.css,qver=8.7.pagespeed.ce.e6 9KB · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-css.c723279b0e.css.pagesp 7KB
- скрипты грузят процессор: /product/infinity/ 181ms · Unattributable 62ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 55ms

### /en/studio-calculator/ — mobile
- можно выиграть: Reduce initial server response time −2067ms · Reduce unused CSS −460ms · Reduce unused JavaScript −420ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_492_0/static/js/widget.8158a6208eebf126.js 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · https://code.tidio.co/widget-v4/1_492_0/static/js/chunk-WidgetIframe-8158a6208eebf126.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /en/studio-calculator/ 43KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · https://code.tidio.co/widget-v4//notification-sound.mp3 28KB
- скрипты грузят процессор: /en/studio-calculator/ 349ms · Unattributable 306ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 272ms · https://code.tidio.co/widget-v4/1_492_0/static/js/widget.8158a6208eebf126.js 218ms · https://code.tidio.co/widget-v4/1_492_0/static/js/chunk-WidgetIframe-8158a6208eebf126.js 58ms

### /en/studio-calculator/ — desktop
- можно выиграть: Reduce initial server response time −985ms
- тяжёлые файлы: https://code.tidio.co/widget-v4/1_492_0/static/js/widget.8158a6208eebf126.js 233KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · https://code.tidio.co/widget-v4/1_492_0/static/js/chunk-WidgetIframe-8158a6208eebf126.js 134KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · https://code.tidio.co/widget-v4/fonts/inter_UcCo3FwrK3iLTcviYwYZ8UA3.woff2 72KB · /en/studio-calculator/ 43KB · https://code.tidio.co/widget-v4//notification-sound.mp3 28KB · https://code.tidio.co/widget-v4/fonts/mulish_SGhgqk3wotYKNnBQ.woff2 27KB
- скрипты грузят процессор: /en/studio-calculator/ 104ms · Unattributable 68ms · https://code.tidio.co/widget-v4/1_492_0/static/js/widget.8158a6208eebf126.js 55ms

### /en/wiki/ — mobile
- можно выиграть: Reduce initial server response time −1121ms · Reduce unused CSS −380ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/wiki/ 42KB · https://cdn.jsdelivr.net/npm/meta-capi-param-builder-clientjs@1.3.2/dist/clientParamBuilde 18KB · /wp-content/themes/Impreza/common/css/plugins/woocommerce.min.css,qver=8.7.pagespeed.ce.e6 9KB · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-css.c723279b0e.css.pagesp 7KB · /wp-content/uploads/smile_fonts/Defaults/A.Defaults.css,qver=3.19.10.pagespeed.cf.gE8rGhmL 5KB · /wp-content/plugins/woocustomizer/assets/css/A.frontend.css,qver=2.6.6.pagespeed.cf.gnRvhh 3KB
- скрипты грузят процессор: /en/wiki/ 356ms · Unattributable 208ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 172ms

### /en/wiki/ — desktop
- можно выиграть: Reduce initial server response time −1205ms · Reduce unused CSS −280ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 180KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/wiki/ 42KB · https://fonts.gstatic.com/s/roboto/v51/KFO7CnqEu92Fr1ME7kSn66aGLdTylUAMa3yUBHMdazQ.woff2 37KB · https://fonts.gstatic.com/s/jura/v34/z7NbdRfiaC4VXcRJUQZA3Jw.woff2 24KB · https://cdn.jsdelivr.net/npm/meta-capi-param-builder-clientjs@1.3.2/dist/clientParamBuilde 18KB · /wp-content/themes/Impreza/common/css/plugins/woocommerce.min.css,qver=8.7.pagespeed.ce.e6 9KB · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-css.c723279b0e.css.pagesp 7KB
- скрипты грузят процессор: /en/wiki/ 110ms · Unattributable 91ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 51ms
