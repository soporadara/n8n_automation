<?php

namespace App\Models\Ai;

use Illuminate\Database\Eloquent\Model;

class AiReview extends Model
{
    protected $table = 'ai_reviews';
    public $timestamps = false;

    protected $fillable = [
        'event_id', 'draft_id', 'reviewer_id', 'decision', 'reason', 'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];
}
