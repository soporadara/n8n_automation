<?php
declare(strict_types=1);

/**
 * Detached background worker for Antigravity (`agy` CLI) Website Builds.
 * Runs outside the HTTP request cycle so `php artisan serve` NEVER blocks and
 * Live Monitor (/n8n/monitor) streams real-time progress until 100% DONE.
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

$options = is_array($job['options'] ?? null) ? $job['options'] : [];
$actorId = (string) ($job['actor_id'] ?? '1');
$eventId = isset($job['event_id']) ? (int) $job['event_id'] : null;

try {
    $builder = app(AiWebsiteBuilderService::class);
    $options['force'] = true;
    $options['use_agy'] = true;
    if ($eventId) {
        $options['event_id'] = $eventId;
    }

    $res = $builder->buildDailyWebsite($options, $actorId);
    echo "DONE: " . ($res['slug'] ?? 'ok') . " -> " . ($res['preview_url'] ?? '') . "\n";
} catch (\Throwable $e) {
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    if ($eventId) {
        AiEvent::where('id', $eventId)->update([
            'status'    => 'error',
            'qc_passed' => false,
        ]);
    }
    exit(1);
}
