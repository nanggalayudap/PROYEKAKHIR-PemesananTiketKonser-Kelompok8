<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'concert_id',
        'order_code',
        'midtrans_order_id',
        'snap_token',
        'payment_type',
        'total_price',
        'payment_proof',
        'identity_card',
        'status',
        'expires_at',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'paid_at' => 'datetime',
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
     * Tandai pesanan pending yang melewati batas 15 menit sebagai expired dan kembalikan kuota tiket.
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

    /**
     * Tandai pesanan lunas secara idempoten (untuk webhook Midtrans / verifikasi).
     */
    public function markAsPaid(?string $paymentType = null): void
    {
        DB::transaction(function () use ($paymentType): void {
            $locked = self::with('tickets')->lockForUpdate()->find($this->id);

            if (! $locked || $locked->status === 'paid') {
                return;
            }

            $locked->update([
                'status' => 'paid',
                'payment_type' => $paymentType ?? $locked->payment_type,
                'paid_at' => $locked->paid_at ?? now(),
            ]);

            $this->status = 'paid';
            $this->payment_type = $locked->payment_type;
            $this->paid_at = $locked->paid_at;
        });
    }

    /**
     * Tandai pesanan expired dan kembalikan kuota tiket secara idempoten.
     */
    public function markAsExpired(): void
    {
        DB::transaction(function (): void {
            $locked = self::with('tickets')->lockForUpdate()->find($this->id);

            if (! $locked || in_array($locked->status, ['expired', 'paid'], true)) {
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

    public function identityCardUrl(): ?string
    {
        if (empty($this->identity_card)) {
            return null;
        }

        if (Str::startsWith($this->identity_card, ['data:', 'http://', 'https://'])) {
            return $this->identity_card;
        }

        return asset('storage/'.$this->identity_card);
    }
}
