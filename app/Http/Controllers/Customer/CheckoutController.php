<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckoutController extends Controller
{
    public function store(Request $request, Concert $concert)
    {
        abort_unless($concert->status === 'published' && $concert->event_date->isFuture(), 404);

        if (! session()->has('privacy_token')) {
            throw ValidationException::withMessages([
                'privacy' => 'Buka dan setujui Kebijakan Privasi terlebih dahulu sebelum memesan tiket.',
            ]);
        }

        $data = $request->validate([
            'ticket_type_id'    => ['required', 'integer'],
            'attendees'         => ['required', 'array', 'min:1'],
            'attendees.*'       => ['required', 'string', 'max:100'],
            'identity_document' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ], [
            'attendees.*.required'       => 'Nama pemegang tiket wajib diisi.',
            'identity_document.required' => 'Unggah foto identitas diri (KTP, KTM, SIM, dll).',
            'identity_document.mimes'    => 'Foto identitas harus berformat JPG, PNG, atau PDF.',
            'identity_document.max'      => 'Ukuran file identitas maksimal 4 MB.',
        ]);

        $names = array_map('trim', $data['attendees']);
        $qty = count($names);
        $identityPath = null;

        try {
            $order = DB::transaction(function () use ($request, $data, $concert, $names, $qty, &$identityPath) {
                $type = TicketType::where('id', $data['ticket_type_id'])
                    ->where('concert_id', $concert->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($qty > $type->max_per_order) {
                    throw ValidationException::withMessages([
                        'attendees' => "Maksimal {$type->max_per_order} tiket per pesanan.",
                    ]);
                }

                if ($qty > $type->quota) {
                    throw ValidationException::withMessages([
                        'attendees' => 'Kuota tiket tidak mencukupi.',
                    ]);
                }

                $type->decrement('quota', $qty);

                $identityPath = $request->file('identity_document')->store('identity-documents', 'local');

                do {
                    $orderCode = 'ORD-' . strtoupper(Str::random(8));
                } while (Order::where('order_code', $orderCode)->exists());

                $order = Order::create([
                    'user_id'             => auth()->id(),
                    'concert_id'          => $concert->id,
                    'order_code'          => $orderCode,
                    'total_price'         => $type->price * $qty,
                    'identity_document'   => $identityPath,
                    'privacy_accepted_at' => Carbon::parse(session('privacy_accepted_at')),
                    'status'              => 'pending',
                    'expires_at'          => now()->addMinutes(Order::PAYMENT_WINDOW_MINUTES),
                ]);

                foreach ($names as $name) {
                    do {
                        $code = 'TIX-' . now()->year . '-' . strtoupper(Str::random(8));
                    } while (Ticket::where('ticket_code', $code)->exists());

                    Ticket::create([
                        'order_id'       => $order->id,
                        'ticket_type_id' => $type->id,
                        'ticket_code'    => $code,
                        'attendee_name'  => $name,
                    ]);
                }

                return $order;
            });
        } catch (Throwable $e) {
            if ($identityPath) {
                Storage::disk('local')->delete($identityPath);
            }

            throw $e;
        }
        session()->forget(['privacy_token', 'privacy_accepted_at']);
        return redirect()->route('orders.payment', $order);
    }
}