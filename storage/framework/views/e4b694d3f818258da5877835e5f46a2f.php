<div class="space-y-4">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-gradient-to-br from-slate-900 via-slate-900 to-teal-900 px-5 py-6 text-white shadow-sm sm:px-7">
        <div class="flex flex-wrap items-end justify-between gap-5">
            <div>
                <p class="flex items-center gap-2 text-[9px] font-extrabold uppercase tracking-[0.16em] text-teal-300">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-400"></span>Ringkasan Platform
                </p>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Selamat datang, <?php echo e(auth()->user()?->name); ?></h1>
                <p class="mt-2 max-w-2xl text-[11px] leading-5 text-slate-300">Pantau performa seluruh tenant LaundryMap, komisi platform, pesanan aktif, dan komplain pelanggan dalam satu dashboard.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="<?php echo e(route('admin.tenants.index')); ?>" class="rounded-lg bg-white px-4 py-2.5 text-[10px] font-extrabold text-slate-900 transition hover:bg-teal-50">Kelola Tenant</a>
                <a href="<?php echo e(route('admin.revenue.index')); ?>" class="rounded-lg border border-white/20 bg-white/10 px-4 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-white/20">Lihat Laporan</a>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">Total Tenant</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950"><?php echo e($totalTenants); ?></p>
                </div>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-teal-50 text-teal-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 21V8l8-5 8 5v13"/><path d="M9 21v-6h6v6"/></svg>
                </span>
            </div>
            <p class="mt-3 text-[9px] font-bold text-emerald-600"><?php echo e($activeTenants); ?> aktif <span class="font-semibold text-slate-400">/ <?php echo e($pendingTenants); ?> pending / <?php echo e($inactiveTenants); ?> nonaktif</span></p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">Komisi Platform (Bulan Ini)</p>
                    <p class="mt-2 truncate text-2xl font-extrabold tracking-tight text-slate-950">Rp<?php echo e(number_format($commissionThisMonth, 0, ',', '.')); ?></p>
                </div>
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-violet-50 text-violet-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M7 15h3"/></svg>
                </span>
            </div>
            <p class="mt-3 text-[9px] font-bold <?php echo e($commissionGrowth >= 0 ? 'text-emerald-600' : 'text-rose-600'); ?>">
                <?php echo e($commissionGrowth >= 0 ? '+' : ''); ?><?php echo e($commissionGrowth); ?>% <span class="font-semibold text-slate-400">vs bulan lalu &middot; total Rp<?php echo e(number_format($totalCommission, 0, ',', '.')); ?></span>
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">Pesanan Bulan Ini</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950"><?php echo e($ordersThisMonth); ?></p>
                </div>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 2h9l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>
                </span>
            </div>
            <p class="mt-3 text-[9px] font-bold text-blue-600"><?php echo e($activeOrders); ?> pesanan <span class="font-semibold text-slate-400">masih berjalan di seluruh tenant</span></p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">Komplain Aktif</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950"><?php echo e($openComplaints); ?></p>
                </div>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V6a3 3 0 0 1 3-3h11a4 4 0 0 1 4 4v8Z"/><path d="M8 9h8M8 13h5"/></svg>
                </span>
            </div>
            <p class="mt-3 text-[9px] font-bold text-amber-600"><?php echo e($complaintsThisMonth); ?> komplain <span class="font-semibold text-slate-400">masuk bulan ini</span></p>
        </div>
    </section>

    <section class="grid gap-4 xl:grid-cols-[minmax(0,1.55fr)_minmax(0,1fr)]">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-slate-950">Tren Omzet 6 Bulan</h2>
                    <p class="mt-1 text-[10px] text-slate-500">Total nilai pesanan selesai dari seluruh tenant.</p>
                </div>
                <span class="rounded-full bg-teal-50 px-2.5 py-1 text-[8px] font-extrabold uppercase tracking-wide text-teal-700">Rp<?php echo e(number_format(array_sum(array_column($monthlyRevenue, 'revenue')), 0, ',', '.')); ?></span>
            </div>

            <div class="mt-7 flex h-44 items-end gap-2 rounded-xl bg-slate-50/70 px-3 pb-3 pt-5 sm:gap-4 sm:px-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $monthlyRevenue; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $revenue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $barHeight = $revenue['revenue'] > 0 ? max(6, (int) round(($revenue['revenue'] / $maxMonthlyRevenue) * 100)) : 3;
                    ?>
                    <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2" title="<?php echo e($revenue['full_label']); ?>: Rp<?php echo e(number_format($revenue['revenue'], 0, ',', '.')); ?>">
                        <p class="w-full truncate text-center text-[7px] font-extrabold text-slate-500">Rp<?php echo e(number_format($revenue['revenue'] / 1000, 0, ',', '.')); ?>k</p>
                        <div class="w-full max-w-14 rounded-t-lg bg-gradient-to-t from-teal-700 to-emerald-400 transition-all" style="height: <?php echo e($barHeight); ?>%"></div>
                        <p class="text-[8px] font-extrabold uppercase tracking-wide text-slate-400"><?php echo e($revenue['label']); ?></p>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-slate-950">Tenant Teratas</h2>
                    <p class="mt-1 text-[10px] text-slate-500">Kontribusi omzet bulan berjalan.</p>
                </div>
                <a href="<?php echo e(route('admin.tenants.index')); ?>" class="text-[9px] font-extrabold text-teal-700">Semua</a>
            </div>

            <div class="mt-4 space-y-2.5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $topTenants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tenant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php $revenue = (float) ($tenant->monthly_revenue ?? 0); ?>
                    <div class="rounded-xl border border-slate-100 bg-slate-50/70 px-3 py-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex min-w-0 items-center gap-2">
                                <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-white text-[9px] font-extrabold text-teal-700 shadow-sm"><?php echo e($loop->iteration); ?></span>
                                <div class="min-w-0">
                                    <p class="truncate text-[10px] font-extrabold text-slate-800"><?php echo e($tenant->name); ?></p>
                                    <p class="text-[8px] font-semibold text-slate-400"><?php echo e($tenant->monthly_completed_orders); ?> pesanan selesai</p>
                                </div>
                            </div>
                            <p class="shrink-0 text-[10px] font-extrabold text-slate-900">Rp<?php echo e(number_format($revenue, 0, ',', '.')); ?></p>
                        </div>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full bg-teal-500" style="width: <?php echo e(min(100, (int) round(($revenue / $topTenantRevenue) * 100))); ?>%"></div>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="rounded-xl border border-dashed border-slate-200 px-4 py-8 text-center text-[10px] text-slate-400">Belum ada omzet tenant bulan ini.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>

    <section class="grid gap-4 xl:grid-cols-[minmax(0,1.55fr)_minmax(0,1fr)]">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-slate-950">Pesanan Terbaru</h2>
                    <p class="mt-0.5 text-[10px] text-slate-500">Aktivitas pesanan lintas tenant.</p>
                </div>
                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[8px] font-extrabold uppercase tracking-wide text-slate-500">Live</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[420px] text-left sm:min-w-[680px]">
                    <thead>
                        <tr class="bg-slate-50/80 text-[8px] font-extrabold uppercase tracking-[0.08em] text-slate-400">
                            <th class="px-4 py-3">Pesanan</th>
                            <th class="hidden px-4 py-3 sm:table-cell">Tenant</th>
                            <th class="hidden px-4 py-3 sm:table-cell">Pelanggan</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'dashboard-order-'.e($order->id).''; ?>wire:key="dashboard-order-<?php echo e($order->id); ?>" class="transition hover:bg-slate-50/60">
                                <td class="px-4 py-3">
                                    <p class="text-[10px] font-extrabold text-teal-700">#<?php echo e($order->order_code); ?></p>
                                    <p class="mt-0.5 text-[8px] font-semibold text-slate-400"><?php echo e($order->created_at?->timezone('Asia/Jakarta')->format('d M, H.i')); ?> WIB</p>
                                    <p class="mt-1 text-[8px] font-semibold text-slate-500 sm:hidden"><?php echo e($order->tenant?->name ?? '-'); ?> &middot; <?php echo e($order->customer?->name ?? '-'); ?></p>
                                </td>
                                <td class="hidden px-4 py-3 text-[10px] font-bold text-slate-700 sm:table-cell"><?php echo e($order->tenant?->name ?? '-'); ?></td>
                                <td class="hidden px-4 py-3 sm:table-cell">
                                    <p class="text-[10px] font-bold text-slate-700"><?php echo e($order->customer?->name ?? '-'); ?></p>
                                    <p class="mt-0.5 text-[8px] text-slate-400"><?php echo e($order->service?->name ?? 'Layanan'); ?></p>
                                </td>
                                <td class="px-4 py-3 text-[10px] font-extrabold text-slate-900">Rp<?php echo e(number_format((float) $order->total_price, 0, ',', '.')); ?></td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full px-2 py-1 text-[8px] font-extrabold <?php echo e($this->orderStatusClasses($order->status)); ?>"><?php echo e($order->status); ?></span>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-[10px] text-slate-400">Belum ada pesanan.</td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-slate-950">Komplain Terbaru</h2>
                    <p class="mt-0.5 text-[10px] text-slate-500">Butuh perhatian superadmin.</p>
                </div>
                <a href="<?php echo e(route('admin.complaints.index')); ?>" class="text-[9px] font-extrabold text-teal-700">Buka</a>
            </div>

            <div class="divide-y divide-slate-100">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentComplaints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $complaint): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <a href="<?php echo e(route('admin.complaints.index')); ?>" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'dashboard-complaint-'.e($complaint->id).''; ?>wire:key="dashboard-complaint-<?php echo e($complaint->id); ?>" class="block px-4 py-3.5 transition hover:bg-slate-50/70 sm:px-5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="truncate text-[10px] font-extrabold text-slate-800"><?php echo e($complaint->subject); ?></p>
                                <p class="mt-0.5 text-[8px] font-semibold text-slate-400"><?php echo e($complaint->tenant?->name ?? '-'); ?> &middot; <?php echo e($complaint->customer?->name ?? 'Pelanggan'); ?></p>
                            </div>
                            <span class="shrink-0 rounded-full px-2 py-0.5 text-[8px] font-extrabold <?php echo e($this->complaintStatusClasses($complaint->status)); ?>"><?php echo e($complaint->status); ?></span>
                        </div>
                        <p class="mt-1.5 line-clamp-2 text-[9px] leading-4 text-slate-500"><?php echo e(\Illuminate\Support\Str::limit($complaint->descriptionWithoutAttachment(), 120)); ?></p>
                    </a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="px-5 py-10 text-center text-[10px] text-slate-400">Belum ada komplain.</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php /**PATH D:\laragon\www\Laundry-Multitenant-terintegrasi\Laundry-Multitenant\resources\views\livewire\admin\dashboard.blade.php ENDPATH**/ ?>