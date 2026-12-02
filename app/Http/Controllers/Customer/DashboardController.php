<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Ticket;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Tandai pesanan pending yang melewati 60 menit sebagai expired dan kembalikan kuota
        Order::where('user_id', $user->id)
            ->where('status', 'pending')
            ->where('expires_at', '<=', now())
            ->get()
            ->each
            ->expireIfPastDue();

        $pendingOrders = $user->orders()
            ->with('concert')
            ->withCount('tickets')
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->latest()
            ->get();

        $stats = [
            'tickets' => Ticket::whereHas('order', fn ($q) => $q->where('user_id', $user->id)->where('status', 'paid'))->count(),
            'pending' => $pendingOrders->count(),
            'waiting' => $user->orders()->where('status', 'waiting_verification')->count(),
        ];

        $tickets = Ticket::with(['ticketType', 'order.concert'])
            ->whereHas('order', fn ($q) => $q->where('user_id', $user->id)->where('status', 'paid'))
            ->latest()
            ->paginate(12);

        $recentOrders = $user->orders()->with('concert')->withCount('tickets')->latest()->take(5)->get();

        return view('customer.dashboard', compact('stats', 'pendingOrders', 'tickets', 'recentOrders'));
    }
}
