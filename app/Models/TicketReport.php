<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketReport extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_RESOLVED_VALID = 'resolved_valid';
    public const STATUS_RESOLVED_INVALID = 'resolved_invalid';

    protected $fillable = ['ticket_id', 'user_id', 'reason', 'status', 'resolved_at', 'resolved_by', 'admin_note'];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resolvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }
}
