<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const PAYMENT_WINDOW_MINUTES = 60;

    protected $fillable = [
        'user_id',
        'concert_id',
        'order_code',
        'total_price',
        'payment_proof',
        'identity_type',
        'identity_document',
        'privacy_accepted_at',
        'status',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at'          => 'datetime',
            'privacy_accepted_at' => 'datetime',
        ];
    }

    public function effectiveStatus(): string
    {
        if ($this->status === 'pending' && $this->expires_at && $this->expires_at->isPast()) {
            return 'expired';
        }

        return $this->status;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function concert(): BelongsTo
    {
        return $this->belongsTo(Concert::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}