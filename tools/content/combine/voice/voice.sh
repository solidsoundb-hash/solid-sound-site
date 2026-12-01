#!/usr/bin/env bash
# Kokoro voice lines: bash voice.sh <lines.txt> <out_dir> [voice=am_michael] [speed=0.95]
# Needs: Node + `npm i -g hyperframes` (or npx), Python 3 with `pip install kokoro-onnx soundfile`
# (HYPERFRAMES_PYTHON=path/to/python if it is not the default one).
set -euo pipefail
LINES="$1"; OUT="$2"; V="${3:-am_michael}"; SP="${4:-0.95}"
mkdir -p "$OUT"
grep -v '^\s*#' "$LINES" | grep '|' | while IFS='|' read -r name text; do
  echo "voice $name"
  npx --yes hyperframes tts "$text" --voice "$V" --speed "$SP" --lang en-us --output "$OUT/$name.wav"
done
echo DONE
