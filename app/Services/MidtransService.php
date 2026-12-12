<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Service;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public const QRIS_EXPIRY_MINUTES = 30;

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

    /**
     * @return array{qr_string: ?string, image_url: ?string, expires_at: ?Carbon}
     */
    public function createQrisTransaction(Order $order, Payment $payment): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Midtrans belum dikonfigurasi.');
        }

        $paidStatuses = ['berhasil', 'lunas', 'paid', 'settlement', 'success'];

        if (
            $payment->paid_at !== null
            || in_array(strtolower(trim((string) $payment->status)), $paidStatuses, true)
            || in_array(strtolower(trim((string) $order->payment_status)), $paidStatuses, true)
        ) {
            throw new RuntimeException('Pembayaran sudah berhasil.');
        }

        $inactiveStatuses = ['gagal', 'kedaluwarsa', 'dibatalkan', 'failed', 'expired', 'cancelled'];

        if (
            filled($payment->qris_qr_string)
            && (! $payment->expires_at || $payment->expires_at->isFuture())
            && ! in_array(strtolower(trim((string) $payment->status)), $inactiveStatuses, true)
            && ! in_array(strtolower(trim((string) $order->payment_status)), $inactiveStatuses, true)
        ) {
            return [
                'qr_string' => $payment->qris_qr_string,
                'image_url' => $payment->qris_image_url,
                'expires_at' => $payment->expires_at,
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
            'payment_type' => 'qris',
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
            'qris' => [
                'acquirer' => 'gopay',
            ],
            'custom_expiry' => [
                'order_time' => now('Asia/Jakarta')->format('Y-m-d H:i:s O'),
                'expiry_duration' => self::QRIS_EXPIRY_MINUTES,
                'unit' => 'minute',
            ],
            'custom_field1' => $order->order_code,
        ];

        $response = Http::acceptJson()
            ->withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->timeout(20)
            ->post(rtrim((string) config('services.midtrans.api_base_url'), '/').'/v2/charge', $payload)
            ->throw()
            ->json();

        if (! is_array($response)) {
            throw new RuntimeException('Midtrans tidak mengembalikan data QRIS.');
        }

        $qrString = is_string($response['qr_string'] ?? null) ? $response['qr_string'] : null;
        $actions = collect($response['actions'] ?? [])
            ->filter(fn ($action): bool => is_array($action) && filled($action['url'] ?? null));

        $imageAction = $actions->firstWhere('name', 'generate-qr-code-v2')
            ?? $actions->firstWhere('name', 'generate-qr-code')
            ?? $actions->first();

        $imageUrl = $imageAction['url'] ?? null;

        if (! filled($qrString) && ! filled($imageUrl)) {
            throw new RuntimeException('Midtrans tidak mengembalikan kode QRIS.');
        }

        $expiresAt = now()->addMinutes(self::QRIS_EXPIRY_MINUTES);

        $payment->forceFill([
            'midtrans_order_id' => $midtransOrderId,
            'snap_token' => null,
            'snap_redirect_url' => null,
            'payment_type' => 'qris',
            'qris_qr_string' => $qrString,
            'qris_image_url' => $imageUrl,
            'status' => 'Menunggu Pembayaran',
            'transaction_reference' => null,
            'fraud_status' => null,
            'paid_at' => null,
            'raw_response' => $response,
            'expires_at' => $expiresAt,
        ])->save();

        $order->refresh();

        if (strtolower(trim((string) $order->status)) === 'menunggu pembayaran') {
            $order->forceFill(['payment_status' => 'Menunggu Pembayaran'])->save();
        }

        return [
            'qr_string' => $qrString,
            'image_url' => $imageUrl,
            'expires_at' => $expiresAt,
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
        $signature = $payload['signature_key'] ?? null;

        if (! is_string($signature) || $signature === '') {
            return false;
        }

        $signatureKeys = array_values(array_unique(array_filter([
            (string) config('services.midtrans.signature_secret_key'),
            (string) config('services.midtrans.server_key'),
        ], fn (string $key): bool => $key !== '')));

        foreach ($signatureKeys as $key) {
            $expected = hash('sha512', implode('', [
                (string) ($payload['order_id'] ?? ''),
                (string) ($payload['status_code'] ?? ''),
                (string) ($payload['gross_amount'] ?? ''),
                $key,
            ]));

            if (hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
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

    public function cancelUnpaidTransaction(Payment $payment): bool
    {
        if (! filled($payment->midtrans_order_id)) {
            return true;
        }

        if (! $this->isConfigured()) {
            return false;
        }

        $status = $this->transactionStatus($payment->midtrans_order_id);
        $transactionStatus = strtolower((string) ($status['transaction_status'] ?? ''));

        if (in_array($transactionStatus, ['settlement', 'capture', 'refund', 'partial_refund'], true)) {
            return false;
        }

        if (in_array($transactionStatus, ['expire', 'cancel', 'deny', 'failure'], true)) {
            return true;
        }

        try {
            $response = Http::acceptJson()
                ->withBasicAuth((string) config('services.midtrans.server_key'), '')
                ->timeout(15)
                ->post(
                    rtrim((string) config('services.midtrans.api_base_url'), '/')
                    .'/v2/'.rawurlencode($payment->midtrans_order_id).'/cancel'
                )
                ->json();
        } catch (\Throwable $exception) {
            report($exception);

            return false;
        }

        return is_array($response)
            && in_array((string) ($response['status_code'] ?? ''), ['200', '201'], true);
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
