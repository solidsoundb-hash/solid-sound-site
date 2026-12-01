# Скорость сайта — 2026-12-01 06:29 UTC

После выкладки: 2026-12-01T06:26:29Z п.15 (решение владельца 01.12): скидка −50% Black Month продлена до 06.12.2026 23:59 CET — цены, полоса сверху, слайд на главной, строка «u (медиана 3 замеров)

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /product/infinity/ (телефон): оценка упала 61 → 53
- /en/all-products/ (телефон): оценка упала 52 → 39
- /en/all-products/ (телефон): главный блок появляется позже 5.0 → 7.4 с
- /en/all-products/ (телефон): страница стала тяжелее 1252 → 2353 КБ

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /product/infinity/ | телефон | **53** (-8) | 10.7 с | 2.5 с | 370 мс | 0 | 5355 КБ | 214 | 6.5 с |
| /en/all-products/ | телефон | **39** (-13) | 7.4 с | 3.1 с | 945 мс | 0.036 | 2353 КБ | 103 | 8.4 с |

## Почему медленно (Lighthouse)

### /product/infinity/ — mobile
- можно выиграть: Reduce initial server response time −6456ms · Reduce unused JavaScript −1350ms · Serve images in next-gen formats −430ms · Properly size images −430ms · Reduce unused CSS −420ms · Defer offscreen images −270ms
- тяжёлые файлы: https://js.stripe.com/v3/fingerprinted/js/elements-inner-accessory-render-e614396dc94b5762 768KB · https://newassets.hcaptcha.com/c/e387e2b561ab29e6eea6539605df989c3df1f1f351f1c9f2e7434d9c4 704KB · https://js.stripe.com/v3/fingerprinted/js/controller-with-preconnect-f2a26be5952c5bcf14a6b 457KB · https://pay.google.com/gp/p/ui/pay 423KB · https://newassets.hcaptcha.com/captcha/v1/a7305732738ccf3b7862eab7fe6d8f7b136a48f4/static/ 321KB · https://js.stripe.com/v3/?ver=3.0 318KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-payment-method-messaging-fe505415 251KB · https://hcaptcha.com/1/api.js?onload=captchaLoad&render=explicit 219KB
- скрипты грузят процессор: /product/infinity/ 1990ms · https://js.stripe.com/v3/?ver=3.0 1026ms · Unattributable 675ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 401ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 325ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 289ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −8414ms · Defer offscreen images −840ms · Serve images in next-gen formats −840ms · Reduce unused CSS −560ms · Reduce unused JavaScript −560ms · Properly size images −350ms
- тяжёлые файлы: https://www.youtube-nocookie.com/s/player/b485e332/player_embed_es6.vflset/en_US/base.js 487KB · https://www.youtube-nocookie.com/s/_/ytembeds/_/js/k=ytembeds.base.en_US.ERv10AwN-Ts.2021. 224KB · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · https://www.youtube-nocookie.com/s/_/ytembeds/_/js/k=ytembeds.base.en_US.ERv10AwN-Ts.2021. 157KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB
- скрипты грузят процессор: /en/all-products/ 2343ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1528ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1401ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 1271ms · Unattributable 614ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 604ms
