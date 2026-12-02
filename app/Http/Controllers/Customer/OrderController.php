<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index()
    {
        Order::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->where('expires_at', '<=', now())
            ->get()
            ->each
            ->expireIfPastDue();

        $orders = Order::with('concert')->withCount('tickets')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->ownOrFail($order);
        $order->expireIfPastDue();
        $order->load(['concert', 'tickets.ticketType']);

        return view('customer.order-show', compact('order'));
    }

    public function payment(Order $order)
    {
        $this->ownOrFail($order);
        $order->expireIfPastDue();

        if ($order->effectiveStatus() !== 'pending') {
            return redirect()->route('orders.show', $order);
        }

        $order->load(['concert.organizer', 'tickets.ticketType']);

        return view('customer.payment', compact('order'));
    }

    public function uploadProof(Request $request, Order $order)
    {
        $this->ownOrFail($order);
        $order->expireIfPastDue();

        if ($order->effectiveStatus() !== 'pending') {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Pesanan ini tidak lagi menunggu pembayaran.');
        }

        $request->validate([
            'payment_proof'  => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'identity_card'  => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'privacy_policy' => ['accepted'],
        ], [
            'payment_proof.required'  => 'Pilih foto bukti pembayaran terlebih dahulu.',
            'payment_proof.image'     => 'Bukti pembayaran harus berupa gambar.',
            'payment_proof.max'       => 'Ukuran gambar bukti pembayaran maksimal 2 MB.',
            'identity_card.required'  => 'Foto kartu identitas diri (KTP/SIM/Kartu Pelajar) wajib diunggah.',
            'identity_card.image'     => 'Kartu identitas harus berupa gambar.',
            'identity_card.max'       => 'Ukuran gambar identitas maksimal 2 MB.',
            'privacy_policy.accepted' => 'Anda wajib menyetujui kebenaran data dan Kebijakan Privasi EVENTRA.',
        ]);

        $proofPath = $request->file('payment_proof')->store('payment-proofs', 'public');
        $identityPath = $request->file('identity_card')->store('identities', 'public');

        $order->update([
            'payment_proof' => $proofPath,
            'identity_card' => $identityPath,
            'status'        => 'waiting_verification',
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Bukti pembayaran terkirim. Menunggu verifikasi penyelenggara.');
    }

    public function eticket(Order $order)
    {
        $this->ownOrFail($order);
        abort_unless($order->status === 'paid', 403, 'E-ticket baru tersedia setelah pembayaran disetujui.');

        $order->load(['concert', 'tickets.ticketType']);

        return view('customer.eticket', compact('order'));
    }

    public function destroy(Order $order): RedirectResponse
    {
        $this->ownOrFail($order);
        $order->expireIfPastDue();

        abort_unless(
            $order->effectiveStatus() === 'expired',
            422,
            'Hanya riwayat pesanan yang sudah kedaluwarsa yang dapat dihapus.'
        );

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }
        if ($order->identity_card) {
            Storage::disk('public')->delete($order->identity_card);
        }

        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Riwayat pesanan kedaluwarsa berhasil dihapus.');
    }

    private function ownOrFail(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 403);
    }
}
