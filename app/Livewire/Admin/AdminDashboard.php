<?php

namespace App\Livewire\Admin;

use App\Models\Complaint;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Dashboard Super Admin - LaundryMap')]
class AdminDashboard extends Component
{
    public function render()
    {
        $tenantBase = Tenant::query();
        $orderBase = Order::query()->withoutGlobalScope('tenant');
        $complaintBase = Complaint::query()->withoutGlobalScope('tenant');

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $previousMonthStart = now()->subMonthNoOverflow()->startOfMonth();
        $previousMonthEnd = now()->subMonthNoOverflow()->endOfMonth();

        $totalTenants = (clone $tenantBase)->count();
        $activeTenants = (clone $tenantBase)->where('status', 'Aktif')->count();
        $pendingTenants = (clone $tenantBase)->where('status', 'Pending')->count();
        $inactiveTenants = (clone $tenantBase)->where('status', 'Nonaktif')->count();

        $commissionThisMonth = (float) (clone $orderBase)
            ->where('status', 'Selesai')
            ->whereBetween('updated_at', [$monthStart, $monthEnd])
            ->sum('platform_fee');

        $commissionPreviousMonth = (float) (clone $orderBase)
            ->where('status', 'Selesai')
            ->whereBetween('updated_at', [$previousMonthStart, $previousMonthEnd])
            ->sum('platform_fee');

        $commissionGrowth = $commissionPreviousMonth > 0
            ? (int) round((($commissionThisMonth - $commissionPreviousMonth) / $commissionPreviousMonth) * 100)
            : ($commissionThisMonth > 0 ? 100 : 0);

        $totalCommission = (float) (clone $orderBase)
            ->where('status', 'Selesai')
            ->sum('platform_fee');

        $ordersThisMonth = (clone $orderBase)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();

        $activeOrders = (clone $orderBase)
            ->whereNotIn('status', ['Selesai'])
            ->count();

        $openComplaints = (clone $complaintBase)
            ->whereIn('status', ['Menunggu', 'Diproses'])
            ->count();

        $complaintsThisMonth = (clone $complaintBase)
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->count();

        $recentOrders = (clone $orderBase)
            ->with([
                'tenant',
                'customer',
                'service' => fn ($query) => $query->withoutGlobalScope('tenant'),
            ])
            ->latest('created_at')
            ->take(6)
            ->get();

        $recentComplaints = (clone $complaintBase)
            ->with([
                'tenant',
                'customer',
                'order' => fn ($query) => $query->withoutGlobalScope('tenant'),
            ])
            ->latest('created_at')
            ->take(5)
            ->get();

        $topTenants = Tenant::query()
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
            ->take(5)
            ->get();

        $topTenantRevenue = max(1.0, (float) $topTenants->max('monthly_revenue'));

        $monthlyRevenue = [];
        $cursor = now()->startOfMonth()->subMonths(5);

        for ($index = 0; $index < 6; $index++) {
            $start = $cursor->copy()->startOfMonth();
            $end = $cursor->copy()->endOfMonth();

            $monthlyRevenue[] = [
                'label' => $start->locale('id')->translatedFormat('M'),
                'full_label' => $start->locale('id')->translatedFormat('F Y'),
                'revenue' => (float) (clone $orderBase)
                    ->where('status', 'Selesai')
                    ->whereBetween('updated_at', [$start, $end])
                    ->sum('total_price'),
            ];

            $cursor->addMonth();
        }

        $maxMonthlyRevenue = max(1.0, max(array_column($monthlyRevenue, 'revenue')));

        return view('livewire.admin.dashboard', [
            'totalTenants' => $totalTenants,
            'activeTenants' => $activeTenants,
            'pendingTenants' => $pendingTenants,
            'inactiveTenants' => $inactiveTenants,
            'commissionThisMonth' => $commissionThisMonth,
            'commissionPreviousMonth' => $commissionPreviousMonth,
            'commissionGrowth' => $commissionGrowth,
            'totalCommission' => $totalCommission,
            'ordersThisMonth' => $ordersThisMonth,
            'activeOrders' => $activeOrders,
            'openComplaints' => $openComplaints,
            'complaintsThisMonth' => $complaintsThisMonth,
            'recentOrders' => $recentOrders,
            'recentComplaints' => $recentComplaints,
            'topTenants' => $topTenants,
            'topTenantRevenue' => $topTenantRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'maxMonthlyRevenue' => $maxMonthlyRevenue,
        ]);
    }

    public function orderStatusClasses(string $status): string
    {
        return match ($status) {
            'Selesai' => 'bg-emerald-100 text-emerald-700',
            'Siap Diambil' => 'bg-teal-100 text-teal-700',
            'Dicuci', 'Dikeringkan', 'Disetrika' => 'bg-blue-100 text-blue-700',
            'Diterima' => 'bg-cyan-100 text-cyan-700',
            'Menunggu Konfirmasi' => 'bg-amber-100 text-amber-700',
            default => 'bg-slate-100 text-slate-600',
        };
    }

    public function complaintStatusClasses(string $status): string
    {
        return match ($status) {
            'Diproses' => 'bg-blue-100 text-blue-700',
            'Selesai' => 'bg-emerald-100 text-emerald-700',
            'Ditutup' => 'bg-slate-100 text-slate-600',
            default => 'bg-amber-100 text-amber-700',
        };
    }
}
