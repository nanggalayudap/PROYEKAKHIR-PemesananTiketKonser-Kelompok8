<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap as MidtransSnap;
use Midtrans\Transaction as MidtransTransaction;

class MidtransService
{
    public function configure(): void
    {
        MidtransConfig::$serverKey = (string) config('midtrans.server_key');
        MidtransConfig::$isProduction = (bool) config('midtrans.is_production', false);
        MidtransConfig::$isSanitized = (bool) config('midtrans.is_sanitized', true);
        MidtransConfig::$is3ds = (bool) config('midtrans.is_3ds', true);
    }

    /**
     * @return array{snap_token: string, midtrans_order_id: string}
     */
    public function createSnapToken(Order $order): array
    {
        $this->configure();
        $order->load(['concert', 'tickets.ticketType', 'user']);

        $midtransOrderId = $order->order_code.'-'.now()->timestamp;
        $grossAmount = (int) round((float) $order->total_price);

        $itemDetails = $order->tickets
            ->groupBy('ticket_type_id')
            ->map(function ($tickets) {
                $first = $tickets->first();

                return [
                    'id' => 'TT-'.$first->ticket_type_id,
                    'price' => (int) round((float) ($first->ticketType->price ?? 0)),
                    'quantity' => $tickets->count(),
                    'name' => mb_substr($first->ticketType->name ?? 'Tiket Konser', 0, 50),
                ];
            })
            ->values()
            ->all();

        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => $grossAmount,
            ],
            'enabled_payments' => config('midtrans.enabled_payments', [
                'bca_va',
                'bni_va',
                'bri_va',
                'echannel',
                'permata_va',
                'other_va',
                'indomaret',
                'alfamart',
            ]),
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $order->user->name ?? 'Customer',
                'email' => $order->user->email ?? '',
            ],
            'custom_expiry' => [
                'expiry_duration' => (int) config('midtrans.custom_expiry.duration', 15),
                'unit' => (string) config('midtrans.custom_expiry.unit', 'minute'),
            ],
        ];

        $snapToken = MidtransSnap::getSnapToken($params);

        $order->update([
            'midtrans_order_id' => $midtransOrderId,
            'snap_token' => $snapToken,
        ]);

        return [
            'snap_token' => $snapToken,
            'midtrans_order_id' => $midtransOrderId,
        ];
    }

    /**
     * Sinkronisasi status transaksi langsung dari API Midtrans (tanpa menunggu webhook/EO).
     */
    public function syncOrderStatus(Order $order): string
    {
        if ($order->status !== 'pending' || empty($order->midtrans_order_id)) {
            return $order->effectiveStatus();
        }

        if ((string) config('midtrans.server_key') === '') {
            return $order->effectiveStatus();
        }

        try {
            $status = $this->fetchTransactionStatus($order->midtrans_order_id);
        } catch (\Throwable $e) {
            Log::channel('stderr')->warning('Midtrans syncOrderStatus gagal', [
                'order_code' => $order->order_code,
                'midtrans_order_id' => $order->midtrans_order_id,
                'error' => $e->getMessage(),
            ]);

            return $order->effectiveStatus();
        }

        $transactionStatus = (string) ($status->transaction_status ?? '');
        $fraudStatus = isset($status->fraud_status) ? (string) $status->fraud_status : null;
        $paymentType = isset($status->payment_type) ? (string) $status->payment_type : null;

        return $this->applyTransactionStatus($order, $transactionStatus, $fraudStatus, $paymentType);
    }

    /**
     * Sinkronisasi status dari payload callback resmi Snap.js (fallback jika API /v2/status 403 di Sandbox).
     *
     * @param  array<string, mixed>  $snapResult
     */
    public function syncFromSnapCallback(Order $order, array $snapResult): string
    {
        if ($order->status !== 'pending' || empty($order->midtrans_order_id)) {
            return $order->effectiveStatus();
        }

        $callbackOrderId = (string) ($snapResult['order_id'] ?? '');
        $grossAmount = (string) ($snapResult['gross_amount'] ?? '');
        $transactionStatus = (string) ($snapResult['transaction_status'] ?? '');
        $fraudStatus = isset($snapResult['fraud_status']) ? (string) $snapResult['fraud_status'] : null;
        $paymentType = isset($snapResult['payment_type']) ? (string) $snapResult['payment_type'] : null;

        if ($callbackOrderId === '' || $callbackOrderId !== $order->midtrans_order_id) {
            return $order->effectiveStatus();
        }

        if ($grossAmount !== '' && (int) round((float) $grossAmount) !== (int) round((float) $order->total_price)) {
            return $order->effectiveStatus();
        }

        return $this->applyTransactionStatus($order, $transactionStatus, $fraudStatus, $paymentType);
    }

    public function applyTransactionStatus(
        Order $order,
        string $transactionStatus,
        ?string $fraudStatus = null,
        ?string $paymentType = null,
    ): string {
        if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
            $order->markAsPaid($paymentType);

            return 'paid';
        }

        if (in_array($transactionStatus, ['expire', 'cancel', 'deny'], true)) {
            $order->markAsExpired();

            return 'expired';
        }

        return $order->effectiveStatus();
    }

    protected function fetchTransactionStatus(string $midtransOrderId): object
    {
        $this->configure();

        return (object) MidtransTransaction::status($midtransOrderId);
    }
}
