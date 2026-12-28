<?php

namespace App\Services\N8n;

use App\Models\Ai\AiSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class RealtimeNotificationService
{
    /**
     * Push a real-time alert to the live dashboard notification center (and optional Telegram/Slack on critical).
     */
    public function notify(
        string $severity,
        string $category,
        string $title,
        string $message,
        ?string $actionUrl = null,
        ?string $actionLabel = null,
        array $meta = []
    ): ?int {
        if (! Schema::hasTable('ai_notifications')) {
            return null;
        }

        $severity = in_array($severity, ['info', 'success', 'warning', 'critical'], true) ? $severity : 'info';

        $id = DB::table('ai_notifications')->insertGetId([
            'severity'     => $severity,
            'category'     => substr($category, 0, 32),
            'title'        => mb_substr(trim($title), 0, 180),
            'message'      => mb_substr(trim($message), 0, 1200),
            'action_url'   => $actionUrl,
            'action_label' => $actionLabel,
            'meta'         => empty($meta) ? null : json_encode($meta, JSON_UNESCAPED_SLASHES),
            'is_read'      => false,
            'created_at'   => now('Asia/Phnom_Penh')->toDateTimeString(),
        ]);

        // Keep notification history tidy (latest 200 items)
        $cutoff = DB::table('ai_notifications')->orderByDesc('id')->skip(200)->value('id');
        if ($cutoff) {
            DB::table('ai_notifications')->where('id', '<=', $cutoff)->delete();
        }

        // Optional external webhook alert for critical alerts (AI Quota Limit / Shift Error)
        if ($severity === 'critical') {
            $this->dispatchExternalWebhook($title, $message);
        }

        return $id;
    }

    /**
     * Inspect CLI/API output or exception text for AI quota / rate-limit / billing / capacity errors.
     * Returns a short human-readable reason if an AI limit is detected, or null otherwise.
     */
    public function detectAiLimit(string $text): ?string
    {
        $clean = trim($text);
        if ($clean === '') {
            return null;
        }

        $patterns = [
            '/RESOURCE_EXHAUSTED/i'                      => 'AI API Resource Exhausted (Quota Limit)',
            '/\b429\b|too many requests/i'               => 'HTTP 429 Too Many Requests / Rate Limit Reached',
            '/quota\s*(exceeded|exhausted|limit|reached)/i' => 'AI Daily/Minute Quota Exceeded',
            '/rate[\s_-]*limit/i'                        => 'AI Rate Limit Reached',
            '/insufficient[\s_-]*(quota|credits|balance)/i' => 'AI Insufficient Quota / Credits',
            '/usage\s*limit|credit\s*limit|limit\s*exceeded/i' => 'AI Usage / Plan Limit Exceeded',
            '/billing\s*(required|disabled|limit)/i'     => 'AI Billing Limit Reached',
            '/model\s*overloaded|capacity\s*exhausted|\b503\b.*capacity/i' => 'AI Model Capacity Exhausted (503)',
        ];

        foreach ($patterns as $regex => $label) {
            if (preg_match($regex, $clean)) {
                $snippet = mb_substr(preg_replace('/\s+/', ' ', strip_tags($clean)), 0, 180);
                return "{$label}: {$snippet}";
            }
        }

        return null;
    }

    /**
     * Immediately stop autonomous scheduling when an AI limit is hit and fire a CRITICAL real-time alert.
     */
    public function triggerAiLimitPause(string $reason, string $source = 'agy-worker'): void
    {
        $nowIct = now('Asia/Phnom_Penh')->format('Y-m-d H:i:s');
        AiSetting::setValue('ai_limit_paused', 'true', $source);
        AiSetting::setValue('ai_limit_reason', mb_substr($reason, 0, 400), $source);
        AiSetting::setValue('ai_limit_detected_at', $nowIct, $source);

        $this->notify(
            'critical',
            'ai_limit',
            '🚨 AI Limit Reached — Automation Auto-Stopped',
            "Detected AI quota/rate limit during {$source} at {$nowIct} ICT. All new autonomous website/blog builds are paused to protect your account. Reason: {$reason}",
            '/n8n/monitor',
            'Open Monitor & Resume',
            ['source' => $source, 'detected_at' => $nowIct]
        );
    }

    /**
     * Clear AI limit pause and notify user that autonomous shifts have resumed.
     */
    public function clearAiLimitPause(string $actor = 'user'): void
    {
        AiSetting::setValue('ai_limit_paused', 'false', $actor);
        AiSetting::setValue('ai_limit_reason', '', $actor);

        $this->notify(
            'success',
            'ai_limit',
            '✅ AI Limit Cleared — Autonomous Shift Resumed',
            'Autonomous website & blog production has been re-enabled and will continue immediately during active shift hours.',
            '/n8n/monitor',
            'Watch Live Monitor'
        );
    }

    public function isAiLimitPaused(): bool
    {
        return AiSetting::getValue('ai_limit_paused', 'false') === 'true';
    }

    public function aiLimitInfo(): array
    {
        return [
            'paused'      => $this->isAiLimitPaused(),
            'reason'      => (string) (AiSetting::getValue('ai_limit_reason') ?? ''),
            'detected_at' => (string) (AiSetting::getValue('ai_limit_detected_at') ?? ''),
        ];
    }

    /**
     * Return latest notifications + unread count for live topbar polling.
     */
    public function latest(int $limit = 25, int $sinceId = 0): array
    {
        if (! Schema::hasTable('ai_notifications')) {
            return [
                'unread_count' => 0,
                'latest_id'    => 0,
                'items'        => [],
                'new_items'    => [],
            ];
        }

        $items = DB::table('ai_notifications')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(function ($row) {
                return [
                    'id'           => (int) $row->id,
                    'severity'     => (string) $row->severity,
                    'category'     => (string) $row->category,
                    'title'        => (string) $row->title,
                    'message'      => (string) $row->message,
                    'action_url'   => $row->action_url,
                    'action_label' => $row->action_label,
                    'is_read'      => (bool) $row->is_read,
                    'created_at'   => (string) $row->created_at,
                ];
            })
            ->values()
            ->all();

        $newItems = $sinceId > 0
            ? array_values(array_filter($items, fn ($it) => $it['id'] > $sinceId))
            : [];

        return [
            'unread_count' => (int) DB::table('ai_notifications')->where('is_read', false)->count(),
            'latest_id'    => (int) ($items[0]['id'] ?? 0),
            'items'        => $items,
            'new_items'    => $newItems,
        ];
    }

    public function markAllRead(): int
    {
        if (! Schema::hasTable('ai_notifications')) {
            return 0;
        }
        return DB::table('ai_notifications')->where('is_read', false)->update(['is_read' => true]);
    }

    private function dispatchExternalWebhook(string $title, string $message): void
    {
        try {
            $slackUrl = trim((string) (AiSetting::getValue('alert_slack_webhook') ?: env('SLACK_ALERT_WEBHOOK_URL', '')));
            if ($slackUrl !== '' && str_starts_with($slackUrl, 'http')) {
                Http::timeout(4)->post($slackUrl, ['text' => "*{$title}*\n{$message}"]);
            }

            $tgToken = trim((string) (AiSetting::getValue('alert_telegram_bot_token') ?: env('TELEGRAM_BOT_TOKEN', '')));
            $tgChat = trim((string) (AiSetting::getValue('alert_telegram_chat_id') ?: env('TELEGRAM_CHAT_ID', '')));
            if ($tgToken !== '' && $tgChat !== '') {
                Http::timeout(4)->post("https://api.telegram.org/bot{$tgToken}/sendMessage", [
                    'chat_id' => $tgChat,
                    'text'    => "{$title}\n\n{$message}",
                ]);
            }
        } catch (\Throwable $e) {
            Log::debug('External alert webhook skipped: ' . $e->getMessage());
        }
    }
}
