#!/usr/bin/env python3
"""Sold file, peak safety only (23.12.2026, owner via «Задачи»: TGF a) — the sold master stays as it is, only the true peak
goes to −1 dBTP; loudness and sound do not change).

usage: tp_safe.py <sold.zip> <outdir>
Every WAV/MP3 in the archive (macOS «__MACOSX» junk skipped) gets a 4× oversampled look-ahead limiter with NO gain:
WAV keeps its codec, bit depth and sample rate; MP3 is encoded from the limited WAV of the same name (or from itself)
at the original bitrate. If a file already peaks at ≤ −1 dBTP it is copied unchanged. The limiter goes lower in rounds
until the ENCODED file is ≤ −1 dBTP. Loudness may move by at most 0.5 LU, otherwise the run fails (nothing to upload).
Writes <outdir>/<name>-tp.zip (same file names inside) and <outdir>/report.json. Nothing is uploaded here.
"""
import json, os, subprocess, sys, zipfile

TP = float(os.environ.get('TP_TARGET', '-1.0'))  # env only for tests


def run(cmd):
    return subprocess.run(cmd, stdin=subprocess.DEVNULL, capture_output=True, text=True)


def meas(p):
    t = run(['ffmpeg', '-hide_banner', '-nostats', '-i', p, '-af', 'loudnorm=print_format=json', '-f', 'null', '-']).stderr
    d = json.loads(t[t.rindex('{'):t.rindex('}') + 1])
    return float(d['input_i']), float(d['input_tp'])


def probe(p):
    t = run(['ffprobe', '-v', 'error', '-select_streams', 'a:0', '-show_entries', 'stream=codec_name,sample_rate,bit_rate:format=bit_rate', '-of', 'json', p]).stdout
    d = json.loads(t)
    s = d['streams'][0]
    br = int(s.get('bit_rate') or d.get('format', {}).get('bit_rate') or 320000)
    return s['codec_name'], int(s['sample_rate']), br


def limit(src, dst, codec, sr, br):
    lim = 10 ** ((TP - 0.1) / 20)
    for _ in range(6):
        af = f'aresample={sr * 4},alimiter=limit={lim:.4f}:attack=5:release=60:level=0:asc=1,aresample={sr}'
        enc = ['-c:a', 'libmp3lame', '-b:a', str(round(br / 1000)) + 'k'] if codec == 'mp3' else ['-c:a', codec]
        r = run(['ffmpeg', '-y', '-hide_banner', '-nostats', '-i', src, '-af', af, '-ar', str(sr)] + enc + [dst])
        if r.returncode: sys.exit('ffmpeg failed: ' + r.stderr[-300:])
        i, tp = meas(dst)
        if tp <= TP: return i, tp
        lim *= 10 ** ((TP - tp - 0.1) / 20)
    sys.exit(f'peak still above {TP} dBTP: {dst}')


def main(zpath, out):
    os.makedirs(out, exist_ok=True)
    x, y = os.path.join(out, 'in'), os.path.join(out, 'tp')
    os.makedirs(x, exist_ok=True); os.makedirs(y, exist_ok=True)
    with zipfile.ZipFile(zpath) as z:
        names = [n for n in z.namelist() if not n.startswith('__MACOSX/') and not os.path.basename(n).startswith('._') and not n.endswith('/')]
        for n in names:
            if '..' in n or n.startswith('/'): sys.exit('bad name in archive: ' + n)
        z.extractall(x, names)
    rep = []
    order = sorted(names, key=lambda n: 0 if n.lower().endswith('.wav') else 1)  # WAV first: MP3 is made from it
    done = {}
    for n in order:
        src, dst = os.path.join(x, n), os.path.join(y, n)
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        low = n.lower()
        if not low.endswith(('.wav', '.mp3')):
            with open(src, 'rb') as a, open(dst, 'wb') as b: b.write(a.read())
            continue
        i0, tp0 = meas(src)
        codec, sr, br = probe(src)
        if tp0 <= TP:
            with open(src, 'rb') as a, open(dst, 'wb') as b: b.write(a.read())
            i1, tp1 = i0, tp0
        else:
            stem = os.path.splitext(n)[0]
            base = done.get(stem) if low.endswith('.mp3') else None
            i1, tp1 = limit(base or src, dst, codec, sr, br)
            if low.endswith('.wav'): done[stem] = dst
        if abs(i1 - i0) > 0.5: sys.exit(f'loudness moved {i0} → {i1}: {n}')
        rep.append({'file': n, 'codec': codec, 'sr': sr, 'kbps': round(br / 1000), 'lufs_in': i0, 'tp_in': tp0, 'lufs': i1, 'tp': tp1})
        print(f'{n:50s} {i0:7.2f} → {i1:7.2f} LUFS   TP {tp0:6.2f} → {tp1:6.2f}')
    zname = os.path.splitext(os.path.basename(zpath))[0] + '-tp.zip'
    with zipfile.ZipFile(os.path.join(out, zname), 'w', zipfile.ZIP_DEFLATED) as z:
        for n in names: z.write(os.path.join(y, n), n)
    json.dump({'zip_old': os.path.basename(zpath), 'zip_new': zname, 'files': rep}, open(os.path.join(out, 'report.json'), 'w'), indent=1)


if __name__ == '__main__':
    main(sys.argv[1], sys.argv[2])
