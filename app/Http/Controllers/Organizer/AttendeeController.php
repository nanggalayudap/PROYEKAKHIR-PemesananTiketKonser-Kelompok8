<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AttendeeController extends Controller
{
    public function index(Request $request): View
    {
        $organizerId = Auth::id();
        $concertId = $request->integer('concert_id') ?: null;

        $daftarKonser = Concert::where('user_id', $organizerId)
            ->orderBy('title')
            ->get(['id', 'title']);

        $selectedConcert = $concertId
            ? Concert::where('user_id', $organizerId)->findOrFail($concertId)
            : null;

        $daftarPenonton = Ticket::with(['order.user', 'order.concert', 'ticketType'])
            ->whereHas('order', function ($query) use ($organizerId, $selectedConcert, $request) {
                $query->whereHas('concert', fn ($cq) => $cq->where('user_id', $organizerId))
                    ->when($selectedConcert, fn ($oq) => $oq->where('concert_id', $selectedConcert->id))
                    ->when($request->filled('order_status'), fn ($oq) => $oq->where('status', $request->string('order_status')));
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(function ($w) use ($search) {
                    $w->where('attendee_name', 'like', "%{$search}%")
                        ->orWhere('ticket_code', 'like', "%{$search}%")
                        ->orWhereHas('order', function ($o) use ($search) {
                            $o->where('order_code', 'like', "%{$search}%")
                                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
                        });
                });
            })
            ->when($request->input('checkin') === 'yes', fn ($q) => $q->where('is_checked_in', true))
            ->when($request->input('checkin') === 'no', fn ($q) => $q->where('is_checked_in', false))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalPendapatan = Order::where('status', 'paid')
            ->whereHas('concert', fn ($q) => $q->where('user_id', $organizerId))
            ->when($selectedConcert, fn ($q) => $q->where('concert_id', $selectedConcert->id))
            ->sum('total_price');

        $tiketTerjual = Ticket::whereHas('order', function ($q) use ($organizerId, $selectedConcert) {
            $q->where('status', 'paid')
                ->whereHas('concert', fn ($cq) => $cq->where('user_id', $organizerId))
                ->when($selectedConcert, fn ($oq) => $oq->where('concert_id', $selectedConcert->id));
        })->count();

        $sudahCheckIn = Ticket::where('is_checked_in', true)
            ->whereHas('order', function ($q) use ($organizerId, $selectedConcert) {
                $q->where('status', 'paid')
                    ->whereHas('concert', fn ($cq) => $cq->where('user_id', $organizerId))
                    ->when($selectedConcert, fn ($oq) => $oq->where('concert_id', $selectedConcert->id));
            })->count();

        $pendapatanPerKonser = Concert::where('user_id', $organizerId)
            ->withSum(['orders as paid_revenue' => fn ($q) => $q->where('status', 'paid')], 'total_price')
            ->withCount(['orders as paid_orders_count' => fn ($q) => $q->where('status', 'paid')])
            ->orderByDesc('paid_revenue')
            ->get(['id', 'title']);

        return view('organizer.attendees.index', compact(
            'daftarKonser',
            'selectedConcert',
            'daftarPenonton',
            'totalPendapatan',
            'tiketTerjual',
            'sudahCheckIn',
            'pendapatanPerKonser'
        ));
    }
}
