<?php

use App\Jobs\DispatchN8nWebhookJob;
use App\Models\Ai\AiSetting;
use App\Services\N8n\ShiftScheduleService;
use Illuminate\Support\Facades\Schedule;
use Symfony\Component\Process\Process;

/**
 * KIUQ Continuous 24-Hour Autonomous Shift Schedule (Asia/Phnom_Penh, UTC+7):
 *   - Day Shift:    07:30 -> 19:30 (CONTINUOUS: finish website -> immediately start next website + hourly blogs!)
 *   - 2-Hour Break: 19:30 -> 21:30 (GRACEFUL PAUSE: freezes any unfinished job with SIGSTOP & auto-resumes at 21:30!)
 *   - Night Shift:  21:30 -> 06:00 (CONTINUOUS: resumes paused job first, then builds continuously until 06:00!)
 *   - Morning Rest: 06:00 -> 07:30 (GRACEFUL PAUSE: freezes unfinished job & auto-resumes at 07:30!)
 *   - AI Limit Guard: Immediately auto-stops & fires CRITICAL real-time alert if AI quota/rate limit is hit!
 */

// 1. Master Continuous Shift Loop — checks every 1 minute:
//    - Inside active shift: resumes any break-paused job FIRST, then builds websites back-to-back until break!
//    - Inside break window: gracefully pauses any still-running unfinished job (SIGSTOP) so it continues next shift!
Schedule::call(function () {
    if (! AiSetting::isAutomationEnabled()) {
        return;
    }

    $runner = base_path('scripts/kiuq-autonomous-runner.sh');
    if (is_executable($runner)) {
        $proc = new Process([$runner, 'tick'], base_path());
        $proc->setTimeout(25);
        $proc->run();
    }
})
    ->everyMinute()
    ->timezone('Asia/Phnom_Penh')
    ->name('kiuq-continuous-autonomous-loop')
    ->withoutOverlapping();

// 2. Daily 19:00 Cambodia (30 mins before the 19:30-21:30 2-hour break): 7-Channel Social Hub & Content Calendar
Schedule::call(function () {
    if (! AiSetting::isAutomationEnabled()) {
        return;
    }
    if (AiSetting::getValue('content_schedule_enabled', 'true') !== 'true') {
        return;
    }
    $shift = app(ShiftScheduleService::class)->status();
    if (! ($shift['active'] ?? false)) {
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
