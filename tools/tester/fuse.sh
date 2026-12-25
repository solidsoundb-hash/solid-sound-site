#!/bin/bash
# FUSE for all site robots (25.12.2026, owner via «Задачи»: «тестирование круглосуточно, чтобы не грузило проц сервера и оперативку»).
# reports/tester/fuse.txt — one line «pause-until <unix time> <reason>» = every site robot sits still until then (lane.sh reads it too).
# Trips (and writes that line, pause until 21:00 UTC = night) when the site is sick: 5xx / 508, or slower than 3 s twice in a row.
# CPU minutes are only visible in adm.tools (no API): whoever looks there (owner, «Контент-комбайн») writes «cpu <minutes> <YYYY-MM-DD>»
# into the same file — more than 60 of 100 today → pause until night as well.
# Exit 0 = go, 3 = paused (skip quietly). Usage: bash tools/tester/fuse.sh [check-only]
F=reports/tester/fuse.txt; now=$(date -u +%s); today=$(date -u +%F)
if [ -f "$F" ]; then
  until=$(awk '/^pause-until/{print $2}' "$F" | tail -1); if [ -n "$until" ] && [ "$now" -lt "$until" ]; then echo "fuse: paused until $(date -u -d @$until +%FT%H:%MZ) — $(grep '^pause-until' "$F" | tail -1 | cut -d' ' -f3-)"; exit 3; fi
  cpu=$(awk -v d="$today" '/^cpu/ && $3==d {print $2}' "$F" | tail -1); if [ -n "$cpu" ] && [ "${cpu%.*}" -gt 60 ]; then REASON="процессор $cpu из 100 мин за сутки (> 60)"; fi
fi
if [ -z "$REASON" ]; then
  bad=0
  for i in 1 2; do
    r=$(curl -s -A "Mozilla/5.0 (compatible; SolidSound-robot)" -o /dev/null -w '%{http_code} %{time_total}' -m 30 https://solid-sound.net/en/)
    c=${r% *}; t=${r#* }; echo "fuse: /en/ → $c за ${t} с"
    case "$c" in 5*) REASON="сайт ответил $c"; break;; esac
    if awk -v t="$t" 'BEGIN{exit !(t>3)}' || [ "$c" = "000" ]; then bad=$((bad+1)); [ $i = 1 ] && sleep 30; else break; fi
  done
  [ -z "$REASON" ] && [ "$bad" -ge 2 ] && REASON="сайт отвечает медленнее 3 с (два раза подряд)"
fi
[ -z "$REASON" ] && { echo "fuse: ok"; exit 0; }
[ "$1" = check-only ] && { echo "fuse: would trip — $REASON"; exit 3; }
h=$(date -u +%H); [ "$h" -ge 21 ] || [ "$h" -lt 5 ] && until=$((now+2*3600)) || until=$(date -u -d "$today 21:00" +%s)
mkdir -p reports/tester; echo "pause-until $until $REASON (поставлено $(date -u +%FT%H:%MZ))" >> "$F"
echo "$(date -u +%d.%m\ %H:%M) UTC 🛑 Предохранитель роботов: $REASON → все роботы по сайту стоят до $(date -u -d @$until +%H:%M) UTC. Проверить «Навантаження на веб-сервер» в adm.tools." > reports/tester/fuse-sync.txt
echo "fuse: TRIPPED — $REASON"; exit 3
