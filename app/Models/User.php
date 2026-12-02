<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'organizer_id',
        'name',
        'username',
        'email',
        'whatsapp',
        'organization_name',
        'office_address',
        'eo_description',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function scanners(): HasMany
    {
        return $this->hasMany(User::class, 'organizer_id');
    }

    public function scannerAccessCodes(): HasMany
    {
        return $this->hasMany(ScannerAccessCode::class, 'organizer_id');
    }

    public function assignedAccessCodes(): HasMany
    {
        return $this->hasMany(ScannerAccessCode::class, 'scanner_id');
    }

    public function ticketScans(): HasMany
    {
        return $this->hasMany(TicketScan::class, 'scanner_id');
    }

    public function concerts(): HasMany
    {
        return $this->hasMany(Concert::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
