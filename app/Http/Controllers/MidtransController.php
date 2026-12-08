<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    public function notification(Request $request, MidtransService $midtrans): JsonResponse
    {
        $payload = $request->json()->all();

        if (! $midtrans->verifySignature($payload)) {
            return response()->json(['status' => 'error', 'message' => 'Signature tidak valid.'], 403);
        }

        $payment = $midtrans->findPayment((string) ($payload['order_id'] ?? ''));

        if (! $payment) {
            return response()->json(['status' => 'error', 'message' => 'Pembayaran tidak ditemukan.'], 404);
        }

        if (abs((float) ($payload['gross_amount'] ?? 0) - (float) $payment->amount) > 0.01) {
            return response()->json(['status' => 'error', 'message' => 'Nominal tidak sesuai.'], 422);
        }

        $midtrans->applyNotification($payment, $payload);

        return response()->json(['status' => 'ok']);
    }

    public function finish(Request $request, int $order, MidtransService $midtrans): RedirectResponse
    {
        $orderModel = Order::query()
            ->withoutGlobalScope('tenant')
            ->where('customer_id', $request->user()->id)
            ->findOrFail($order);

        $payment = Payment::query()
            ->withoutGlobalScope('tenant')
            ->where('order_id', $orderModel->id)
            ->whereNotNull('midtrans_order_id')
            ->latest('id')
            ->first();

        $synced = $payment ? $midtrans->syncPaymentStatus($payment) : false;

        return redirect()
            ->route('customer.orders.show', $orderModel->id)
            ->with(
                'payment_message',
                $synced ? 'Status pembayaran telah diperbarui.' : 'Kembali ke detail pesanan.',
            );
    }
}
