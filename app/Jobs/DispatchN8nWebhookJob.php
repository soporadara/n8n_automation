<?php

namespace App\Jobs;

use App\Models\Ai\AiAuditLog;
use App\Models\Ai\AiEvent;
use App\Models\Ai\AiSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DispatchN8nWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [10, 30, 90];

    public function __construct(
        public readonly string $webhookPath,
        public readonly array $payload,
        public readonly string $actorId = 'system',
        public readonly ?int $eventId = null
    ) {
    }

    public function handle(): void
    {
        if (! AiSetting::isAutomationEnabled()) {
            $this->markEvent('error', 'AI_AUTOMATION_ENABLED is OFF');
            return;
        }

        $baseUrl = rtrim((string) (AiSetting::getValue('n8n_base_url') ?: config('services.n8n.base_url', 'http://localhost:5678')), '/');
        $secret = (string) config('services.n8n.webhook_secret', '');

        if ($baseUrl === '' || $secret === '') {
            Log::warning('n8n webhook skipped: N8N_BASE_URL or N8N_WEBHOOK_SECRET not configured.', [
                'path' => $this->webhookPath,
            ]);
            $this->markEvent('error', 'Missing N8N_BASE_URL or N8N_WEBHOOK_SECRET');
            return;
        }

        $url = $baseUrl . '/webhook/' . ltrim($this->webhookPath, '/');

        try {
            $response = Http::timeout(20)
                ->withHeaders([
                    'x-webhook-secret' => $secret,
                    'Accept'           => 'application/json',
                ])
                ->post($url, $this->payload);

            if ($response->failed()) {
                Log::warning('n8n webhook dispatch failed', [
                    'url'    => $url,
                    'status' => $response->status(),
                ]);
                $this->markEvent('error', 'HTTP ' . $response->status());
                $response->throw();
            }
        } catch (\Throwable $e) {
            $this->markEvent('error', $e->getMessage());
            throw $e;
        }

        AiAuditLog::record(
            $this->actorId,
            'n8n.webhook.dispatched',
            'webhook',
            $this->webhookPath,
            ['status' => $response->status(), 'event_id' => $this->eventId]
        );
    }

    private function markEvent(string $status, ?string $error = null): void
    {
        if (! $this->eventId) {
            return;
        }
        AiEvent::where('id', $this->eventId)->update([
            'status'    => $status,
            'qc_passed' => $status === 'error' ? false : null,
        ]);
    }
}
