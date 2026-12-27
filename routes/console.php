<?php

use App\Jobs\BuildWebsiteWithAgyJob;
use App\Jobs\DispatchN8nWebhookJob;
use App\Models\Ai\AiEvent;
use App\Models\Ai\AiSetting;
use App\Services\N8n\ShiftScheduleService;
use Illuminate\Support\Facades\Schedule;
use Symfony\Component\Process\Process;

/**
 * KIUQ Autonomous 24-Hour Shift Schedule (Asia/Phnom_Penh, UTC+7):
 *   - Day Shift:    07:30 -> 19:30 (ACTIVE)
 *   - 2-Hour Stop:  19:30 -> 21:30 (PAUSED / COOLDOWN)
 *   - Night Shift:  21:30 -> 06:00 (ACTIVE)
 *   - Morning Rest: 06:00 -> 07:30 (PAUSED / MAINTENANCE)
 */

// 1. Master Autonomous Terminal & Antigravity (`agy` CLI) Tick — runs every 30 minutes strictly inside active shifts
Schedule::call(function () {
    if (! AiSetting::isAutomationEnabled()) {
        return;
    }
    $shift = app(ShiftScheduleService::class)->status();
    if (! $shift['active']) {
        return;
    }

    $runner = base_path('scripts/kiuq-autonomous-runner.sh');
    if (is_executable($runner)) {
        $proc = new Process([$runner, 'tick'], base_path());
        $proc->setTimeout(25);
        $proc->run();
    }
})
    ->everyThirtyMinutes()
    ->timezone('Asia/Phnom_Penh')
    ->name('kiuq-autonomous-agy-shift-tick')
    ->withoutOverlapping();

// 2. Daily 07:30 AM Cambodia (Shift Start): Auto-create 1 unique website via Antigravity `agy` CLI
Schedule::call(function () {
    if (! AiSetting::isAutomationEnabled()) {
        return;
    }
    if (! app(ShiftScheduleService::class)->isWithinWorkingShift()) {
        return;
    }
    $today = now('Asia/Phnom_Penh')->toDateString();
    if (AiSetting::getValue('website_factory_last_date') === $today) {
        return;
    }
    $event = AiEvent::create([
        'workflow'   => 'digital-website-auto-builder',
        'department' => 'digital',
        'platform'   => 'website',
        'ref_id'     => 'daily-0730-' . $today,
        'status'     => 'running',
        'model'      => 'antigravity-agy-cli',
        'created_at' => now(),
    ]);
    BuildWebsiteWithAgyJob::dispatch([], 'scheduler-0730', $event->id);
})
    ->dailyAt('07:30')
    ->timezone('Asia/Phnom_Penh')
    ->name('kiuq-daily-website-factory-0730')
    ->withoutOverlapping();

// 3. Daily 19:00 Cambodia (30 mins before the 19:30-21:30 2-hour break): 7-Channel Social Hub & Content Calendar
Schedule::call(function () {
    if (! AiSetting::isAutomationEnabled()) {
        return;
    }
    if (AiSetting::getValue('content_schedule_enabled', 'true') !== 'true') {
        return;
    }
    if (! app(ShiftScheduleService::class)->isWithinWorkingShift()) {
        return;
    }
    $now = now('Asia/Phnom_Penh');
    $todayKey = $now->toDateString();
    if (AiSetting::getValue('content_schedule_last_date') === $todayKey) {
        return;
    }

    AiSetting::setValue('content_schedule_last_date', $todayKey, 'scheduler-1900');
    DispatchN8nWebhookJob::dispatch('smm-calendar', [
        'campaign'  => "Daily 19:00 ICT Social Hub ({$todayKey})",
        'models'    => ['TYPHON TERROR XVII PRO', 'TYPHON STOMP V900', 'TYPHON KUVUO 4.0', 'TYPHON ThunderDump LIFT'],
        'platforms' => ['Facebook', 'Instagram', 'X', 'Tumblr', 'YouTube', 'Pinterest', 'TikTok'],
    ], 'scheduler-1900');
})
    ->dailyAt('19:00')
    ->timezone('Asia/Phnom_Penh')
    ->name('kiuq-daily-social-hub-1900')
    ->withoutOverlapping();
