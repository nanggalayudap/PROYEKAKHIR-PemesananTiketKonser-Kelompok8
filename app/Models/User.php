<?php

namespace App\Models;

use App\Support\PhoneNumber;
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
        'identity_type',
        'identity_number',
        'organization_name',
        'office_address',
        'eo_description',
        'password',
        'is_active',
        'eo_status',
        'eo_rejection_reason',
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

    public function isProfileComplete(): bool
    {
        return filled($this->name)
            && filled($this->email)
            && filled($this->whatsapp)
            && PhoneNumber::isValid($this->whatsapp)
            && filled($this->identity_type)
            && filled($this->identity_number);
    }

    public function isOrganizerProfileComplete(): bool
    {
        return filled($this->name)
            && filled($this->email)
            && filled($this->whatsapp)
            && PhoneNumber::isValid($this->whatsapp)
            && filled($this->organization_name)
            && filled($this->office_address)
            && filled($this->eo_description);
    }

    public function isApprovedOrganizer(): bool
    {
        if (! $this->hasRole('organizer')) {
            return false;
        }

        return ($this->eo_status ?? 'approved') === 'approved';
    }

    public function isPendingOrganizer(): bool
    {
        return $this->hasRole('organizer') && $this->eo_status === 'pending';
    }

    public function isRejectedOrganizer(): bool
    {
        return $this->hasRole('organizer') && $this->eo_status === 'rejected';
    }
}
