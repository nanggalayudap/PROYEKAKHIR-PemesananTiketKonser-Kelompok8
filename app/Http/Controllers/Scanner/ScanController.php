<?php

namespace App\Http\Controllers\Scanner;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketScan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ScanController extends Controller
{
    public function index(): View
    {
        $scanner = Auth::user()->load('organizer');

        $recentScans = TicketScan::with(['concert', 'ticket.ticketType'])
            ->where('scanner_id', $scanner->id)
            ->latest('scanned_at')
            ->take(20)
            ->get();

        return view('scanner.index', compact('scanner', 'recentScans'));
    }

    public function history(): JsonResponse
    {
        $scans = TicketScan::with(['concert', 'ticket.ticketType'])
            ->where('scanner_id', Auth::id())
            ->latest('scanned_at')
            ->take(20)
            ->get()
            ->map(fn (TicketScan $scan): array => [
                'id' => $scan->id,
                'ticket_code' => $scan->ticket_code,
                'concert_title' => $scan->concert->title ?? '-',
                'attendee_name' => $scan->ticket->attendee_name ?? '-',
                'ticket_type' => $scan->ticket->ticketType->name ?? '-',
                'result' => $scan->result,
                'message' => $scan->message,
                'scanned_at' => $scan->scanned_at->format('d M Y, H:i:s'),
            ]);

        return response()->json(['scans' => $scans]);
    }

    public function validateTicket(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ticket_code' => ['required', 'string', 'max:255'],
        ]);

        $scanner = $request->user();
        $ticketCode = trim($validated['ticket_code']);

        $payload = DB::transaction(function () use ($scanner, $ticketCode): array {
            $ticket = Ticket::with(['order.concert', 'ticketType'])
                ->where('ticket_code', $ticketCode)
                ->lockForUpdate()
                ->first();

            if (! $ticket) {
                $message = "Kode tiket '{$ticketCode}' tidak ditemukan atau tidak valid.";
                $this->logScan($scanner->organizer_id, $scanner->id, null, null, $ticketCode, 'invalid', $message);

                return [
                    'http_status' => 404,
                    'status' => 'invalid',
                    'valid' => false,
                    'message' => $message,
                    'ticket' => null,
                ];
            }

            $concert = $ticket->order?->concert;
            $ticketData = $this->formatTicket($ticket);

            if (Gate::forUser($scanner)->denies('checkIn', $ticket)) {
                $message = 'Tiket ini bukan milik event yang menjadi tanggung jawab Event Organizer Anda.';
                $this->logScan($scanner->organizer_id, $scanner->id, $concert?->id, $ticket->id, $ticketCode, 'wrong_event', $message);

                return [
                    'http_status' => 403,
                    'status' => 'wrong_event',
                    'valid' => false,
                    'message' => $message,
                    'ticket' => $ticketData,
                ];
            }

            $orderStatus = $ticket->order->effectiveStatus();
            if ($ticket->status === 'cancelled' || $orderStatus !== 'paid') {
                $message = $ticket->status === 'cancelled' || $orderStatus === 'rejected'
                    ? 'Tiket telah dibatalkan dan tidak dapat digunakan untuk memasuki event.'
                    : "Tiket belum dapat digunakan (status pesanan: {$orderStatus}).";
                $this->logScan($scanner->organizer_id, $scanner->id, $concert->id, $ticket->id, $ticketCode, 'cancelled', $message);

                return [
                    'http_status' => 422,
                    'status' => 'cancelled',
                    'valid' => false,
                    'message' => $message,
                    'ticket' => $ticketData,
                ];
            }

            if ($ticket->is_checked_in) {
                $checkedInAt = $ticket->checked_in_at?->format('d M Y, H:i:s') ?? '-';
                $message = "Tiket sudah pernah dipindai pada {$checkedInAt}.";
                $this->logScan($scanner->organizer_id, $scanner->id, $concert->id, $ticket->id, $ticketCode, 'already_used', $message);

                return [
                    'http_status' => 422,
                    'status' => 'already_used',
                    'valid' => false,
                    'message' => $message,
                    'ticket' => $ticketData,
                ];
            }

            $now = now();
            $ticket->update([
                'is_checked_in' => true,
                'checked_in_at' => $now,
                'checked_in_by' => $scanner->id,
            ]);

            $message = 'Tiket valid! Check-in berhasil.';
            $this->logScan($scanner->organizer_id, $scanner->id, $concert->id, $ticket->id, $ticketCode, 'valid', $message);

            return [
                'http_status' => 200,
                'status' => 'valid',
                'valid' => true,
                'message' => $message,
                'ticket' => $this->formatTicket($ticket->fresh(['order.concert', 'ticketType'])),
            ];
        });

        $httpStatus = $payload['http_status'];
        unset($payload['http_status']);

        return response()->json($payload, $httpStatus);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatTicket(Ticket $ticket): array
    {
        $statusLabel = 'Aktif (Belum Digunakan)';
        if ($ticket->status === 'cancelled' || $ticket->order?->effectiveStatus() === 'rejected') {
            $statusLabel = 'Dibatalkan';
        } elseif ($ticket->is_checked_in) {
            $statusLabel = 'Sudah Digunakan';
        } elseif ($ticket->order?->effectiveStatus() !== 'paid') {
            $statusLabel = 'Belum Lunas (' . ($ticket->order?->effectiveStatus() ?? '-') . ')';
        }

        return [
            'ticket_code' => $ticket->ticket_code,
            'attendee_name' => $ticket->attendee_name,
            'concert_title' => $ticket->order?->concert?->title ?? '-',
            'ticket_type' => $ticket->ticketType?->name ?? '-',
            'status' => $statusLabel,
            'checked_in_at' => $ticket->checked_in_at?->format('d M Y, H:i:s'),
        ];
    }

    private function logScan(
        ?int $organizerId,
        int $scannerId,
        ?int $concertId,
        ?int $ticketId,
        string $ticketCode,
        string $result,
        string $message
    ): void {
        TicketScan::create([
            'organizer_id' => $organizerId,
            'scanner_id' => $scannerId,
            'concert_id' => $concertId,
            'ticket_id' => $ticketId,
            'ticket_code' => $ticketCode,
            'result' => $result,
            'message' => $message,
            'scanned_at' => now(),
        ]);
    }
}
