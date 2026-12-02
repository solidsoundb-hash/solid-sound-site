# Скорость сайта — 2026-12-02 14:26 UTC

После выкладки: 2026-12-02T14:24:18Z Главная (владелец 02.12, скрин ПК): убрана полоса под шапкой, заголовок крупнее, больше отступ под плашкой, слайдер ниже (карточки не тянут (медиана 3 замеров)

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ✅ Скорость не ухудшилась

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /product/infinity/ | телефон | **55** (+4) | 10.5 с | 2.7 с | 417 мс | 0.019 | 5379 КБ | 215 | 1.1 с |
| /en/all-products/ | телефон | **40** (-1) | 7.1 с | 3.0 с | 1411 мс | 0.036 | 1337 КБ | 87 | 1.3 с |

## Почему медленно (Lighthouse)

### /product/infinity/ — mobile
- можно выиграть: Reduce unused JavaScript −1470ms · Reduce initial server response time −1117ms · Reduce unused CSS −800ms · Serve images in next-gen formats −420ms · Properly size images −420ms · Defer offscreen images −270ms
- тяжёлые файлы: https://js.stripe.com/v3/fingerprinted/js/elements-inner-accessory-render-de641955af57acee 827KB · https://newassets.hcaptcha.com/c/23319955ad36b674b905b3ff5f9d004fcbc6eb7c1f08cc2a0efc25d79 695KB · https://js.stripe.com/v3/fingerprinted/js/controller-with-preconnect-54563a00bbeb3898ae020 483KB · https://pay.google.com/gp/p/ui/pay 424KB · https://newassets.hcaptcha.com/captcha/v1/a7305732738ccf3b7862eab7fe6d8f7b136a48f4/static/ 322KB · https://js.stripe.com/v3/?ver=3.0 295KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-payment-method-messaging-17475c68 251KB · https://hcaptcha.com/1/api.js?onload=captchaLoad&render=explicit 219KB
- скрипты грузят процессор: /product/infinity/ 1925ms · https://js.stripe.com/v3/?ver=3.0 841ms · Unattributable 694ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 449ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 373ms · /wp-content/plugins/woocommerce-payments/dist/product-details.js?ver=11.2.1 308ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1316ms · Defer offscreen images −810ms · Reduce unused CSS −810ms · Serve images in next-gen formats −630ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 55KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/uploads/0621-%D0%9E%D0%B1%D0%BB%D0%BE%D0%B6%D0%BA%D0%B0-e1755551043214-400x433 41KB
- скрипты грузят процессор: /en/all-products/ 1877ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 1689ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1581ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 1243ms · Unattributable 530ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 489ms
