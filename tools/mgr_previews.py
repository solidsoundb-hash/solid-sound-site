#!/usr/bin/env python3
"""Anonymous previews for the managers showcase (29.12.2026, owner via «Задачи»).

The site never cuts audio (100 CPU-min/day hosting limit). This runs in the GitHub Action «Manager previews»:
  1. reads the queue wp-content/uploads/ss-prev/q-<token>.json over FTP (written by modules/mgr-preview.php);
  2. for each artist: gets the file (uploaded in the form → ss-prev/src/<file>, or a direct / Dropbox / Google Drive link);
  3. ffmpeg: ~150 s from ~1/3 of the set, fade in/out, loudness-normalised, a «Solid Sound» voice tag every 30 s,
     mono-compatible stereo MP3 128 kbps, no tags/metadata;
  4. uploads ss-prev/<random>.mp3 and rewrites ss-prev/map.json {"<id>": "<file>"}; deletes the uploaded source file.
Nothing about the artist (name, links) goes into the preview or its file name.
Env: FTP_HOST, FTP_USER, FTP_PASS. Optional ONLY_ID=<submission id> to (re)make one preview.
"""
import io, json, os, posixpath, re, secrets, subprocess, sys, tempfile, urllib.request

sys.path.insert(0, os.path.dirname(__file__))
import ftp_sync  # noqa: E402

ROOT = 'solid-sound.net/www/wp-content/uploads/ss-prev'
LEN, TAG_EVERY, MAX_DL = 150, 30, 400 * 1024 * 1024
UA = 'Mozilla/5.0 (compatible; SolidSound-robot; previews)'


def sh(*a, **k):
    # artists' links never go into the log (it is kept by GitHub)
    print('  $', re.sub(r'https?://\S+', '<link>', ' '.join(a))[:160], flush=True)
    r = subprocess.run(a, capture_output=True, text=True, **k)
    if r.returncode:
        raise RuntimeError(f'{a[0]} failed: ' + re.sub(r'https?://\S+', '<link>', (r.stderr or r.stdout or '').strip().splitlines()[-1:][0] if (r.stderr or r.stdout) else ''))
    return r


def fetch(url, out):
    if re.search(r'dropbox\.com', url):
        url = re.sub(r'([?&])dl=0', r'\1dl=1', url)
        if 'dl=1' not in url:
            url += ('&' if '?' in url else '?') + 'dl=1'
    if re.search(r'(drive|docs)\.google\.com', url):
        m = re.search(r'/d/([\w-]{20,})', url) or re.search(r'[?&]id=([\w-]{20,})', url)
        if not m:
            raise RuntimeError('google drive: no file id')
        sh('gdown', '--quiet', '--fuzzy', 'https://drive.google.com/uc?id=' + m.group(1), '-O', out)
        return
    req = urllib.request.Request(url, headers={'User-Agent': UA})
    with urllib.request.urlopen(req, timeout=120) as r, open(out, 'wb') as fh:
        ct = r.headers.get('content-type', '')
        if 'text/html' in ct:
            raise RuntimeError('link gives a web page, not a file')
        n = 0
        while True:
            b = r.read(1 << 20)
            if not b:
                break
            n += len(b)
            if n > MAX_DL:
                raise RuntimeError('file too big')
            fh.write(b)


def duration(path):
    r = sh('ffprobe', '-v', 'error', '-show_entries', 'format=duration', '-of', 'default=nw=1:nk=1', path)
    return float(r.stdout.strip() or 0)


def make_tag(tmp):
    wav = os.path.join(tmp, 'tag.wav')
    sh('espeak-ng', '-v', 'en-us+m3', '-s', '140', '-p', '35', '-w', wav, 'Solid Sound')
    return wav


def cut(src, tag, out):
    d = duration(src)
    if d < 40:
        raise RuntimeError('audio shorter than 40 s')
    ln = min(LEN, max(30, d - 2))
    start = max(0, min(d - ln, d / 3))
    n = int(ln // TAG_EVERY)
    # voice tag copies at 12 s, 42 s, 72 s… mixed on top of the music
    mix = ''.join(f'[t{i}]' for i in range(n))
    fc = (f'[0:a]atrim=0:{ln:.2f},asetpts=PTS-STARTPTS,afade=t=in:d=2,afade=t=out:st={ln - 3:.2f}:d=3,'
          f'loudnorm=I=-14:TP=-1.5:LRA=11,aresample=44100,aformat=channel_layouts=stereo[m];'
          f'[1:a]aformat=channel_layouts=stereo,aresample=44100[tg];[tg]asplit={max(n, 1)}' + ''.join(f'[s{i}]' for i in range(max(n, 1))) + ';'
          + ''.join(f'[s{i}]adelay={int((12 + i * TAG_EVERY) * 1000)}|{int((12 + i * TAG_EVERY) * 1000)},volume=1.6[t{i}];' for i in range(n))
          + f'[m]{mix}amix=inputs={n + 1}:duration=first:normalize=0[o]')
    sh('ffmpeg', '-y', '-v', 'error', '-ss', f'{start:.2f}', '-i', src, '-i', tag, '-filter_complex', fc, '-map', '[o]',
       '-map_metadata', '-1', '-id3v2_version', '0', '-write_xing', '1', '-c:a', 'libmp3lame', '-b:a', '128k', out)


def main():
    c = ftp_sync.Conn()
    _, files = c.run(ftp_sync.listing, ROOT)
    qs = [f for f in files if re.match(r'^q-\w+\.json$', f)]
    if not qs:
        print('no queue file yet'); return
    buf = io.BytesIO(); c.run(lambda f, p: f.retrbinary('RETR ' + p, buf.write), posixpath.join(ROOT, qs[0]))
    queue = json.loads(buf.getvalue() or b'[]')
    mp = {}
    if 'map.json' in files:
        b2 = io.BytesIO(); c.run(lambda f, p: f.retrbinary('RETR ' + p, b2.write), posixpath.join(ROOT, 'map.json'))
        try:
            mp = json.loads(b2.getvalue() or b'{}')
        except ValueError:
            mp = {}
    only = os.environ.get('ONLY_ID', '').strip()
    todo = [q for q in queue if str(q['id']) == only] if only else [q for q in queue if str(q['id']) not in mp]
    print(f'queue {len(queue)}, to do {len(todo)}', flush=True)
    if not todo:
        return
    done, failed = 0, []
    with tempfile.TemporaryDirectory() as tmp:
        tag = make_tag(tmp)
        for q in todo[:15]:  # at most 15 a run — the rest next night
            sid, src = str(q['id']), q['src']
            print(f'— #{sid}', flush=True)
            raw = os.path.join(tmp, f'in-{sid}')
            try:
                if src.startswith('ftp:src/'):
                    name = posixpath.basename(src[8:])
                    with open(raw, 'wb') as fh:
                        c.run(lambda f, p: (fh.seek(0), fh.truncate(), f.retrbinary('RETR ' + p, fh.write)), posixpath.join(ROOT, 'src', name))
                else:
                    fetch(src, raw)
                out = os.path.join(tmp, secrets.token_hex(12) + '.mp3')
                cut(raw, tag, out)
                ftp_sync.put(c, out, posixpath.join(ROOT, os.path.basename(out)))
                old = mp.get(sid)
                mp[sid] = os.path.basename(out)
                if old and old != mp[sid]:
                    try: c.run(lambda f, p: f.delete(p), posixpath.join(ROOT, old))
                    except Exception: pass
                if src.startswith('ftp:src/'):
                    try: c.run(lambda f, p: f.delete(p), posixpath.join(ROOT, 'src', posixpath.basename(src[8:])))
                    except Exception: pass
                done += 1
            except Exception as e:  # one bad link must not stop the others
                print(re.sub(r'https?://\S+', '<link>', f'  ! #{sid}: {e}')[:300], flush=True)
                failed.append(sid)
            finally:
                if os.path.exists(raw):
                    os.remove(raw)
        mpath = os.path.join(tmp, 'map.json')
        with open(mpath, 'w') as fh:
            json.dump(mp, fh)
        ftp_sync.put(c, mpath, posixpath.join(ROOT, 'map.json'))
    print(f'done {done}, failed {len(failed)} {failed}', flush=True)


if __name__ == '__main__':
    main()
