#!/usr/bin/env python3
"""Ukrainian voice like EN-2 (10.12.2026, owner: «вариант 2 (Дмитро), но звучит с искажениями и как робот. Нужно, чтобы звучала как EN-2»).

  python3 samples_ua.py ukrtts_raw <out>          → <out>/raw-dmytro.wav  (model output, untouched)
  python3 samples_ua.py clean <in.wav> <out.mp3>  → only loudness −16 LUFS, native sample rate, 96 kbps (no EQ, no pitch, no resampling)
  python3 samples_ua.py vc <in.wav> <ref.wav> <out.wav> → Chatterbox voice conversion: the same speech in the EN-2 timbre
Our earlier chain (pitch via asetrate+atempo, EQ, compressor) is the likely source of the «robot» artifacts: atempo is a phase vocoder.
"""
import os, subprocess, sys, tempfile

UA = ("Натискаєте плей в Аблтоні… а там тріск? Чи клавіатура запізнюється на долю? "
      "Ви не самі. Про це продюсери питають нас найчастіше. І гарна новина… "
      "більшість проблем вирішується хвилин за п'ять. Тож пройдімо все по черзі: від простого… до глибокого.")


def ukrtts_raw(out):
    import numpy as np, soundfile as sf
    from ukrainian_tts.tts import TTS, Voices, Stress
    m = TTS(device='cpu')
    parts, sr = [], 22050
    with tempfile.TemporaryDirectory() as t:
        for i, s in enumerate(x.strip() for x in UA.split('…') if x.strip()):
            w = os.path.join(t, f'{i}.wav')
            with open(w, 'wb') as f:
                m.tts(s, Voices.Dmytro.value, Stress.Dictionary.value, f)
            a, sr = sf.read(w, dtype='float32')
            parts += [a, np.zeros(int(sr * 0.4), np.float32)]
    sf.write(os.path.join(out, 'raw-dmytro.wav'), np.concatenate(parts[:-1]), sr)


def clean(src, dst):
    subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-i', src, '-af', 'loudnorm=I=-16:TP=-1.5:LRA=11', '-ac', '1', '-c:a', 'libmp3lame', '-b:a', '96k', dst], check=True)


def vc(src, ref, dst):
    import time, torchaudio
    from chatterbox.vc import ChatterboxVC
    m = ChatterboxVC.from_pretrained(device='cpu')
    t0 = time.time()
    wav = m.generate(audio=src, target_voice_path=ref)
    torchaudio.save(dst, wav, m.sr)
    print(f'vc work {time.time() - t0:.0f}s', flush=True)


if __name__ == '__main__':
    a = sys.argv
    {'ukrtts_raw': lambda: ukrtts_raw(a[2]), 'clean': lambda: clean(a[2], a[3]), 'vc': lambda: vc(a[2], a[3], a[4])}[a[1]]()
