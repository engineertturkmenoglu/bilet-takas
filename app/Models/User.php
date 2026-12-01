<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role', // 'user' or 'admin'
        'iban',
        'iban_owner',
        'iban_verified_at',
        'trade_score',
        'banned_at',
        'banned_until',
        'ban_reason',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'banned_at' => 'datetime',
            'banned_until' => 'datetime',
            'password' => 'hashed',
        ];
    }
    /**
     * Get the tickets listed by the user.
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Get the orders placed by the user.
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    /** Alıcı olarak katıldığı konuşmalar */
    public function conversationsAsBuyer()
    {
        return $this->hasMany(Conversation::class, 'buyer_id');
    }

    /** Hesap şu an banlı mı (süreli ban süresi dolmuşsa false) */
    public function isBanned(): bool
    {
        if ($this->banned_at === null) {
            return false;
        }
        if ($this->banned_until === null) {
            return true; // sınırsız ban
        }
        return $this->banned_until->isFuture();
    }

    /** Süresi dolmuş banı temizler (opsiyonel, middleware'de de yapılabilir) */
    public function clearExpiredBan(): void
    {
        if ($this->banned_at && $this->banned_until && $this->banned_until->isPast()) {
            $this->update(['banned_at' => null, 'banned_until' => null, 'ban_reason' => null]);
        }
    }
}
