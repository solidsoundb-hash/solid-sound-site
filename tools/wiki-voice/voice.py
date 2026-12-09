#!/usr/bin/env python3
"""«Listen to article» for Solid Wiki (09.12.2026, task from «Задачи»).

Reads a wiki article (one plain GET of the public page), turns the article text into speech with Kokoro
(voice am_michael — the owner chose it for the Content Combine, 01.11.2026), writes <slug>.mp3 (mono, 64 kbps,
-16 LUFS) and updates index.json {slug: {"s": seconds, "v": version}} in the output folder.
The site then only serves a static file: 0 PHP, 0 requests until a visitor presses «Listen».

  python3 voice.py <out_dir> <slug> [<slug> ...]
Needs: pip install kokoro-onnx soundfile beautifulsoup4; ffmpeg; model files kokoro.onnx + voices.bin
(paths in KOKORO_MODEL / KOKORO_VOICES, default: next to this script).
"""
import json, os, re, subprocess, sys, tempfile, time, urllib.request

import numpy as np
import soundfile as sf
from bs4 import BeautifulSoup, NavigableString

HERE = os.path.dirname(os.path.abspath(__file__))
BASE = os.environ.get('SS_SITE', 'https://solid-sound.net')
VOICE, SPEED, SR = os.environ.get('SS_VOICE', 'am_michael'), float(os.environ.get('SS_SPEED', '0.95')), 24000

# words a speech model reads badly → how to say them
SAY = [
    (r'\bASIO4ALL\b', 'Azio for all'), (r'\bASIO\b', 'Azio'), (r'\bLUFS\b', 'loofs'), (r'\bdBFS\b', 'decibels full scale'),
    (r'\bdBTP\b', 'decibels true peak'), (r'\bdB\b', 'decibels'), (r'\bkbps\b', 'kilobits per second'), (r'\bkHz\b', 'kilohertz'),
    (r'\bHz\b', 'hertz'), (r'(\d)\s?ms\b', r'\1 milliseconds'), (r'\bFX\b', 'effects'), (r'\bEQs\b', 'E Qs'), (r'\bEQ\b', 'E Q'), (r'\bCtrl/Cmd\s?\+\s?(\w)\b', r'Control or Command \1'), (r'\bBPM\b', 'B P M'), (r'(\d):(\d\d)\b', r'\1 minutes \2'), (r'\bDAW\b', 'D A W'),
    (r'\bXLR\b', 'X L R'), (r'\bTRS\b', 'T R S'), (r'\bTS\b', 'T S'), (r'\bDJs\b', 'D Js'), (r'\bDJ\b', 'D J'), (r'\bCPU\b', 'C P U'),
    (r'\b48V\b', '48 volt'), (r'(\d)\s?[–-]\s?(\d)', r'\1 to \2'), (r'→', ', then '), (r'&', ' and '), (r'\be\.g\.', 'for example'),
    (r'\bvs\.?\b', 'versus'), (r'€\s?(\d+)', r'\1 euros'), (r'\$\s?(\d+)', r'\1 dollars'), (r'%', ' percent'), (r'\s·\s', ', '),
]
SKIP = ('.toc', '.cta', '.q', '.wpc', '.wrel', '.wa', '.kick', '.rules-glance', 'script', 'style', 'audio', 'figure', '.ab', '.ab-note')


def say(t):
    t = re.sub(r'\s+', ' ', t).strip()
    for a, b in SAY:
        t = re.sub(a, b, t)
    return t


def article_parts(html):
    """[(kind, text)] in reading order; kind: h (heading) or p (paragraph)."""
    soup = BeautifulSoup(html, 'html.parser')
    art = soup.select_one('article.ssa')
    if not art:
        sys.exit('no <article class="ssa"> on the page')
    for sel in SKIP:
        for x in art.select(sel):
            x.decompose()
    out = []
    for el in art.find_all(['h1', 'h2', 'h3', 'p', 'li', 'summary', 'div']):
        cls = el.get('class') or []
        if el.name == 'div' and not ({'box', 'or'} <= set(cls) or 'box' in cls):
            continue
        if el.find_parent(['li']) and el.name != 'li':
            continue
        if el.name in ('p', 'li') and el.find_parent('div', class_='box') and el.find_parent('div', class_='box') is not el:
            continue
        txt = el.get_text(' ', strip=True)
        if not txt:
            continue
        if el.name in ('h2', 'h3') and re.search(r'get the full project|^also\b', txt, re.I):
            continue
        if el.name == 'p' and re.match(r'^(Also:|Sources?:|Read next)', txt):
            continue
        if el.name == 'summary':
            out.append(('h', txt))
            continue
        out.append(('h' if el.name in ('h1', 'h2', 'h3') else 'p', txt))
    # drop duplicates (a box can hold a <p> that was read already)
    seen, res = set(), []
    for k, t in out:
        if t in seen:
            continue
        seen.add(t)
        res.append((k, t))
    return res


def tts_parts(parts, kokoro):
    pieces = []
    for kind, text in parts:
        t = say(text)
        if not t:
            continue
        for chunk in re.split(r'(?<=[.!?:;])\s+', t) if len(t) > 400 else [t]:
            a, _ = kokoro.create(chunk, voice=VOICE, speed=SPEED, lang='en-us')
            pieces.append(a.astype(np.float32))
            pieces.append(np.zeros(int(SR * (0.25 if kind == 'p' else 0.15)), np.float32))
        pieces.append(np.zeros(int(SR * (0.6 if kind == 'h' else 0.35)), np.float32))
    return np.concatenate(pieces)


def main():
    out_dir, slugs = sys.argv[1], sys.argv[2:]
    os.makedirs(out_dir, exist_ok=True)
    from kokoro_onnx import Kokoro
    kokoro = Kokoro(os.environ.get('KOKORO_MODEL', os.path.join(HERE, 'kokoro.onnx')), os.environ.get('KOKORO_VOICES', os.path.join(HERE, 'voices.bin')))
    idx_path = os.path.join(out_dir, 'index.json')
    idx = json.load(open(idx_path)) if os.path.exists(idx_path) else {}
    for slug in slugs:
        url = f'{BASE}/en/wiki/{slug}/'
        req = urllib.request.Request(url, headers={'User-Agent': 'SolidSound-wiki-voice/1.0'})
        html = urllib.request.urlopen(req, timeout=60).read().decode('utf-8', 'replace')
        parts = article_parts(html)
        title = parts[0][1] if parts and parts[0][0] == 'h' else slug.replace('-', ' ')
        parts = [('h', 'Solid Sound wiki.')] + parts + [('p', 'Thanks for listening. More guides from our studio are on solid sound dot net, in the wiki.')]
        open(os.path.join(out_dir, slug + '.txt'), 'w').write('\n'.join(f'{k}| {say(t)}' for k, t in parts))
        t0 = time.time()
        audio = tts_parts(parts, kokoro)
        with tempfile.TemporaryDirectory() as tmp:
            wav = os.path.join(tmp, 'a.wav')
            sf.write(wav, audio, SR)
            mp3 = os.path.join(out_dir, slug + '.mp3')
            subprocess.run(['ffmpeg', '-y', '-loglevel', 'error', '-i', wav, '-af', 'loudnorm=I=-16:TP=-1.5:LRA=11', '-ac', '1', '-ar', '24000',
                            '-c:a', 'libmp3lame', '-b:a', '64k', '-id3v2_version', '3', '-metadata', f'title={title}', '-metadata', 'artist=Solid Sound',
                            '-metadata', 'album=Solid Wiki', mp3], check=True)
        sec = int(round(len(audio) / SR))
        idx[slug] = {'s': sec, 'v': int(time.time())}
        print(f'{slug}: {len(parts)} parts, {sec // 60}:{sec % 60:02d}, {os.path.getsize(mp3) // 1024} KB, {time.time() - t0:.0f}s')
    json.dump(idx, open(idx_path, 'w'), indent=0, sort_keys=True)


if __name__ == '__main__':
    main()
