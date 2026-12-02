<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketScan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CheckInController extends Controller
{
    public function index(): View
    {
        $riwayatCheckIn = Ticket::with(['order.concert', 'ticketType'])
            ->where('is_checked_in', true)
            ->whereHas('order.concert', fn ($query) => $query->where('user_id', Auth::id()))
            ->latest('checked_in_at')
            ->take(15)
            ->get();

        return view('organizer.checkin.index', compact('riwayatCheckIn'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ticket_code' => ['required', 'string'],
        ]);

        $kodeTiket = trim($validated['ticket_code']);
        $organizerId = Auth::id();

        $outcome = DB::transaction(function () use ($kodeTiket, $organizerId): array {
            $ticket = Ticket::with(['order.concert', 'ticketType'])
                ->where('ticket_code', $kodeTiket)
                ->lockForUpdate()
                ->first();

            if (! $ticket) {
                return ['type' => 'error', 'message' => "Kode tiket '{$kodeTiket}' tidak ditemukan."];
            }

            if (Gate::denies('checkIn', $ticket)) {
                return ['type' => 'error', 'message' => 'Tiket ini bukan milik acara yang Anda selenggarakan.'];
            }

            if ($ticket->status === 'cancelled' || $ticket->order->status === 'rejected') {
                return ['type' => 'error', 'message' => 'Tiket ditolak: tiket telah dibatalkan.'];
            }

            if ($ticket->order->status !== 'paid') {
                return ['type' => 'error', 'message' => "Tiket ditolak: status pembayaran masih '{$ticket->order->status}'."];
            }

            if ($ticket->is_checked_in) {
                return ['type' => 'error', 'message' => "GAGAL (Duplikat): Tiket {$ticket->ticket_code} atas nama {$ticket->attendee_name} sudah check-in pada {$ticket->checked_in_at}."];
            }

            $ticket->update([
                'is_checked_in' => true,
                'checked_in_at' => now(),
                'checked_in_by' => $organizerId,
            ]);

            TicketScan::create([
                'organizer_id' => $organizerId,
                'scanner_id' => $organizerId,
                'concert_id' => $ticket->order->concert_id,
                'ticket_id' => $ticket->id,
                'ticket_code' => $ticket->ticket_code,
                'result' => 'valid',
                'message' => 'Check-in manual oleh EO.',
                'scanned_at' => now(),
            ]);

            return [
                'type' => 'success',
                'message' => "CHECK-IN BERHASIL: {$ticket->attendee_name} ({$ticket->ticketType->name} - {$ticket->order->concert->title}).",
            ];
        });

        return redirect()->back()->with($outcome['type'], $outcome['message']);
    }
}
