# Скорость сайта — 2026-12-02 19:46 UTC

После выкладки: 2026-12-02T19:43:59Z Вики Б, исправление: слайдеры не перебиваются стилем страницы, меню прилипает под шапкой (отступ после загрузки). Откат: revert (медиана 3 замеров)

Lighthouse на роботе GitHub (ключа PageSpeed нет). Оценка 90–100 — отлично, 50–89 — средне, ниже 50 — плохо. «Главный блок» (LCP) — когда видно основное: норма до 2.5 с.

## ⚠️ Стало хуже / проблемы

- /product/infinity/ (телефон): оценка упала 62 → 51
- /en/all-products/ (телефон): оценка упала 48 → 41

| Страница | Устройство | Оценка | Главный блок (LCP) | Первый показ | Блокировка | Сдвиги (CLS) | Вес | Запросов | Ответ сервера |
|---|---|---|---|---|---|---|---|---|---|
| /product/infinity/ | телефон | **51** (-11) | 10.9 с | 3.2 с | 421 мс | 0.076 | 5378 КБ | 211 | 1.4 с |
| /en/all-products/ | телефон | **41** (-7) | 5.7 с | 3.8 с | 1030 мс | 0.051 | 1251 КБ | 86 | 1.9 с |

## Почему медленно (Lighthouse)

### /product/infinity/ — mobile
- можно выиграть: Reduce unused JavaScript −1480ms · Reduce initial server response time −1429ms · Reduce unused CSS −360ms · Properly size images −250ms · Serve images in next-gen formats −160ms · Efficiently encode images −160ms
- тяжёлые файлы: https://js.stripe.com/v3/fingerprinted/js/elements-inner-accessory-render-1a4496f454938693 829KB · https://newassets.hcaptcha.com/c/1f87bca76f8b1372218b374a6280f5e652c66ba0354a87b432009ac94 688KB · https://js.stripe.com/v3/fingerprinted/js/controller-with-preconnect-3a96fe28a71c025415062 485KB · https://pay.google.com/gp/p/ui/pay 424KB · https://newassets.hcaptcha.com/captcha/v1/a7305732738ccf3b7862eab7fe6d8f7b136a48f4/static/ 321KB · https://js.stripe.com/v3/?ver=3.0 297KB · https://js.stripe.com/v3/fingerprinted/js/elements-inner-payment-method-messaging-2257a085 252KB · https://hcaptcha.com/1/api.js?onload=captchaLoad&render=explicit 219KB
- скрипты грузят процессор: /product/infinity/ 1833ms · https://js.stripe.com/v3/?ver=3.0 755ms · Unattributable 689ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 555ms · https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 325ms · /wp-content/plugins/woocommerce-payments/dist/product-details.js?ver=11.2.1 316ms

### /en/all-products/ — mobile
- можно выиграть: Reduce initial server response time −1931ms · Defer offscreen images −780ms · Reduce unused CSS −780ms · Serve images in next-gen formats −780ms · Reduce unused JavaScript −390ms
- тяжёлые файлы: https://www.googletagmanager.com/gtag/js?id=G-4J1F7EGCCW 179KB · /wp-content/themes/Impreza/fonts/fa-solid-900.woff2?ver=8.7 134KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007.png.pagespeed.ic.u9b4g-4Kgc.webp 80KB · /wp-content/uploads/x619e28af-c8e8-4029-a58d-54ac6f895007-400x400.png.pagespeed.ic._2mWI_K 75KB · /wp-content/themes/Impreza/css/A.style.min.css,qver=8.7.pagespeed.cf.BEABbXGU5z.css 73KB · /en/all-products/ 56KB · /wp-content/uploads/%D0%9C%D0%BE%D0%BD%D1%82%D0%B0%D0%B6%D0%BD%D0%B0%D1%8F-%D0%BE%D0%B1%D0 50KB · /wp-content/plugins/js_composer/assets/css/A.js_composer.min.css,qver=6.8.0.pagespeed.cf.C 46KB
- скрипты грузят процессор: /en/all-products/ 2639ms · /wp-content/plugins/solid-sound-custom/build/assets/theme-player-js.868bec0162.js.pagespee 1480ms · /wp-includes/js/jquery/jquery.min.js,qver=3.7.1.pagespeed.ce.gm63foawKr.js 1021ms · /wp-content/themes/Impreza/js/us.core.min.js,qver=8.7.pagespeed.ce.ACVwiv8arX.js 696ms · /wp-content/plugins/solid-sound-custom/build/assets/ss-global.c3a39a7b25.js.pagespeed.ce.s 514ms · Unattributable 399ms
