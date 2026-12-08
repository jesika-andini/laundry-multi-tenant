<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public function isConfigured(): bool
    {
        return (bool) config('services.midtrans.enabled')
            && filled(config('services.midtrans.server_key'));
    }

    public function clientKey(): ?string
    {
        return config('services.midtrans.client_key');
    }

    /**
     * @return array{token: ?string, redirect_url: ?string}
     */
    public function createSnapTransaction(Order $order, Payment $payment): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Midtrans belum dikonfigurasi.');
        }

        if (
            filled($payment->snap_redirect_url)
            && (! $payment->expires_at || $payment->expires_at->isFuture())
        ) {
            return [
                'token' => $payment->snap_token,
                'redirect_url' => $payment->snap_redirect_url,
            ];
        }

        $service = $order->service()->withoutGlobalScope('tenant')->first();
        $customer = $order->customer;
        $grossAmount = (int) round((float) $order->total_price);
        $midtransOrderId = Str::limit(
            $order->order_code.'-'.$payment->id.'-'.now()->format('ymdHis').Str::lower(Str::random(4)),
            50,
            '',
        );

        $payload = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => [[
                'id' => (string) ($order->service_id ?: 'laundry'),
                'price' => $grossAmount,
                'quantity' => 1,
                'name' => Str::limit(($service?->name ?? 'Layanan Laundry').' '.$this->weightLabel($order, $service), 50, ''),
            ]],
            'customer_details' => array_filter([
                'first_name' => Str::limit($customer?->name ?? 'Pelanggan', 50, ''),
                'email' => $customer?->email,
                'phone' => $customer?->phone,
            ]),
            'enabled_payments' => ['other_qris'],
            'callbacks' => [
                'finish' => route('payments.midtrans.finish', ['order' => $order->id]),
            ],
            'expiry' => [
                'unit' => 'hours',
                'duration' => 24,
            ],
            'custom_field1' => $order->order_code,
        ];

        $response = Http::acceptJson()
            ->withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->timeout(20)
            ->post(rtrim((string) config('services.midtrans.snap_base_url'), '/').'/snap/v1/transactions', $payload)
            ->throw()
            ->json();

        if (! is_array($response) || empty($response['redirect_url'])) {
            throw new RuntimeException('Midtrans tidak mengembalikan tautan pembayaran.');
        }

        $payment->forceFill([
            'midtrans_order_id' => $midtransOrderId,
            'snap_token' => $response['token'] ?? null,
            'snap_redirect_url' => $response['redirect_url'],
            'payment_type' => 'qris',
            'raw_response' => $response,
            'expires_at' => now()->addHours(24),
        ])->save();

        return [
            'token' => $response['token'] ?? null,
            'redirect_url' => $response['redirect_url'],
        ];
    }

    public function findPayment(string $midtransOrderId): ?Payment
    {
        return Payment::query()
            ->withoutGlobalScope('tenant')
            ->where('midtrans_order_id', $midtransOrderId)
            ->first();
    }

    public function verifySignature(array $payload): bool
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $signature = $payload['signature_key'] ?? null;

        if ($serverKey === '' || ! is_string($signature) || $signature === '') {
            return false;
        }

        $expected = hash('sha512', implode('', [
            (string) ($payload['order_id'] ?? ''),
            (string) ($payload['status_code'] ?? ''),
            (string) ($payload['gross_amount'] ?? ''),
            $serverKey,
        ]));

        return hash_equals($expected, $signature);
    }

    public function applyNotification(Payment $payment, array $payload): void
    {
        $status = $this->mapTransactionStatus(
            (string) ($payload['transaction_status'] ?? ''),
            (string) ($payload['fraud_status'] ?? ''),
        );

        if ($payment->status === 'Berhasil' && $status !== 'Berhasil') {
            return;
        }

        DB::transaction(function () use ($payment, $payload, $status): void {
            $payment->forceFill([
                'status' => $status,
                'transaction_reference' => $payload['transaction_id'] ?? $payment->transaction_reference,
                'payment_type' => $payload['payment_type'] ?? $payment->payment_type,
                'fraud_status' => $payload['fraud_status'] ?? $payment->fraud_status,
                'raw_response' => $payload,
                'paid_at' => $status === 'Berhasil' ? ($payment->paid_at ?? now()) : $payment->paid_at,
            ])->save();

            $order = $payment->order()->withoutGlobalScope('tenant')->first();

            if (! $order) {
                return;
            }

            $order->forceFill([
                'payment_status' => match ($status) {
                    'Berhasil' => 'Lunas',
                    'Gagal' => 'Gagal',
                    'Kedaluwarsa' => 'Kedaluwarsa',
                    'Dibatalkan' => 'Dibatalkan',
                    default => 'Menunggu Pembayaran',
                },
            ])->save();

            if ($status !== 'Berhasil' || $order->status !== 'Menunggu Pembayaran') {
                return;
            }

            $order->forceFill(['status' => 'Menunggu Konfirmasi'])->save();

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'Menunggu Konfirmasi',
                'note' => 'Pembayaran QRIS berhasil diterima.',
                'changed_by' => $order->customer_id,
            ]);
        });
    }

    public function syncPaymentStatus(Payment $payment): bool
    {
        if (! $this->isConfigured() || ! filled($payment->midtrans_order_id)) {
            return false;
        }

        $payload = $this->transactionStatus($payment->midtrans_order_id);

        if (! $payload) {
            return false;
        }

        $this->applyNotification($payment, $payload);

        return true;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function transactionStatus(string $midtransOrderId): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        try {
            $response = Http::acceptJson()
                ->withBasicAuth((string) config('services.midtrans.server_key'), '')
                ->timeout(15)
                ->get(
                    rtrim((string) config('services.midtrans.api_base_url'), '/')
                    .'/v2/'.rawurlencode($midtransOrderId).'/status'
                )
                ->throw()
                ->json();
        } catch (\Throwable $exception) {
            report($exception);

            return null;
        }

        return is_array($response) ? $response : null;
    }

    private function mapTransactionStatus(string $transactionStatus, string $fraudStatus): string
    {
        return match (strtolower($transactionStatus)) {
            'capture', 'settlement' => strtolower($fraudStatus) === 'challenge'
                ? 'Menunggu Pembayaran'
                : 'Berhasil',
            'deny', 'failure' => 'Gagal',
            'cancel' => 'Dibatalkan',
            'expire' => 'Kedaluwarsa',
            default => 'Menunggu Pembayaran',
        };
    }

    private function weightLabel(Order $order, ?Service $service): string
    {
        $weight = rtrim(rtrim(number_format((float) $order->weight, 2, ',', '.'), '0'), ',');

        return $weight.' '.($service?->unit ? strtolower($service->unit) : 'item');
    }
}
