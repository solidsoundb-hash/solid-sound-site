# Ключи для роботов ig-watch и выжимок: Instagram (5 шагов) + YouTube (1 шаг) — владельцу, ~20 минут, бесплатно

Робот `ig-watch` каждое утро смотрит ролики блогеров (продакшн, диджеинг, музыка), разбирает 3–5 самых сильных («Выжимки») и пишет `reports/analyst/ig-daily.md`. Нужны 2 ключа: Instagram (шаги 1–5) и YouTube (шаг 6). Он ходит только через официальный Instagram Graph API от имени @solid.sound.studio и ничего не публикует: права только на чтение. Ключ никому не показывайте и в чат не вставляйте. Место для ключа — только GitHub Secrets.

1. **Аккаунт.** В приложении Instagram у @solid.sound.studio: Настройки → «Тип аккаунта и инструменты» → должен стоять «Бизнес» или «Автор». Затем Настройки → «Центр аккаунтов» → привяжите страницу Facebook Solid Sound (без страницы API не работает).
2. **Приложение Meta.** На developers.facebook.com: «Мои приложения» → «Создать приложение» → тип «Бизнес», название, например, «Solid Sound Analytics». В приложении: «Добавить продукт» → «Instagram» (вариант «API с входом через Facebook»). Режим разработки оставьте: публиковать приложение не нужно.
3. **Токен.** Откройте Graph API Explorer (developers.facebook.com/tools/explorer), справа выберите своё приложение → «Get User Access Token». Отметьте права `instagram_basic`, `pages_show_list`, `pages_read_engagement`, `business_management`, нажмите «Generate» и согласитесь за страницу и Instagram. Потом откройте «Отладчик токенов» (кнопка «i» рядом с токеном → «Open in Access Token Tool») → «Extend Access Token»: получится токен на 60 дней.
4. **Вечный ключ и ID.** В Explorer вставьте длинный токен из шага 3 и выполните запрос `me/accounts?fields=name,access_token,instagram_business_account`. В ответе у страницы Solid Sound будут:
   - `access_token` — ключ страницы, он не истекает → это **IG_TOKEN**;
   - `instagram_business_account.id` — число → это **IG_USER_ID**.
5. **В GitHub.** Репозиторий solid-sound-site → Settings → Secrets and variables → Actions → «New repository secret»: `IG_TOKEN` и `IG_USER_ID`. Проверка: Actions → «ig-watch robot» → «Run workflow» → mode `probe`. Через минуту в `reports/analyst/ig-probe.md` появятся 3 блогера — значит, всё работает.

6. **YouTube (если секрета `YOUTUBE_KEY` ещё нет).** console.cloud.google.com → создать проект → «APIs & Services» → «Library» → включить **YouTube Data API v3** → «Credentials» → «Create credentials» → «API key». Ключ → GitHub Secrets как `YOUTUBE_KEY`. Его же использует робот вопросов (question-watch). Бесплатно: 10 000 единиц в сутки, роботам хватает ~1 500.

**Свои ссылки на ролики** (по желанию) — по одной в строке в `.github/refs.txt`: робот разберёт их первыми.

**Если поиск по хэштегам пишет ошибку** (нужна функция «Instagram Public Content Access»): в приложении → «Проверка приложения» → «Разрешения и функции» → запросить «Instagram Public Content Access». Без неё робот всё равно работает: блогеры смотрятся по нику, пропадает только раздел «по хэштегам».
**Если когда-нибудь ключ перестанет работать** (сменили пароль Facebook, отвязали страницу) — повторить шаги 3–5.

Ограничения Instagram: робот видит только бизнес- и авторские аккаунты; просмотры чужих роликов API не даёт, только лайки и комментарии; поиск — до 30 хэштегов в неделю (у нас 10).
