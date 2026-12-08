# Cloudflare (бесплатно) для solid-sound.net — пошагово (08.12.2026)
Зачем: фильтр перед сайтом — отсекает ботов и лишние запросы до хостинга (508 «ліміт ресурсів»). Цена 0 €. ~15 мин + ожидание переключения (от 10 мин до нескольких часов).

1. cloudflare.com → Sign up (почта + пароль) → «Add a domain» → `solid-sound.net` → «Quick scan for DNS records» → план **Free**.
2. Cloudflare покажет найденные записи DNS. Проверь, что есть: `A solid-sound.net → 185.68.16.60` и `www`. У них оранжевое облако (Proxied).
   ВАЖНО: записи почты — MX, а также TXT (SPF, DKIM, DMARC) и всё, что начинается с `mail`, `ftp`, `cpanel`, — серое облако (**DNS only**). Иначе почта и выкладка по FTP сломаются.
3. Cloudflare даст 2 адреса nameserver (вида `xxx.ns.cloudflare.com`).
4. adm.tools → «Домени» → solid-sound.net → «DNS-сервери» (NS) → поставить эти 2 адреса Cloudflare → Зберегти.
5. Ждать письма «solid-sound.net is now active» (обычно 10–60 мин).
6. В Cloudflare: SSL/TLS → Overview → режим **Full (strict)** (иначе сайт уйдёт в бесконечную переадресацию).
7. Security → Bots → **Bot Fight Mode: On**.
8. Speed → Optimization: **Rocket Loader — Off**, Auto Minify — Off (ломают наши скрипты).
9. Сказать «Задачам»: «Cloudflare включён». Дальше проверяем сайт, покупку, вход, почту, выкладку (FTP) и оплату (Stripe).
Откат: в adm.tools вернуть старые NS (записать их ДО шага 4!).
