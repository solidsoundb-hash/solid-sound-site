#!/usr/bin/env python3
"""Voice comparison for «Listen to article» (09.12.2026, owner: «бархатным мужским голосом … живо, с интонацией»).

  python3 samples.py <engine> <out_dir>
engine: kokoro | chatterbox | f5 | styletts2 | piper_uk | ukrainian_tts | chatterbox_uk
Same short conversational excerpt for every engine (EN, and UA for the Ukrainian engines). «…» = a real 400 ms pause.
Post: warm EQ like the Solid Sound watermark (tools/content/combine/assets/watermark/README.md), −16 LUFS, mp3 96 kbps mono.
Writes <out_dir>/<name>.mp3 and appends «name seconds_of_audio seconds_of_work» to <out_dir>/timing.txt.
"""
import os, subprocess, sys, tempfile, time

import numpy as np
import soundfile as sf

HERE = os.path.dirname(os.path.abspath(__file__))
EN = ("Your kick and your bass are fighting… and you probably can't even hear who's winning. "
      "Hey, this is Solid Sound. Today: compression and sidechain. The effect everybody uses… and almost nobody really gets. "
      "Give me five minutes, and you'll know exactly what every knob does.")  # ss_tts_script of page 2756 (Copywriter), first 25 s
UA = ("Натискаєте плей в Аблтоні… а там тріск? Чи клавіатура запізнюється на долю? "
      "Ви не самі. Про це продюсери питають нас найчастіше. І гарна новина… "
      "більшість проблем вирішується хвилин за п'ять. Тож пройдімо все по черзі: від простого… до глибокого.")
PAUSE = 0.4
WARM = 'highpass=f=70,equalizer=f=180:t=q:w=1:g=3,equalizer=f=3500:t=q:w=1.5:g=-2,equalizer=f=7000:t=q:w=1.5:g=-3,acompressor=ratio=3:threshold=-18dB:attack=10:release=120'


def segs(text):
    return [s.strip() for s in text.split('…') if s.strip()]


def join(parts, sr):
    gap = np.zeros(int(sr * PAUSE), np.float32)
    out = []
    for i, a in enumerate(parts):
        out.append(np.asarray(a, np.float32).reshape(-1))
        if i < len(parts) - 1:
            out.append(gap)
    return np.concatenate(out)


def finish(audio, sr, path, pitch=1.0):
    with tempfile.TemporaryDirectory() as t:
        w = os.path.join(t, 'a.wav')
        sf.write(w, audio, sr)
        af = (f'asetrate={int(sr * pitch)},aresample={sr},atempo={1 / pitch:.4f},' if pitch != 1.0 else '') + WARM + ',loudnorm=I=-16:TP=-1.5:LRA=11'
        subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-i', w, '-af', af, '-ac', '1', '-ar', '44100', '-c:a', 'libmp3lame', '-b:a', '96k', path], check=True)


def kokoro(out, timing):
    from kokoro_onnx import Kokoro
    k = Kokoro(os.path.join(HERE, 'kokoro.onnx'), os.path.join(HERE, 'voices.bin'))
    for v, pitch in (('am_michael', 0.97), ('am_fenrir', 0.98), ('bm_george', 0.97)):
        t0 = time.time()
        parts = [k.create(s, voice=v, speed=0.93, lang='en-gb' if v.startswith('b') else 'en-us')[0] for s in segs(EN)]
        a = join(parts, 24000)
        finish(a, 24000, os.path.join(out, f'en-kokoro-{v}.mp3'), pitch)
        timing(f'en-kokoro-{v}', len(a) / 24000, time.time() - t0)
    # plain reference voice for the cloning engines (no EQ)
    sf.write(os.path.join(out, 'ref-am_michael.wav'), join([k.create(s, voice='am_michael', speed=0.95, lang='en-us')[0] for s in segs(
        'Solid Sound is a music production studio. We make techno templates, presets and mixes… and we explain how they work.')], 24000), 24000)


REF_TEXT = 'Solid Sound is a music production studio. We make techno templates, presets and mixes, and we explain how they work.'


def chatterbox(out, timing, lang='en'):
    import torch, torchaudio  # noqa: F401
    ref = os.path.join(out, 'ref-am_michael.wav')
    if lang == 'en':
        from chatterbox.tts import ChatterboxTTS
        m = ChatterboxTTS.from_pretrained(device='cpu')
        gen = lambda s, ex: m.generate(s, audio_prompt_path=ref, exaggeration=ex, cfg_weight=0.4)
        text, runs = EN, ((0.5, 'calm'), (0.75, 'lively'))
    else:
        from chatterbox.mtl_tts import ChatterboxMultilingualTTS
        m = ChatterboxMultilingualTTS.from_pretrained(device='cpu')
        gen = lambda s, ex: m.generate(s, language_id='uk', audio_prompt_path=ref, exaggeration=ex, cfg_weight=0.4)
        text, runs = UA, ((0.6, 'lively'),)
    for ex, name in runs:
        t0 = time.time()
        parts = [gen(s, ex).squeeze(0).numpy() for s in segs(text)]
        a = join(parts, m.sr)
        finish(a, m.sr, os.path.join(out, f'{lang}-chatterbox-{name}.mp3'))
        timing(f'{lang}-chatterbox-{name}', len(a) / m.sr, time.time() - t0)


def f5(out, timing):
    from f5_tts.api import F5TTS
    m = F5TTS(device='cpu')
    ref = os.path.join(out, 'ref-am_michael.wav')
    t0 = time.time()
    parts = []
    for s in segs(EN):
        wav, sr, _ = m.infer(ref_file=ref, ref_text=REF_TEXT, gen_text=s, speed=0.95, remove_silence=True)
        parts.append(wav)
    a = join(parts, sr)
    finish(a, sr, os.path.join(out, 'en-f5.mp3'))
    timing('en-f5', len(a) / sr, time.time() - t0)


def styletts2(out, timing):
    from styletts2 import tts
    m = tts.StyleTTS2()
    ref = os.path.join(out, 'ref-am_michael.wav')
    t0 = time.time()
    parts = [m.inference(s, target_voice_path=ref, alpha=0.3, beta=0.8, diffusion_steps=10, embedding_scale=1.5) for s in segs(EN)]
    a = join(parts, 24000)
    finish(a, 24000, os.path.join(out, 'en-styletts2.mp3'))
    timing('en-styletts2', len(a) / 24000, time.time() - t0)


def piper_uk(out, timing):
    """Piper uk_UA ukrainian_tts medium: speakers 0 lada, 1 mykyta, 2 tetiana → mykyta (male)."""
    t0 = time.time()
    parts = []
    with tempfile.TemporaryDirectory() as t:
        for i, s in enumerate(segs(UA)):
            w = os.path.join(t, f'{i}.wav')
            subprocess.run([os.environ.get('PIPER', 'piper/piper'), '--model', os.environ.get('PIPER_UK', 'uk.onnx'), '--speaker', '1', '--length_scale', '1.05', '--output_file', w],
                           input=s.encode(), check=True, capture_output=True)
            a, sr = sf.read(w, dtype='float32')
            parts.append(a)
    a = join(parts, sr)
    finish(a, sr, os.path.join(out, 'uk-piper-mykyta.mp3'), 0.97)
    timing('uk-piper-mykyta', len(a) / sr, time.time() - t0)


def ukrainian_tts(out, timing):
    from ukrainian_tts.tts import TTS, Voices, Stress
    m = TTS(device='cpu')
    for v in ('Dmytro', 'Mykyta'):
        t0 = time.time()
        parts = []
        with tempfile.TemporaryDirectory() as t:
            for i, s in enumerate(segs(UA)):
                w = os.path.join(t, f'{i}.wav')
                with open(w, 'wb') as f:
                    m.tts(s, getattr(Voices, v).value, Stress.Dictionary.value, f)
                a, sr = sf.read(w, dtype='float32')
                parts.append(a)
        a = join(parts, sr)
        finish(a, sr, os.path.join(out, f'uk-ukrtts-{v.lower()}.mp3'), 0.98)
        timing(f'uk-ukrtts-{v.lower()}', len(a) / sr, time.time() - t0)


def main():
    eng, out = sys.argv[1], sys.argv[2]
    os.makedirs(out, exist_ok=True)

    def timing(name, audio_s, work_s):
        line = f'{name} audio {audio_s:.1f}s work {work_s:.0f}s → 5 min of audio ≈ {work_s / max(audio_s, 1) * 5:.0f} min of CPU'
        print(line, flush=True)
        open(os.path.join(out, f'timing-{eng}.txt'), 'a').write(line + '\n')
    {'kokoro': kokoro, 'chatterbox': chatterbox, 'chatterbox_uk': lambda o, t: chatterbox(o, t, 'uk'), 'f5': f5, 'styletts2': styletts2,
     'piper_uk': piper_uk, 'ukrainian_tts': ukrainian_tts}[eng](out, timing)


if __name__ == '__main__':
    main()
