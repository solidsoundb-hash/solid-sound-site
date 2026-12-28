# Автотестировщик — отчёт 2026-12-28 03:48 UTC (полная проверка)

Проверено: страниц 130, кнопок 1259, кнопок звука 106, файлов звука 36, ссылок 1648, роботов 23, плюс-проверок (Safari/Firefox, клавиатура, хаос, вчера↔сегодня, экраны) 106. Время: 82 мин.
Переводы не проверялись (владелец 17.11: сначала сайт на английском) — пропущено замечаний: 24.
Найдено: 🔴 Критично 0 · 🟠 Важно 76 · 🟡 Мелочь 9 · ⚪ Проверить глазами 4 · новых 78 · исправлено с прошлого раза 4

Для Claude: каждый пункт — задача. Исправить → выложить → бот перепроверит сам. Пункты «Проверить глазами» — возможные ложные срабатывания, решать по скриншоту.

## 🟠 Важно (76)

### 1. Одинаковые id у разных элементов (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/music/, https://solid-sound.net/en/free-demo-feedback/, https://solid-sound.net/en/sell/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/ и ещё 2 (компьютер, телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (компьютер) 2) Где: templates
- **Ожидалось:** Уникальные id.
- **На деле:** Почему важно: Кнопки, якоря и подписи полей начинают работать не с тем элементом.
- **Скриншот:** [shots/10_005.jpg](../../latest/shots/10_005.jpg)

### 2. Кнопки/ссылки слишком маленькие для пальца (висит 16 проверок подряд)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/music/, https://solid-sound.net/en/forum/, https://solid-sound.net/en/wiki/record-clean-vocals-at-home/, https://solid-sound.net/en/templates/, https://solid-sound.net/en/presets/ и ещё 2 (телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (телефон) 2) Где: button «Product 1» 24×8; button «Product 2» 8×8; button «Product 3» 8×8; button «Product 4» 8×8; button «Product 5» 8×8
- **Ожидалось:** Увеличить зону нажатия (padding).
- **На деле:** Почему важно: Промахиваются и жмут соседнюю кнопку. Норма — 44×44 px (Apple), 48 px (Google).
- **Скриншот:** [shots/10_007.jpg](../../latest/shots/10_007.jpg)

### 3. «Why is my rumble muddy?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/ 2) Нажать «Why is my rumble muddy?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/10_010.jpg](../../latest/shots/10_010.jpg)

### 4. После нажатия «video-box» — ошибка в коде 🆕
- **Где:** https://solid-sound.net/en/free-demo-feedback/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ 2) Нажать «video-box»
- **Ожидалось:** Без ошибок
- **На деле:** The play() request was interrupted by a call to pause(). https://goo.gl/LdLk22
- **Скриншот:** [shots/12_007.jpg](../../latest/shots/12_007.jpg)

### 5. «Step 1» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать «Step 1»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/12_010.jpg](../../latest/shots/12_010.jpg)

### 6. «Step 2» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать «Step 2»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/12_011.jpg](../../latest/shots/12_011.jpg)

### 7. «Step 3» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать «Step 3»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/12_012.jpg](../../latest/shots/12_012.jpg)

### 8. «Step 5» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать «Step 5»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/12_013.jpg](../../latest/shots/12_013.jpg)

### 9. «Step 6» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать «Step 6»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/12_014.jpg](../../latest/shots/12_014.jpg)

### 10. «How do I stop popping sounds on my vocals?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/record-clean-vocals-at-home/ 2) Нажать «How do I stop popping sounds on my vocals?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/12_015.jpg](../../latest/shots/12_015.jpg)

### 11. «Wrong label» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «Wrong label»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/12_017.jpg](../../latest/shots/12_017.jpg)

### 12. «Unfinished mix» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «Unfinished mix»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/12_018.jpg](../../latest/shots/12_018.jpg)

### 13. «Messy submission» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «Messy submission»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/12_019.jpg](../../latest/shots/12_019.jpg)

### 14. «Email template» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «Email template»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/12_020.jpg](../../latest/shots/12_020.jpg)

### 15. «Checklist» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «Checklist»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/12_021.jpg](../../latest/shots/12_021.jpg)

### 16. «FAQ» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/12_022.jpg](../../latest/shots/12_022.jpg)

### 17. «How long should I wait before following up?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/ 2) Нажать «How long should I wait before following up?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/12_023.jpg](../../latest/shots/12_023.jpg)

### 18. «Mixing vs mastering at a glance» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/mixing-vs-mastering/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/mixing-vs-mastering/ 2) Нажать «Mixing vs mastering at a glance»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/13_004.jpg](../../latest/shots/13_004.jpg)

### 19. «What mastering does» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/mixing-vs-mastering/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/mixing-vs-mastering/ 2) Нажать «What mastering does»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/13_005.jpg](../../latest/shots/13_005.jpg)

### 20. «3 common mistakes» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/mixing-vs-mastering/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/mixing-vs-mastering/ 2) Нажать «3 common mistakes»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/13_006.jpg](../../latest/shots/13_006.jpg)

### 21. «Why Ableton crackles» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ 2) Нажать «Why Ableton crackles»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/14_007.jpg](../../latest/shots/14_007.jpg)

### 22. «9 fixes, from quick to deep» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ 2) Нажать «9 fixes, from quick to deep»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/14_008.jpg](../../latest/shots/14_008.jpg)

### 23. «FAQ» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/14_009.jpg](../../latest/shots/14_009.jpg)

### 24. «What buffer size should I use in Ableton?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ 2) Нажать «What buffer size should I use in Ableton?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/14_010.jpg](../../latest/shots/14_010.jpg)

### 25. «Is ASIO4ALL good enough?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/ableton-cpu-latency-routing/ 2) Нажать «Is ASIO4ALL good enough?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/14_011.jpg](../../latest/shots/14_011.jpg)

### 26. «How a balanced cable works (in plain words)» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «How a balanced cable works (in plain words)»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/15_004.jpg](../../latest/shots/15_004.jpg)

### 27. «XLR, TRS, TS, RCA: what each one is» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «XLR, TRS, TS, RCA: what each one is»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/15_005.jpg](../../latest/shots/15_005.jpg)

### 28. «Which cable goes where in a vocal studio» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «Which cable goes where in a vocal studio»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/15_006.jpg](../../latest/shots/15_006.jpg)

### 29. «How long can a cable be?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «How long can a cable be?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/15_007.jpg](../../latest/shots/15_007.jpg)

### 30. «Does cable quality matter?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «Does cable quality matter?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/15_008.jpg](../../latest/shots/15_008.jpg)

### 31. «Hum and ground loops: how to find and fix them» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «Hum and ground loops: how to find and fix them»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/15_009.jpg](../../latest/shots/15_009.jpg)

### 32. «Cable care: keep them alive» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «Cable care: keep them alive»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/15_010.jpg](../../latest/shots/15_010.jpg)

### 33. «Cable checklist before you press REC» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «Cable checklist before you press REC»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/15_011.jpg](../../latest/shots/15_011.jpg)

### 34. «FAQ» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/15_012.jpg](../../latest/shots/15_012.jpg)

### 35. «What is the difference between balanced and unbalanced cable» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/balanced-vs-unbalanced-cables/ 2) Нажать «What is the difference between balanced and unbalanced cable»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/15_013.jpg](../../latest/shots/15_013.jpg)

### 36. «Can you recreate any sound?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ 2) Нажать «Can you recreate any sound?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/15_015.jpg](../../latest/shots/15_015.jpg)

### 37. «The 5-step method» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ 2) Нажать «The 5-step method»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/15_016.jpg](../../latest/shots/15_016.jpg)

### 38. «Why synth MIDI sounds fake» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ 2) Нажать «Why synth MIDI sounds fake»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/15_017.jpg](../../latest/shots/15_017.jpg)

### 39. «FAQ» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/15_018.jpg](../../latest/shots/15_018.jpg)

### 40. «Can you recreate any sound on a synth?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/how-to-recreate-a-sound-synth/ 2) Нажать «Can you recreate any sound on a synth?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/15_019.jpg](../../latest/shots/15_019.jpg)

### 41. «What an audio interface actually does» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «What an audio interface actually does»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/16_008.jpg](../../latest/shots/16_008.jpg)

### 42. «Preamps: clean gain is what you are buying» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Preamps: clean gain is what you are buying»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/16_009.jpg](../../latest/shots/16_009.jpg)

### 43. «Direct monitoring and latency» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Direct monitoring and latency»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/16_010.jpg](../../latest/shots/16_010.jpg)

### 44. «Sample rate and bit depth» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Sample rate and bit depth»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/16_011.jpg](../../latest/shots/16_011.jpg)

### 45. «Drivers and USB tips» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Drivers and USB tips»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/16_012.jpg](../../latest/shots/16_012.jpg)

### 46. «Respected interfaces, from first to rack» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Respected interfaces, from first to rack»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/16_013.jpg](../../latest/shots/16_013.jpg)

### 47. «Interface checklist before you press REC» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Interface checklist before you press REC»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/16_014.jpg](../../latest/shots/16_014.jpg)

### 48. «FAQ» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/16_015.jpg](../../latest/shots/16_015.jpg)

### 49. «Do I need 48V phantom power?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/audio-interface-for-vocals/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/audio-interface-for-vocals/ 2) Нажать «Do I need 48V phantom power?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/16_016.jpg](../../latest/shots/16_016.jpg)

### 50. «How the ear hears distance» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ 2) Нажать «How the ear hears distance»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/16_017.jpg](../../latest/shots/16_017.jpg)

### 51. «6 steps to a 3D mix» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ 2) Нажать «6 steps to a 3D mix»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/16_018.jpg](../../latest/shots/16_018.jpg)

### 52. «4 common mistakes» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ 2) Нажать «4 common mistakes»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/16_019.jpg](../../latest/shots/16_019.jpg)

### 53. «FAQ» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a.on
- **Скриншот:** [shots/16_020.jpg](../../latest/shots/16_020.jpg)

### 54. «How do I make a sound appear more distant?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ 2) Нажать «How do I make a sound appear more distant?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/16_021.jpg](../../latest/shots/16_021.jpg)

### 55. «Should bass be in mono?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/reverb-width-stereo-depth/ 2) Нажать «Should bass be in mono?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/16_022.jpg](../../latest/shots/16_022.jpg)

### 56. «Closed-back vs open-back» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Closed-back vs open-back»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/17_008.jpg](../../latest/shots/17_008.jpg)

### 57. «Studio standards you can trust» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Studio standards you can trust»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/17_009.jpg](../../latest/shots/17_009.jpg)

### 58. «Fit, pads and comfort» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Fit, pads and comfort»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/17_010.jpg](../../latest/shots/17_010.jpg)

### 59. «Level, click track and the headphone mix» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Level, click track and the headphone mix»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/17_011.jpg](../../latest/shots/17_011.jpg)

### 60. «The one-ear trick, and its risk» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «The one-ear trick, and its risk»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/17_012.jpg](../../latest/shots/17_012.jpg)

### 61. «Impedance and the headphone output» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Impedance and the headphone output»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/17_013.jpg](../../latest/shots/17_013.jpg)

### 62. «Headphone checklist before you press REC» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Headphone checklist before you press REC»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/17_014.jpg](../../latest/shots/17_014.jpg)

### 63. «FAQ» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «FAQ»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/17_015.jpg](../../latest/shots/17_015.jpg)

### 64. «Do headphone impedance and ohms matter?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/closed-back-headphones-for-recording/ 2) Нажать «Do headphone impedance and ohms matter?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/17_016.jpg](../../latest/shots/17_016.jpg)

### 65. «What is sidechain compression?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/compression-sidechain-explained/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/compression-sidechain-explained/ 2) Нажать «What is sidechain compression?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/17_018.jpg](../../latest/shots/17_018.jpg)

### 66. «What attack and release should I use?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/compression-sidechain-explained/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/compression-sidechain-explained/ 2) Нажать «What attack and release should I use?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в ol
- **Скриншот:** [shots/17_019.jpg](../../latest/shots/17_019.jpg)

### 67. «Listen · 5 min» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/compression-sidechain-explained/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/compression-sidechain-explained/ 2) Нажать «Listen · 5 min»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/17_020.jpg](../../latest/shots/17_020.jpg)

### 68. «How is compression different from volume or normalization?» нельзя нажать — сверху лежит другой элемент 🆕
- **Где:** https://solid-sound.net/en/wiki/compression-sidechain-explained/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/compression-sidechain-explained/ 2) Нажать «How is compression different from volume or normalization?»
- **Ожидалось:** Кнопка нажимается
- **На деле:** Клик попадает в a
- **Скриншот:** [shots/17_021.jpg](../../latest/shots/17_021.jpg)

### 69. ↩ вернулся после исправления: Скрипты в <head> без defer/async — тормозят показ страницы 🆕
- **Где:** https://solid-sound.net/en/my-account/edit-account/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/my-account/edit-account/ (компьютер) 2) Где: https://solid-sound.net/wp-includes/js/zxcvbn-async.min.js; https://solid-sound.net/wp-includes/js/dist/hooks.min.js; https://solid-sound.net/wp-includes/js/dist/i18n.min.js; https://solid-sound.net/wp-admin/js/password-strength-meter.min.js
- **Ожидалось:** defer (правило проекта в CLAUDE.md).
- **На деле:** Почему важно: Браузер ждёт скачивания скрипта, страница белая.
- **Скриншот:** [shots/19_003.jpg](../../latest/shots/19_003.jpg)

### 70. ↩ вернулся после исправления: Превью «01-Before.mp3» начинается с тишины (4.4 с) 🆕
- **Где:** https://solid-sound.net/en/all-products/ (звук)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ 2) Нажать ▶ у трека «01-Before.mp3»
- **Ожидалось:** Музыка с первой секунды — покупатель слушает 2–3 секунды
- **На деле:** Первые 4.4 с тишина

### 71. ↩ вернулся после исправления: Ошибка скрипта в Safari iPhone: «ResizeObserver loop completed with undelivered notifications.» 🆕
- **Где:** https://solid-sound.net/en/ (Safari iPhone)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (Safari iPhone)
- **Ожидалось:** Без ошибок скриптов
- **На деле:** ResizeObserver loop completed with undelivered notifications.
- **Скриншот:** [shots/21_001_webkit_en_.jpg](../../latest/shots/21_001_webkit_en_.jpg)

### 72. ↩ вернулся после исправления: Ошибка скрипта в Firefox ПК: «[JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain» 🆕
- **Где:** https://solid-sound.net/en/ (Firefox ПК)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (Firefox ПК)
- **Ожидалось:** Без ошибок скриптов
- **На деле:** [JavaScript Error: "Cookie “_fbp” has been rejected for invalid domain." {file: "https://solid-sound.net/en/" line: 0}]
- **Скриншот:** [shots/21_012_firefox_en_.jpg](../../latest/shots/21_012_firefox_en_.jpg)

### 73. ↩ вернулся после исправления: Не видно, где фокус клавиатуры (нет рамки) 🆕
- **Где:** https://solid-sound.net/en/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «BPM»; input «on»
- **Скриншот:** [shots/22_001_keys_en_.jpg](../../latest/shots/22_001_keys_en_.jpg)

### 74. ↩ вернулся после исправления: Tab попадает на невидимые элементы 🆕
- **Где:** https://solid-sound.net/en/all-products/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ 2) Нажимать Tab
- **Ожидалось:** Фокус только на видимых кнопках
- **На деле:** a «Time Goes Fast Documentary Pia»; a «Melodic Techno Presets»
- **Скриншот:** [shots/22_002_keys_en_all_products_.jpg](../../latest/shots/22_002_keys_en_all_products_.jpg)

### 75. ↩ вернулся после исправления: Не видно, где фокус клавиатуры (нет рамки) 🆕
- **Где:** https://solid-sound.net/en/studio-calculator/ (Клавиатура)
- **Шаги:** 1) Открыть https://solid-sound.net/en/studio-calculator/ 2) Нажимать Tab
- **Ожидалось:** У кнопки в фокусе видна рамка
- **На деле:** input «»; input «12»; input «on»
- **Скриншот:** [shots/22_005_keys_en_studio_calculator_.jpg](../../latest/shots/22_005_keys_en_studio_calculator_.jpg)

### 76. ↩ вернулся после исправления: Страница сильно изменилась со вчера (телефон) — так задумано? 🆕
- **Где:** https://solid-sound.net/product/infinity/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/product/infinity/
- **Ожидалось:** Изменения только те, что делали
- **На деле:** Изменилось 23% картинки, высота 0% (слева вчера, справа сегодня)
- **Скриншот:** [shots/23_002_visual_phone_product_infinity.jpg](../../latest/shots/23_002_visual_phone_product_infinity.jpg)

## 🟡 Мелочь (9)

### 77. Слишком мелкий текст на телефоне (меньше 12 px)
- **Где:** https://solid-sound.net/en/all-products/, https://solid-sound.net/en/music/, https://solid-sound.net/en/data-deletion/, https://solid-sound.net/en/sitemap/, https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/, https://solid-sound.net/studio-calculator/ и ещё 27 (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/all-products/ (телефон) 2) Где: span.ssp-cur «0:02» 10px; span.ssp-dur «5:21» 10px
- **Ожидалось:** Минимум 12–13 px для подписей, 15–16 для текста.
- **На деле:** Почему важно: Нечитаемо без увеличения.
- **Скриншот:** [shots/10_008.jpg](../../latest/shots/10_008.jpg)

### 78. Кнопка «Play demo» круглая («таблетка»), а не в стиле сайта
- **Где:** https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/, https://solid-sound.net/en/wiki/how-loud-should-techno-master-be/, https://solid-sound.net/en/wiki/record-clean-vocals-at-home/, https://solid-sound.net/en/wiki/how-much-do-djs-get-paid/, https://solid-sound.net/en/wiki/why-labels-ignore-your-techno-demo/, https://solid-sound.net/en/wiki/how-to-promote-yourself-as-a-dj/ и ещё 10 (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/techno-rumble-kick-ableton/ 2) Найти кнопку «Play demo»
- **Ожидалось:** Прямоугольная кнопка со скруглёнными углами 8–12px, как остальные кнопки сайта
- **На деле:** Углы скруглены полностью (радиус 999px при высоте 44px)
- **Скриншот:** [shots/10_009.jpg](../../latest/shots/10_009.jpg)

### 79. Картинки без размеров — страница «прыгает» при загрузке
- **Где:** https://solid-sound.net/product/pitch/, https://solid-sound.net/product/melodic-techno-presets/, https://solid-sound.net/product/time-goes-fast-documentary-piano/, https://solid-sound.net/product/protos/, https://solid-sound.net/product/kratos/, https://solid-sound.net/product/infinity/ и ещё 2 (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/product/pitch/ (компьютер) 2) Где: hqdefault.jpg
- **Ожидалось:** width/height или aspect-ratio.
- **На деле:** Почему важно: Пока грузится картинка, текст и кнопки съезжают — промахи, плохая оценка Google (CLS).
- **Скриншот:** [shots/10_011.jpg](../../latest/shots/10_011.jpg)

### 80. Текст плохо читается: слишком бледный на фоне
- **Где:** https://solid-sound.net/en/free-demo-feedback/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ (компьютер) 2) Где: a.btn «GET A FREE DEMO FEEDBACK» 1.2:1
- **Ожидалось:** Контраст не ниже 4.5:1 (мелкий текст).
- **На деле:** Почему важно: На телефоне на улице такой текст не видно.
- **Скриншот:** [shots/12_004.jpg](../../latest/shots/12_004.jpg)

### 81. Кнопка «Listen · 5 min» круглая («таблетка»), а не в стиле сайта
- **Где:** https://solid-sound.net/en/wiki/compression-sidechain-explained/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/wiki/compression-sidechain-explained/ 2) Найти кнопку «Listen · 5 min»
- **Ожидалось:** Прямоугольная кнопка со скруглёнными углами 8–12px, как остальные кнопки сайта
- **На деле:** Углы скруглены полностью (радиус 999px при высоте 47px)
- **Скриншот:** [shots/17_017.jpg](../../latest/shots/17_017.jpg)

### 82. Очень тяжёлая картинка (больше 400 КБ)
- **Где:** https://solid-sound.net/product/melodic-techno-presets/, https://solid-sound.net/product/time-goes-fast-documentary-piano/, https://solid-sound.net/product/techno-christmas-synthwave/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/product/melodic-techno-presets/ (компьютер) 2) Где: https://solid-sound.net/wp-content/uploads/x64d92b5c939ce.png.pagespeed.ic.LNls-UyLeC.png 405 КБ
- **Ожидалось:** WebP/AVIF, сжать, нужный размер.
- **На деле:** Почему важно: На мобильном интернете страница грузится секунды; Google ставит ниже.
- **Скриншот:** [shots/11_008.jpg](../../latest/shots/11_008.jpg)

### 83. Картинки без подписи (alt)
- **Где:** https://solid-sound.net/product/melodic-techno-presets/, https://solid-sound.net/product/time-goes-fast-documentary-piano/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/product/melodic-techno-presets/ (компьютер) 2) Где: x64d92b5c939ce.png.pagespeed.ic.LNls-UyLeC.png
- **Ожидалось:** alt с названием товара/смыслом.
- **На деле:** Почему важно: Google Картинки не понимают картинку; незрячий покупатель слышит «изображение».
- **Скриншот:** [shots/11_007.jpg](../../latest/shots/11_007.jpg)

### 84. Картинка загружается намного больше, чем показывается
- **Где:** https://solid-sound.net/en/free-demo-feedback/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/free-demo-feedback/ (компьютер) 2) Где: P1_3.jpg 1080px → 218px
- **Ожидалось:** srcset / миниатюра нужного размера.
- **На деле:** Почему важно: Лишние мегабайты на каждой загрузке.
- **Скриншот:** [shots/12_006.jpg](../../latest/shots/12_006.jpg)

### 85. Поле ввода с шрифтом меньше 16 px — iPhone сам увеличивает страницу 🆕
- **Где:** https://solid-sound.net/en/, https://solid-sound.net/ua/, https://solid-sound.net/de/, https://solid-sound.net/fr/, https://solid-sound.net/pt/, https://solid-sound.net/es/ и ещё 1 (телефон, Samsung A31)
- **Шаги:** 1) Открыть https://solid-sound.net/en/ (телефон) 2) Где: input «BPM» 14px
- **Ожидалось:** font-size: 16px у полей ввода на телефоне.
- **На деле:** Почему важно: При нажатии на поле страница «прыгает» и съезжает — раздражает на оформлении заказа.
- **Скриншот:** [shots/10_002.jpg](../../latest/shots/10_002.jpg)

## ⚪ Проверить глазами (4)

### 86. Страница весит больше 3 МБ
- **Где:** https://solid-sound.net/product/mutualism/, https://solid-sound.net/en/my-account/edit-account/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/product/mutualism/ (компьютер)
- **Ожидалось:** Смотреть, что самое тяжёлое.
- **На деле:** Скачано 4.6 МБ. Почему важно: На 3G/4G в дороге — долго и дорого.
- **Скриншот:** [shots/17_023.jpg](../../latest/shots/17_023.jpg)

### 87. Кнопка «SEND MY SET →» скруглена не так, как остальные 🆕
- **Где:** https://solid-sound.net/en/get-heard/ (компьютер, телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/get-heard/
- **Ожидалось:** Скругление углов 8–12px
- **На деле:** Радиус 5px
- **Скриншот:** [shots/11_004.jpg](../../latest/shots/11_004.jpg)

### 88. Страница сильно изменилась со вчера (компьютер) — так задумано? 🆕
- **Где:** https://solid-sound.net/en/faq/ (компьютер)
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/
- **Ожидалось:** Изменения только те, что делали
- **На деле:** Изменилось 7% картинки, высота 85% (слева вчера, справа сегодня)
- **Скриншот:** [shots/23_001_visual_pc_en_faq.jpg](../../latest/shots/23_001_visual_pc_en_faq.jpg)

### 89. Страница сильно изменилась со вчера (телефон) — так задумано? 🆕
- **Где:** https://solid-sound.net/en/faq/ (телефон)
- **Шаги:** 1) Открыть https://solid-sound.net/en/faq/
- **Ожидалось:** Изменения только те, что делали
- **На деле:** Изменилось 10% картинки, высота 56% (слева вчера, справа сегодня)
- **Скриншот:** [shots/23_003_visual_phone_en_faq.jpg](../../latest/shots/23_003_visual_phone_en_faq.jpg)

## ✅ Исправлено с прошлой проверки (4)

- После нажатия «Wiki» — ошибка в коде
- ↩ вернулся после исправления: Меню на FR (компьютер) частично не переведено
- ↩ вернулся после исправления: Меню на ES (компьютер) частично не переведено
- ↩ вернулся после исправления: Меню на IT (компьютер) частично не переведено

## Не удалось проверить (2)

- Ссылки, на которые хостинг не дал ответа (лимит, не битые): /en/wiki/how-much-does-mixing-and-mastering-cost/
- Сценарий «Корзина» прервался: page.$: Execution context was destroyed, most likely because of a navigation

