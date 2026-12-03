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
        'terms_and_conditions',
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

    /**
     * @return array<int, string>
     */
    public function termsList(): array
    {
        $custom = trim((string) $this->terms_and_conditions);

        if ($custom !== '') {
            $lines = preg_split('/\r\n|\r|\n/', $custom) ?: [];
            $filtered = array_values(array_filter(array_map('trim', $lines), fn (string $line): bool => $line !== ''));

            if (! empty($filtered)) {
                return $filtered;
            }
        }

        return [
            'E-Ticket bersifat rahasia dan hanya berlaku untuk 1 (satu) kali check-in sesuai nama pemegang tiket.',
            'Pembeli wajib menunjukkan E-Ticket beserta kartu identitas asli (KTP/SIM/Paspor/Kartu Pelajar) yang sesuai saat penukaran atau masuk area acara.',
            'Tiket yang sudah dibeli dan dibayar tidak dapat ditukar, dibatalkan, atau diuangkan kembali (non-refundable), kecuali acara dibatalkan oleh penyelenggara.',
            'Penyelenggara berhak menolak masuk atau mengeluarkan pengunjung yang melanggar ketertiban, membawa barang terlarang, atau menggunakan tiket tidak sah.',
            'Jadwal, susunan artis, dan ketentuan teknis acara dapat berubah sewaktu-waktu sesuai kebijakan penyelenggara.',
        ];
    }
}
