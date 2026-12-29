# Автотестировщик — отчёт 2026-12-29 05:44 UTC (полная проверка)

Проверено: страниц 105, кнопок 1197, кнопок звука 107, файлов звука 34, ссылок 402. Время: 115 мин.
Найдено: 🔴 Критично 0 · 🟠 Важно 68 · 🟡 Мелочь 7 · ⚪ Проверить глазами 1 · новых 1 · исправлено с прошлого раза 13

Для Claude: каждый пункт — задача. Исправить → выложить → бот перепроверит сам. Пункты «Проверить глазами» — возможные ложные срабатывания, решать по скриншоту.

## 🟠 Важно (68)

### 1. Одинаковые id у разных элементов (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/, https://solid-sound.net/en/music/, https://solid-sound.net/en/free-demo-feedback/, https://solid-sound.net/en/sell/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (компьютер) 2) Где: templates
- **Ожидалось:** Уникальные id.
- **На деле:** Почему важно: Кнопки, якоря и подписи полей начинают работать не с тем элементом.
- **Скриншот:** [shots/005.jpg](../../latest/shots/005.jpg)

### 2. Кнопки/ссылки слишком маленькие для пальца (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/, https://solid-sound.net/en/music/, https://solid-sound.net/en/forum/, https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (телефон) 2) Где: button «Product 1» 24×8; button «Product 2» 8×8; button «Product 3» 8×8; button «Product 4» 8×8; button «Product 5» 8×8
- **Ожидалось:** Увеличить зону нажатия (padding).
- **На деле:** Почему важно: Промахиваются и жмут соседнюю кнопку. Норма — 44×44 px (Apple), 48 px (Google).
- **Скриншот:** [shots/007.jpg](../../latest/shots/007.jpg)

### 3. «Step 1» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать «Step 1»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/018.jpg](../../latest/shots/018.jpg)

### 4. «Step 2» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать «Step 2»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/019.jpg](../../latest/shots/019.jpg)

### 5. «Step 3» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать «Step 3»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/020.jpg](../../latest/shots/020.jpg)

### 6. «Step 5» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать «Step 5»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/021.jpg](../../latest/shots/021.jpg)

### 7. «Step 6» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать «Step 6»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/022.jpg](../../latest/shots/022.jpg)

### 8. «How do I stop popping sounds on my vocals?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать «How do I stop popping sounds on my vocals?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/023.jpg](../../latest/shots/023.jpg)

### 9. «How a balanced cable works (in plain words)» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «How a balanced cable works (in plain words)»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/024.jpg](../../latest/shots/024.jpg)

### 10. «XLR, TRS, TS, RCA: what each one is» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «XLR, TRS, TS, RCA: what each one is»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/025.jpg](../../latest/shots/025.jpg)

### 11. «Which cable goes where in a vocal studio» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «Which cable goes where in a vocal studio»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/026.jpg](../../latest/shots/026.jpg)

### 12. «How long can a cable be?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «How long can a cable be?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/027.jpg](../../latest/shots/027.jpg)

### 13. «Does cable quality matter?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «Does cable quality matter?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/028.jpg](../../latest/shots/028.jpg)

### 14. «Hum and ground loops: how to find and fix them» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «Hum and ground loops: how to find and fix them»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/029.jpg](../../latest/shots/029.jpg)

### 15. «Cable care: keep them alive» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «Cable care: keep them alive»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/030.jpg](../../latest/shots/030.jpg)

### 16. «Cable checklist before you press REC» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «Cable checklist before you press REC»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/031.jpg](../../latest/shots/031.jpg)

### 17. «FAQ» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/032.jpg](../../latest/shots/032.jpg)

### 18. «What is the difference between balanced and unbalanced cable» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «What is the difference between balanced and unbalanced cable»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/033.jpg](../../latest/shots/033.jpg)

### 19. «What an audio interface actually does» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «What an audio interface actually does»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/034.jpg](../../latest/shots/034.jpg)

### 20. «Preamps: clean gain is what you are buying» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Preamps: clean gain is what you are buying»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/035.jpg](../../latest/shots/035.jpg)

### 21. «Direct monitoring and latency» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Direct monitoring and latency»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/036.jpg](../../latest/shots/036.jpg)

### 22. «Sample rate and bit depth» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Sample rate and bit depth»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/037.jpg](../../latest/shots/037.jpg)

### 23. «Drivers and USB tips» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Drivers and USB tips»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/038.jpg](../../latest/shots/038.jpg)

### 24. «Respected interfaces, from first to rack» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Respected interfaces, from first to rack»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/039.jpg](../../latest/shots/039.jpg)

### 25. «Interface checklist before you press REC» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Interface checklist before you press REC»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/040.jpg](../../latest/shots/040.jpg)

### 26. «FAQ» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/041.jpg](../../latest/shots/041.jpg)

### 27. «Do I need 48V phantom power?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Do I need 48V phantom power?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/042.jpg](../../latest/shots/042.jpg)

### 28. «Closed-back vs open-back» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Closed-back vs open-back»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/043.jpg](../../latest/shots/043.jpg)

### 29. «Studio standards you can trust» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Studio standards you can trust»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/044.jpg](../../latest/shots/044.jpg)

### 30. «Fit, pads and comfort» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Fit, pads and comfort»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/045.jpg](../../latest/shots/045.jpg)

### 31. «Level, click track and the headphone mix» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Level, click track and the headphone mix»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/046.jpg](../../latest/shots/046.jpg)

### 32. «The one-ear trick, and its risk» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «The one-ear trick, and its risk»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/047.jpg](../../latest/shots/047.jpg)

### 33. «Impedance and the headphone output» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Impedance and the headphone output»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/048.jpg](../../latest/shots/048.jpg)

### 34. «Headphone checklist before you press REC» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Headphone checklist before you press REC»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/049.jpg](../../latest/shots/049.jpg)

### 35. «FAQ» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/050.jpg](../../latest/shots/050.jpg)

### 36. «Do headphone impedance and ohms matter?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Do headphone impedance and ohms matter?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/051.jpg](../../latest/shots/051.jpg)

### 37. «Why is my rumble muddy?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/ 2) Нажать «Why is my rumble muddy?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/052.jpg](../../latest/shots/052.jpg)

### 38. «Wrong label» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «Wrong label»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/053.jpg](../../latest/shots/053.jpg)

### 39. «Unfinished mix» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «Unfinished mix»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/054.jpg](../../latest/shots/054.jpg)

### 40. «Messy submission» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «Messy submission»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/055.jpg](../../latest/shots/055.jpg)

### 41. «Email template» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «Email template»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/056.jpg](../../latest/shots/056.jpg)

### 42. «Checklist» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «Checklist»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/057.jpg](../../latest/shots/057.jpg)

### 43. «FAQ» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/058.jpg](../../latest/shots/058.jpg)

### 44. «How long should I wait before following up?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «How long should I wait before following up?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/059.jpg](../../latest/shots/059.jpg)

### 45. «Mixing vs mastering at a glance» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/mixing-vs-mastering/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/mixing-vs-mastering/ 2) Нажать «Mixing vs mastering at a glance»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/060.jpg](../../latest/shots/060.jpg)

### 46. «What mastering does» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/mixing-vs-mastering/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/mixing-vs-mastering/ 2) Нажать «What mastering does»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/061.jpg](../../latest/shots/061.jpg)

### 47. «3 common mistakes» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/mixing-vs-mastering/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/mixing-vs-mastering/ 2) Нажать «3 common mistakes»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/062.jpg](../../latest/shots/062.jpg)

### 48. «Why Ableton crackles» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ 2) Нажать «Why Ableton crackles»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/063.jpg](../../latest/shots/063.jpg)

### 49. «9 fixes, from quick to deep» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ 2) Нажать «9 fixes, from quick to deep»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/064.jpg](../../latest/shots/064.jpg)

### 50. «FAQ» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/065.jpg](../../latest/shots/065.jpg)

### 51. «What buffer size should I use in Ableton?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ 2) Нажать «What buffer size should I use in Ableton?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/066.jpg](../../latest/shots/066.jpg)

### 52. «Is ASIO4ALL good enough?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ 2) Нажать «Is ASIO4ALL good enough?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/067.jpg](../../latest/shots/067.jpg)

### 53. «Can you recreate any sound?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ 2) Нажать «Can you recreate any sound?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/068.jpg](../../latest/shots/068.jpg)

### 54. «The 5-step method» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ 2) Нажать «The 5-step method»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/069.jpg](../../latest/shots/069.jpg)

### 55. «Why synth MIDI sounds fake» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ 2) Нажать «Why synth MIDI sounds fake»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/070.jpg](../../latest/shots/070.jpg)

### 56. «FAQ» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/071.jpg](../../latest/shots/071.jpg)

### 57. «Can you recreate any sound on a synth?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ 2) Нажать «Can you recreate any sound on a synth?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/072.jpg](../../latest/shots/072.jpg)

### 58. «How the ear hears distance» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ 2) Нажать «How the ear hears distance»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/073.jpg](../../latest/shots/073.jpg)

### 59. «6 steps to a 3D mix» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ 2) Нажать «6 steps to a 3D mix»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/074.jpg](../../latest/shots/074.jpg)

### 60. «4 common mistakes» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ 2) Нажать «4 common mistakes»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/075.jpg](../../latest/shots/075.jpg)

### 61. «FAQ» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/076.jpg](../../latest/shots/076.jpg)

### 62. «How do I make a sound appear more distant?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ 2) Нажать «How do I make a sound appear more distant?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/077.jpg](../../latest/shots/077.jpg)

### 63. «Should bass be in mono?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ 2) Нажать «Should bass be in mono?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/078.jpg](../../latest/shots/078.jpg)

### 64. «What is sidechain compression?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/compression-sidechain-explained/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/compression-sidechain-explained/ 2) Нажать «What is sidechain compression?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/080.jpg](../../latest/shots/080.jpg)

### 65. «What attack and release should I use?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/compression-sidechain-explained/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/compression-sidechain-explained/ 2) Нажать «What attack and release should I use?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/081.jpg](../../latest/shots/081.jpg)

### 66. «Listen · 5 min» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/compression-sidechain-explained/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/compression-sidechain-explained/ 2) Нажать «Listen · 5 min»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/082.jpg](../../latest/shots/082.jpg)

### 67. «How is compression different from volume or normalization?» нельзя нажать — сверху лежит другой элемент
- **Где:** https://solid-sound.net/en/wiki/compression-sidechain-explained/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/compression-sidechain-explained/ 2) Нажать «How is compression different from volume or normalization?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/083.jpg](../../latest/shots/083.jpg)

### 68. ↩ вернулся после исправления: После нажатия «Products» — ошибка в коде 🆕
- **Где:** https://solid-sound.net/en/forum/, https://solid-sound.net/en/wiki/how-to-prepare-stems-for-mixing/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/forum/ 2) Нажать «Products»
- **Ожидалось:** Без ошибок
- **На деле:** Failed to execute 'define' on 'CustomElementRegistry': the name "wc-order-attribution-inputs" has already been used with this registry
- **Скриншот:** [shots/010.jpg](../../latest/shots/010.jpg)

## 🟡 Мелочь (7)

### 69. Слишком мелкий текст на телефоне (меньше 12 px)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/privacy-policy/, https://solid-sound.net/en/refund_returns/, https://solid-sound.net/en/license/, https://solid-sound.net/en/contacts/, https://solid-sound.net/en/faq/ и ещё 45 (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (телефон) 2) Где: span.ssp-cur «0:02» 10px; span.ssp-dur «5:21» 10px
- **Ожидалось:** Минимум 12–13 px для подписей, 15–16 для текста.
- **На деле:** Почему важно: Нечитаемо без увеличения.
- **Скриншот:** [shots/008.jpg](../../latest/shots/008.jpg)

### 70. Кнопка «Play demo» круглая («таблетка»), а не в стиле сайта
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/, https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/, https://solid-sound.net/en/wiki/audio-interface-for-vocals/, https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/, https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/, https://solid-sound.net/en/wiki/how-to-promote-yourself-as-a-dj/ и ещё 15 (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Найти кнопку «Play demo»
- **Ожидалось:** Прямоугольная кнопка со скруглёнными углами 8–12px, как остальные кнопки сайта
- **На деле:** Углы скруглены полностью (радиус 999px при высоте 44px)
- **Скриншот:** [shots/017.jpg](../../latest/shots/017.jpg)

### 71. Картинки без размеров — страница «прыгает» при загрузке
- **Где:** https://solid-sound.net/product/protos/, https://solid-sound.net/product/kratos/, https://solid-sound.net/product/infinity/, https://solid-sound.net/product/intricate/, https://solid-sound.net/product/mutualism/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/product/protos/ (компьютер) 2) Где: hqdefault.jpg
- **Ожидалось:** width/height или aspect-ratio.
- **На деле:** Почему важно: Пока грузится картинка, текст и кнопки съезжают — промахи, плохая оценка Google (CLS).
- **Скриншот:** [shots/086.jpg](../../latest/shots/086.jpg)

### 72. Текст плохо читается: слишком бледный на фоне
- **Где:** https://solid-sound.net/en/free-demo-feedback/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ (компьютер) 2) Где: a.btn «GET A FREE DEMO FEEDBACK» 1.2:1
- **Ожидалось:** Контраст не ниже 4.5:1 (мелкий текст).
- **На деле:** Почему важно: На телефоне на улице такой текст не видно.
- **Скриншот:** [shots/013.jpg](../../latest/shots/013.jpg)

### 73. Кнопка «Listen · 5 min» круглая («таблетка»), а не в стиле сайта
- **Где:** https://solid-sound.net/en/wiki/compression-sidechain-explained/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/compression-sidechain-explained/ 2) Найти кнопку «Listen · 5 min»
- **Ожидалось:** Прямоугольная кнопка со скруглёнными углами 8–12px, как остальные кнопки сайта
- **На деле:** Углы скруглены полностью (радиус 999px при высоте 47px)
- **Скриншот:** [shots/079.jpg](../../latest/shots/079.jpg)

### 74. Картинка загружается намного больше, чем показывается
- **Где:** https://solid-sound.net/en/free-demo-feedback/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ (компьютер) 2) Где: P1_3.jpg 1080px → 218px
- **Ожидалось:** srcset / миниатюра нужного размера.
- **На деле:** Почему важно: Лишние мегабайты на каждой загрузке.
- **Скриншот:** [shots/014.jpg](../../latest/shots/014.jpg)

### 75. Поле ввода с шрифтом меньше 16 px — iPhone сам увеличивает страницу
- **Где:** https://solid-sound.net/en/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (телефон) 2) Где: input «BPM» 14px
- **Ожидалось:** font-size: 16px у полей ввода на телефоне.
- **На деле:** Почему важно: При нажатии на поле страница «прыгает» и съезжает — раздражает на оформлении заказа.
- **Скриншот:** [shots/002.jpg](../../latest/shots/002.jpg)

## ⚪ Проверить глазами (1)

### 76. Кнопка «SEND MY SET →» скруглена не так, как остальные
- **Где:** https://solid-sound.net/en/get-heard/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/get-heard/
- **Ожидалось:** Скругление углов 8–12px
- **На деле:** Радиус 5px
- **Скриншот:** [shots/085.jpg](../../latest/shots/085.jpg)

## 🔇 Не показано — робот помнит, что это не баг или отложено (10)

Память: `qa/learned.json` (как пополнять — `docs/bots.md`).

- Круглая кнопка-значок «Questions? Ask here» — нужна ли квадратная со скруглёнными углами? — не баг: кнопка чата круглая по дизайну (как у всех чатов)
- Круглая кнопка-значок «+» — нужна ли квадратная со скруглёнными углами? — отложено до 2027-01-06 («проверить глазами» 5 проверок подряд — робот отложил сам)
- Кнопка «Watch video» скруглена не так, как остальные — отложено до 2027-01-06 («проверить глазами» 5 проверок подряд — робот отложил сам)
- Слишком много элементов на странице (>3000) — отложено до 2027-01-06 («проверить глазами» 5 проверок подряд — робот отложил сам)
- Круглая кнопка-значок «Watch video» — нужна ли квадратная со скруглёнными углами? — отложено до 2027-01-06 («проверить глазами» 5 проверок подряд — робот отложил сам)
- Круглая кнопка-значок «❮» — нужна ли квадратная со скруглёнными углами? — не баг: стрелки листания отзывов — круглые по дизайну
- Круглая кнопка-значок «❯» — нужна ли квадратная со скруглёнными углами? — не баг: стрелки листания отзывов — круглые по дизайну
- Кнопка «Marco L.» скруглена не так, как остальные — не баг: это аватарки авторов отзывов, а не кнопки
- Кнопка «Hector M.» скруглена не так, как остальные — не баг: это аватарки авторов отзывов, а не кнопки
- Страница весит больше 3 МБ — отложено на 14 дней (повторяется 5 проверок подряд)

## ✅ Исправлено с прошлой проверки (13)

- После нажатия «video-box» — ошибка в коде
- ↩ вернулся после исправления: Скрипты в <head> без defer/async — тормозят показ страницы
- ↩ вернулся после исправления: Превью «01-Before.mp3» начинается с тишины (4.4 с)
- ↩ вернулся после исправления: Ошибка скрипта в Safari iPhone: «ResizeObserver loop completed with undelivered notifications.»
- ↩ вернулся после исправления: Ошибка скрипта в Firefox ПК: «[JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain»
- ↩ вернулся после исправления: Не видно, где фокус клавиатуры (нет рамки)
- ↩ вернулся после исправления: Tab попадает на невидимые элементы
- ↩ вернулся после исправления: Не видно, где фокус клавиатуры (нет рамки)
- ↩ вернулся после исправления: Страница сильно изменилась со вчера (телефон) — так задумано?
- Очень тяжёлая картинка (больше 400 КБ)
- Картинки без подписи (alt)
- Страница сильно изменилась со вчера (компьютер) — так задумано?
- Страница сильно изменилась со вчера (телефон) — так задумано?

## Не удалось проверить (36)

- /product/mutualism/ (телефон) — не хватило времени
- /product/pitch/ (компьютер) — не хватило времени
- /product/pitch/ (телефон) — не хватило времени
- /product/melodic-techno-presets/ (компьютер) — не хватило времени
- /product/melodic-techno-presets/ (телефон) — не хватило времени
- /product/time-goes-fast-documentary-piano/ (компьютер) — не хватило времени
- /product/time-goes-fast-documentary-piano/ (телефон) — не хватило времени
- /product/techno-christmas-synthwave/ (компьютер) — не хватило времени
- /product/techno-christmas-synthwave/ (телефон) — не хватило времени
- /en/ (Samsung A31) — не хватило времени
- /en/all-products/ (Samsung A31) — не хватило времени
- /product/infinity/ (Samsung A31) — не хватило времени
- /forum/ (Samsung A31) — не хватило времени
- /ua/ (компьютер) — не хватило времени
- /ua/ (телефон) — не хватило времени
- /de/ (компьютер) — не хватило времени
- /de/ (телефон) — не хватило времени
- /fr/ (компьютер) — не хватило времени
- /fr/ (телефон) — не хватило времени
- /pt/ (компьютер) — не хватило времени
- /pt/ (телефон) — не хватило времени
- /es/ (компьютер) — не хватило времени
- /es/ (телефон) — не хватило времени
- /it/ (компьютер) — не хватило времени
- /it/ (телефон) — не хватило времени
- /en/my-account/ (компьютер) — не хватило времени
- /en/my-account/orders/ (компьютер) — не хватило времени
- /en/my-account/edit-account/ (компьютер) — не хватило времени
- /en/my-account/ (телефон) — не хватило времени
- /en/my-account/orders/ (телефон) — не хватило времени
- /en/my-account/edit-account/ (телефон) — не хватило времени
- /en/store-manager/ (компьютер) — не хватило времени
- /en/store-manager/ (телефон) — не хватило времени
- Ссылки: проверено 402 из 600 — не хватило времени

