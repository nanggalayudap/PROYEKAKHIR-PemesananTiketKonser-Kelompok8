<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ConcertController extends Controller
{
    public function index(Request $request): View
    {
        $daftarKonser = Concert::with(['user', 'ticketTypes'])
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('admin.concerts.index', compact('daftarKonser'));
    }

    public function show(Request $request, Concert $concert): View
    {
        Gate::authorize('view', $concert);
        $concert->load(['user', 'ticketTypes']);

        $pendapatanKonser = Order::where('concert_id', $concert->id)
            ->where('status', 'paid')
            ->sum('total_price');

        $tiketTerjual = Ticket::whereHas('order', fn ($q) => $q->where('concert_id', $concert->id)->where('status', 'paid'))
            ->count();

        $sudahCheckIn = Ticket::where('is_checked_in', true)
            ->whereHas('order', fn ($q) => $q->where('concert_id', $concert->id)->where('status', 'paid'))
            ->count();

        $daftarPenonton = Ticket::with(['order.user', 'ticketType'])
            ->whereHas('order', function ($q) use ($concert, $request) {
                $q->where('concert_id', $concert->id)
                    ->when($request->filled('order_status'), fn ($oq) => $oq->where('status', $request->string('order_status')));
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->string('search')->toString();
                $q->where(function ($w) use ($search) {
                    $w->where('attendee_name', 'like', "%{$search}%")
                        ->orWhere('ticket_code', 'like', "%{$search}%")
                        ->orWhereHas('order', fn ($o) => $o->where('order_code', 'like', "%{$search}%"));
                });
            })
            ->when($request->input('checkin') === 'yes', fn ($q) => $q->where('is_checked_in', true))
            ->when($request->input('checkin') === 'no', fn ($q) => $q->where('is_checked_in', false))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.concerts.show', compact(
            'concert',
            'pendapatanKonser',
            'tiketTerjual',
            'sudahCheckIn',
            'daftarPenonton'
        ));
    }

    public function updateStatus(Request $request, Concert $concert): RedirectResponse
    {
        Gate::authorize('moderate', $concert);
        $validated = $request->validate([
            'status' => ['required', 'in:draft,published,rejected,closed'],
            'rejection_reason' => ['nullable', 'string', 'max:1000', 'required_if:status,rejected'],
        ], [
            'rejection_reason.required_if' => 'Alasan penolakan wajib diisi jika konser ditolak.',
        ]);

        $concert->update([
            'status' => $validated['status'],
            'rejection_reason' => $validated['status'] === 'rejected' ? $validated['rejection_reason'] : null,
        ]);

        $pesanStatus = match ($validated['status']) {
            'published' => 'Konser disetujui dan resmi tayang di katalog.',
            'rejected' => 'Konser ditolak beserta catatan alasan penolakan.',
            'closed' => 'Konser telah ditutup.',
            default => 'Status konser dikembalikan ke draft.',
        };

        return redirect()->back()->with('success', $pesanStatus);
    }
}
