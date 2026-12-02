# Sitelinks, список товаров и услуг в Google, Merchant Center (SEO, 02.12.2026)

Задача владельца через «Задачи»: «хочу, чтобы в Google выбивало список наших товаров и услуг», главное — **sitelinks как у «Розетки»**: ищешь бренд → под сайтом разделы.

## 1. Sitelinks (блок разделов под сайтом)

**Что важно знать честно.** Sitelinks Google ставит сам, вручную включить их нельзя (в Search Console этой настройки больше нет). Он показывает их, когда (а) по запросу бренда сайт на **1-м месте** и Google уверен, что ищут именно его, (б) у сайта понятная структура разделов, (в) по бренду есть поиски. Срок — **обычно от нескольких недель до 2–3 месяцев** после того, как это выполнено; гарантии нет.

**Главная проблема — имя.** «Solid Sound» носят и другие: известный музыкальный фестиваль Solid Sound (Wilco, MASS MoCA, США), аудиофирма Solid Sound (Энн-Арбор, США) и др. (по памяти — проверить в Search Console). По Search Console (11–25.11): «solid sound» — мы на **5–9 месте** (не на 1-м), «solid sound studio(s)» — **2–8**, «solidsound» — 5–7. По голому «solid sound» sitelinks в ближайшие месяцы маловероятны; реальная цель — **«solid sound studio», «solid sound ableton», «solid-sound.net»**, где мы можем быть первыми.

**Что уже готово (проверено 02.12):**
| Сигнал | Состояние |
|---|---|
| Бренд первым в title главной | ✅ «Solid Sound — Ableton Templates, Serum Presets & Mixing Studio», на 7 языках свой (25.11) |
| Organization + WebSite, alternateName «Solid Sound Studio», sameAs (Instagram, Facebook, YouTube, TikTok) | ✅ на главной |
| Ссылки на разделы обычными `<a>` в HTML | ✅ меню темы в шапке (Products → All/Templates/Presets/Music, Services, Wiki, Forum, FAQ, Free) + подвал на PHP (Products, Services, Community, About, Wiki, FAQ, Contact) |
| Карта сайта с разделами на всех языках | ✅ wp-sitemap.xml (страницы по языкам + товары ×7), отправлена в Bing/Yandex (IndexNow) |
| Хлебные крошки (BreadcrumbList) | ✅ на страницах и товарах |
| Понятные title/H1 разделов | ✅ All products, Templates, Presets, Music, Services & Prices, Wiki, Free, FAQ, About — свои title на языках; ⚠️ форум: 14 страниц с одним title (на sitelinks почти не влияет) |
| Каталог как список товаров | ➕ ItemList — в ветке `seo/rich-results` (см. 2) |

**Что ещё помогает (по шагам):**
1. **Search Console** (решение №8): без неё не видно, по каким брендовым запросам мы первые; там же запросить переобход главной и разделов. Инструкция — `docs/seo/search-console-2min.md`.
2. **Брендовые поиски**: в постах, письмах, YouTube-описаниях писать «Solid Sound Studio» / «solid-sound.net» единообразно (Маркетолог).
3. **Профиль компании Google (Google Business Profile)** не подходит без адреса для клиентов; не делаем.
4. Раз в неделю робот `seo-weekly` проверяет title/H1 разделов на 7 языках.

## 2. Список товаров и услуг в выдаче (rich results)

| Страница | Было | Стало (ветка `seo/rich-results`, выкладывает Разработчик) |
|---|---|---|
| Товар (8 шт., 7 языков) | Product + Offer (цена EUR, наличие), brand, image, sku, description, BreadcrumbList | + `shippingDetails` (цифровая загрузка: 0 €, 0 дней) + `hasMerchantReturnPolicy` = **MerchantReturnNotPermitted** (как в Условиях §5: право отказа заканчивается после выдачи файла; неисправный файл — ремонт/замена/возврат по гарантии §6) |
| All products, Templates, Presets, Music (все языки) | только BreadcrumbList | + **ItemList** со ссылками на товары (формат Google «страница-список») |
| Services & Prices | Service + OfferCatalog (цены «от» в EUR) | без изменений (уже есть) |
| Отзывы (aggregateRating/review) | нет | **не добавляем**: настоящих отзывов нет, выдуманные — нарушение правил Google |

Проверка после выкладки: Rich Results Test (search.google.com/test/rich-results) и validator.schema.org — по товару, каталогу, услугам; из облака эти сервисы закрыты — проверяет Разработчик/Тестировщик в браузере или я по HTML.
Звёзды рейтинга в выдаче появятся только с настоящими отзывами (решение владельца №3: бесплатный мини-шаблон за отзыв).

## 3. Google Merchant Center — шаги для владельца (бесплатные товарные объявления)

Аккаунт не создаём без вас. Когда решите (лучше **после включения оплаты** — Google проверяет, что товар можно купить):
1. merchants.google.com → войти той же Google-почтой, что и Search Console → «Создать аккаунт»: название **Solid Sound**, страна — Франция, сайт solid-sound.net.
2. «Подтвердить сайт» → способ «Google Search Console» (если сайт там уже подтверждён — 1 клик).
3. «Товары» → «Добавить товары» → **«Автоматически с сайта»** (Google берёт разметку Product, которую мы уже отдаём) — либо плагин «Google for WooCommerce» (бесплатный; ставит Разработчик по вашему «да»).
4. «Доставка и возврат»: доставка — «цифровые товары, бесплатно»; возврат — «не принимается для цифрового контента» (как в Условиях §5).
5. Включить **«Бесплатные объявления»** (Free listings). Платную рекламу не включать.
Время: ~15 минут + проверка Google 3–7 дней. Цена: 0 €.
