<?php

namespace App\Jobs;

use App\Models\Ai\AiEvent;
use App\Services\N8n\AiWebsiteBuilderService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BuildWebsiteWithAgyJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 360;

    public function __construct(
        public readonly array $options,
        public readonly string $actorId = 'system',
        public readonly ?int $eventId = null
    ) {
    }

    public function handle(AiWebsiteBuilderService $builder): void
    {
        try {
            $opts = array_merge($this->options, [
                'force'    => true,
                'use_agy'  => true,
                'event_id' => $this->eventId,
            ]);
            $builder->buildDailyWebsite($opts, $this->actorId);
        } catch (\Throwable $e) {
            if ($this->eventId) {
                AiEvent::where('id', $this->eventId)->update([
                    'status'    => 'error',
                    'qc_passed' => false,
                ]);
            }
            throw $e;
        }
    }
}
