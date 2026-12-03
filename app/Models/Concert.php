<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Concert extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'genre',
        'banner',
        'lineup',
        'description',
        'venue',
        'city',
        'event_date',
        'status',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ticketTypes(): HasMany
    {
        return $this->hasMany(TicketType::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function bannerUrl(): ?string
    {
        if (empty($this->banner)) {
            return null;
        }

        if (Str::startsWith($this->banner, ['data:', 'http://', 'https://'])) {
            return $this->banner;
        }

        return asset('storage/'.$this->banner);
    }
}
