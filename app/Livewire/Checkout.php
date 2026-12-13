<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Tenant;
use App\Services\MidtransService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.customer')]
#[Title('Buat Pesanan & Checkout — LaundryHub')]
class Checkout extends Component
{
    public int $tenantId;

    public int $serviceId = 0;

    public float $weight = 1.0;

    public string $notes = '';

    public string $paymentMethod = 'qris';

    public string $draftCode = '';

    public bool $placed = false;

    public string $orderCode = '';

    public int $orderId = 0;

    public int $paymentId = 0;

    public float $placedTotal = 0.0;

    public bool $showQrisModal = false;

    public string $paymentNotice = '';

    public function mount(Tenant $tenant): void
    {
        abort_unless($tenant->status === 'Aktif', 404);

        $this->tenantId = $tenant->id;
        $this->paymentMethod = app(MidtransService::class)->isConfigured() ? 'qris' : 'cod';

        $services = $this->services();

        abort_if($services->isEmpty(), 404, 'Layanan belum tersedia untuk mitra ini.');

        $requestedService = (int) request()->integer('service');
        $service = $services->firstWhere('id', $requestedService) ?? $services->first();

        $this->serviceId = $service->id;
        $this->weight = max($this->weight, $this->minimumWeight());

        $this->draftCode = 'TRX-'.str_pad(
            (string) (Order::query()->withoutGlobalScope('tenant')->count() + 1),
            3,
            '0',
            STR_PAD_LEFT,
        );
    }

    public function updatedServiceId(): void
    {
        $this->weight = max($this->weight, $this->minimumWeight());
    }

    public function incrementWeight(): void
    {
        $this->weight = min(200, $this->weight + 1);
    }

    public function decrementWeight(): void
    {
        $this->weight = max($this->minimumWeight(), $this->weight - 1);
    }

    public function placeOrder()
    {
        if (! Auth::check()) {
            return $this->redirect(route('customer.login'), navigate: true);
        }

        $service = $this->services()->firstWhere('id', $this->serviceId);

        if (! $service) {
            $this->addError('serviceId', 'Layanan yang dipilih tidak tersedia.');

            return null;
        }

        $minimum = $this->minimumWeightFor($service->unit);

        $this->validate([
            'serviceId' => [
                'required',
                Rule::exists('services', 'id')->where(
                    fn ($query) => $query->where('tenant_id', $this->tenantId)->where('status', 'Aktif'),
                ),
            ],
            'weight' => ['required', 'numeric', 'min:'.$minimum, 'max:200'],
            'paymentMethod' => ['required', Rule::in(array_keys($this->paymentOptions()))],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'weight.min' => 'Berat minimal '.$minimum.' '.$this->unitLabel($service->unit).'.',
            'weight.max' => 'Berat maksimal 200 kg/item per pesanan.',
            'paymentMethod.required' => 'Pilih metode pembayaran.',
        ], [
            'serviceId' => 'layanan',
            'paymentMethod' => 'metode pembayaran',
        ]);

        $subtotal = round((float) $service->price * $this->weight, 2);
        $platformFee = $this->platformFee();
        $total = max(0, $subtotal);

        $orderCode = $this->generateOrderCode();
        $isCod = $this->paymentMethod === 'cod';
        $initialStatus = $isCod ? 'Menunggu Konfirmasi' : 'Menunggu Pembayaran';
        $initialNote = $isCod
            ? 'Pesanan COD dibuat dan menunggu konfirmasi mitra.'
            : 'Pesanan dibuat melalui checkout pelanggan.';

        try {
            DB::transaction(function () use ($service, $total, $platformFee, $orderCode, $initialStatus, $initialNote): void {
                $order = Order::create([
                    'tenant_id' => $this->tenantId,
                    'customer_id' => Auth::id(),
                    'service_id' => $service->id,
                    'order_code' => $orderCode,
                    'weight' => $this->weight,
                    'total_price' => $total,
                    'status' => $initialStatus,
                    'customer_note' => $this->notes !== '' ? $this->notes : null,
                    'payment_method' => $this->paymentLabel($this->paymentMethod),
                    'payment_status' => 'Menunggu Pembayaran',
                    'pickup_type' => 'dropoff',
                    'address' => null,
                    'pickup_at' => null,
                    'courier' => null,
                    'delivery_fee' => 0,
                    'discount' => 0,
                    'platform_fee' => $platformFee,
                    'voucher_code' => null,
                ]);

                $this->orderId = $order->id;

                $payment = Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => $this->paymentLabel($this->paymentMethod),
                    'amount' => $total,
                    'status' => 'Menunggu Pembayaran',
                ]);

                $this->paymentId = $payment->id;

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => $initialStatus,
                    'note' => $initialNote,
                    'changed_by' => Auth::id(),
                ]);
            });
        } catch (\Throwable $exception) {
            report($exception);

            $this->addError('checkout', 'Pesanan gagal dibuat. Silakan coba lagi.');

            return null;
        }

        $this->orderCode = $orderCode;
        $this->placedTotal = $total;
        $this->placed = true;

        if ($this->paymentMethod === 'qris') {
            $this->prepareQrisPayment();
        } else {
            $this->paymentNotice = 'Pesanan COD berhasil dibuat. Menunggu konfirmasi mitra, lalu bayar tunai saat drop off di outlet.';
        }

        $this->dispatch('order-placed', code: $orderCode);

        return null;
    }

    private function prepareQrisPayment(): void
    {
        $order = Order::query()->withoutGlobalScope('tenant')->find($this->orderId);
        $payment = Payment::query()->withoutGlobalScope('tenant')->find($this->paymentId);

        if (! $order || ! $payment) {
            return;
        }

        try {
            app(MidtransService::class)->createQrisTransaction($order, $payment);
            $this->showQrisModal = true;
            $this->paymentNotice = 'Pesanan berhasil dibuat. Silakan scan QRIS untuk menyelesaikan pembayaran.';
        } catch (\Throwable $exception) {
            report($exception);

            $this->paymentNotice = 'Pesanan sudah tersimpan, tetapi kode pembayaran QRIS gagal dibuat. Silakan coba lagi dari halaman detail pesanan atau hubungi mitra.';
        }
    }

    public function openQrisModal(): void
    {
        $this->showQrisModal = true;
    }

    public function closeQrisModal(): void
    {
        $this->showQrisModal = false;
    }

    public function refreshQrisStatus(): void
    {
        $payment = Payment::query()->withoutGlobalScope('tenant')->find($this->paymentId);

        if (! $payment) {
            return;
        }

        $synced = app(MidtransService::class)->syncPaymentStatus($payment);
        $payment->refresh();

        if ($payment->status === 'Berhasil') {
            $this->paymentNotice = 'Pembayaran QRIS berhasil. Pesanan menunggu konfirmasi mitra.';

            return;
        }

        $this->paymentNotice = $synced
            ? 'Status pembayaran diperbarui: '.$payment->status.'.'
            : 'Status pembayaran belum berubah. Coba lagi beberapa saat.';
    }

    public function services(): Collection
    {
        return Service::query()
            ->withoutGlobalScope('tenant')
            ->where('tenant_id', $this->tenantId)
            ->where('status', 'Aktif')
            ->orderBy('price')
            ->get();
    }

    public function selectedService(): ?Service
    {
        return $this->services()->firstWhere('id', $this->serviceId);
    }

    public function subtotal(): float
    {
        $service = $this->selectedService();

        return $service ? round((float) $service->price * $this->weight, 2) : 0.0;
    }

    public function platformFee(): float
    {
        return Order::PLATFORM_FEE;
    }

    public function total(): float
    {
        return max(0, $this->subtotal());
    }

    public function minimumWeight(): float
    {
        $service = $this->selectedService();

        return $service ? $this->minimumWeightFor($service->unit) : 1.0;
    }

    /**
     * @return array<string, string>
     */
    public function paymentOptions(): array
    {
        return [
            'qris' => 'QRIS',
            'cod' => 'COD',
        ];
    }

    public function paymentLabel(string $method): string
    {
        return $this->paymentOptions()[$method] ?? 'QRIS';
    }

    public function tenant(): ?Tenant
    {
        return Tenant::query()->find($this->tenantId);
    }

    public function render()
    {
        $tenant = $this->tenant();

        abort_unless($tenant && $tenant->status === 'Aktif', 404);

        $payment = $this->paymentId
            ? Payment::query()->withoutGlobalScope('tenant')->find($this->paymentId)
            : null;

        $order = $this->orderId
            ? Order::query()->withoutGlobalScope('tenant')->find($this->orderId)
            : null;

        return view('livewire.checkout', [
            'tenant' => $tenant,
            'services' => $this->services(),
            'selectedService' => $this->selectedService(),
            'midtransReady' => app(MidtransService::class)->isConfigured(),
            'qrisQrString' => $payment?->qris_qr_string,
            'qrisImageUrl' => $payment?->qris_image_url,
            'qrisStatus' => $payment?->status ?? 'Menunggu Pembayaran',
            'qrisExpiresAt' => $payment?->expires_at,
            'qrisPaid' => $payment?->status === 'Berhasil',
            'orderStatus' => $order?->status ?? 'Menunggu Pembayaran',
            'expiryMinutes' => MidtransService::QRIS_EXPIRY_MINUTES,
        ]);
    }

    protected function minimumWeightFor(string $unit): float
    {
        return 1.0;
    }

    protected function unitLabel(string $unit): string
    {
        return strtolower($unit) === 'kg' ? 'kg' : 'item';
    }

    protected function generateOrderCode(): string
    {
        do {
            $code = 'TRX-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (Order::query()->withoutGlobalScope('tenant')->where('order_code', $code)->exists());

        return $code;
    }
}
