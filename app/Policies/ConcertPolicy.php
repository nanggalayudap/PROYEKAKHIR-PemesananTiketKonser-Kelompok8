<?php

namespace App\Policies;

use App\Models\Concert;
use App\Models\User;

class ConcertPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'organizer']);
    }

    public function view(User $user, Concert $concert): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('organizer') && $concert->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('organizer');
    }

    public function update(User $user, Concert $concert): bool
    {
        return $user->hasRole('organizer') && $concert->user_id === $user->id;
    }

    public function delete(User $user, Concert $concert): bool
    {
        return $user->hasRole('organizer') && $concert->user_id === $user->id;
    }

    public function moderate(User $user, Concert $concert): bool
    {
        return $user->hasRole('admin');
    }

    public function manageTicketTypes(User $user, Concert $concert): bool
    {
        return $user->hasRole('organizer') && $concert->user_id === $user->id;
    }
}
