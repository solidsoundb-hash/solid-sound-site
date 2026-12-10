# Wiki voice («Listen to article»)
**Chosen voice (10.12.2026, team decision — owner: «делай уже всё, если не понравится — заменим»):** EN = Chatterbox (Resemble AI, MIT), clone of a low male reference (Kokoro am_michael −5 %), exaggeration 0.6, cfg 0.4 — the most expressive of the free CPU models we tried (Kokoro is even, monotone); UA = robinhad/ukrainian-tts, voice Mykyta — Ukrainian with dictionary stresses (Chatterbox has no Ukrainian; Piper uk sounds flatter).
Change the voice: `VOICE_EN` / `VOICE_UA` in `.github/workflows/wiki-voice.yml` (e.g. `kokoro:am_fenrir`, `piper_uk`) — no code.

CPU on GitHub for 5 min of audio (measured 10.12): Chatterbox ≈ 27 min · ukrainian-tts ≈ 4 min · Kokoro ≈ 2 min · Piper uk ≈ 1 min. Hence `MAX_PER_RUN` = 5 articles a night.
Files: `tts_queue.py` (the robot), `samples.py` (voice comparison, workflow tts-samples.yml on branch dev/tts-samples; mp3 in branch voice-samples).
Text: the Copywriter's spoken script in the page meta `ss_tts_script`; no script → no audio.
