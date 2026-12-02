<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'organizer', 'customer']);
    }

    public function view(User $user, Order $order): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('organizer')) {
            return $order->concert?->user_id === $user->id;
        }

        return $user->hasRole('customer') && $order->user_id === $user->id;
    }

    public function pay(User $user, Order $order): bool
    {
        return $user->hasRole('customer') && $order->user_id === $user->id;
    }

    public function viewEticket(User $user, Order $order): bool
    {
        return $user->hasRole('customer')
            && $order->user_id === $user->id
            && $order->status === 'paid';
    }

    public function delete(User $user, Order $order): bool
    {
        return $user->hasRole('customer') && $order->user_id === $user->id;
    }

    public function verify(User $user, Order $order): bool
    {
        return $user->hasRole('organizer') && $order->concert?->user_id === $user->id;
    }
}
