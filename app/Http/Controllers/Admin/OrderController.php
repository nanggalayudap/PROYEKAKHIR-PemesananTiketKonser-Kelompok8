<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Order::class);

        $concertId = $request->integer('concert_id') ?: null;

        $daftarPesanan = Order::with(['user', 'concert'])
            ->withCount('tickets')
            ->when($concertId, fn ($query) => $query->where('concert_id', $concertId))
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                        ->orWhereHas('tickets', fn ($t) => $t->where('attendee_name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $daftarKonser = Concert::orderBy('title')->get(['id', 'title']);

        $totalPendapatan = Order::where('status', 'paid')
            ->when($concertId, fn ($q) => $q->where('concert_id', $concertId))
            ->sum('total_price');

        $totalTiketTerjual = Ticket::whereHas('order', function ($q) use ($concertId) {
            $q->where('status', 'paid')
                ->when($concertId, fn ($oq) => $oq->where('concert_id', $concertId));
        })->count();

        $pendapatanPerKonser = Concert::query()
            ->withSum(['orders as paid_revenue' => fn ($q) => $q->where('status', 'paid')], 'total_price')
            ->withCount(['orders as paid_orders_count' => fn ($q) => $q->where('status', 'paid')])
            ->orderByDesc('paid_revenue')
            ->get(['id', 'title']);

        return view('admin.orders.index', compact(
            'daftarPesanan',
            'daftarKonser',
            'concertId',
            'totalPendapatan',
            'totalTiketTerjual',
            'pendapatanPerKonser'
        ));
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);
        $order->load(['user', 'concert', 'tickets.ticketType']);

        return view('admin.orders.show', compact('order'));
    }
}
