<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = ['ticket_id', 'buyer_id'];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->latest();
    }

    /** Satıcı = biletin sahibi */
    public function getSellerAttribute(): User
    {
        return $this->ticket->user;
    }

    /** Bu konuşmadaki diğer kullanıcı (giriş yapan kullanıcıya göre) */
    public function otherUser(): User
    {
        $user = auth()->user();
        return $user->id === $this->ticket->user_id ? $this->buyer : $this->ticket->user;
    }
}
