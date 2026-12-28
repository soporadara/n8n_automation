<?php
declare(strict_types=1);

/**
 * Detached background worker for Antigravity (`agy` CLI) Website Builds.
 * Runs outside the HTTP request cycle so `php artisan serve` NEVER blocks,
 * Live Monitor (/n8n/monitor) streams real-time progress until 100% DONE,
 * AI quota limits auto-stop & alert in real time, and finishing immediately
 * lets the continuous shift loop start the next website!
 */

$jobFile = $argv[1] ?? '';
if ($jobFile === '' || ! is_file($jobFile)) {
    fwrite(STDERR, "Missing job payload file.\n");
    exit(1);
}

$raw = file_get_contents($jobFile);
@unlink($jobFile);
$job = json_decode((string) $raw, true);
if (! is_array($job)) {
    fwrite(STDERR, "Invalid job JSON.\n");
    exit(1);
}

require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Ai\AiEvent;
use App\Services\N8n\AiWebsiteBuilderService;
use App\Services\N8n\RealtimeNotificationService;
use App\Services\N8n\ShiftScheduleService;

$options = is_array($job['options'] ?? null) ? $job['options'] : [];
$actorId = (string) ($job['actor_id'] ?? '1');
$eventId = isset($job['event_id']) ? (int) $job['event_id'] : null;
$notif = app(RealtimeNotificationService::class);
$shift = app(ShiftScheduleService::class);

try {
    $builder = app(AiWebsiteBuilderService::class);
    $options['force'] = true;
    $options['use_agy'] = true;
    if ($eventId) {
        $options['event_id'] = $eventId;
    }

    $res = $builder->buildDailyWebsite($options, $actorId);
    $slug = (string) ($res['slug'] ?? 'web');
    $brand = (string) ($res['brand_name'] ?? $options['brand_name'] ?? $slug);
    $preview = (string) ($res['preview_url'] ?? '');
    $qcFixes = (int) ($res['qc_report']['fixed_count'] ?? 0);
    $qcNote = $qcFixes > 0 ? " · QC Auto-Fixed {$qcFixes} items" : ' · QC 100% Clean';

    $notif->notify(
        'success',
        'website',
        "🌐 Website Ready: {$slug} ({$brand})",
        "Finished building {$slug} ({$brand}){$qcNote}. Continuous shift loop will automatically start the next website.",
        $preview ?: '/n8n/file-manager',
        $preview ? 'Open Live Preview ↗' : 'Open File Manager'
    );

    echo "DONE: {$slug} -> {$preview}\n";
} catch (\Throwable $e) {
    $msg = $e->getMessage();
    fwrite(STDERR, "ERROR: {$msg}\n");
    if ($eventId) {
        AiEvent::where('id', $eventId)->update([
            'status'    => 'error',
            'qc_passed' => false,
            'qc_issues' => [$msg],
        ]);
    }

    $limitReason = $notif->detectAiLimit($msg);
    if ($limitReason) {
        $notif->triggerAiLimitPause($limitReason, 'website-builder');
    } else {
        $notif->notify(
            'warning',
            'website',
            '⚠️ Website Build Stopped',
            mb_substr($msg, 0, 260),
            '/n8n/monitor',
            'Inspect in Monitor'
        );
    }
    exit(1);
} finally {
    $shift->clearActiveJob();
}
