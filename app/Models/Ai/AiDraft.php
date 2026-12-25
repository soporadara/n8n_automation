<?php

namespace App\Models\Ai;

use App\Models\Card;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiDraft extends Model
{
    protected $table = 'ai_drafts';

    protected $fillable = [
        'draft_type', 'department', 'platform', 'source_type', 'source_ref',
        'card_id', 'ai_event_id', 'author_user_id',
        'customer_name', 'customer_email', 'subject', 'customer_message', 'status',
        'category', 'sentiment', 'urgency', 'needs_human', 'auto_reply_paused', 'reasons',
        'payload', 'draft_content', 'final_content',
        'reviewed_by', 'reviewed_at',
    ];

    protected $casts = [
        'needs_human'       => 'boolean',
        'auto_reply_paused' => 'boolean',
        'payload'           => 'array',
        'reviewed_at'       => 'datetime',
    ];

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class, 'card_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(AiEvent::class, 'ai_event_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(AiReview::class, 'draft_id')->orderByDesc('reviewed_at');
    }
}
