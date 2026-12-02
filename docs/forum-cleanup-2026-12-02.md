# Форум: мусорные темы и спам-аккаунты (02.12.2026, «Разработчик»). НИЧЕГО НЕ УДАЛЕНО — ждём «ок» владельца.

## Источник тем «Hi, I'm Twaz 👋»
`modules/kudos.php` → `ss_kd_intro`: тема в «Say hi» создаётся автору (роль wcfm_vendor) или покупателю.
1. **Спам-регистрации через /en/sell/** — WCFM сразу даёт роль wcfm_vendor; first_name случайный (Twaz, Qwbl…), логины — gmail-трюк с точками.
2. **Наш робот-персона «Лена»** (`tools/sitebots/persona.js`) создаёт автора `zz-persona-*@example.com` → 5 тем «Hi, I'm Lena».
Исправление (ветка dev/forum-intro-spam, не выложено): тема автору — только при ≥1 опубликованном товаре; адреса @example.* — без темы.

## Темы к удалению (32, все в /en/community/say-hi/)
- Hi, I'm Twaz 👋 | /en/community/say-hi/hi-im-twaz-%f0%9f%91%8b/
- Hi, I'm Ovhd 👋 | /en/community/say-hi/hi-im-ovhd-%f0%9f%91%8b/
- Hi, I'm Qwbl 👋 | /en/community/say-hi/hi-im-qwbl-%f0%9f%91%8b/
- Hi, I'm Bdei 👋 | /en/community/say-hi/hi-im-bdei-%f0%9f%91%8b/
- Hi, I'm Zwcrtpo 👋 | /en/community/say-hi/hi-im-zwcrtpo-%f0%9f%91%8b/
- Hi, I'm Jjjz 👋 | /en/community/say-hi/hi-im-jjjz-%f0%9f%91%8b/
- Hi, I'm Rfdqxyok 👋 | /en/community/say-hi/hi-im-rfdqxyok-%f0%9f%91%8b/
- Hi, I'm Kmid 👋 | /en/community/say-hi/hi-im-kmid-%f0%9f%91%8b/
- Hi, I'm Pwsu 👋 | /en/community/say-hi/hi-im-pwsu-%f0%9f%91%8b/
- Hi, I'm Uzrcr 👋 | /en/community/say-hi/hi-im-uzrcr-%f0%9f%91%8b/
- Hi, I'm Lgbaajne 👋 | /en/community/say-hi/hi-im-lgbaajne-%f0%9f%91%8b/
- Hi, I'm Dzpu 👋 | /en/community/say-hi/hi-im-dzpu-%f0%9f%91%8b/
- Hi, I'm Lena 👋 | /en/community/say-hi/hi-im-lena-%f0%9f%91%8b-6/
- Hi, I'm Grbu 👋 | /en/community/say-hi/hi-im-grbu-%f0%9f%91%8b/
- Hi, I'm Gtwgf 👋 | /en/community/say-hi/hi-im-gtwgf-%f0%9f%91%8b/
- Hi, I'm Hcdvcmo 👋 | /en/community/say-hi/hi-im-hcdvcmo-%f0%9f%91%8b/
- Hi, I'm Lasa 👋 | /en/community/say-hi/hi-im-lasa-%f0%9f%91%8b/
- Hi, I'm Hvdncbyj 👋 | /en/community/say-hi/hi-im-hvdncbyj-%f0%9f%91%8b/
- Hi, I'm Yoxd 👋 | /en/community/say-hi/hi-im-yoxd-%f0%9f%91%8b/
- Hi, I'm Xlemwu 👋 | /en/community/say-hi/hi-im-xlemwu-%f0%9f%91%8b/
- Hi, I'm Jxosdqws 👋 | /en/community/say-hi/hi-im-jxosdqws-%f0%9f%91%8b/
- Hi, I'm Pywlrum 👋 | /en/community/say-hi/hi-im-pywlrum-%f0%9f%91%8b/
- Hi, I'm Kkxcq 👋 | /en/community/say-hi/hi-im-kkxcq-%f0%9f%91%8b/
- Hi, I'm Warnxhku 👋 | /en/community/say-hi/hi-im-warnxhku-%f0%9f%91%8b/
- Hi, I'm Lena 👋 | /en/community/say-hi/hi-im-lena-%f0%9f%91%8b-4/
- Hi, I'm Dkhz 👋 | /en/community/say-hi/hi-im-dkhz-%f0%9f%91%8b/
- Hi, I'm Crmcq 👋 | /en/community/say-hi/hi-im-crmcq-%f0%9f%91%8b/
- Hi, I'm Oqfroxt 👋 | /en/community/say-hi/hi-im-oqfroxt-%f0%9f%91%8b/
- Hi, I'm Lena 👋 | /en/community/say-hi/hi-im-lena-%f0%9f%91%8b-3/
- Hi, I'm Azos 👋 | /en/community/say-hi/hi-im-azos-%f0%9f%91%8b/
- Hi, I'm Lena 👋 | /en/community/say-hi/hi-im-lena-%f0%9f%91%8b-2/
- Hi, I'm Lena 👋 | /en/community/say-hi/hi-im-lena-%f0%9f%91%8b/

## Аккаунты авторов (40 с ролью wcfm_vendor)
- Настоящие/наши: 7 Test, 11 WavaChop.
- Спам (38): ID 2911–2953 (кроме отсутствующих), напр. br.emda.le.un.g131.4, c.ar.loo.li.m.pieri.6, accountspayable, info, sales, nurse, m.a.t.th.e.w.s.t.al.lm.an.
  Товаров ни у кого из них нет. Совет: удалить аккаунты вместе с темами; на /en/sell/ — роль автора только после проверки (WCFM «approval») или капча.

## Счётчик «2,508 Members»
Всего ~2 500 пользователей: 40 авторов (38 спам), остальные «customer». Сколько из customer — боты, без SQL не посчитать
(MCP не отдаёт заказы/подтверждение e-mail по пользователю). Предложение: робот-проба с wp-admin — customer без заказов и без входа > 30 дней.

## Остальное
- Ideas (/en/community/main-forum/): голубая шапка таблицы + белая строка (стиль wpForo по умолчанию) — снимок `docs/design/forum/f-before-ideas-pc.png`. Макет — следующий шаг.
- Украинский интерфейс: гостю /en/forum/ показывается по-английски (проверено). Вероятно, у владельца язык профиля WP = uk или выбран «Українська» в «Read the forum in» — проверить под его аккаунтом.

## Сделано 02.12 (владелец в чате Разработчика: «Выкладывай и удаляй»)
Выкладка f55ec993: 32 темы скрыты (статус wpForo 1 = на модерации, как корзина), пользователи не тронуты.
Бэкап: опция WP `ss_forum_cleanup_0212` (topicid, forumid, userid, title, slug, старый status=0). topicid: 3–14, 25–44.
Откат: вернуть status 0 в таблицах тем и сообщений wpForo для этих topicid.
Осталось: ~10 таких же тем «Hi, I'm …» от спам-аккаунтов (ID тем ~15–24, напр. Tyzbmrfd, Hjtsz, Prmw) — не были в списке, ждут решения владельца.
