#!/usr/bin/env python3
"""Automatic «Listen to article» (09.12.2026): voice the wiki articles whose spoken script changed.

  python3 tts_queue.py <queue.json> <index.json> <out_dir>
queue.json  — /wp-json/ss/v1/tts-queue: [{id, slug, lang, title, hash, script}] (script = podcast text by the Copywriter, meta ss_tts_script)
index.json  — what is on the server: {"<id>": {"f": "<slug>-<hash>.mp3", "s": seconds, "h": hash}}
Writes <out_dir>/<slug>-<hash>.mp3 for every article whose hash differs, and <out_dir>/index.json (old + new).
Engine per language: SS_ENGINE_EN (default kokoro), SS_ENGINE_UK (default piper_uk) — the winners of the voice comparison go here.
«…» in the script = a real 400 ms pause; the text starts with «Solid Sound Wiki. <title>.».
"""
import json, os, re, sys, time

import numpy as np

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import samples as S  # noqa: E402  (segs, join, finish, warm EQ, −16 LUFS)

INTRO = {'en': 'Solid Sound Wiki. {t}…', 'uk': 'Вікі Solid Sound. {t}…'}


def clean(text):
    t = re.sub(r'<[^>]+>', ' ', text)                     # no markup
    t = re.sub(r'```.*?```', ' ', t, flags=re.S)           # no code
    t = re.sub(r'(Read|Читати)\s*→', ' ', t)
    t = t.replace('...', '…').replace('→', ', ')
    t = re.sub(r'^\s*\|.*\|\s*$', ' ', t, flags=re.M)      # tables are written out in words by the Copywriter, raw ones skipped
    return re.sub(r'\s+', ' ', t).strip()


def engine(lang):
    """VOICE_EN / VOICE_UA = «engine[:voice]» — change the voice in wiki-voice.yml, no code:
    chatterbox (clone of SS_REF, SS_EXAGGERATION, SS_CFG) · kokoro:am_fenrir · piper_uk · ukrainian_tts:mykyta"""
    spec = os.environ.get('VOICE_UA' if lang == 'uk' else 'VOICE_EN') or os.environ.get('SS_ENGINE_UK' if lang == 'uk' else 'SS_ENGINE_EN') or ('piper_uk' if lang == 'uk' else 'kokoro')
    name, _, voice = spec.partition(':')
    print(f'{lang}: voice {spec}', flush=True)
    if name == 'kokoro':
        from kokoro_onnx import Kokoro
        k = Kokoro(os.path.join(S.HERE, 'kokoro.onnx'), os.path.join(S.HERE, 'voices.bin'))
        v = voice or 'am_michael'
        return lambda s: k.create(s, voice=v, speed=float(os.environ.get('SS_SPEED', '0.93')), lang='en-gb' if v.startswith('b') else 'en-us')[0], 24000, 0.97
    if name == 'chatterbox':
        from chatterbox.tts import ChatterboxTTS
        m = ChatterboxTTS.from_pretrained(device='cpu')
        ref = os.environ.get('SS_REF', os.path.join(S.HERE, 'ref.wav'))
        ex, cfg = float(os.environ.get('SS_EXAGGERATION', '0.6')), float(os.environ.get('SS_CFG', '0.4'))
        return lambda s: m.generate(s, audio_prompt_path=ref, exaggeration=ex, cfg_weight=cfg).squeeze(0).numpy(), m.sr, 1.0
    if name == 'ukrainian_tts':
        import tempfile, soundfile as sf
        from ukrainian_tts.tts import TTS, Voices, Stress
        m = TTS(device='cpu')
        vv = getattr(Voices, (voice or 'mykyta').capitalize()).value

        def say_uk(s):
            with tempfile.TemporaryDirectory() as t:
                w = os.path.join(t, 'a.wav')
                with open(w, 'wb') as f:
                    m.tts(s, vv, Stress.Dictionary.value, f)
                a, sr0 = sf.read(w, dtype='float32')
                say_uk.sr = sr0
                return a
        say_uk('Тест.')  # learn the sample rate
        return say_uk, say_uk.sr, 0.98
    if name == 'piper_uk':
        import subprocess, tempfile, soundfile as sf

        def say(s):
            with tempfile.TemporaryDirectory() as t:
                w = os.path.join(t, 'a.wav')
                subprocess.run([os.environ.get('PIPER', 'piper/piper'), '--model', os.environ.get('PIPER_UK', 'uk.onnx'), '--speaker', '1', '--length_scale', '1.05', '--output_file', w],
                               input=s.encode(), check=True, capture_output=True)
                return sf.read(w, dtype='float32')[0]
        return say, 22050, 0.97
    sys.exit('unknown engine ' + name)


def main():
    queue, idx_path, out = json.load(open(sys.argv[1])), sys.argv[2], sys.argv[3]
    os.makedirs(out, exist_ok=True)
    idx = json.load(open(idx_path)) if os.path.exists(idx_path) and os.path.getsize(idx_path) > 1 else {}
    force = set(os.environ.get('FORCE', '').split())  # «force=slugs»: voice again even with the same text (new voice settings)
    only = os.environ.get('ONLY_LANG', '')  # en | uk: each language runs in its own Python env (protobuf conflict, 10.12)
    queue = [q for q in queue if not only or ('uk' if q.get('lang') == 'uk' else 'en') == only]
    todo = [q for q in queue if q.get('script') and q.get('hash') and (q['slug'] in force or idx.get(str(q['id']), {}).get('h') != q['hash'])]
    mx = int(os.environ.get('MAX_PER_RUN', '5'))  # Chatterbox ≈ 27 min CPU per 5 min of audio: a few a night, the rest next night
    if len(todo) > mx:
        print(f'{len(todo)} waiting, {mx} this run', flush=True)
        todo = todo[:mx]
    print(f'queue {len(queue)}, to voice {len(todo)}: ' + ', '.join(f"{q['lang']}:{q['slug']}" for q in todo), flush=True)
    eng = {}
    for q in todo:
        lang = 'uk' if q.get('lang') == 'uk' else 'en'
        if lang not in eng:
            eng[lang] = engine(lang)
        gen, sr, pitch = eng[lang]
        script = q['script']
        # read-along (10.12): «[#anchor]» marks in the script = where the section with that h2/h3 id starts; not read aloud, only timed.
        # No marks → spread the article's anchors over the script paragraphs in order (rough, but it works).
        if '[#' not in script and q.get('anchors'):
            paras = [p for p in re.split(r'\n\s*\n', script) if p.strip()]
            A, out_p, last = q['anchors'], [], -1
            for i, p in enumerate(paras):
                k = i * len(A) // max(1, len(paras))
                out_p.append((f'[#{A[k]}] ' if k != last else '') + p); last = k
            script = '\n\n'.join(out_p)
        text = INTRO[lang].format(t=q['title'].strip().rstrip('.')) + ' ' + clean(script)
        t0 = time.time()
        parts, marks, n = [], [], 0
        segs = S.segs(text)
        for si, seg in enumerate(segs):
            for pc in re.split(r'(\[#[\w-]+\])', seg):
                m = re.fullmatch(r'\[#([\w-]+)\]', pc)
                if m:
                    marks.append({'a': m.group(1), 't': round(n / sr, 2)})
                    continue
                for chunk in (re.split(r'(?<=[.!?])\s+', pc) if len(pc) > 350 else [pc]):  # long passages in sentence chunks
                    if chunk.strip(' ,.;:'):
                        a = np.asarray(gen(chunk.strip()), np.float32).reshape(-1)
                        parts += [a, np.zeros(int(sr * 0.12), np.float32)]; n += len(a) + int(sr * 0.12)
            if si < len(segs) - 1:
                parts.append(np.zeros(int(sr * S.PAUSE), np.float32)); n += int(sr * S.PAUSE)
        audio = np.concatenate(parts) if parts else np.zeros(sr, np.float32)
        name = f"{re.sub(r'[^a-z0-9-]', '', q['slug'].lower())[:80] or q['id']}-{q['hash']}" + (time.strftime('-%m%d%H%M') if q['slug'] in force else '') + '.mp3'  # new name → no stale browser cache
        S.finish(audio, sr, os.path.join(out, name), pitch)
        sec = int(round(len(audio) / sr))
        mp = name[:-4] + '.json'
        json.dump({'v': 1, 'm': marks}, open(os.path.join(out, mp), 'w'))
        idx[str(q['id'])] = {'f': name, 's': sec, 'h': q['hash'], 'l': lang, 'm': mp if marks else ''}
        print(f"{lang}:{q['slug']} → {name} {sec // 60}:{sec % 60:02d}, {len(marks)} marks, work {time.time() - t0:.0f}s", flush=True)
    json.dump(idx, open(os.path.join(out, 'index.json'), 'w'), sort_keys=True)
    open(os.path.join(out, 'count.txt'), 'w').write(str(len(todo)))


if __name__ == '__main__':
    main()
