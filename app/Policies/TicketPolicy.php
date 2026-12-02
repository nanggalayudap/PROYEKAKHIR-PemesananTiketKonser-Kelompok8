<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function checkIn(User $user, Ticket $ticket): bool
    {
        $concert = $ticket->order?->concert;

        if (! $concert) {
            return false;
        }

        if ($user->hasRole('organizer')) {
            return $concert->user_id === $user->id;
        }

        if ($user->hasRole('scanner')) {
            return (bool) $user->is_active && $concert->user_id === $user->organizer_id;
        }

        return false;
    }
}
