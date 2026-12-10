# Voice samples for «Listen to article» (2026-12-10)
EN text: start of the Copywriter's script (page 2756, compression-sidechain-explained). UA text: temporary, by the Developer.
All: «…» = 400 ms pause, warm EQ like the Solid Sound watermark, −16 LUFS, mp3 96 kbps. Generated on GitHub CPU (no load on the site).

| file | model | voice | speed | CPU for 5 min of audio |
|---|---|---|---|---|
| EN-1-en-kokoro-am_michael.mp3 | Kokoro 82M | am_michael, pitch −3 % | 0.93 | 2 min |
| EN-2-en-chatterbox-calm.mp3 | Chatterbox (Resemble AI) | clone of am_michael, exaggeration 0.5 | 1.0 | 28 min |
| EN-3-en-chatterbox-lively.mp3 | Chatterbox (Resemble AI) | clone of am_michael, exaggeration 0.75 | 1.0 | 25 min |
| EN-4-en-f5.mp3 | F5-TTS | clone of am_michael | 0.95 | 204 min |
| UA-1-uk-piper-mykyta.mp3 | Piper uk_UA ukrainian_tts | Mykyta, pitch −3 % | 1/1.05 | 1 min |
| UA-2-uk-ukrtts-dmytro.mp3 | robinhad/ukrainian-tts | Dmytro, pitch −2 % | 1.0 | 4 min |

## UA «как EN-2» (10.12)
Без нашей обработки (раньше: понижение тона asetrate+atempo — фазовый вокодер, металлический призвук; EQ; компрессор). Теперь: родная частота модели, только −16 LUFS, 96 kbps моно.

| file | model | voice | sounds like EN-2? | CPU for 5 min of audio |
|---|---|---|---|---|
| UA-4-ukrtts-dmytro-clean.mp3 | robinhad/ukrainian-tts | Dmytro, без обработки | тембр свой (Дмитро), без наших искажений | ≈4 min |
| UA-7-ukrtts-dmytro-to-EN2-timbre.mp3 | ukrainian-tts → Chatterbox VC | речь Дмитро в тембре EN-2 (референс 12 с из EN-2) | задумано тембром как EN-2; интонация — от Дмитро | ≈25 min (4 + 21 перенос) |

Не сделано: StyleTTS2 Ukrainian (код и модели на huggingface.co — закрыт для облачной сессии), F5-TTS украинский (готовой модели нет), XTTS / Chatterbox ML (нет украинского).

## UA v2: без английского акцента и без «проглоченных» окончаний (10.12)
Источник для всех трёх: ukrainian-tts Дмитро, по одному предложению, 300 мс тишины в конце каждого ДО переноса голоса (450 мс после «…»), склейка с кроссфейдом 20 мс, без обрезки тишины; словарные ударения. Только −16 LUFS, 96 kbps.

| file | перенос голоса | идея | CPU for 5 min of audio |
|---|---|---|---|
| UA-8-dmytro-sentences-chatterbox-vc-ref7s.mp3 | Chatterbox VC всего файла, референс 7 с из EN-2 | короче референс — меньше английской артикуляции | ≈4 + 11 min |
| UA-9-dmytro-sentences-openvoice-timbre-only.mp3 | OpenVoice V2 (MIT), референс 14 с из EN-2 | переносит ТОЛЬКО тембр: произношение и акцент — от украинского источника | ≈4 + 7 min |
| UA-10-dmytro-chatterbox-vc-per-sentence.mp3 | Chatterbox VC по каждому предложению | хвосты каждой фразы целы | ≈4 + 18 min |

Скорость медленнее (×1.08) не сделана: у ukrainian-tts нет такого параметра.
