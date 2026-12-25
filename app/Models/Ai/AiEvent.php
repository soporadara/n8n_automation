<?php

namespace App\Models\Ai;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiEvent extends Model
{
    protected $table = 'ai_events';
    public $timestamps = false;

    protected $fillable = [
        'created_at', 'workflow', 'department', 'platform', 'ref_id',
        'category', 'sentiment', 'urgency', 'needs_human',
        'qc_passed', 'qc_issues', 'status', 'model',
        'latency_ms', 'input_tokens', 'output_tokens',
    ];

    protected $casts = [
        'created_at'  => 'datetime',
        'needs_human' => 'boolean',
        'qc_passed'   => 'boolean',
        'qc_issues'   => 'array',
    ];

    public function reviews(): HasMany
    {
        return $this->hasMany(AiReview::class, 'event_id');
    }
}
