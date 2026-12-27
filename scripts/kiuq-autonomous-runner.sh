#!/usr/bin/env bash
# ==============================================================================
# KIUQ Smart Autonomous Terminal & Antigravity (`agy` CLI) Background Runner
# Invoked by n8n `Execute Command`, Laravel Scheduler, or Dashboard 1-Click Run.
# Shift Schedule (Asia/Phnom_Penh, UTC+7):
#   - Day Shift:    07:30 -> 19:30 (ACTIVE)
#   - 2-Hour Break: 19:30 -> 21:30 (PAUSED)
#   - Night Shift:  21:30 -> 06:00 (ACTIVE)
#   - Rest Window:  06:00 -> 07:30 (PAUSED)
# ==============================================================================
set -euo pipefail

PROJECT_DIR="/Applications/XAMPP/xamppfiles/htdocs/n8n_automation"
LOG_DIR="${PROJECT_DIR}/storage/logs/autonomous"
mkdir -p "${LOG_DIR}"

export HOME="${HOME:-/Users/soporadararin}"
export PATH="${HOME}/.local/bin:/opt/homebrew/bin:/usr/local/bin:/usr/bin:/bin:${PATH}"
export TZ="Asia/Phnom_Penh"

ACTION="${1:-tick}"
ARG1="${2:-}"
ARG2="${3:-}"
FORCE_FLAG="${KIUQ_FORCE_RUN:-0}"

PHP_BIN="$(command -v php || echo /opt/homebrew/bin/php)"
AGY_BIN="$(command -v agy || echo /Users/soporadararin/.local/bin/agy)"

cd "${PROJECT_DIR}"

# Check shift window via PHP ShiftScheduleService
SHIFT_JSON="$("${PHP_BIN}" -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo json_encode(app(App\Services\N8n\ShiftScheduleService::class)->status(), JSON_UNESCAPED_SLASHES);
')"

IS_ACTIVE="$("${PHP_BIN}" -r '$d=json_decode($argv[1],true); echo !empty($d["active"]) ? "1" : "0";' "${SHIFT_JSON}")"

if [[ "${ACTION}" == "status" ]]; then
  RUNNING_AGY="$(pgrep -fl "run-agy-website-build|run-agy-blog-writer" 2>/dev/null || true)"
  echo "{\"shift\":${SHIFT_JSON},\"agy_bin\":\"${AGY_BIN}\",\"agy_installed\":$([[ -x "${AGY_BIN}" ]] && echo true || echo false),\"running_bg_jobs\":$(printf '%s' "${RUNNING_AGY}" | "${PHP_BIN}" -r 'echo json_encode(array_values(array_filter(explode("\n", trim(stream_get_contents(STDIN))))));')}"
  exit 0
fi

if [[ "${IS_ACTIVE}" != "1" && "${FORCE_FLAG}" != "1" ]]; then
  echo "{\"status\":\"skipped_cooldown\",\"reason\":\"Outside active shift window (07:30-19:30 or 21:30-06:00 Asia/Phnom_Penh)\",\"shift\":${SHIFT_JSON}}"
  exit 0
fi

TS="$(date +%Y%m%d-%H%M%S)"

case "${ACTION}" in
  build-website)
    TOPIC="${ARG1:-TYPHON Mini Excavator Direct}"
    STACK="${ARG2:-framework}"
    JOB_FILE="${LOG_DIR}/job-web-${TS}.json"
    LOG_FILE="${LOG_DIR}/agy-web-${TS}.log"
    "${PHP_BIN}" -r '
      $job = [
        "actor_id" => "n8n-autonomous",
        "options" => [
          "brand_name" => $argv[1],
          "niche" => $argv[1],
          "stack" => $argv[2],
          "site_mode" => "landing",
          "build_engine" => "agy_cli",
          "use_agy" => true,
          "force" => true,
        ]
      ];
      file_put_contents($argv[3], json_encode($job, JSON_PRETTY_PRINT));
    ' "${TOPIC}" "${STACK}" "${JOB_FILE}"
    nohup "${PHP_BIN}" "${PROJECT_DIR}/scripts/run-agy-website-build.php" "${JOB_FILE}" > "${LOG_FILE}" 2>&1 &
    PID=$!
    echo "{\"status\":\"dispatched_bg\",\"task\":\"build-website\",\"pid\":${PID},\"topic\":\"${TOPIC}\",\"stack\":\"${STACK}\",\"log\":\"${LOG_FILE}\",\"shift\":${SHIFT_JSON}}"
    ;;

  write-blog)
    TOPIC="${ARG1:-}"
    SITE="${ARG2:-miniexcavator.org}"
    ROLE="${4:-support}"
    if [[ -z "${TOPIC}" ]]; then
      # Rotate through smart non-repeating TYPHON equipment cluster topics automatically
      PICKED="$("${PHP_BIN}" -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        $topics = [
          ["TYPHON STOMP V900 Track Loader Kubota D1105 Hydraulic Flow and Attachment Guide", "skidsteerloaders.org", "pillar"],
          ["How TYPHON KUVUO 4.0 Load-Sensing Hydraulics Improve Trenching Fuel Efficiency", "kuvuo.com", "support"],
          ["TYPHON ThunderDump LIFT Tracked Dumper Narrow-Gate Access and Scissor-Lift Unloading", "thunderdump.com", "support"],
          ["TYPHON StoneKrusher K1 Jaw Opening Sizing, Aggregate Output, and Jobsite Safety", "stonekrusher.com", "pillar"],
          ["TYPHON SPIDER ONE Walking Excavator Slope Stability and Outrigger Setup Guide", "1excavator.com", "support"],
          ["TYPHON MZVT Zero-Radius Tri-Loader Maneuverability and Quick-Attach Tool Selection", "mzvt.com", "support"],
          ["Vibratory Road Roller Drum Weight and Pass Counts for Asphalt and Sub-Base Compaction", "rollercompactor.org", "support"],
          ["Electric vs. Diesel Warehouse Forklifts: Battery Duty Cycles and Lift Capacity Planning", "usaforklifts.org", "support"],
        ];
        $seq = (int) (App\Models\Ai\AiSetting::getValue("autonomous_blog_topic_seq") ?? 0);
        App\Models\Ai\AiSetting::setValue("autonomous_blog_topic_seq", (string) ($seq + 1), "n8n-autonomous");
        $pick = $topics[$seq % count($topics)];
        echo implode("|||", $pick);
      ')"
      TOPIC="${PICKED%%|||*}"
      REST="${PICKED#*|||}"
      SITE="${REST%%|||*}"
      ROLE="${REST#*|||}"
    fi
    LOG_FILE="${LOG_DIR}/agy-blog-${TS}.log"
    nohup "${PHP_BIN}" "${PROJECT_DIR}/scripts/run-agy-blog-writer.php" "${TOPIC}" "${SITE}" "${ROLE}" > "${LOG_FILE}" 2>&1 &
    PID=$!
    echo "{\"status\":\"dispatched_bg\",\"task\":\"write-blog\",\"pid\":${PID},\"topic\":\"${TOPIC}\",\"site\":\"${SITE}\",\"role\":\"${ROLE}\",\"log\":\"${LOG_FILE}\",\"shift\":${SHIFT_JSON}}"
    ;;

  tick)
    if pgrep -f "run-agy-website-build.php|run-agy-blog-writer.php" >/dev/null 2>&1; then
      echo "{\"status\":\"busy_running\",\"reason\":\"An Antigravity background worker is already running\",\"shift\":${SHIFT_JSON}}"
      exit 0
    fi

    NEXT_TASK="$("${PHP_BIN}" -r '
      require "vendor/autoload.php";
      $app = require "bootstrap/app.php";
      $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
      if (!App\Models\Ai\AiSetting::isAutomationEnabled()) { echo "paused"; exit; }
      $today = now("Asia/Phnom_Penh")->toDateString();
      $lastWeb = App\Models\Ai\AiSetting::getValue("website_factory_last_date");
      $lastBlog = App\Models\Ai\AiSetting::getValue("autonomous_blog_last_hour");
      $hourKey = now("Asia/Phnom_Penh")->format("Y-m-d-H");
      if ($lastWeb !== $today) { echo "build-website"; exit; }
      if ($lastBlog !== $hourKey) { echo "write-blog"; exit; }
      echo "idle_done";
    ')"

    if [[ "${NEXT_TASK}" == "build-website" ]]; then
      exec "$0" build-website "TYPHON Compact Machinery Direct" "framework"
    elif [[ "${NEXT_TASK}" == "write-blog" ]]; then
      exec "$0" write-blog "" ""
    else
      echo "{\"status\":\"${NEXT_TASK}\",\"shift\":${SHIFT_JSON}}"
    fi
    ;;

  *)
    echo "{\"status\":\"error\",\"message\":\"Unknown action: ${ACTION}. Use tick|build-website|write-blog|status\"}"
    exit 1
    ;;
esac
