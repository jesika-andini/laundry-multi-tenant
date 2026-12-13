<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Tenant;
use App\Models\TenantPayout;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Laporan Omzet - LaundryMap')]
class RevenueReport extends Component
{
    public string $month = '';

    public function mount(): void
    {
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

        $orderBase = Order::query()->withoutGlobalScope('tenant');

        $selectedRevenue = (float) (clone $orderBase)
            ->where('status', 'Selesai')
            ->whereBetween('updated_at', [$monthStart, $monthEnd])
            ->sum('total_price');

        $previousRevenue = (float) (clone $orderBase)
            ->where('status', 'Selesai')
            ->whereBetween('updated_at', [$previousMonthStart, $previousMonthEnd])
            ->sum('total_price');

        $revenueGrowth = $previousRevenue > 0
            ? (int) round((($selectedRevenue - $previousRevenue) / $previousRevenue) * 100)
            : ($selectedRevenue > 0 ? 100 : 0);

        $completedOrders = (clone $orderBase)
            ->where('status', 'Selesai')
            ->whereBetween('updated_at', [$monthStart, $monthEnd])
            ->count();

        $averageOrder = $completedOrders > 0 ? $selectedRevenue / $completedOrders : 0.0;

        $platformFee = (float) (clone $orderBase)
            ->where('status', 'Selesai')
            ->whereBetween('updated_at', [$monthStart, $monthEnd])
            ->sum('platform_fee');

        $totalPlatformFee = (float) (clone $orderBase)
            ->where('status', 'Selesai')
            ->sum('platform_fee');

        $pendingPayout = (float) TenantPayout::query()
            ->where('status', 'Menunggu Penyaluran')
            ->sum('net_amount');

        $paidPayout = (float) TenantPayout::query()
            ->where('status', 'Tersalurkan')
            ->sum('net_amount');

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
                'revenue' => (float) (clone $orderBase)
                    ->where('status', 'Selesai')
                    ->whereBetween('updated_at', [$start, $end])
                    ->sum('total_price'),
            ];

            $trendCursor->addMonth();
        }

        $maxTrendRevenue = max(1.0, max(array_column($revenueTrend, 'revenue')));

        $tenantBreakdown = Tenant::query()
            ->withCount([
                'orders as monthly_completed_orders' => function (Builder $query) use ($monthStart, $monthEnd): void {
                    $query->withoutGlobalScope('tenant')
                        ->where('status', 'Selesai')
                        ->whereBetween('updated_at', [$monthStart, $monthEnd]);
                },
            ])
            ->withSum([
                'orders as monthly_revenue' => function (Builder $query) use ($monthStart, $monthEnd): void {
                    $query->withoutGlobalScope('tenant')
                        ->where('status', 'Selesai')
                        ->whereBetween('updated_at', [$monthStart, $monthEnd]);
                },
            ], 'total_price')
            ->orderByDesc('monthly_revenue')
            ->get();

        $maxTenantRevenue = max(1.0, (float) $tenantBreakdown->max('monthly_revenue'));

        return view('livewire.admin.revenue-report', [
            'selectedMonth' => $selectedMonth,
            'monthStart' => $monthStart,
            'monthEnd' => $monthEnd,
            'selectedRevenue' => $selectedRevenue,
            'previousRevenue' => $previousRevenue,
            'revenueGrowth' => $revenueGrowth,
            'completedOrders' => $completedOrders,
            'averageOrder' => $averageOrder,
            'platformFee' => $platformFee,
            'totalPlatformFee' => $totalPlatformFee,
            'pendingPayout' => $pendingPayout,
            'paidPayout' => $paidPayout,
            'availableMonths' => $availableMonths,
            'revenueTrend' => $revenueTrend,
            'maxTrendRevenue' => $maxTrendRevenue,
            'tenantBreakdown' => $tenantBreakdown,
            'maxTenantRevenue' => $maxTenantRevenue,
        ]);
    }
}
