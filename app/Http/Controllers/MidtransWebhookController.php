<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransService $midtrans): JsonResponse
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');
        $transactionStatus = (string) $request->input('transaction_status', '');
        $fraudStatus = (string) $request->input('fraud_status', '');
        $paymentType = $request->input('payment_type');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '' || $transactionStatus === '') {
            return response()->json(['message' => 'Payload notifikasi tidak lengkap.'], 422);
        }

        $serverKey = (string) config('services.midtrans.server_key');
        $expectedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        if (! hash_equals($expectedSignature, $signatureKey)) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $order = Order::where('midtrans_order_id', $orderId)
            ->orWhere('order_code', $orderId)
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if ((int) round((float) $grossAmount) !== (int) round((float) $order->total_price)) {
            return response()->json(['message' => 'Nominal pembayaran tidak sesuai.'], 422);
        }

        $status = $midtrans->applyTransactionStatus(
            $order,
            $transactionStatus,
            $fraudStatus !== '' ? $fraudStatus : null,
            is_string($paymentType) ? $paymentType : null,
        );

        return response()->json([
            'message' => 'OK',
            'status' => $status,
        ]);
    }
}
