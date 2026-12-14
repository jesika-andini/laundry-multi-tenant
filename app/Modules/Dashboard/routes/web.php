<?php

use App\Livewire\TenantComplaints;
use App\Livewire\TenantDashboard;
use App\Livewire\TenantPaymentSettings;
use App\Livewire\TenantProfile;
use App\Livewire\TenantRevenueReport;
use App\Livewire\TenantServices;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'role:tenant,tenant_admin', 'tenant.context'])
    ->prefix('tenant')
    ->name('tenant.')
    ->group(function (): void {
        Route::get('/dashboard', TenantDashboard::class)->name('dashboard');
        Route::get('/layanan', TenantServices::class)->name('services.index');
        Route::get('/profil', TenantProfile::class)->name('profile.edit');
        Route::get('/omzet', TenantRevenueReport::class)->name('revenue');
        Route::get('/pembayaran', TenantPaymentSettings::class)->name('payment.edit');
        Route::get('/complaints', TenantComplaints::class)->name('complaints.index');
    });
