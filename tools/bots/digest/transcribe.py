# Speech + frames for tools/bots/digest.js (Analyst, 01.12.2026). Free tools only: yt-dlp, faster-whisper, ffmpeg, tesseract.
# YouTube: video <=480p via yt-dlp (no cookies, no proxies) + subtitles; Instagram: media_url from the official Graph API.
# Speech: subtitles, else faster-whisper. Frames: ffmpeg 1 frame / 2 s -> tesseract text on screen; scene cuts count.
# Frames stay in tmp/ (never in the repo). If YouTube blocks GitHub servers ("Sign in to confirm", 403, 429) we do NOT work around it.
import json, os, subprocess, sys, glob, re, urllib.request

ROOT = os.path.join(os.path.dirname(__file__), '..', '..', '..')
TMP = os.path.join(ROOT, 'tmp')
queue = json.load(open(os.path.join(TMP, 'digest-queue.json')))
out, model = {}, None
BLOCK = ('Sign in to confirm', 'HTTP Error 403', 'HTTP Error 429', 'not a bot', 'blocked')
BLOCK_NOTE = 'YouTube не пустил сервер GitHub — не обходим'

def run(cmd, t=180):
    r = subprocess.run(cmd, capture_output=True, text=True, timeout=t)
    return r.returncode, (r.stdout or ''), (r.stderr or '')

def whisper(path):
    global model
    if model is None:
        from faster_whisper import WhisperModel
        model = WhisperModel('small', device='cpu', compute_type='int8')
    segs, _ = model.transcribe(path, vad_filter=True)
    return [{'s': round(s.start, 1), 'e': round(s.end, 1), 't': s.text.strip()} for s in segs if s.text.strip()]

def duration(path):
    _, o, _ = run(['ffprobe', '-v', 'error', '-show_entries', 'format=duration', '-of', 'csv=p=0', path], 30)
    try: return round(float(o.strip()), 1)
    except ValueError: return None

def frames(path, cid):
    d = os.path.join(TMP, 'frames', cid); os.makedirs(d, exist_ok=True)
    run(['ffmpeg', '-v', 'error', '-y', '-i', path, '-vf', 'fps=1/2,scale=720:-2', os.path.join(d, '%03d.png')], 120)
    res = []
    for i, f in enumerate(sorted(glob.glob(os.path.join(d, '*.png')))):
        _, o, _ = run(['tesseract', f, '-', '-l', 'eng+rus', '--psm', '11'], 30)
        txt = ' '.join(w for w in re.split(r'\s+', o) if re.search(r'[A-Za-zА-Яа-яЁё]{2,}', w))[:120]
        res.append({'s': i * 2, 'text': txt})
    return res

def cuts(path):
    _, _, e = run(['ffmpeg', '-v', 'info', '-i', path, '-vf', "select='gt(scene,0.3)',showinfo", '-an', '-f', 'null', '-'], 120)
    return e.count('pts_time:')

def analyse(path, cid, rec):
    rec['dur'] = duration(path)
    rec['frames'] = frames(path, cid)
    rec['cuts'] = cuts(path)
    if 'vtt' not in rec:
        try: rec['segments'] = whisper(path)
        except Exception as e: rec['note'] = 'речь не распознана: ' + str(e)[:80]

for d in ('subs', 'media'): os.makedirs(os.path.join(TMP, d), exist_ok=True)
for c in queue:
    cid, rec = c['id'], {}
    try:
        if cid.startswith('llmtest'):
            rec['note'] = 'учебный пример, без видео'; out[cid] = rec; continue
        if c['kind'] == 'yt':
            url = 'https://www.youtube.com/watch?v=' + cid
            _, _, err = run(['yt-dlp', '--no-warnings', '--no-playlist', '--skip-download', '--write-subs', '--write-auto-subs', '--sub-langs', 'en.*,ru.*,en,ru', '--sub-format', 'vtt', '-o', os.path.join(TMP, 'subs', cid), url])
            vtt = sorted(glob.glob(os.path.join(TMP, 'subs', cid + '*.vtt')))
            if vtt: rec['vtt'] = vtt[0]
            if any(b in err for b in BLOCK): rec['note'] = BLOCK_NOTE
            else:
                _, _, err = run(['yt-dlp', '--no-warnings', '--no-playlist', '-f', 'b[height<=480]/bv*[height<=480]+ba/b', '-o', os.path.join(TMP, 'media', cid + '.%(ext)s'), url])
                files = glob.glob(os.path.join(TMP, 'media', cid + '.*'))
                if files: analyse(files[0], cid, rec)
                else: rec['note'] = BLOCK_NOTE if any(b in err for b in BLOCK) else 'видео не скачалось'
        else:
            if not c.get('media_url'):
                rec['note'] = 'Instagram не отдал media_url (часто у роликов с чужой музыкой)'
            else:
                f = os.path.join(TMP, 'media', cid + '.mp4')
                urllib.request.urlretrieve(c['media_url'], f)
                analyse(f, cid, rec)
    except Exception as e:
        rec['note'] = 'ошибка: ' + str(e)[:100]
    out[cid] = rec
    print(cid, sorted(rec.keys()), rec.get('note', ''), file=sys.stderr)

json.dump(out, open(os.path.join(TMP, 'digest-text.json'), 'w'), ensure_ascii=False)
print('transcribe:', len(out))
