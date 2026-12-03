<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

    public function show(Order $order, MidtransService $midtrans)
    {
        Gate::authorize('view', $order);
        $midtrans->syncOrderStatus($order);
        $order->expireIfPastDue();
        $order->load(['concert', 'tickets.ticketType']);

        return view('customer.order-show', compact('order'));
    }

    public function payment(Order $order, MidtransService $midtrans)
    {
        Gate::authorize('pay', $order);
        $midtrans->syncOrderStatus($order);
        $order->expireIfPastDue();

        if ($order->effectiveStatus() !== 'pending') {
            return redirect()->route('orders.show', $order);
        }

        $order->load(['concert.organizer', 'tickets.ticketType']);

        return view('customer.payment', compact('order'));
    }

    public function snapToken(Request $request, Order $order, MidtransService $midtrans): JsonResponse
    {
        Gate::authorize('pay', $order);
        $order->expireIfPastDue();

        if ($order->effectiveStatus() !== 'pending') {
            return response()->json([
                'message' => 'Pesanan ini tidak lagi menunggu pembayaran atau sudah kedaluwarsa.',
            ], 422);
        }

        $request->validate([
            'identity_card' => [$order->identity_card ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'privacy_policy' => ['accepted'],
        ], [
            'identity_card.required' => 'Foto kartu identitas diri (KTP/SIM/Kartu Pelajar) wajib diunggah sebelum membayar.',
            'identity_card.image' => 'Kartu identitas harus berupa gambar.',
            'identity_card.mimes' => 'Format kartu identitas harus JPG atau PNG.',
            'identity_card.max' => 'Ukuran gambar identitas maksimal 2 MB.',
            'privacy_policy.accepted' => 'Anda wajib menyetujui Kebijakan Privasi EVENTRA sebelum melanjutkan pembayaran.',
        ]);

        if ($request->hasFile('identity_card')) {
            $file = $request->file('identity_card');
            $mime = $file->getMimeType() ?: 'image/jpeg';
            $dataUrl = 'data:'.$mime.';base64,'.base64_encode($file->get());

            $order->update([
                'identity_card' => $dataUrl,
            ]);
        }

        if ((string) config('midtrans.server_key') === '') {
            return response()->json([
                'message' => 'Konfigurasi sistem pembayaran belum tersedia.',
            ], 500);
        }

        try {
            $result = $midtrans->createSnapToken($order);
        } catch (\Throwable $e) {
            Log::channel('stderr')->error('Midtrans createSnapToken gagal', [
                'order_code' => $order->order_code,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal memulai sesi pembayaran. Silakan coba lagi.',
            ], 502);
        }

        return response()->json($result);
    }

    public function checkStatus(Request $request, Order $order, MidtransService $midtrans): JsonResponse
    {
        Gate::authorize('pay', $order);

        $validated = $request->validate([
            'snap_result' => ['nullable', 'array'],
            'snap_result.order_id' => ['nullable', 'string', 'max:100'],
            'snap_result.transaction_status' => ['nullable', 'string', 'max:50'],
            'snap_result.status_code' => ['nullable', 'string', 'max:10'],
            'snap_result.gross_amount' => ['nullable', 'string', 'max:30'],
            'snap_result.fraud_status' => ['nullable', 'string', 'max:30'],
            'snap_result.payment_type' => ['nullable', 'string', 'max:50'],
        ]);

        $midtrans->syncOrderStatus($order);

        if ($order->status === 'pending' && ! empty($validated['snap_result'])) {
            $midtrans->syncFromSnapCallback($order, $validated['snap_result']);
        }

        $order->expireIfPastDue();

        $status = $order->effectiveStatus();

        return response()->json([
            'status' => $status,
            'paid' => $status === 'paid',
            'redirect_url' => $status === 'paid'
                ? route('orders.eticket', $order)
                : route('orders.show', $order),
        ]);
    }

    public function eticket(Order $order)
    {
        Gate::authorize('viewEticket', $order);

        $order->load(['concert', 'tickets.ticketType']);

        return view('customer.eticket', compact('order'));
    }

    public function destroy(Order $order): RedirectResponse
    {
        Gate::authorize('delete', $order);
        $order->expireIfPastDue();

        abort_unless(
            $order->effectiveStatus() === 'expired',
            422,
            'Hanya riwayat pesanan yang sudah kedaluwarsa yang dapat dihapus.'
        );

        try {
            if ($order->payment_proof && ! Str::startsWith($order->payment_proof, 'data:')) {
                Storage::disk('public')->delete($order->payment_proof);
            }
            if ($order->identity_card && ! Str::startsWith($order->identity_card, 'data:')) {
                Storage::disk('public')->delete($order->identity_card);
            }
        } catch (\Throwable) {
            // Abaikan error filesystem read-only saat menghapus riwayat.
        }

        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Riwayat pesanan kedaluwarsa berhasil dihapus.');
    }
}
