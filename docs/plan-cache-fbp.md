# п.22 — кэш страниц и _fbp (решение владельца 01.12: «да»)

Сейчас (01.12, curl /en/):
- **Ответ сервера.** ~0.66 с на каждый ответ (x-ray), кэша страниц нет. Заголовок `cache-control: max-age=0, no-cache`.
- **Cookies в каждом ответе.** Их два:
  - `_fbp` ставит плагин «Meta pixel for WordPress» (official-facebook-pixel 5.2.2). Это вызов `FacebookParamBuilder::server_setup()` в `facebook-for-wordpress.php:86`.
  - `pll_language` ставит Polylang.
- **Почему cookies мешают.** Пока ответ ставит cookie, его нельзя отдавать из кэша: один и тот же `_fbp` получат все.
- **WP Super Cache 3.1.5.** Установлен, но страницы не кэшируются: в HTML нет его подписи.

## План (по шагам, каждый — снимки до/после ПК + A31, автооткат выкладки)
1. **Бэкап.** Забрать `wp-content/wp-cache-config.php` и `advanced-cache.php` через ftp-pull. 01.12 FTP оборвался, повторить.
2. **Убрать `_fbp` с сервера, оставить в браузере.** Пиксель в браузере сам ставит `_fbp`, так что для рекламы ничего не теряется.
   - В нашем плагине `remove_action`/фильтр ParamBuilder только для гостей, на страницах без корзины.
   - Проверка: в `curl -sI /en/` нет `set-cookie: _fbp`, а в браузере `_fbp` есть. Events Manager видит PageView.
3. **`pll_language`.** Язык и так в адресе (/de/ /fr/ /es/). Cookie выключается константой `PLL_COOKIE=false`: это wp-config, нужен владелец или FTP. Либо фильтр `pll_cookie_expiration`=0. Сначала проба на staging.
4. **Включить WP Super Cache, режим Simple.**
   - Не кэшировать:
     - `/cart`, `/checkout`, `/my-account`, `/store-manager`, `/add-product`;
     - `?preview`, `wc-ajax`, `?add-to-cart`;
     - вошедших пользователей;
     - cookie `woocommerce_items_in_cart`, `wp_woocommerce_session_`.
   - Время жизни 1 час. Сброс кэша при сохранении товара или страницы.
5. **Цена и валюта.** Переключатель € / $ и скидка (`ss_sale_on`, до 06.12) не должны застревать в кэше.
   - Если валюта берётся из cookie, кэш делить по ней или исключить.
   - Кэш, собранный до 06.12 23:59, должен истечь сам: TTL ≤ 1 ч.
6. **Ночь покупок (buy-night) после включения.** Гость, клиент, автор и админ, ПК + A31. Проверить корзину, оплату-превью, вход и кабинет. Сравнить TTFB до/после.

## Откат
- WP Super Cache → «Caching Off», удалить `wp-content/cache/supercache/`.
- Правку `_fbp` — revert коммита.
- Бэкап файлов из шага 1 вернуть по FTP.

## Нельзя
Трогать оплату. Ставить новые платные плагины без цены и «да».
