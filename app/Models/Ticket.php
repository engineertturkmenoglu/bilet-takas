<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'price',
        'location',
        'city',
        'image',
        'event_date',
        'status',
        'sold_to_user_id',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'price' => 'decimal:2',
    ];

    public const STATUS_AVAILABLE = 'available';
    public const STATUS_SOLD = 'sold';
    public const STATUS_EXPIRED = 'expired';

    /**
     * Satışta görünen biletler: available, satılmamış, etkinlik tarihi bugün veya sonrası.
     */
    public function scopeAvailableForSale($query)
    {
        return $query->where('status', self::STATUS_AVAILABLE)
            ->whereNull('sold_to_user_id')
            ->whereDate('event_date', '>=', now()->toDateString());
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function order()
    {
        return $this->hasOne(Order::class)->latestOfMany();
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }

    public function soldTo()
    {
        return $this->belongsTo(User::class, 'sold_to_user_id');
    }

    public function reports()
    {
        return $this->hasMany(TicketReport::class);
    }
}
