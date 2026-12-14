<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Rating;
use App\Services\MidtransService;
use App\Services\OrderService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.customer')]
#[Title('Detail Pesanan - LaundryHub')]
class OrderTracking extends Component
{
    public int $orderId;

    public bool $showDetail = false;

    public bool $showQrisModal = false;

    public bool $showRatingForm = false;

    public int $ratingScore = 0;

    public string $review = '';

    public string $ratingMessage = '';

    public string $paymentRefreshMessage = '';

    public string $orderActionMessage = '';

    public function mount(int $order): void
    {
        $this->orderId = $order;

        $this->findOrder();
    }

    public function toggleDetail(): void
    {
        $this->showDetail = ! $this->showDetail;
    }

    public function openRatingForm(): void
    {
        $order = $this->findOrder();

        if ($order->status !== 'Selesai') {
            $this->ratingMessage = 'Penilaian hanya tersedia setelah pesanan selesai.';
            return;
        }

        if (Rating::where('order_id', $order->id)->exists()) {
            $this->ratingMessage = 'Pesanan ini sudah pernah diberi penilaian.';
            return;
        }

        $this->showRatingForm = true;
        $this->ratingMessage = '';
    }

    public function closeRatingForm(): void
    {
        $this->showRatingForm = false;
        $this->ratingMessage = '';
    }

    public function submitRating(): void
    {
        $order = $this->findOrder();

        if ($order->status !== 'Selesai') {
            $this->ratingMessage = 'Penilaian hanya dapat diberikan setelah pesanan selesai.';
            return;
        }

        if (Rating::where('order_id', $order->id)->exists()) {
            $this->ratingMessage = 'Pesanan ini sudah memiliki penilaian.';
            $this->showRatingForm = false;
            return;
        }

        $validated = $this->validate([
            'ratingScore' => ['required', 'integer', 'between:1,5'],
            'review' => ['nullable', 'string', 'max:1000'],
        ], [
            'ratingScore.required' => 'Silakan pilih jumlah bintang.',
            'ratingScore.between' => 'Penilaian harus antara 1 sampai 5 bintang.',
            'review.max' => 'Ulasan maksimal 1000 karakter.',
        ]);

        Rating::create([
            'order_id' => $order->id,
            'tenant_id' => $order->tenant_id,
            'customer_id' => $order->customer_id,
            'rating' => $validated['ratingScore'],
            'review' => trim($validated['review'] ?? '') ?: null,
        ]);

        $this->reset(['ratingScore', 'review', 'showRatingForm']);

        $this->ratingMessage = 'Terima kasih! Penilaian berhasil dikirim.';
    }

    public function refreshPaymentStatus(): void
    {
        $payment = $this->findOrder()
            ->payments()
            ->withoutGlobalScope('tenant')
            ->latest('id')
            ->first();

        if (! $payment) {
            $this->paymentRefreshMessage = 'Data pembayaran belum tersedia.';
            return;
        }

        $synced = app(MidtransService::class)->syncPaymentStatus($payment);
        $payment->refresh();

        if ($payment->status === 'Berhasil') {
            $this->paymentRefreshMessage = 'Pembayaran QRIS berhasil diterima.';
            return;
        }

        $this->paymentRefreshMessage = $synced
            ? 'Status pembayaran diperbarui: '.$payment->status.'.'
            : 'Status pembayaran belum berubah atau Midtrans belum dikonfigurasi.';
    }

    public function openQrisModal(): void
    {
        $this->showQrisModal = true;
    }

    public function closeQrisModal(): void
    {
        $this->showQrisModal = false;
    }

    public function payQris(): void
    {
        $this->orderActionMessage = '';

        $order = $this->findOrder();

        $payment = $order->payments()
            ->withoutGlobalScope('tenant')
            ->latest('id')
            ->first();

        if (! $this->canPayQris($order, $payment)) {
            $this->orderActionMessage = 'Pembayaran QRIS tidak tersedia untuk pesanan ini.';
            return;
        }

        if (! $payment) {
            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'QRIS',
                'amount' => (float) ($order->total_price ?? 0),
                'status' => 'Menunggu Pembayaran',
            ]);
        }

        $midtrans = app(MidtransService::class);

        if (! $this->qrisIsReusable($order, $payment) && filled($payment->midtrans_order_id)) {
            $midtrans->syncPaymentStatus($payment);
            $payment->refresh();

            if ($this->paymentIsSettled((string) $payment->status)) {
                $this->orderActionMessage = 'Pembayaran QRIS sudah berhasil diterima.';
                return;
            }

            if (! $midtrans->cancelUnpaidTransaction($payment)) {
                $this->orderActionMessage = 'Kode QRIS lama tidak dapat dibatalkan. Silakan coba lagi.';
                return;
            }

            $payment->refresh();
        }

        try {
            $midtrans->createQrisTransaction($order, $payment);
            $this->showQrisModal = true;
            $this->paymentRefreshMessage = 'Kode QRIS siap digunakan.';
        } catch (\Throwable $exception) {
            report($exception);
            $this->orderActionMessage = 'Kode QRIS gagal dibuat. Silakan coba lagi beberapa saat.';
        }
    }

    public function deleteOrder(): void
    {
        $order = $this->findOrder();
        $orderService = app(OrderService::class);

        if (! $orderService->canDeleteUnpaid($order)) {
            $this->orderActionMessage = 'Pesanan hanya bisa dihapus sebelum pembayaran berhasil.';
            return;
        }

        if (! $orderService->deleteUnpaid($order, app(MidtransService::class))) {
            $this->orderActionMessage = 'Pesanan tidak dapat dihapus karena pembayaran masih aktif atau gagal dibatalkan.';
            return;
        }

        session()->flash('success', 'Pesanan yang belum dibayar berhasil dihapus.');

        $this->redirect(route('customer.orders.index'), navigate: true);
    }

    public function paymentIsSettled(string $status): bool
    {
        return in_array(strtolower($status), ['lunas', 'paid', 'settlement', 'success', 'berhasil'], true);
    }

    private function canPayQris(Order $order, ?Payment $payment): bool
    {
        $method = (string) ($payment?->payment_method ?: $order->payment_method);
        $status = (string) ($payment?->status ?: $order->payment_status);

        return str_contains(strtoupper($method), 'QRIS')
            && strtolower(trim((string) $order->status)) === 'menunggu pembayaran'
            && ! $this->paymentIsSettled($status)
            && ! $this->paymentIsSettled((string) $order->payment_status);
    }

    private function qrisIsReusable(Order $order, Payment $payment): bool
    {
        $inactiveStatuses = ['gagal', 'kedaluwarsa', 'dibatalkan', 'failed', 'expired', 'cancelled'];

        return filled($payment->qris_qr_string)
            && (! $payment->expires_at || $payment->expires_at->isFuture())
            && ! in_array(strtolower(trim((string) $payment->status)), $inactiveStatuses, true)
            && ! in_array(strtolower(trim((string) $order->payment_status)), $inactiveStatuses, true);
    }

    public function render()
    {
        $order = $this->findOrder();

        $timeline = $this->timeline($order);

        $payment = $order->payments()
            ->withoutGlobalScope('tenant')
            ->latest('id')
            ->first();

        $existingRating = Rating::where('order_id', $order->id)->first();

        $paymentStatus = $payment?->status ?: ($order->payment_status ?: 'Menunggu Pembayaran');
        $qrisExpiresAt = $payment?->expires_at;
        $qrisExpired = $qrisExpiresAt !== null && $qrisExpiresAt->isPast();

        $qrisInactive = $payment !== null && in_array(
            strtolower(trim((string) $payment->status)),
            ['gagal', 'kedaluwarsa', 'dibatalkan', 'failed', 'expired', 'cancelled'],
            true,
        );

        $qrisCanBeShown = $payment !== null
            && (filled($payment->qris_qr_string) || filled($payment->qris_image_url))
            && ! $qrisExpired
            && ! $qrisInactive
            && ! $this->paymentIsSettled($paymentStatus);

        return view('livewire.order-tracking', [
            'order' => $order,
            'steps' => $timeline['steps'],
            'currentStep' => $timeline['currentStep'],
            'progress' => $timeline['progress'],
            'preProcess' => $timeline['preProcess'],
            'waitingPayment' => $timeline['waitingPayment'],
            'waitingConfirmation' => $timeline['waitingConfirmation'],
            'estimatedReady' => $this->estimatedReady($order),
            'paymentMethod' => $payment?->payment_method ?: ($order->payment_method ?: 'Belum dipilih'),
            'paymentStatus' => $paymentStatus,
            'qrisQrString' => $payment?->qris_qr_string,
            'qrisImageUrl' => $payment?->qris_image_url,
            'qrisStatus' => $paymentStatus,
            'qrisExpiresAt' => $qrisExpiresAt,
            'qrisPaid' => $this->paymentIsSettled($paymentStatus),
            'qrisCanBeShown' => $qrisCanBeShown,
            'qrisExpired' => $qrisExpired,
            'expiryMinutes' => MidtransService::QRIS_EXPIRY_MINUTES,
            'canPayQris' => $this->canPayQris($order, $payment),
            'canDeleteOrder' => app(OrderService::class)->canDeleteUnpaid($order),
            'paymentMessage' => session('payment_message'),
            'whatsappUrl' => $this->whatsappUrl($order),
            'pickupLabel' => 'Drop off di outlet',
            'weightLabel' => rtrim(rtrim(number_format((float) $order->weight, 2, ',', '.'), '0'), ','),
            'totalLabel' => number_format((float) ($order->total_price ?? $order->total ?? 0), 0, ',', '.'),
            'existingRating' => $existingRating,
        ]);
    }

    public function statusLabel(string $status, ?string $paymentMethod = null): string
    {
        if ($this->isCashOnDelivery($paymentMethod) && in_array($status, ['Pesanan Dibuat', 'Menunggu Pembayaran', 'Menunggu Konfirmasi'], true)) {
            return 'Menunggu Konfirmasi';
        }

        return match ($status) {
            'Pesanan Dibuat', 'Menunggu Pembayaran', 'Menunggu Konfirmasi' => 'Menunggu Pembayaran',
            'Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika' => 'Sedang Diproses',
            'Siap Diambil' => 'Siap Diambil di Outlet',
            'Selesai' => 'Selesai',
            default => $status,
        };
    }

    public function statusClasses(string $status): string
    {
        return match ($status) {
            'Selesai' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
            'Dicuci', 'Dikeringkan', 'Disetrika', 'Siap Diambil' => 'bg-blue-100 text-blue-700 ring-blue-200',
            'Diterima' => 'bg-indigo-100 text-indigo-700 ring-indigo-200',
            default => 'bg-amber-100 text-amber-700 ring-amber-200',
        };
    }

    public function paymentClasses(string $status): string
    {
        return match (strtolower($status)) {
            'lunas', 'paid', 'settlement', 'success' => 'bg-emerald-100 text-emerald-700',
            'gagal', 'failed', 'expired', 'cancelled' => 'bg-rose-100 text-rose-700',
            default => 'bg-amber-100 text-amber-700',
        };
    }

    private function findOrder(): Order
    {
        return Order::query()
            ->withoutGlobalScope('tenant')
            ->where('customer_id', Auth::id())
            ->with([
                'tenant',
                'service' => fn ($query) => $query->withoutGlobalScope('tenant'),
            ])
            ->findOrFail($this->orderId);
    }

    private function timeline(Order $order): array
    {
        $status = strtolower(trim((string) $order->status));
        $isCashOnDelivery = $this->isCashOnDelivery($order->payment_method);
        $waitingPayment = $status === 'menunggu pembayaran' && ! $isCashOnDelivery;
        $preProcess = in_array($status, ['menunggu pembayaran', 'menunggu konfirmasi'], true);
        $waitingConfirmation = $isCashOnDelivery && $preProcess;

        $definitions = [
            1 => $waitingConfirmation
                ? ['title' => 'Menunggu Konfirmasi', 'description' => 'Pesanan COD menunggu konfirmasi mitra sebelum diproses.']
                : ($waitingPayment
                    ? ['title' => 'Menunggu Pembayaran', 'description' => 'Selesaikan pembayaran untuk memulai proses cucian.']
                    : ($preProcess
                        ? ['title' => 'Menunggu Pembayaran', 'description' => 'Pesanan menunggu konfirmasi mitra sebelum diproses.']
                        : ['title' => 'Sedang Diproses', 'description' => 'Cucian sedang diproses oleh mitra outlet.'])),
            2 => ['title' => 'Siap Diambil', 'description' => 'Cucian sudah siap. Silakan ambil langsung di outlet mitra.'],
        ];

        $statusPerStep = [
            1 => ['Pesanan Dibuat', 'Menunggu Pembayaran', 'Menunggu Konfirmasi', 'Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika'],
            2 => ['Siap Diambil', 'Selesai'],
        ];

        $currentStep = in_array($order->status, ['Siap Diambil', 'Selesai'], true) ? 2 : 1;
        $finished = $order->status === 'Selesai';

        $histories = $order->statusHistories()
            ->withoutGlobalScope('tenant')
            ->orderBy('created_at')
            ->get();

        $historyByStatus = $histories->keyBy('status');
        $steps = [];

        foreach ($definitions as $number => $definition) {
            $state = $finished || $number < $currentStep
                ? 'done'
                : ($number === $currentStep ? ($preProcess ? 'waiting' : 'active') : 'pending');

            $history = collect($statusPerStep[$number])
                ->map(fn ($status) => $historyByStatus->get($status))
                ->filter()
                ->sortByDesc(fn ($entry) => $entry->created_at)
                ->first();

            if ($history) {
                $time = $history->created_at?->locale('id')->translatedFormat('d M Y, H:i').' WIB';
            } elseif ($number === 1 && $order->created_at) {
                $time = $order->created_at->locale('id')->translatedFormat('d M Y, H:i').' WIB';
            } elseif ($state === 'done') {
                $time = 'Selesai';
            } elseif ($state === 'active' && $number === 2) {
                $time = $order->updated_at
                    ? 'Diperbarui '.$order->updated_at->locale('id')->translatedFormat('d M Y, H:i').' WIB'
                    : 'Siap diambil';
            } elseif ($state === 'active') {
                $time = 'Sedang berjalan';
            } elseif ($state === 'waiting') {
                $time = $waitingConfirmation ? 'Menunggu konfirmasi mitra' : 'Belum diproses';
            } else {
                $time = 'Menunggu proses selesai';
            }

            $steps[] = [
                'number' => $number,
                'title' => $definition['title'],
                'description' => $definition['description'],
                'state' => $state,
                'time' => $time,
            ];
        }

        $progress = $preProcess ? 0 : ($currentStep === 2 ? 100 : 50);

        return compact('steps', 'currentStep', 'progress', 'preProcess', 'waitingPayment', 'waitingConfirmation');
    }

    private function isCashOnDelivery(?string $paymentMethod): bool
    {
        return str_contains(strtoupper((string) $paymentMethod), 'COD');
    }

    private function estimatedReady(Order $order): string
    {
        if ($order->status === 'Selesai') {
            return 'Pesanan sudah selesai';
        }

        if (! $order->created_at) {
            return 'Menunggu konfirmasi mitra';
        }

        $days = max(1, (int) ($order->service?->estimated_duration ?? 2));
        $ready = $order->created_at->copy()->addDays($days)->setTime(18, 0);

        if ($ready->isPast()) {
            return 'Menunggu konfirmasi mitra';
        }

        if ($ready->isToday()) {
            return 'Hari ini, 18.00 WIB';
        }

        if ($ready->isTomorrow()) {
            return 'Besok, 18.00 WIB';
        }

        return $ready->locale('id')->translatedFormat('d M Y').', 18.00 WIB';
    }

    private function whatsappUrl(Order $order): string
    {
        $phone = preg_replace('/\D+/', '', (string) $order->tenant?->phone);

        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        if ($phone === '') {
            return route('customer.orders.index');
        }

        $message = 'Halo '.($order->tenant?->name ?? 'Mitra').', saya ingin menanyakan pesanan #'.$order->order_code.'.';

        return 'https://wa.me/'.$phone.'?text='.urlencode($message);
    }
}