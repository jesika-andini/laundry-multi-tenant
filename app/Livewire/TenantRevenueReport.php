<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Service;
use App\Models\Tenant;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.tenant')]
#[Title('Laporan Omzet — LaundryMap')]
class TenantRevenueReport extends Component
{
    public string $month = '';

    public function mount(): void
    {
        $this->tenant();
        $this->month = now()->format('Y-m');
    }

    public function updatedMonth(): void
    {
        if (! preg_match('/^\d{4}-\d{2}$/', $this->month)) {
            $this->month = now()->format('Y-m');
        }
    }

    public function render()
    {
        $tenant = $this->tenant();

        try {
            $selectedMonth = Carbon::createFromFormat('Y-m', $this->month)->startOfMonth();
        } catch (\Throwable) {
            $selectedMonth = now()->startOfMonth();
            $this->month = $selectedMonth->format('Y-m');
        }

        $monthStart = $selectedMonth->copy()->startOfMonth();
        $monthEnd = $selectedMonth->copy()->endOfMonth();
        $previousMonthStart = $selectedMonth->copy()->subMonthNoOverflow()->startOfMonth();
        $previousMonthEnd = $selectedMonth->copy()->subMonthNoOverflow()->endOfMonth();

        $base = Order::query()
            ->withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id);

        $completedBase = (clone $base)
            ->where('status', 'Selesai')
            ->whereBetween('updated_at', [$monthStart, $monthEnd]);

        $selectedRevenue = (float) (clone $completedBase)->sum('total_price');
        $platformFee = (float) (clone $completedBase)->sum('platform_fee');
        $completedOrders = (clone $completedBase)->count();
        $averageOrder = $completedOrders > 0 ? $selectedRevenue / $completedOrders : 0.0;
        $netRevenue = max(0, $selectedRevenue - $platformFee);

        $previousRevenue = (float) (clone $base)
            ->where('status', 'Selesai')
            ->whereBetween('updated_at', [$previousMonthStart, $previousMonthEnd])
            ->sum('total_price');

        $revenueGrowth = $previousRevenue > 0
            ? (int) round((($selectedRevenue - $previousRevenue) / $previousRevenue) * 100)
            : ($selectedRevenue > 0 ? 100 : 0);

        $totalRevenue = (float) (clone $base)
            ->where('status', 'Selesai')
            ->sum('total_price');

        $availableMonths = collect(range(0, 11))
            ->map(function (int $offset): array {
                $date = now()->startOfMonth()->subMonths($offset);

                return [
                    'value' => $date->format('Y-m'),
                    'label' => $date->locale('id')->translatedFormat('F Y'),
                ];
            });

        $revenueTrend = [];
        $trendCursor = $selectedMonth->copy()->subMonths(5);

        for ($index = 0; $index < 6; $index++) {
            $start = $trendCursor->copy()->startOfMonth();
            $end = $trendCursor->copy()->endOfMonth();

            $revenueTrend[] = [
                'label' => $start->locale('id')->translatedFormat('M'),
                'full_label' => $start->locale('id')->translatedFormat('F Y'),
                'revenue' => (float) (clone $base)
                    ->where('status', 'Selesai')
                    ->whereBetween('updated_at', [$start, $end])
                    ->sum('total_price'),
            ];

            $trendCursor->addMonth();
        }

        $maxTrendRevenue = max(1.0, max(array_column($revenueTrend, 'revenue')));

        $serviceRows = (clone $completedBase)
            ->selectRaw('service_id, COUNT(*) as orders_count, COALESCE(SUM(total_price), 0) as revenue')
            ->groupBy('service_id')
            ->orderByDesc('revenue')
            ->get();

        $serviceNames = Service::query()
            ->withoutGlobalScope('tenant')
            ->whereIn('id', $serviceRows->pluck('service_id')->filter())
            ->pluck('name', 'id');

        $serviceBreakdown = $serviceRows
            ->map(fn ($row): array => [
                'name' => $serviceNames[$row->service_id] ?? 'Layanan Laundry',
                'orders' => (int) $row->orders_count,
                'revenue' => (float) $row->revenue,
                'percent' => $selectedRevenue > 0 ? (float) round(((float) $row->revenue / $selectedRevenue) * 100, 1) : 0.0,
            ])
            ->all();

        $transactions = (clone $completedBase)
            ->with([
                'customer',
                'service' => fn ($query) => $query->withoutGlobalScope('tenant'),
            ])
            ->latest('updated_at')
            ->take(8)
            ->get();

        return view('livewire.tenant-revenue-report', [
            'tenant' => $tenant,
            'selectedMonth' => $selectedMonth,
            'monthStart' => $monthStart,
            'monthEnd' => $monthEnd,
            'selectedRevenue' => $selectedRevenue,
            'previousRevenue' => $previousRevenue,
            'revenueGrowth' => $revenueGrowth,
            'completedOrders' => $completedOrders,
            'averageOrder' => $averageOrder,
            'platformFee' => $platformFee,
            'netRevenue' => $netRevenue,
            'totalRevenue' => $totalRevenue,
            'availableMonths' => $availableMonths,
            'revenueTrend' => $revenueTrend,
            'maxTrendRevenue' => $maxTrendRevenue,
            'serviceBreakdown' => $serviceBreakdown,
            'transactions' => $transactions,
        ]);
    }

    private function tenant(): Tenant
    {
        $user = Auth::user();

        abort_unless($user && in_array($user->role, ['tenant', 'tenant_admin'], true), 403);
        abort_unless($user->tenant_id !== null, 403, 'Akun ini belum terhubung ke tenant.');

        $tenant = $user->tenant;

        abort_unless($tenant && $tenant->status === 'Aktif', 403, 'Tenant tidak aktif.');

        return $tenant;
    }
}
