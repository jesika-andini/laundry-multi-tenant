<?php

use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Admin\ComplaintOversight;
use App\Livewire\Admin\RevenueReport;
use App\Livewire\Admin\TenantManager;
use App\Livewire\Admin\TenantPaymentAccounts;
use App\Livewire\Admin\TenantPayouts;
use App\Modules\Admin\Http\Controllers\AdminTenantUserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'superadmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', AdminDashboard::class)->name('dashboard');
        Route::get('/tenants', TenantManager::class)->name('tenants.index');
        Route::get('/omzet', RevenueReport::class)->name('revenue.index');
        Route::get('/penyaluran', TenantPayouts::class)->name('payouts.index');
        Route::get('/rekening', TenantPaymentAccounts::class)->name('payment-accounts.index');
        Route::get('/complaints', ComplaintOversight::class)->name('complaints.index');
    });

Route::middleware(['web', 'auth', 'superadmin'])
    ->prefix('admin/tenant-admins')
    ->name('admin.tenant-admins.')
    ->group(function (): void {
        Route::get('/', [AdminTenantUserController::class, 'index'])->name('index');
        Route::get('/create', [AdminTenantUserController::class, 'create'])->name('create');
        Route::post('/', [AdminTenantUserController::class, 'store'])->name('store');
        Route::get('/{user}/edit', [AdminTenantUserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [AdminTenantUserController::class, 'update'])->name('update');
        Route::patch('/{user}/status', [AdminTenantUserController::class, 'changeStatus'])->name('status');
    });
