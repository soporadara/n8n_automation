<?php

use Illuminate\Support\Facades\Schedule;

// Daily 19:00 Cambodia (Asia/Phnom_Penh, UTC+7): Auto-create 1 high-quality e-commerce website per day via Antigravity agy CLI
Schedule::call(function () {
    if (! \App\Models\Ai\AiSetting::isAutomationEnabled()) {
        return;
    }
    $today = now('Asia/Phnom_Penh')->toDateString();
    if (\App\Models\Ai\AiSetting::getValue('website_factory_last_date') === $today) {
        return;
    }
    $event = \App\Models\Ai\AiEvent::create([
        'workflow'   => 'digital-website-auto-builder',
        'department' => 'digital',
        'platform'   => 'website',
        'ref_id'     => 'daily-1900-' . $today,
        'status'     => 'running',
        'model'      => 'antigravity-agy-cli',
        'created_at' => now(),
    ]);
    \App\Jobs\BuildWebsiteWithAgyJob::dispatch([], 'scheduler-1900', $event->id);
})
    ->dailyAt('19:00')
    ->timezone('Asia/Phnom_Penh')
    ->name('kiuq-daily-website-factory-1900')
    ->withoutOverlapping();

// Custom Day & Time Content Production Scheduler (Mon-Sun + User-Chosen Time, Asia/Phnom_Penh)
Schedule::call(function () {
    if (! \App\Models\Ai\AiSetting::isAutomationEnabled()) {
        return;
    }
    if (\App\Models\Ai\AiSetting::getValue('content_schedule_enabled', 'true') !== 'true') {
        return;
    }
    $now = now('Asia/Phnom_Penh');
    $days = json_decode((string) (\App\Models\Ai\AiSetting::getValue('content_schedule_days') ?: '["Mon","Wed","Fri"]'), true) ?: ['Mon'];
    $targetTime = \App\Models\Ai\AiSetting::getValue('content_schedule_time', '19:00') ?: '19:00';
    $todayKey = $now->toDateString();

    if (! in_array($now->format('D'), $days, true)) {
        return;
    }
    if ($now->format('H:i') < $targetTime) {
        return;
    }
    if (\App\Models\Ai\AiSetting::getValue('content_schedule_last_date') === $todayKey) {
        return;
    }

    \App\Models\Ai\AiSetting::setValue('content_schedule_last_date', $todayKey, 'scheduler-content');
    \App\Jobs\DispatchN8nWebhookJob::dispatch('smm-calendar', [
        'campaign'  => "Scheduled Content Production ({$todayKey})",
        'models'    => ['TY-100 Mini Excavator', 'Skid Steer', 'Wheel Loader', 'Forklift'],
        'platforms' => ['Facebook', 'Instagram', 'X', 'Tumblr', 'YouTube', 'Pinterest', 'TikTok'],
    ], 'scheduler-content');
    \App\Jobs\DispatchN8nWebhookJob::dispatch('blog-brief', [
        'topic'         => "Scheduled Heavy Equipment SEO Guide ({$todayKey})",
        'website_class' => \App\Models\Ai\AiSetting::getValue('content_schedule_class', 'Class 1') ?: 'Class 1',
        'website'       => 'typhonmachinery.com',
    ], 'scheduler-content');
})
    ->everyFiveMinutes()
    ->timezone('Asia/Phnom_Penh')
    ->name('kiuq-custom-content-schedule')
    ->withoutOverlapping();
