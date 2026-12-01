# Ключ Instagram для робота ig-watch — 5 шагов (владельцу, ~15 минут, бесплатно)

Робот `ig-watch` каждое утро смотрит ролики блогеров (продакшн, диджеинг, музыка) и пишет `reports/analyst/ig-daily.md`. Он ходит только через официальный Instagram Graph API от имени @solid.sound.studio и ничего не публикует: права только на чтение. Ключ никому не показывайте и в чат не вставляйте. Место для ключа — только GitHub Secrets.

1. **Аккаунт.** В приложении Instagram у @solid.sound.studio: Настройки → «Тип аккаунта и инструменты» → должен стоять «Бизнес» или «Автор». Затем Настройки → «Центр аккаунтов» → привяжите страницу Facebook Solid Sound (без страницы API не работает).
2. **Приложение Meta.** На developers.facebook.com: «Мои приложения» → «Создать приложение» → тип «Бизнес», название, например, «Solid Sound Analytics». В приложении: «Добавить продукт» → «Instagram» (вариант «API с входом через Facebook»). Режим разработки оставьте: публиковать приложение не нужно.
3. **Токен.** Откройте Graph API Explorer (developers.facebook.com/tools/explorer), справа выберите своё приложение → «Get User Access Token». Отметьте права `instagram_basic`, `pages_show_list`, `pages_read_engagement`, `business_management`, нажмите «Generate» и согласитесь за страницу и Instagram. Потом откройте «Отладчик токенов» (кнопка «i» рядом с токеном → «Open in Access Token Tool») → «Extend Access Token»: получится токен на 60 дней.
4. **Вечный ключ и ID.** В Explorer вставьте длинный токен из шага 3 и выполните запрос `me/accounts?fields=name,access_token,instagram_business_account`. В ответе у страницы Solid Sound будут:
   - `access_token` — ключ страницы, он не истекает → это **IG_TOKEN**;
   - `instagram_business_account.id` — число → это **IG_USER_ID**.
5. **В GitHub.** Репозиторий solid-sound-site → Settings → Secrets and variables → Actions → «New repository secret»: `IG_TOKEN` и `IG_USER_ID`. Проверка: Actions → «ig-watch robot» → «Run workflow» → mode `probe`. Через минуту в `reports/analyst/ig-probe.md` появятся 3 блогера — значит, всё работает.

**Если поиск по хэштегам пишет ошибку** (нужна функция «Instagram Public Content Access»): в приложении → «Проверка приложения» → «Разрешения и функции» → запросить «Instagram Public Content Access». Без неё робот всё равно работает: блогеры смотрятся по нику, пропадает только раздел «по хэштегам».
**Если когда-нибудь ключ перестанет работать** (сменили пароль Facebook, отвязали страницу) — повторить шаги 3–5.

Ограничения Instagram: робот видит только бизнес- и авторские аккаунты; просмотры чужих роликов API не даёт, только лайки и комментарии; поиск — до 30 хэштегов в неделю (у нас 10).
