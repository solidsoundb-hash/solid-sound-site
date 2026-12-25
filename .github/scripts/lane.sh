#!/bin/bash
# SITE LANE (owner 09.12.2026: «не обязательно ночью… распредели ботов на протяжении всего времени так, чтобы не упирались в лимит 100 мин процессора»).
# A scheduled robot may start at any hour (GitHub delays schedules by hours anyway), but:
#  - only ONE site robot at a time: it waits while another one, started earlier, is still running;
#  - only when the site is healthy: robots.txt 2xx/3xx. 5xx/508 → the robot cancels itself (site is sick, don't add load).
# 22.12 (Tester, «Задачи»: stats-daily was cancelled 19–21.12, seo-weekly 21.12 — the robot just vanished):
#  - 429 / no answer = the hosting's guard or a slow moment, NOT a sick site → wait and ask again, don't cancel at once;
#  - LIGHT robots (statistics, morning summaries) wait long (up to ~100 min; their jobs have timeout-minutes ≥ 120);
#  - the wait is shorter than the job's own time limit (was 90 min of waiting inside 15–30 min jobs → killed mid-wait);
#  - NIGHT robots (heavy, scheduled at night) that GitHub started in the daytime don't run by day — they step aside;
#  - whatever is cancelled here is not lost: .github/workflows/lane-retry.yml runs it again the next night, one at a time.
# Costs no site CPU while waiting (one robots.txt hit per minute).
# 22.12: the hosting guard (adm.tools, since 19.12) answers 429 to «curl/…», «HeadlessChrome», «python-requests» user agents — always send ours.
R="$GITHUB_REPOSITORY"; ME="$GITHUB_RUN_ID"
P='authors-check|optimize|bundle-watch|buy-night|click-all|client-scout|content-bot|content-watch|creator-audit|design-watch|genre-watch|home-look|ig-watch|intel|legal-weekly|main-robot|pain-watch|persona|qa-swarm|question-watch|reels-bot|reviews|seo-weekly|sitebots|speed|stats-daily|support-morning|untranslated|wiki-voice|wiki-questions|tester-night|tester-round'
LIGHT='stats-daily|support-morning|daily-digest'
NIGHT='optimize|seo-weekly|qa-swarm|wiki-voice|main-robot|wiki-questions|tester-night'
WF=$(basename "${GITHUB_WORKFLOW_REF%%@*}" .yml)
mine=$(gh api "repos/$R/actions/runs/$ME" --jq .run_started_at)
step_aside() { echo "$1 — robot steps aside; lane-retry.yml runs it again at night"; gh run cancel "$ME" -R "$R"; sleep 120; exit 1; }
H=$(date -u +%H)
# 25.12 (owner via «Задачи»): FUSE — reports/tester/fuse.txt «pause-until <unix>» (site sick / slow / CPU > 60 of 100, tools/tester/fuse.sh) → every site robot sits still
FU=$(gh api "repos/$R/contents/reports/tester/fuse.txt" -H 'Accept: application/vnd.github.raw' 2>/dev/null | awk '/^pause-until/{print $2}' | tail -1)
if [ -n "$FU" ] && [ "$(date -u +%s)" -lt "$FU" ]; then step_aside "fuse: all site robots paused until $(date -u -d @$FU +%H:%M) UTC (reports/tester/fuse.txt)"; fi
if [[ "$WF" =~ ^($NIGHT)$ ]] && [ "$H" -ge 5 ] && [ "$H" -lt 21 ]; then step_aside "night robot started by GitHub at $H:xx UTC (daytime)"; fi
if [[ "$WF" =~ ^($LIGHT)$ ]]; then MAX=${LANE_MAX:-100}; else MAX=${LANE_MAX:-12}; fi
busy=0
for i in $(seq 1 "$MAX"); do
  code=$(curl -s -A "Mozilla/5.0 (compatible; SolidSound-robot)" -o /dev/null -w '%{http_code}' -m 25 https://solid-sound.net/robots.txt)
  case "$code" in
    2*|3*) ;;
    429|000) busy=$((busy+1)); echo "$(date -u +%H:%M) site answered $code (guard / slow) — waiting"; sleep 60; continue;;
    *) step_aside "site answered $code";;
  esac
  ahead=$(gh api "repos/$R/actions/runs?status=in_progress&per_page=100" --jq "[.workflow_runs[]|select(.id!=$ME and (.path|test(\"/($P)\\\\.yml$\")) and .run_started_at < \"$mine\")]|map(.name)|join(\", \")")
  [ -z "$ahead" ] && { echo "lane free, site $code — go"; exit 0; }
  echo "$(date -u +%H:%M) waiting for: $ahead"; sleep 60
done
[ "$busy" -gt 0 ] && step_aside "site kept answering 429 / nothing for $busy min" || step_aside "waited $MAX min for the lane"
