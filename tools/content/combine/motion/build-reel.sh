#!/usr/bin/env bash
# Builds a finished motion reel: frames from the HTML template + logo + owner's music + Kokoro voice lines.
# Sound like PML: music constant under the voice (no sidechain / ducking), loudnorm -14 LUFS, TP -1.5.
#
#   bash build-reel.sh <template.html> <voice_dir> <out.mp4>
#
# Env (optional):
#   LOGO   default ../assets/logo.png          (top right, 110 px, 90% opacity)
#   MUSIC  default ../assets/music/audio_5c5be993bd.mp3   (129.2 BPM, first beat at 0.174 s)
#   MUSIC_SS   seconds to skip in the music file so a downbeat lands on 0 (default 20.174)
#   MUSIC_VOL  music level under the voice (default 0.22)
#   STARTS     voice start times in seconds, one per file in voice_dir (sorted by name); default = the
#              «3 MIC RULES» grid: hook 0.25, title 2 bars+0.1, rules on bars 3/8/13 +0.15
#   TEMPO      atempo for lines 3+ (long rule lines) so they fit 5 bars (default 1.06; 1.0 = off)
#   CRF        x264 quality (default 20). For Meta upload <=10 MB re-encode: -b:v 1550k (see README)
set -euo pipefail
HERE="$(cd "$(dirname "$0")" && pwd)"
HTML="$1"; VOICE="$2"; OUT="$3"
LOGO="${LOGO:-$HERE/../assets/logo.png}"
MUSIC="${MUSIC:-$HERE/../assets/music/audio_5c5be993bd.mp3}"
MUSIC_SS="${MUSIC_SS:-20.174}"; MUSIC_VOL="${MUSIC_VOL:-0.22}"; TEMPO="${TEMPO:-1.06}"; CRF="${CRF:-20}"
[ -f "$LOGO" ] || { echo "no logo: $LOGO"; exit 1; }
[ -f "$MUSIC" ] || { echo "no music: $MUSIC"; exit 1; }

WORK="$(mktemp -d)"; trap 'rm -rf "$WORK"' EXIT
T=$(node "$HERE/render-frames.js" "$HTML" "$WORK/fr" 30 | tail -1)
FO=$(python3 -c "print(max(0,$T-2.5))")

mapfile -t WAVS < <(ls "$VOICE"/*.wav 2>/dev/null | sort)
if [ -z "${STARTS:-}" ]; then
  STARTS=$(python3 -c "b=60/129.2*4;print(' '.join(str(round(x,3)) for x in [0.25,2*b+.1,3*b+.15,8*b+.15,13*b+.15,18*b+.2,21*b+.2]))")
fi
read -r -a ST <<< "$STARTS"

IN=(-framerate 30 -i "$WORK/fr/%05d.jpg" -i "$LOGO" -ss "$MUSIC_SS" -i "$MUSIC")
FC="[1:v]scale=110:-1,format=rgba,colorchannelmixer=aa=0.9[lg];[0:v][lg]overlay=W-w-60:258,format=yuv420p[v];"
FC+="[2:a]atrim=0:$T,asetpts=PTS-STARTPTS,aresample=48000,aformat=channel_layouts=stereo,afade=t=in:d=0.3,afade=t=out:st=$FO:d=2.5,volume=$MUSIC_VOL[m];"
N=${#WAVS[@]}; LBL=""
for ((i=0; i<N; i++)); do
  IN+=(-i "${WAVS[$i]}")
  ms=$(python3 -c "print(int(float('${ST[$i]:-0}')*1000))")
  tp=""; [ "$i" -ge 2 ] && [ "$TEMPO" != "1.0" ] && tp="atempo=$TEMPO,"
  FC+="[$((i+3)):a]${tp}adelay=${ms}|${ms}[a$i];"; LBL+="[a$i]"
done
if [ "$N" -gt 0 ]; then
  FC+="${LBL}amix=inputs=$N:normalize=0,aresample=48000,highpass=f=80,acompressor=threshold=-20dB:ratio=3:attack=5:release=80,aformat=channel_layouts=stereo,volume=1.6[vo];"
  FC+="[m][vo]amix=inputs=2:normalize=0,loudnorm=I=-14:TP=-1.5,alimiter=limit=0.88:level=disabled[a]"
else
  FC+="[m]loudnorm=I=-14:TP=-1.5,alimiter=limit=0.88:level=disabled[a]"
fi
ffmpeg -v error -y "${IN[@]}" -filter_complex "$FC" -map "[v]" -map "[a]" \
  -c:v libx264 -preset veryfast -crf "$CRF" -c:a aac -b:a 192k -movflags +faststart -t "$T" "$OUT"

# QA: loudness must be -15.5 .. -13.5 LUFS, true peak <= -1 dBFS
ffmpeg -hide_banner -nostats -i "$OUT" -af ebur128=peak=true -f null - 2>&1 | grep -E "^\s+(I|Peak):" | tail -2
echo "DONE $OUT ($T s)"
