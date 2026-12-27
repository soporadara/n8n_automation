#!/usr/bin/env bash
# ==============================================================================
# KIUQ Smart Autonomous Terminal & Antigravity (`agy` CLI) Background Runner
# Invoked by n8n `Execute Command`, Laravel Scheduler, or Dashboard 1-Click Run.
# Shift Schedule (Asia/Phnom_Penh, UTC+7):
#   - Day Shift:    07:30 -> 19:30 (ACTIVE — builds unique Websites + Pro Blogs)
#   - 2-Hour Break: 19:30 -> 21:30 (PAUSED)
#   - Night Shift:  21:30 -> 06:00 (ACTIVE — builds unique Websites + Pro Blogs)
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
    TOPIC="${ARG1:-}"
    STACK="${ARG2:-}"
    MODE="landing"
    if [[ -z "${TOPIC}" ]]; then
      PICKED="$("${PHP_BIN}" -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        $sites = [
          ["TYPHON STOMP V900 Track Loader Direct", "STOMP V900", "framework", "landing"],
          ["TYPHON KUVUO 4.0 Mini Excavator Hub", "KUVUO", "wordpress", "ecommerce"],
          ["TYPHON ThunderDump LIFT Tracked Dumper", "ThunderDump", "framework", "landing"],
          ["TYPHON StoneKrusher K1 Mobile Crusher", "StoneKrusher", "framework", "ecommerce"],
          ["TYPHON SPIDER ONE Walking Excavator", "SPIDER ONE", "wordpress", "landing"],
          ["TYPHON MZVT Zero-Radius Tri-Loader", "MZVT", "framework", "landing"],
          ["TYPHON Road Roller Compactor USA", "Road Roller", "wordpress", "ecommerce"],
          ["TYPHON Vigor Commercial Forklifts", "Forklift", "framework", "ecommerce"],
        ];
        $seq = (int) (App\Models\Ai\AiSetting::getValue("autonomous_web_topic_seq") ?? 0);
        App\Models\Ai\AiSetting::setValue("autonomous_web_topic_seq", (string) ($seq + 1), "n8n-autonomous");
        $pick = $sites[$seq % count($sites)];
        echo implode("|||", $pick);
      ')"
      TOPIC="${PICKED%%|||*}"
      R1="${PICKED#*|||}"
      NICHE="${R1%%|||*}"
      R2="${R1#*|||}"
      STACK="${STACK:-${R2%%|||*}}"
      MODE="${R2#*|||}"
    else
      NICHE="${TOPIC}"
      STACK="${STACK:-framework}"
    fi

    JOB_FILE="${LOG_DIR}/job-web-${TS}.json"
    LOG_FILE="${LOG_DIR}/agy-web-${TS}.log"

    # Create live running AiEvent first so Live Monitor (/n8n/monitor) lights up immediately!
    EVENT_ID="$("${PHP_BIN}" -r '
      require "vendor/autoload.php";
      $app = require "bootstrap/app.php";
      $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
      $nowIct = now("Asia/Phnom_Penh");
      $slot = $nowIct->format("Y-m-d") . "-B" . intdiv((int) $nowIct->format("H"), 2);
      App\Models\Ai\AiSetting::setValue("autonomous_web_last_slot", $slot, "n8n-autonomous");
      $ev = App\Models\Ai\AiEvent::create([
        "workflow"   => "digital-website-auto-builder",
        "department" => "digital",
        "platform"   => "website",
        "ref_id"     => $argv[1],
        "status"     => "running",
        "model"      => "antigravity-agy-cli-" . $argv[3],
        "created_at" => now(),
      ]);
      $job = [
        "actor_id" => "n8n-autonomous",
        "event_id" => $ev->id,
        "options" => [
          "brand_name"   => $argv[1],
          "niche"        => $argv[2],
          "stack"        => $argv[3],
          "site_mode"    => $argv[4],
          "build_engine" => "agy_cli",
          "use_agy"      => true,
          "force"        => true,
        ]
      ];
      file_put_contents($argv[5], json_encode($job, JSON_PRETTY_PRINT));
      echo $ev->id;
    ' "${TOPIC}" "${NICHE}" "${STACK}" "${MODE}" "${JOB_FILE}")"

    nohup "${PHP_BIN}" "${PROJECT_DIR}/scripts/run-agy-website-build.php" "${JOB_FILE}" > "${LOG_FILE}" 2>&1 &
    PID=$!
    echo "{\"status\":\"dispatched_bg\",\"task\":\"build-website\",\"event_id\":${EVENT_ID},\"pid\":${PID},\"topic\":\"${TOPIC}\",\"stack\":\"${STACK}\",\"mode\":\"${MODE}\",\"log\":\"${LOG_FILE}\",\"shift\":${SHIFT_JSON}}"
    ;;

  write-blog)
    TOPIC="${ARG1:-}"
    SITE="${ARG2:-miniexcavator.org}"
    ROLE="${4:-support}"
    if [[ -z "${TOPIC}" ]]; then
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

    # Smart alternation during active Day/Night shifts:
    # - Builds 1 unique Website every 2-hour block (autonomous_web_last_slot)
    # - Writes 1 official Pillar/Support Blog every hour (autonomous_blog_last_hour)
    NEXT_TASK="$("${PHP_BIN}" -r '
      require "vendor/autoload.php";
      $app = require "bootstrap/app.php";
      $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
      if (!App\Models\Ai\AiSetting::isAutomationEnabled()) { echo "paused"; exit; }
      $nowIct = now("Asia/Phnom_Penh");
      $webSlot = $nowIct->format("Y-m-d") . "-B" . intdiv((int) $nowIct->format("H"), 2);
      $hourKey = $nowIct->format("Y-m-d-H");
      $lastWebSlot = App\Models\Ai\AiSetting::getValue("autonomous_web_last_slot");
      $lastBlog = App\Models\Ai\AiSetting::getValue("autonomous_blog_last_hour");
      if ($lastWebSlot !== $webSlot) { echo "build-website"; exit; }
      if ($lastBlog !== $hourKey) { echo "write-blog"; exit; }
      echo "idle_done";
    ')"

    if [[ "${NEXT_TASK}" == "build-website" ]]; then
      exec "$0" build-website "" ""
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
