<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class OrderService
{
    private const PAID_STATUSES = ['lunas', 'paid', 'settlement', 'success', 'berhasil'];

    private const INACTIVE_PAYMENT_STATUSES = ['gagal', 'kedaluwarsa', 'dibatalkan', 'failed', 'expired', 'cancelled'];

    public function canProcess(Order $order): bool
    {
        return $this->isCashOnDelivery($order) || $this->orderIsPaid($order);
    }

    public function canDeleteUnpaid(Order $order): bool
    {
        $status = strtolower(trim((string) $order->status));
        $isWaitingPayment = $status === 'menunggu pembayaran';
        $isUnconfirmedCashOnDelivery = $this->isCashOnDelivery($order) && $status === 'menunggu konfirmasi';

        if (! $isWaitingPayment && ! $isUnconfirmedCashOnDelivery) {
            return false;
        }

        if ($this->orderIsPaid($order)) {
            return false;
        }

        return $this->payments($order)
            ->doesntContain(fn (Payment $payment): bool => $this->paymentIsPaid($payment));
    }

    public function deleteUnpaid(Order $order, MidtransService $midtrans): bool
    {
        if (! $this->canDeleteUnpaid($order)) {
            return false;
        }

        $payments = $this->payments($order);
        $isCashOnDelivery = $this->isCashOnDelivery($order);

        foreach ($payments as $payment) {
            if ($this->paymentIsPaid($payment)) {
                return false;
            }

            if ($isCashOnDelivery) {
                continue;
            }

            if (in_array(strtolower((string) $payment->status), self::INACTIVE_PAYMENT_STATUSES, true)) {
                continue;
            }

            if (! $midtrans->cancelUnpaidTransaction($payment)) {
                return false;
            }
        }

        DB::transaction(function () use ($order): void {
            $order->statusHistories()->withoutGlobalScope('tenant')->delete();
            $order->payments()->withoutGlobalScope('tenant')->delete();
            $order->complaints()->withoutGlobalScope('tenant')->delete();
            $order->delete();
        });

        return true;
    }

    private function payments(Order $order)
    {
        if ($order->relationLoaded('payments')) {
            return $order->payments;
        }

        return $order->payments()
            ->withoutGlobalScope('tenant')
            ->get();
    }

    private function orderIsPaid(Order $order): bool
    {
        return in_array(strtolower(trim((string) $order->payment_status)), self::PAID_STATUSES, true);
    }

    private function isCashOnDelivery(Order $order): bool
    {
        return str_contains(strtoupper((string) $order->payment_method), 'COD');
    }

    private function paymentIsPaid(Payment $payment): bool
    {
        return $payment->paid_at !== null
            || in_array(strtolower(trim((string) $payment->status)), self::PAID_STATUSES, true);
    }
}
