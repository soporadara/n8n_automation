#!/usr/bin/env bash
# ==============================================================================
# KIUQ Continuous Autonomous Terminal & Antigravity (`agy` CLI) Runner
# Invoked every minute by Laravel Scheduler, n8n `Execute Command`, or Dashboard.
#
# Behavior (Asia/Phnom_Penh, UTC+7):
#   - Day Shift (07:30-19:30) & Night Shift (21:30-06:00):
#       1) Checks AI Quota Limit Guard & Manual Pause first (stops cleanly if hit).
#       2) Resumes any break-paused unfinished job FIRST (SIGCONT or re-dispatch).
#       3) CONTINUOUS PRODUCTION: finishes 1 website -> immediately starts the next
#          unique website (with 1 official Pillar/Support blog each hour) non-stop
#          until the break window arrives!
#   - Break Windows (19:30-21:30 & 06:00-07:30):
#       * If a job is still running when break begins, gracefully PAUSES it (SIGSTOP),
#         saves checkpoint metadata, notifies user in real time, and auto-resumes it
#         at the exact start of the next shift!
# ==============================================================================
set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PROJECT_DIR="${KIUQ_PROJECT_DIR:-${SCRIPT_DIR}}"
LOG_DIR="${PROJECT_DIR}/storage/logs/autonomous"
mkdir -p "${LOG_DIR}"

export HOME="${HOME:-$(eval echo ~)}"
export PATH="${HOME}/.local/bin:/opt/homebrew/bin:/usr/local/bin:/usr/bin:/bin:${PATH}"
export TZ="Asia/Phnom_Penh"

ACTION="${1:-tick}"
ARG1="${2:-}"
ARG2="${3:-}"
ARG3="${4:-}"
FORCE_FLAG="${KIUQ_FORCE_RUN:-0}"

PHP_BIN="$(command -v php || echo /usr/bin/php)"
AGY_BIN="$(command -v agy || echo "${HOME}/.local/bin/agy")"

cd "${PROJECT_DIR}"

SHIFT_JSON="$("${PHP_BIN}" -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo json_encode(app(App\Services\N8n\ShiftScheduleService::class)->status(), JSON_UNESCAPED_SLASHES);
')"

WINDOW_ACTIVE="$("${PHP_BIN}" -r '$d=json_decode($argv[1],true); echo !empty($d["window_active"]) ? "1" : "0";' "${SHIFT_JSON}")"
AI_LIMIT_PAUSED="$("${PHP_BIN}" -r '$d=json_decode($argv[1],true); echo !empty($d["ai_limit_paused"]) ? "1" : "0";' "${SHIFT_JSON}")"
MANUAL_PAUSED="$("${PHP_BIN}" -r '$d=json_decode($argv[1],true); echo !empty($d["manual_paused"]) ? "1" : "0";' "${SHIFT_JSON}")"

# Helper: find active worker PIDs
find_worker_pids() {
  pgrep -f "run-agy-website-build\.php|run-agy-blog-writer\.php" 2>/dev/null || true
}

# Helper: pause any active worker gracefully with SIGSTOP (including its child `agy` process)
pause_active_worker_for_reason() {
  local REASON="$1"
  local PIDS
  PIDS="$(find_worker_pids)"
  if [[ -z "${PIDS}" ]]; then
    return 0
  fi

  local FIRST_PID
  FIRST_PID="$(printf '%s\n' "${PIDS}" | head -n 1)"

  # Send SIGSTOP to worker and any direct child processes (e.g. agy CLI)
  for P in ${PIDS}; do
    local CHILDREN
    CHILDREN="$(pgrep -P "${P}" 2>/dev/null || true)"
    for C in ${CHILDREN}; do
      kill -STOP "${C}" 2>/dev/null || true
    done
    kill -STOP "${P}" 2>/dev/null || true
  done

  "${PHP_BIN}" -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $shift = app(App\Services\N8n\ShiftScheduleService::class);
    $notif = app(App\Services\N8n\RealtimeNotificationService::class);
    $pid = (int) $argv[1];
    $reason = $argv[2];

    // Skip if already paused for this same PID
    $existing = $shift->getPausedJob();
    if ($existing && (int) ($existing["pid"] ?? 0) === $pid) {
        exit(0);
    }

    $active = $shift->getActiveJob() ?: ["task" => "build-website", "topic" => "In-progress job", "event_id" => null];
    $active["pid"] = $pid;
    $active["paused_at"] = now("Asia/Phnom_Penh")->toDateTimeString();
    $active["pause_reason"] = $reason;
    $shift->savePausedJob($active);

    if (!empty($active["event_id"])) {
        App\Models\Ai\AiEvent::where("id", (int) $active["event_id"])
            ->where("status", "running")
            ->update(["status" => "paused_break"]);
    }

    $st = $shift->status();
    $notif->notify(
        "warning",
        "shift",
        "⏸ Break Reached — Paused Unfinished Job",
        "Paused \"" . ($active["topic"] ?? "Autonomous job") . "\" cleanly during " . ($st["label"] ?? "break") . ". It will automatically continue at " . ($st["next_change"] ?? "next shift") . ".",
        "/n8n/monitor",
        "View Live Monitor"
    );
  ' "${FIRST_PID}" "${REASON}"
}

if [[ "${ACTION}" == "status" ]]; then
  RUNNING_AGY="$(pgrep -fl "run-agy-website-build|run-agy-blog-writer" 2>/dev/null || true)"
  echo "{\"shift\":${SHIFT_JSON},\"agy_bin\":\"${AGY_BIN}\",\"agy_installed\":$([[ -x "${AGY_BIN}" ]] && echo true || echo false),\"running_bg_jobs\":$(printf '%s' "${RUNNING_AGY}" | "${PHP_BIN}" -r 'echo json_encode(array_values(array_filter(explode("\n", trim(stream_get_contents(STDIN))))));')}"
  exit 0
fi

if [[ "${ACTION}" == "pause" ]]; then
  pause_active_worker_for_reason "manual_pause"
  "${PHP_BIN}" -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    App\Models\Ai\AiSetting::setValue("autonomous_manual_paused", "true", "user");
  '
  echo "{\"status\":\"paused_manual\",\"shift\":${SHIFT_JSON}}"
  exit 0
fi

if [[ "${ACTION}" == "resume" ]]; then
  "${PHP_BIN}" -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    App\Models\Ai\AiSetting::setValue("autonomous_manual_paused", "false", "user");
    App\Models\Ai\AiSetting::setValue("ai_limit_paused", "false", "user");
  '
  exec "$0" tick
fi

# Stop immediately if AI Quota/Rate Limit was detected (unless manually forced)
if [[ "${AI_LIMIT_PAUSED}" == "1" && "${FORCE_FLAG}" != "1" ]]; then
  echo "{\"status\":\"stopped_ai_limit\",\"reason\":\"AI quota/rate limit reached — reset limit in Dashboard/Monitor to resume\",\"shift\":${SHIFT_JSON}}"
  exit 0
fi

if [[ "${MANUAL_PAUSED}" == "1" && "${FORCE_FLAG}" != "1" ]]; then
  echo "{\"status\":\"paused_manual\",\"reason\":\"Paused by user\",\"shift\":${SHIFT_JSON}}"
  exit 0
fi

# Break window handling: gracefully pause any still-running unfinished job instead of letting it drop!
if [[ "${WINDOW_ACTIVE}" != "1" && "${FORCE_FLAG}" != "1" ]]; then
  pause_active_worker_for_reason "break_window"
  echo "{\"status\":\"paused_for_break\",\"reason\":\"Break/rest window active — unfinished job paused safely until next shift\",\"shift\":${SHIFT_JSON}}"
  exit 0
fi

TS="$(date +%Y%m%d-%H%M%S)"

case "${ACTION}" in
  build-website)
    TOPIC="${ARG1:-}"
    STACK="${ARG2:-}"
    MODE="${ARG3:-landing}"
    if [[ -z "${TOPIC}" ]]; then
      PICKED="$("${PHP_BIN}" -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        $sites = [
          ["TYPHON TERROR XVII PRO Mini Excavator Direct", "TERROR XVII", "framework", "ecommerce"],
          ["TYPHON STOMP V900 Track Loader Direct", "STOMP V900", "framework", "landing"],
          ["TYPHON KUVUO 4.0 Mini Excavator Hub", "KUVUO", "wordpress", "ecommerce"],
          ["TYPHON ThunderDump LIFT Tracked Dumper", "ThunderDump", "framework", "landing"],
          ["TYPHON StoneKrusher K1 Mobile Crusher", "StoneKrusher", "framework", "ecommerce"],
          ["TYPHON SPIDER ONE Walking Excavator", "SPIDER ONE", "wordpress", "landing"],
          ["TYPHON MZVT Zero-Radius Tri-Loader", "MZVT", "framework", "landing"],
          ["TYPHON Road Roller Compactor USA", "Road Roller", "wordpress", "ecommerce"],
          ["TYPHON Vigor Commercial Forklifts", "Forklift", "framework", "ecommerce"],
          ["TYPHON TERROR XIX Heavy Compact Excavator", "TERROR XIX", "wordpress", "ecommerce"],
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

    EVENT_ID="$("${PHP_BIN}" -r '
      require "vendor/autoload.php";
      $app = require "bootstrap/app.php";
      $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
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
      app(App\Services\N8n\ShiftScheduleService::class)->saveActiveJob([
        "task"       => "build-website",
        "event_id"   => $ev->id,
        "topic"      => $argv[1],
        "stack"      => $argv[3],
        "mode"       => $argv[4],
        "started_at" => now("Asia/Phnom_Penh")->toDateTimeString(),
      ]);
      echo $ev->id;
    ' "${TOPIC}" "${NICHE}" "${STACK}" "${MODE}" "${JOB_FILE}")"

    nohup "${PHP_BIN}" "${PROJECT_DIR}/scripts/run-agy-website-build.php" "${JOB_FILE}" > "${LOG_FILE}" 2>&1 &
    PID=$!
    "${PHP_BIN}" -r '
      require "vendor/autoload.php";
      $app = require "bootstrap/app.php";
      $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
      $shift = app(App\Services\N8n\ShiftScheduleService::class);
      $job = $shift->getActiveJob() ?: [];
      $job["pid"] = (int) $argv[1];
      $shift->saveActiveJob($job);
    ' "${PID}"
    echo "{\"status\":\"dispatched_bg\",\"task\":\"build-website\",\"event_id\":${EVENT_ID},\"pid\":${PID},\"topic\":\"${TOPIC}\",\"stack\":\"${STACK}\",\"mode\":\"${MODE}\",\"log\":\"${LOG_FILE}\",\"shift\":${SHIFT_JSON}}"
    ;;

  write-blog)
    TOPIC="${ARG1:-}"
    SITE="${ARG2:-miniexcavator.org}"
    ROLE="${ARG3:-support}"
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
    "${PHP_BIN}" -r '
      require "vendor/autoload.php";
      $app = require "bootstrap/app.php";
      $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
      app(App\Services\N8n\ShiftScheduleService::class)->saveActiveJob([
        "task"       => "write-blog",
        "pid"        => (int) $argv[1],
        "topic"      => $argv[2],
        "site"       => $argv[3],
        "role"       => $argv[4],
        "started_at" => now("Asia/Phnom_Penh")->toDateTimeString(),
      ]);
    ' "${PID}" "${TOPIC}" "${SITE}" "${ROLE}"
    echo "{\"status\":\"dispatched_bg\",\"task\":\"write-blog\",\"pid\":${PID},\"topic\":\"${TOPIC}\",\"site\":\"${SITE}\",\"role\":\"${ROLE}\",\"log\":\"${LOG_FILE}\",\"shift\":${SHIFT_JSON}}"
    ;;

  tick)
    # 1. FIRST: Check if a job was paused for break — resume it right where it left off!
    PAUSED_INFO="$("${PHP_BIN}" -r '
      require "vendor/autoload.php";
      $app = require "bootstrap/app.php";
      $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
      $p = app(App\Services\N8n\ShiftScheduleService::class)->getPausedJob();
      if ($p) {
        echo implode("|||", [
          (string) ($p["pid"] ?? 0),
          (string) ($p["task"] ?? "build-website"),
          (string) ($p["topic"] ?? ""),
          (string) ($p["stack"] ?? $p["site"] ?? ""),
          (string) ($p["mode"] ?? $p["role"] ?? ""),
          (string) ($p["event_id"] ?? ""),
        ]);
      }
    ')"

    if [[ -n "${PAUSED_INFO}" ]]; then
      P_PID="${PAUSED_INFO%%|||*}"; R="${PAUSED_INFO#*|||}"
      P_TASK="${R%%|||*}"; R="${R#*|||}"
      P_TOPIC="${R%%|||*}"; R="${R#*|||}"
      P_ARG2="${R%%|||*}"; R="${R#*|||}"
      P_ARG3="${R%%|||*}"; P_EVENT="${R#*|||}"

      # Clear paused flag first
      "${PHP_BIN}" -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        $shift = app(App\Services\N8n\ShiftScheduleService::class);
        $shift->clearPausedJob();
        if ($argv[1] !== "") {
          App\Models\Ai\AiEvent::where("id", (int) $argv[1])
            ->where("status", "paused_break")
            ->update(["status" => "running"]);
        }
        app(App\Services\N8n\RealtimeNotificationService::class)->notify(
          "info",
          "shift",
          "▶ Shift Resumed — Continuing Paused Job",
          "Automatically resumed \"" . ($argv[2] ?: "paused job") . "\" from break checkpoint.",
          "/n8n/monitor",
          "Watch Progress"
        );
      ' "${P_EVENT}" "${P_TOPIC}"

      if [[ "${P_PID}" -gt 0 ]] && kill -0 "${P_PID}" 2>/dev/null; then
        # Unfreeze parent worker and child agy CLI process!
        CHILDREN="$(pgrep -P "${P_PID}" 2>/dev/null || true)"
        for C in ${CHILDREN}; do
          kill -CONT "${C}" 2>/dev/null || true
        done
        kill -CONT "${P_PID}" 2>/dev/null || true
        echo "{\"status\":\"resumed_sigcont\",\"pid\":${P_PID},\"topic\":\"${P_TOPIC}\",\"shift\":${SHIFT_JSON}}"
        exit 0
      else
        # Process exited while paused (e.g. reboot) -> re-run the exact same job!
        exec "$0" "${P_TASK}" "${P_TOPIC}" "${P_ARG2}" "${P_ARG3}"
      fi
    fi

    # 2. If a worker is already running right now, wait for it to finish cleanly
    if [[ -n "$(find_worker_pids)" ]]; then
      echo "{\"status\":\"busy_running\",\"reason\":\"An Antigravity worker is currently building — next job starts right after finish\",\"shift\":${SHIFT_JSON}}"
      exit 0
    fi

    # 3. CONTINUOUS PRODUCTION LOOP:
    #    Finish 1 website -> immediately start the next website non-stop until break!
    #    (Writes 1 official Pillar/Support blog each hour in between website builds.)
    NEXT_TASK="$("${PHP_BIN}" -r '
      require "vendor/autoload.php";
      $app = require "bootstrap/app.php";
      $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
      if (!App\Models\Ai\AiSetting::isAutomationEnabled()) { echo "paused"; exit; }
      $nowIct = now("Asia/Phnom_Penh");
      $hourKey = $nowIct->format("Y-m-d-H");
      $lastBlog = App\Models\Ai\AiSetting::getValue("autonomous_blog_last_hour");
      $lastAction = App\Models\Ai\AiSetting::getValue("autonomous_last_task");
      // Interleave 1 hourly blog after a website finishes, otherwise continuously build websites back-to-back!
      if ($lastBlog !== $hourKey && $lastAction === "build-website") {
        App\Models\Ai\AiSetting::setValue("autonomous_last_task", "write-blog", "n8n-autonomous");
        echo "write-blog";
        exit;
      }
      App\Models\Ai\AiSetting::setValue("autonomous_last_task", "build-website", "n8n-autonomous");
      echo "build-website";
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
    echo "{\"status\":\"error\",\"message\":\"Unknown action: ${ACTION}. Use tick|build-website|write-blog|pause|resume|status\"}"
    exit 1
    ;;
esac
