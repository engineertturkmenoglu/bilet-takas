<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserReport extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_RESOLVED_VALID = 'resolved_valid';
    public const STATUS_RESOLVED_INVALID = 'resolved_invalid';

    protected $fillable = ['reported_user_id', 'reported_by', 'conversation_id', 'reason', 'status', 'resolved_at', 'resolved_by', 'admin_note'];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function reportedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_user_id');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function resolvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /** Şikayet eden ile edilen arasındaki bir sohbeti bulur (conversation_id yoksa). */
    public function getConversationToShowAttribute(): ?Conversation
    {
        if ($this->conversation_id && $this->relationLoaded('conversation')) {
            return $this->conversation;
        }
        if ($this->conversation_id) {
            return $this->conversation()->first();
        }
        return Conversation::where(function ($q) {
            $q->where('buyer_id', $this->reported_by)
                ->whereHas('ticket', fn ($q2) => $q2->where('user_id', $this->reported_user_id));
        })->orWhere(function ($q) {
            $q->where('buyer_id', $this->reported_user_id)
                ->whereHas('ticket', fn ($q2) => $q2->where('user_id', $this->reported_by));
        })->latest()->first();
    }
}
