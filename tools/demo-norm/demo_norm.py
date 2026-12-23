#!/usr/bin/env python3
"""Demo loudness: new files at -9 LUFS / -1 dBTP for the 9 demos of 16.12.2026 (owner «да», option (a), 18.12).

For each demo: download it (one static file), measure (loudnorm), then gain + a 4× oversampled look-ahead limiter (alimiter) with
make-up passes until −9 LUFS, MP3 at 44.1 kHz (128 kbps when the original is 128, else 160), same length; if the encoded file
peaks above −1 dBTP the limiter goes lower and it is encoded again; the watermark is already in the file. Then measure the result again and draw the same
200-bar waveform as the site player (theme/player.js: RMS per bar, every 4th sample, ^1.6, 36-letter alphabet).
Writes out/<name>-norm.mp3 and out/ss-demo-norm.json = {pid: {old, new, lufs, tp, lufs_in, dur, peaks}}.
Nothing is uploaded or changed here (the workflow uploads; the plugin applies the JSON, modules/demo-norm.php).
"""
import json, os, struct, subprocess, sys, urllib.request

TARGET_I, TARGET_TP, TARGET_LRA = float(os.environ.get('TARGET_I', '-9.0')), -1.0, 11.0  # 23.12: TGF demo = sold file loudness (−11.2)
SUFFIX = os.environ.get('SUFFIX', '-norm')
JSON_NAME = os.environ.get('JSON_NAME', 'ss-demo-norm.json')
UP = 'https://solid-sound.net/wp-content/uploads/'
DEMOS = {  # product id → current demo file (16.12 measurement)
    2792: 'Techno_Christmas_Synthwave-wm.mp3', 1541: 'Time-Goes-Fast-Documentary-Piano-Watermark.mp3',
    1102: 'Solid-Sound-Presets-Melodic-Techno-Demo.mp3', 752: 'Pitch_128_kbps.mp3', 341: 'Mutualism_Dark_Techno_128kbps.mp3',
    340: 'Intricate_Dark-Techno_128kbps.mp3', 338: 'Infinity_Tech_House_128Kbps.mp3', 61: 'Kratos_Dark_Techno_128kbps.mp3',
    60: 'Protos_128kbps.mp3',
}
A36 = '0123456789abcdefghijklmnopqrstuvwxyz'


def run(cmd):
    return subprocess.run(cmd, stdin=subprocess.DEVNULL, capture_output=True, text=True)


def loud(path, extra=''):
    af = f'loudnorm=I={TARGET_I}:TP={TARGET_TP}:LRA={TARGET_LRA}:print_format=json' + extra
    r = run(['ffmpeg', '-hide_banner', '-nostats', '-i', path, '-af', af, '-f', 'null', '-'])
    t = r.stderr
    return json.loads(t[t.rindex('{'):t.rindex('}') + 1])


def peaks(path):
    r = subprocess.run(['ffmpeg', '-v', 'error', '-nostdin', '-i', path, '-ac', '2', '-ar', '44100', '-f', 'f32le', '-'], capture_output=True)
    raw = r.stdout
    n = len(raw) // 8
    if not n:
        return '', 0.0
    vals = struct.unpack('<%df' % (n * 2), raw[:n * 8])
    N, out, mx = 200, [], 0.0
    step = n / N
    for i in range(N):
        b, e = int(i * step), int((i + 1) * step)
        s = c = 0
        for j in range(b, e, 4):
            l, rr = vals[2 * j], vals[2 * j + 1]
            s += l * l + rr * rr
            c += 2
        v = (s / c) ** 0.5 if c else 0.0
        out.append(v)
        mx = max(mx, v)
    w = ''.join(A36[max(1, round(max(0.0, min(1.0, (v / (mx or 1)) ** 1.6)) * 35))] for v in out)
    return w, round(n / 44100.0, 1)


def main(outdir):
    os.makedirs(outdir, exist_ok=True)
    res = {}
    only = set(x for x in os.environ.get('ONLY', '').split(',') if x)  # test a few: ONLY=2792,61
    for pid, name in DEMOS.items():
        if only and str(pid) not in only: continue
        src = os.path.join(outdir, name)
        if not os.path.exists(src): urllib.request.urlretrieve(UP + name, src)  # 23.12: the robot may fetch it by FTP first (host answers robots 429)
        m = loud(src)
        new = name[:-4] + SUFFIX + '.mp3'
        dst = os.path.join(outdir, new)
        kb = '128k' if '128' in name.lower() else '160k'  # a 128 kbps original gains nothing from a higher bitrate
        g, lim = TARGET_I - float(m['input_i']), 10 ** (-2.0 / 20)
        chain = lambda g, lim: (f'volume={g:.2f}dB,aresample=176400,alimiter=limit={lim:.4f}:attack=5:release=60:level=0:asc=1,aresample=44100')
        for rnd in range(5):  # MP3 encoding can push the peaks up: if the encoded file peaks above −1 dBTP, lower the limiter and redo
            for it in range(5):  # the limiter takes loudness away: measure the limited result and make it up
                r = run(['ffmpeg', '-hide_banner', '-nostats', '-i', src, '-af', chain(g, lim) + ',ebur128=peak=true', '-f', 'null', '-'])
                t = r.stderr
                I = float(t[t.rindex('I:'):].split()[1])
                if abs(TARGET_I - I) < 0.2: break
                g += max(-6, min(6, TARGET_I - I)); g = min(g, 18)
            r = run(['ffmpeg', '-y', '-hide_banner', '-nostats', '-i', src, '-af', chain(g, lim), '-ar', '44100', '-c:a', 'libmp3lame', '-b:a', kb, dst])
            if r.returncode: print('FAILED', name, r.stderr[-400:]); sys.exit(1)
            tp = float(loud(dst)['input_tp'])
            if tp <= TARGET_TP: break
            lim *= 10 ** ((TARGET_TP - tp - 0.3) / 20)
        a = loud(dst)
        w, dur = peaks(dst)
        res[str(pid)] = {'old': name, 'new': new, 'lufs': float(a['input_i']), 'tp': float(a['input_tp']), 'lufs_in': float(m['input_i']), 'dur': dur, 'peaks': w}
        print(f"{pid:>5} {name:48s} {m['input_i']:>7} → {a['input_i']:>7} LUFS  TP {a['input_tp']:>6}  {os.path.getsize(dst) // 1024} KB  {dur}s")
        os.remove(src) if not os.environ.get('KEEP_SRC') else None
    json.dump(res, open(os.path.join(outdir, JSON_NAME), 'w'), indent=1)


if __name__ == '__main__':
    main(sys.argv[1] if len(sys.argv) > 1 else 'out')
