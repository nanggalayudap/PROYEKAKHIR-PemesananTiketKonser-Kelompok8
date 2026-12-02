<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'concert_id',
        'order_code',
        'total_price',
        'payment_proof',
        'identity_card',
        'status',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    public function effectiveStatus(): string
    {
        if ($this->status === 'pending' && $this->expires_at && $this->expires_at->isPast()) {
            return 'expired';
        }

        return $this->status;
    }

    /**
     * Tandai pesanan pending yang melewati batas 60 menit sebagai expired dan kembalikan kuota tiket.
     */
    public function expireIfPastDue(): void
    {
        if ($this->status !== 'pending' || ! $this->expires_at || ! $this->expires_at->isPast()) {
            return;
        }

        DB::transaction(function (): void {
            $locked = self::with('tickets')->lockForUpdate()->find($this->id);

            if (! $locked || $locked->status !== 'pending') {
                return;
            }

            $locked->tickets->groupBy('ticket_type_id')->each(
                fn ($tickets, $typeId) => TicketType::whereKey($typeId)->increment('quota', $tickets->count())
            );

            $locked->update(['status' => 'expired']);
            $this->status = 'expired';
        });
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
