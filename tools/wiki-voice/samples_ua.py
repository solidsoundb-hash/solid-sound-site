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


# ---------- 10.12 v2 (owner chose UA-7 but: «убрать английский акцент», «он окончания глотает») ----------
def sentences():
    import re
    return [x.strip() for x in re.findall(r'[^.?!…:]+[.?!…:]*', UA) if x.strip(' .…')]


def xfade(parts, sr, ms=20):
    """join with a short crossfade — nothing is trimmed, so word endings stay"""
    import numpy as np
    n = int(sr * ms / 1000); out = parts[0].astype('float32')
    for p in parts[1:]:
        p = p.astype('float32'); r = np.linspace(0, 1, n, dtype='float32')
        out = np.concatenate([out[:-n], out[-n:] * (1 - r) + p[:n] * r, p[n:]])
    return out


def ukrtts_sent(out):
    """one sentence at a time, 300 ms of silence after each BEFORE voice conversion (VC eats the tails), dictionary stresses"""
    import numpy as np, soundfile as sf
    from ukrainian_tts.tts import TTS, Voices, Stress
    m = TTS(device='cpu')
    d = os.path.join(out, 'sent'); os.makedirs(d, exist_ok=True)
    parts, sr = [], 22050
    for i, s in enumerate(sentences()):
        w = os.path.join(d, f'{i:02d}.wav')
        with open(w, 'wb') as f:
            m.tts(s.rstrip('…'), Voices.Dmytro.value, Stress.Dictionary.value, f)
        a, sr = sf.read(w, dtype='float32')
        a = np.concatenate([a, np.zeros(int(sr * (0.45 if s.endswith('…') else 0.3)), np.float32)])
        sf.write(w, a, sr); parts.append(a)
    sf.write(os.path.join(out, 'src-sent.wav'), xfade(parts, sr), sr)


def vc_each(d, ref, dst):
    """Chatterbox VC per sentence, then a crossfade join"""
    import glob, time, numpy as np
    from chatterbox.vc import ChatterboxVC
    m = ChatterboxVC.from_pretrained(device='cpu'); t0 = time.time()
    parts = [m.generate(audio=f, target_voice_path=ref).squeeze(0).numpy() for f in sorted(glob.glob(os.path.join(d, '*.wav')))]
    import soundfile as sf
    sf.write(dst, xfade(parts, m.sr), m.sr)
    print(f'vc_each work {time.time() - t0:.0f}s', flush=True)


def ov(src, ref, dst, ck):
    """OpenVoice V2 tone colour converter: timbre from the reference, pronunciation and accent from the source"""
    import time
    from openvoice.api import ToneColorConverter
    try:
        t = ToneColorConverter(os.path.join(ck, 'converter/config.json'), device='cpu', enable_watermark=False)
    except TypeError:
        t = ToneColorConverter(os.path.join(ck, 'converter/config.json'), device='cpu')
    t.load_ckpt(os.path.join(ck, 'converter/checkpoint.pth'))
    t0 = time.time()
    src_se, tgt_se = t.extract_se([src]), t.extract_se([ref])
    t.convert(audio_src_path=src, src_se=src_se, tgt_se=tgt_se, output_path=dst, tau=0.3)
    print(f'openvoice work {time.time() - t0:.0f}s', flush=True)


if __name__ == '__main__':
    a = sys.argv
    {'ukrtts_raw': lambda: ukrtts_raw(a[2]), 'ukrtts_sent': lambda: ukrtts_sent(a[2]), 'vc_each': lambda: vc_each(a[2], a[3], a[4]), 'ov': lambda: ov(a[2], a[3], a[4], a[5]), 'clean': lambda: clean(a[2], a[3]), 'vc': lambda: vc(a[2], a[3], a[4])}[a[1]]()
