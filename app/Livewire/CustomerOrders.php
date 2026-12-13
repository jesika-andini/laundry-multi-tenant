<?php

namespace App\Livewire;

use App\Models\Order;
use App\Services\MidtransService;
use App\Services\OrderService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.customer')]
#[Title('Pesanan Saya — LaundryHub')]
class CustomerOrders extends Component
{
    use WithPagination;

    #[Url(as: 'status', except: 'semua')]
    public string $filter = 'semua';

    public string $orderActionMessage = '';

    public string $orderActionType = 'success';

    public function setFilter(string $filter): void
    {
        if (in_array($filter, ['semua', 'aktif', 'selesai'], true)) {
            $this->filter = $filter;
            $this->resetPage();
        }
    }

    public function canDeleteOrder(Order $order): bool
    {
        return (int) $order->customer_id === (int) Auth::id()
            && app(OrderService::class)->canDeleteUnpaid($order);
    }

    public function deleteOrder(int $orderId): void
    {
        $order = Order::query()
            ->withoutGlobalScope('tenant')
            ->where('customer_id', Auth::id())
            ->find($orderId);

        if (! $order) {
            $this->orderActionType = 'error';
            $this->orderActionMessage = 'Pesanan tidak ditemukan.';

            return;
        }

        $orderService = app(OrderService::class);

        if (! $orderService->canDeleteUnpaid($order)) {
            $this->orderActionType = 'error';
            $this->orderActionMessage = 'Pesanan hanya bisa dihapus sebelum pembayaran berhasil.';

            return;
        }

        if (! $orderService->deleteUnpaid($order, app(MidtransService::class))) {
            $this->orderActionType = 'error';
            $this->orderActionMessage = 'Pesanan tidak dapat dihapus karena pembayaran masih aktif atau gagal dibatalkan.';

            return;
        }

        $this->orderActionType = 'success';
        $this->orderActionMessage = 'Pesanan yang belum dibayar berhasil dihapus.';
        $this->resetPage();
    }

    public function render()
    {
        $base = Order::query()
            ->withoutGlobalScope('tenant')
            ->where('customer_id', Auth::id());

        $orders = (clone $base)
            ->with([
                'tenant',
                'service' => fn ($query) => $query->withoutGlobalScope('tenant'),
                'payments' => fn ($query) => $query->withoutGlobalScope('tenant'),
            ])
            ->when($this->filter === 'aktif', fn ($query) => $query->where('status', '!=', 'Selesai'))
            ->when($this->filter === 'selesai', fn ($query) => $query->where('status', 'Selesai'))
            ->latest('created_at')
            ->paginate(8);

        return view('livewire.customer-orders', [
            'orders' => $orders,
            'totalOrders' => (clone $base)->count(),
            'activeOrders' => (clone $base)->where('status', '!=', 'Selesai')->count(),
            'completedOrders' => (clone $base)->where('status', 'Selesai')->count(),
        ]);
    }

    public function statusLabel(string $status, ?string $paymentMethod = null): string
    {
        if ($this->isCashOnDelivery($paymentMethod) && $this->isPreProcessStatus($status)) {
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
            'Selesai' => 'bg-emerald-100 text-emerald-700',
            'Dicuci', 'Dikeringkan', 'Disetrika', 'Siap Diambil' => 'bg-blue-100 text-blue-700',
            'Diterima' => 'bg-indigo-100 text-indigo-700',
            default => 'bg-amber-100 text-amber-700',
        };
    }

    public function stepForStatus(string $status): int
    {
        return in_array($status, ['Siap Diambil', 'Selesai'], true) ? 2 : 1;
    }

    public function progressForStatus(string $status): int
    {
        if ($this->isPreProcessStatus($status)) {
            return 0;
        }

        return $this->stepForStatus($status) === 2 ? 100 : 50;
    }

    public function progressLabelForStatus(string $status, ?string $paymentMethod = null): string
    {
        if ($this->isPreProcessStatus($status)) {
            return $this->isCashOnDelivery($paymentMethod)
                ? 'Menunggu Konfirmasi'
                : 'Menunggu Pembayaran';
        }

        if ($status === 'Selesai') {
            return 'Selesai';
        }

        return $this->stepForStatus($status) === 2 ? 'Siap Diambil' : 'Sedang Diproses';
    }

    private function isPreProcessStatus(string $status): bool
    {
        return in_array($status, ['Pesanan Dibuat', 'Menunggu Pembayaran', 'Menunggu Konfirmasi'], true);
    }

    private function isCashOnDelivery(?string $paymentMethod): bool
    {
        return str_contains(strtoupper((string) $paymentMethod), 'COD');
    }
}
