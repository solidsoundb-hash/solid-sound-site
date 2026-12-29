#!/bin/bash
# ROUND-THE-CLOCK LIGHT TESTING (owner 25.12.2026 via «Задачи»: «тестирование сайта пускай будет круглосуточно… чтобы не грузило проц сервера и оперативку»).
# Called every hour by .github/workflows/tester-round.yml. ONE small portion per hour, chosen by the UTC hour:
#   02 06 10 14 18 22 — cart (PHP: Store API / wc-ajax): one short scenario on ONE screen, screens take turns (iPhone → A31 → ПК);
#   03               — guest account page + empty checkout (PHP, once a day, no login) and «one sound» (cached pages);
#   other 17 hours   — ONE guest page from the page cache (WP Super Cache, no PHP): iPhone + A31 with the bottom player open, scroll after load/reload;
#                      15 pages, so the whole list goes round about once a day.
# Before each portion (in the workflow): tools/tester/fuse.sh (site sick / CPU > 60 of 100 → everybody pauses until night) and «is another site robot running?» → skip.
# Output: reports/tester/round/<date>.md (log), bugs → docs/bugs/ via tools/tester/file-bugs.js.
set -u
H=$((10#${FORCE_HOUR:-$(date -u +%H)})); DOY=$((10#$(date -u +%j)))
PAGES=(/en/ /en/all-products/ /product/kratos/ /en/wiki/ /en/services-prices/ /product/time-goes-fast-documentary-piano/ /product/melodic-techno-presets/ /de/ /ua/ /en/faq/ /en/free/ /en/get-heard/ /en/why-solid-sound/ /product/infinity/ /en/about/)
OUT=reports/tester; mkdir -p $OUT/round; LOG=$OUT/round/$(date -u +%F).md
[ -f "$LOG" ] || echo "# Круглосуточная проверка · $(date -u +%F) (по одной порции в час; tools/tester/round.sh)" > "$LOG"
note() { echo "- $(date -u +%H:%M) UTC · $*" | tee -a "$LOG"; }
echo '[]' > $OUT/night-bugs.json
# 27.12 devices we never checked (in-app browsers FIRST, iPad, landscape, Samsung, Firefox/Safari, Slow 4G, accessibility) — tools/tester/devices.js
# 29.12 + OS matrix (Windows / macOS / Ubuntu / Android / iOS × Chromium / WebKit / Gecko) → reports/tester/os-matrix.md
GUEST_DEV=(ig-ios win-chrome tt-ios ios18 ig-and wk-pc tt-and and13 fb-ios ff-pc tg-ios win-edge fb-and ios17 tg-and mac-ff ipad-p linux-chrome land-ios sam ipad-l linux-ff mac-chrome and14 ios-chrome ipadpro-p land-a31 ipadpro-l slow-a31 a11y-pc a11y-ip)
CART_DEV=(ig-ios win-chrome tt-ios ios18 ig-and wk-pc tt-and and13 fb-ios ff-pc tg-ios win-edge sam linux-ff mac-ff ios17 ipad-p linux-chrome fb-and and14 tg-and mac-chrome ios-chrome)
dev() {  # $1 profile, $2 = cart|guest
  rm -f "$OUT/devices.md"   # WebKit/Firefox are installed by the workflow
  if [ "$2" = cart ]; then CART=1 node tools/tester/devices.js $1 $OUT > $OUT/round-out.txt 2>&1; what="корзина на устройстве: $1"; else node tools/tester/devices.js $1 $OUT > $OUT/round-out.txt 2>&1; what="устройство: $1 (главная, каталог, товар)"; fi
  what="$what — $(grep -m1 '^# ' $OUT/devices.md 2>/dev/null | sed 's/^# Устройства · //; s/ · 20.*//')"; }
if [ -n "${DEVICE:-}" ]; then dev "$DEVICE" "$([ -n "${CART:-}" ] && echo cart || echo guest)"
elif [ $((H % 4)) -eq 2 ] && [ $(( (DOY*6 + H/4) % 2 )) -eq 1 ]; then
  dev ${CART_DEV[$(( (DOY*3 + H/8) % ${#CART_DEV[@]} ))]} cart
elif [ $((H % 4)) -eq 2 ]; then
  VN=(ip a31 pc); v=${VN[$(( (DOY*6 + H/4) % 3 ))]}
  PARTS=cart CART_VN=$v node tools/tester/night.js $OUT > $OUT/round-out.txt 2>&1; what="корзина ($v)"
elif [ "$H" -eq 3 ]; then
  : > $OUT/round-out.txt
  r1=$(curl -s -A "Mozilla/5.0 (compatible; SolidSound-robot)" -o $OUT/acc.html -w '%{http_code} %{time_total}' -m 30 https://solid-sound.net/en/my-account/); f=$(grep -c 'name="username"\|woocommerce-form-login' $OUT/acc.html)
  r2=$(curl -s -A "Mozilla/5.0 (compatible; SolidSound-robot)" -o /dev/null -w '%{http_code} → %{redirect_url}' -m 30 https://solid-sound.net/en/checkout/)
  if [ "${r1%% *}" != 200 ] || [ "$f" = 0 ]; then python3 - "$r1" "$f" <<'PY'
import json,sys; json.dump([{"key":"кабинет|форма входа","where":"/en/my-account/","what":f"кабинет: ответ {sys.argv[1]}, форма входа {'есть' if sys.argv[2]!='0' else 'НЕТ'}","steps":"гость → /en/my-account/","on":["ПК 1366"],"shot":""}],open('reports/tester/night-bugs.json','w'),ensure_ascii=False)
PY
  fi
  FAST=1 timeout 600 node tools/tester/one-sound.js ip > $OUT/round-sound.txt 2>&1
  two=$(grep -cE '⇒ ([2-9]|[1-9][0-9]) звук' $OUT/round-sound.txt)
  if [ "$two" -gt 0 ]; then python3 - <<'PY'
import json,re; b=json.load(open('reports/tester/night-bugs.json')); s=open('reports/tester/round-sound.txt').read(); m=re.findall(r'^(ip[^\n]*)\n\s+([^\n]*⇒ [2-9][^\n]*)',s,re.M)
b.append({"key":"один звук|два звука","where":"плееры (главная, каталог, товар)","what":"два звука одновременно: "+(m[0][0]+' — '+m[0][1] if m else 'см. лог')[:150],"steps":(m[0][0][3:] if m else 'one-sound FAST'),"on":["iPhone 390×844"],"shot":""}); json.dump(b,open('reports/tester/night-bugs.json','w'),ensure_ascii=False)
PY
  fi
  what="кабинет ${r1%% *} (форма входа: $([ "$f" = 0 ] && echo нет || echo есть)), пустое оформление $r2, один звук: $([ "$two" -gt 0 ] && echo "❌ $two раз два звука" || echo ✅)"
else
  slot=$H; for x in 2 3 6 10 14 18 22; do [ $x -lt $H ] && slot=$((slot-1)); done   # 0…16 over the 17 guest hours
  if [ $((slot % 2)) -eq 1 ]; then dev ${GUEST_DEV[$(( (DOY*8 + slot/2) % ${#GUEST_DEV[@]} ))]} guest; else
  pg=${PAGES[$(( (DOY*9 + slot/2) % ${#PAGES[@]} ))]}
  PARTS=look,scroll PAGES=$pg LOOK_VN=ip,a31 SCROLL_VN=ip node tools/tester/night.js $OUT > $OUT/round-out.txt 2>&1; what="страница $pg (iPhone + A31 с плеером, прокрутка)"; fi
fi
n=$(python3 -c "import json;print(len(json.load(open('$OUT/night-bugs.json'))))" 2>/dev/null || echo "?")
note "$what → багов: $n$(grep -hE '^(❌|⚠️)' $OUT/round-out.txt 2>/dev/null | head -3 | sed 's/^/; /' | tr -d '\n' | python3 -c 'import sys;print(sys.stdin.read()[:400],end="")')"
node tools/tester/file-bugs.js $OUT/night-bugs.json || true
grep -hE '^(✅|❌|⚠️)' $OUT/round-out.txt 2>/dev/null | head -40   # details → Actions summary
