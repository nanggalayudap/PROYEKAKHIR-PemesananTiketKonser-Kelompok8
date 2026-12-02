<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $visible = Order::where('user_id', auth()->id())->whereNull('hidden_by_customer_at');
        $orders = (clone $visible)->with('concert')->withCount('tickets')->latest()->paginate(10);
        $cancelledCount = (clone $visible)->where(fn ($q) => $this->cancelledScope($q))->count();

        return view('customer.orders', compact('orders', 'cancelledCount'));
    }

    public function hide(Order $order)
    {
        $this->ownOrFail($order);

        if (! in_array($order->effectiveStatus(), ['rejected', 'expired'], true)) {
            return back()->with('error', 'Hanya pesanan yang ditolak atau kedaluwarsa yang dapat dihapus dari riwayat.');
        }
        $order->hidden_by_customer_at = now();
        $order->save();

        return redirect()->route('orders.index')->with('success', 'Pesanan dihapus dari riwayat Anda.');
    }

    public function hideCancelled()
    {
        $count = Order::where('user_id', auth()->id())
            ->whereNull('hidden_by_customer_at')
            ->where(fn ($q) => $this->cancelledScope($q))
            ->update(['hidden_by_customer_at' => now()]);

        return redirect()->route('orders.index')->with('success', "{$count} pesanan dihapus dari riwayat Anda.");
    }

    public function show(Order $order)
    {
        $this->ownOrFail($order);
        $order->load(['concert', 'tickets.ticketType']);

        return view('customer.order-show', compact('order'));
    }

    public function payment(Order $order)
    {
        $this->ownOrFail($order);

        if ($order->effectiveStatus() !== 'pending') {
            return redirect()->route('orders.show', $order);
        }

        $order->load(['concert.organizer', 'tickets.ticketType']);

        return view('customer.payment', compact('order'));
    }

    public function uploadProof(Request $request, Order $order)
    {
        $this->ownOrFail($order);

        if ($order->effectiveStatus() !== 'pending') {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Pesanan ini tidak lagi menunggu pembayaran.');
        }

        $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'payment_proof.required' => 'Pilih foto bukti pembayaran terlebih dahulu.',
            'payment_proof.image'    => 'Bukti pembayaran harus berupa gambar.',
            'payment_proof.max'      => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        $order->update([
            'payment_proof' => $path,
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

    private function cancelledScope($query)
    {
        return $query->where('status', 'rejected')
            ->orWhere('status', 'expired')
            ->orWhere(fn ($q) => $q->where('status', 'pending')->where('expires_at', '<=', now()));
    }

    private function ownOrFail(Order $order): void
    {
        abort_unless($order->user_id === auth()->id(), 403);
    }
}
