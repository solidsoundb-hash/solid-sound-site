# Text of the reels for tools/bots/digest.js (Analyst, 01.12.2026).
# YouTube: subtitles via yt-dlp (no cookies, no proxies); none -> audio + faster-whisper. Instagram: media_url from the official Graph API -> faster-whisper.
# If YouTube blocks GitHub servers ("Sign in to confirm", 403, 429) we do NOT work around it: note only, digest falls back to title/description.
import json, os, subprocess, sys, glob, urllib.request

ROOT = os.path.join(os.path.dirname(__file__), '..', '..', '..')
TMP = os.path.join(ROOT, 'tmp')
queue = json.load(open(os.path.join(TMP, 'digest-queue.json')))
out, model = {}, None
BLOCK = ('Sign in to confirm', 'HTTP Error 403', 'HTTP Error 429', 'not a bot', 'blocked')

def whisper(path):
    global model
    if model is None:
        from faster_whisper import WhisperModel
        model = WhisperModel('base', device='cpu', compute_type='int8')
    segs, _ = model.transcribe(path, vad_filter=True)
    return [{'s': round(s.start, 1), 'e': round(s.end, 1), 't': s.text.strip()} for s in segs if s.text.strip()]

def ytdlp(args):
    r = subprocess.run(['yt-dlp', '--no-warnings', '--no-playlist', *args], capture_output=True, text=True, timeout=180)
    return r.returncode, (r.stderr or '')[-400:]

os.makedirs(os.path.join(TMP, 'subs'), exist_ok=True)
os.makedirs(os.path.join(TMP, 'media'), exist_ok=True)
for c in queue:
    cid = c['id']
    try:
        if c['kind'] == 'yt':
            url = 'https://www.youtube.com/watch?v=' + cid
            code, err = ytdlp(['--skip-download', '--write-subs', '--write-auto-subs', '--sub-langs', 'en.*,ru.*,en,ru', '--sub-format', 'vtt', '-o', os.path.join(TMP, 'subs', cid), url])
            vtt = sorted(glob.glob(os.path.join(TMP, 'subs', cid + '*.vtt')))
            if vtt:
                out[cid] = {'vtt': vtt[0]}; continue
            if any(b in err for b in BLOCK):
                out[cid] = {'note': 'YouTube не пустил сервер GitHub — не обходим'}; continue
            code, err = ytdlp(['-f', 'ba[filesize<25M]/ba', '-o', os.path.join(TMP, 'media', cid + '.%(ext)s'), url])
            files = glob.glob(os.path.join(TMP, 'media', cid + '.*'))
            if not files:
                out[cid] = {'note': 'YouTube не пустил сервер GitHub — не обходим' if any(b in err for b in BLOCK) else 'звук не скачался'}; continue
            out[cid] = {'segments': whisper(files[0])}
        else:
            if not c.get('media_url'):
                out[cid] = {'note': 'Instagram не отдал media_url (часто у роликов с чужой музыкой)'}; continue
            f = os.path.join(TMP, 'media', cid + '.mp4')
            urllib.request.urlretrieve(c['media_url'], f)
            out[cid] = {'segments': whisper(f)}
    except Exception as e:
        out[cid] = {'note': 'ошибка: ' + str(e)[:100]}
    print(cid, list(out[cid].keys()), out[cid].get('note', ''), file=sys.stderr)

json.dump(out, open(os.path.join(TMP, 'digest-text.json'), 'w'), ensure_ascii=False)
print('transcribe:', len(out))
