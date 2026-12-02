<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Ticket extends Model
{
    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket): void {
            if (empty($ticket->ticket_code)) {
                do {
                    $code = 'EVT-' . Str::upper(Str::random(8));
                } while (self::where('ticket_code', $code)->exists());

                $ticket->ticket_code = $code;
            }
        });
    }
    protected $fillable = [
        'order_id',
        'ticket_type_id',
        'ticket_code',
        'attendee_name',
        'status',
        'is_checked_in',
        'checked_in_at',
        'checked_in_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_checked_in' => 'boolean',
            'checked_in_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class);
    }

    public function checkedInBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function scans(): HasMany
    {
        return $this->hasMany(TicketScan::class);
    }
}
