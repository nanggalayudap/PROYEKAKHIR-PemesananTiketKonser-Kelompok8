<?php

namespace App\Policies;

use App\Models\ScannerAccessCode;
use App\Models\User;

class ScannerAccessCodePolicy
{
    public function manage(User $user, ScannerAccessCode $accessCode): bool
    {
        return $user->hasRole('organizer') && $accessCode->organizer_id === $user->id;
    }
}
