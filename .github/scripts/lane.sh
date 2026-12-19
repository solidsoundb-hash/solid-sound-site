#!/bin/bash
# SITE LANE (owner 09.12.2026: «не обязательно ночью… распредели ботов на протяжении всего времени так, чтобы не упирались в лимит 100 мин процессора»).
# Replaces the 08.12 night-only gate. A scheduled robot may start at any hour (GitHub delays schedules by hours anyway), but:
#  - only ONE site robot at a time: it waits while another one, started earlier, is still running (max 90 min, then cancels itself);
#  - only when the site is healthy: robots.txt must answer 2xx/3xx; 5xx/508 → the robot cancels itself.
# Costs no site CPU while waiting (one robots.txt hit per minute). Used by every robot with the «Site lane» step.
R="$GITHUB_REPOSITORY"; ME="$GITHUB_RUN_ID"
P='authors-check|optimize|bundle-watch|buy-night|click-all|client-scout|content-bot|content-watch|creator-audit|design-watch|genre-watch|home-look|ig-watch|intel|legal-weekly|main-robot|pain-watch|persona|qa-swarm|question-watch|reels-bot|reviews|seo-weekly|sitebots|speed|stats-daily|support-morning|untranslated|wiki-voice'
mine=$(gh api "repos/$R/actions/runs/$ME" --jq .run_started_at)
for i in $(seq 1 90); do
  code=$(curl -s -o /dev/null -w '%{http_code}' -m 25 https://solid-sound.net/robots.txt)
  case "$code" in 2*|3*) ;; *) echo "site answered $code — robot cancelled, try next time"; gh run cancel "$ME" -R "$R"; sleep 120; exit 1;; esac
  ahead=$(gh api "repos/$R/actions/runs?status=in_progress&per_page=100" --jq "[.workflow_runs[]|select(.id!=$ME and (.path|test(\"/($P)\\\\.yml$\")) and .run_started_at < \"$mine\")]|map(.name)|join(\", \")")
  [ -z "$ahead" ] && { echo "lane free, site $code — go"; exit 0; }
  echo "$(date -u +%H:%M) waiting for: $ahead"; sleep 60
done
echo "waited 90 min — cancelled"; gh run cancel "$ME" -R "$R"; sleep 120; exit 1
