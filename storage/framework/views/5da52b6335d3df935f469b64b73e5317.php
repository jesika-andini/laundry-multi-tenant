<div class="space-y-4">
    <section class="flex flex-wrap items-end justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-blue-600">Keuangan Outlet</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950">Laporan Omzet</h1>
            <p class="mt-1 text-[11px] text-slate-500">Rekap omzet pesanan selesai <?php echo e($tenant->name); ?> pada periode yang dipilih.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <label for="revenue-month" class="text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Periode</label>
            <select id="revenue-month" wire:model.live="month" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-bold text-slate-700 outline-none focus:border-blue-400">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $availableMonths; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $availableMonth): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <option value="<?php echo e($availableMonth['value']); ?>" <?php if($availableMonth['value'] === $this->month): echo 'selected'; endif; ?>><?php echo e($availableMonth['label']); ?></option>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </select>
        </div>
    </section>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">Omzet <?php echo e($selectedMonth->locale('id')->translatedFormat('F Y')); ?></p>
                    <p class="mt-2 truncate text-2xl font-extrabold tracking-tight text-slate-950">Rp<?php echo e(number_format($selectedRevenue, 0, ',', '.')); ?></p>
                </div>
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg>
                </span>
            </div>
            <p class="mt-3 text-[9px] font-bold <?php echo e($revenueGrowth >= 0 ? 'text-emerald-600' : 'text-rose-600'); ?>"><?php echo e($revenueGrowth >= 0 ? '+' : ''); ?><?php echo e($revenueGrowth); ?>% <span class="font-semibold text-slate-400">vs bulan lalu</span></p>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">Pesanan Selesai</p>
                    <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950"><?php echo e($completedOrders); ?></p>
                </div>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
                </span>
            </div>
            <p class="mt-3 text-[9px] font-bold text-emerald-600">transaksi <span class="font-semibold text-slate-400">pada periode ini</span></p>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">Rata-rata Transaksi</p>
                    <p class="mt-2 truncate text-2xl font-extrabold tracking-tight text-slate-950">Rp<?php echo e(number_format($averageOrder, 0, ',', '.')); ?></p>
                </div>
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-violet-50 text-violet-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                </span>
            </div>
            <p class="mt-3 text-[9px] font-bold text-violet-600">per pesanan <span class="font-semibold text-slate-400">selesai</span></p>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">Pendapatan Bersih</p>
                    <p class="mt-2 truncate text-2xl font-extrabold tracking-tight text-slate-950">Rp<?php echo e(number_format($netRevenue, 0, ',', '.')); ?></p>
                </div>
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-cyan-50 text-cyan-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M7 15h3"/></svg>
                </span>
            </div>
            <p class="mt-3 text-[9px] font-bold text-cyan-600">setelah fee <span class="font-semibold text-slate-400">Rp<?php echo e(number_format($platformFee, 0, ',', '.')); ?></span></p>
        </div>
    </section>

    <section class="grid gap-4 xl:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)]">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-slate-950">Tren 6 Bulan</h2>
                    <p class="mt-1 text-[10px] text-slate-500">Omzet pesanan selesai sampai <?php echo e($selectedMonth->locale('id')->translatedFormat('F Y')); ?>.</p>
                </div>
                <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[8px] font-extrabold uppercase tracking-wide text-blue-700">Omzet</span>
            </div>

            <div class="mt-7 flex h-52 items-end gap-2 rounded-xl bg-slate-50/70 px-3 pb-3 pt-5 sm:gap-4 sm:px-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $revenueTrend; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trend): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $barHeight = $trend['revenue'] > 0 ? max(6, (int) round(($trend['revenue'] / $maxTrendRevenue) * 100)) : 3;
                    ?>
                    <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2" title="<?php echo e($trend['full_label']); ?>: Rp<?php echo e(number_format($trend['revenue'], 0, ',', '.')); ?>">
                        <p class="w-full truncate text-center text-[7px] font-extrabold text-slate-500">Rp<?php echo e(number_format($trend['revenue'] / 1000, 0, ',', '.')); ?>k</p>
                        <div class="w-full max-w-16 rounded-t-lg bg-gradient-to-t from-blue-700 to-cyan-400 transition-all" style="height: <?php echo e($barHeight); ?>%"></div>
                        <p class="text-[8px] font-extrabold uppercase tracking-wide text-slate-400"><?php echo e($trend['label']); ?></p>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-slate-50 px-3.5 py-2.5 text-[9px] font-semibold text-slate-500">
                <span>Bulan sebelumnya: <strong class="text-slate-800">Rp<?php echo e(number_format($previousRevenue, 0, ',', '.')); ?></strong></span>
                <span>Selisih: <strong class="<?php echo e($revenueGrowth >= 0 ? 'text-emerald-600' : 'text-rose-600'); ?>"><?php echo e($revenueGrowth >= 0 ? '+' : ''); ?><?php echo e($revenueGrowth); ?>%</strong></span>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-5">
            <h2 class="text-base font-extrabold tracking-tight text-slate-950">Ringkasan Periode</h2>
            <p class="mt-1 text-[10px] text-slate-500">Omzet dihitung dari pesanan berstatus Selesai berdasarkan waktu penyelesaian.</p>

            <div class="mt-4 space-y-2.5">
                <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/70 px-3.5 py-3">
                    <span class="text-[9px] font-bold text-slate-500">Periode laporan</span>
                    <span class="text-[10px] font-extrabold text-slate-800"><?php echo e($monthStart->locale('id')->translatedFormat('d M')); ?> - <?php echo e($monthEnd->locale('id')->translatedFormat('d M Y')); ?></span>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/70 px-3.5 py-3">
                    <span class="text-[9px] font-bold text-slate-500">Omzet kotor</span>
                    <span class="text-[10px] font-extrabold text-slate-900">Rp<?php echo e(number_format($selectedRevenue, 0, ',', '.')); ?></span>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/70 px-3.5 py-3">
                    <span class="text-[9px] font-bold text-slate-500">Fee platform (Rp1.000/pesanan)</span>
                    <span class="text-[10px] font-extrabold text-violet-700">Rp<?php echo e(number_format($platformFee, 0, ',', '.')); ?></span>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-blue-100 bg-blue-50 px-3.5 py-3">
                    <span class="text-[9px] font-extrabold text-blue-700">Pendapatan bersih</span>
                    <span class="text-[11px] font-extrabold text-blue-800">Rp<?php echo e(number_format($netRevenue, 0, ',', '.')); ?></span>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-white px-3.5 py-3">
                    <span class="text-[9px] font-bold text-slate-500">Total omzet outlet</span>
                    <span class="text-[10px] font-extrabold text-slate-800">Rp<?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></span>
                </div>
            </div>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
            <div>
                <h2 class="text-base font-extrabold tracking-tight text-slate-950">Omzet per Layanan</h2>
                <p class="mt-0.5 text-[10px] text-slate-500">Kontribusi setiap layanan pada <?php echo e($selectedMonth->locale('id')->translatedFormat('F Y')); ?>.</p>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-wide text-slate-500"><?php echo e(count($serviceBreakdown)); ?> layanan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-0 text-left sm:min-w-[760px]">
                <thead>
                    <tr class="bg-slate-50/80 text-[8px] font-extrabold uppercase tracking-[0.08em] text-slate-400">
                        <th class="px-4 py-3">Layanan</th>
                        <th class="hidden px-4 py-3 sm:table-cell">Pesanan Selesai</th>
                        <th class="px-4 py-3">Omzet</th>
                        <th class="px-4 py-3">Kontribusi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $serviceBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr class="transition hover:bg-slate-50/60">
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-blue-50 text-blue-600">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/></svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-extrabold text-slate-900"><?php echo e($service['name']); ?></p>
                                        <p class="mt-0.5 text-[8px] font-semibold text-slate-400 sm:hidden"><?php echo e($service['orders']); ?> pesanan selesai</p>
                                    </div>
                                </div>
                            </td>
                            <td class="hidden px-4 py-4 text-[10px] font-bold text-slate-700 sm:table-cell"><?php echo e($service['orders']); ?></td>
                            <td class="px-4 py-4 text-[10px] font-extrabold text-slate-900">Rp<?php echo e(number_format($service['revenue'], 0, ',', '.')); ?></td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="h-1.5 w-16 overflow-hidden rounded-full bg-slate-200 sm:w-28">
                                        <div class="h-full rounded-full bg-blue-500" style="width: <?php echo e(min(100, max(2, (int) round($service['percent'])))); ?>%"></div>
                                    </div>
                                    <span class="text-[9px] font-bold text-slate-500"><?php echo e(number_format($service['percent'], 1, ',', '.')); ?>%</span>
                                </div>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="4" class="px-4 py-14 text-center">
                                <div class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-slate-50 text-slate-300">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg>
                                </div>
                                <p class="mt-2 text-xs font-extrabold text-slate-600">Belum ada omzet layanan pada periode ini</p>
                                <p class="mt-1 text-[10px] text-slate-400">Pilih periode lain atau selesaikan pesanan terlebih dahulu.</p>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
            <div>
                <h2 class="text-base font-extrabold tracking-tight text-slate-950">Transaksi Selesai</h2>
                <p class="mt-0.5 text-[10px] text-slate-500">Pesanan selesai terbaru pada periode ini.</p>
            </div>
            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-wide text-emerald-700"><?php echo e($transactions->count()); ?> transaksi</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-0 text-left sm:min-w-[860px]">
                <thead>
                    <tr class="bg-slate-50/80 text-[8px] font-extrabold uppercase tracking-[0.08em] text-slate-400">
                        <th class="px-4 py-3">Pesanan</th>
                        <th class="hidden px-4 py-3 sm:table-cell">Pelanggan</th>
                        <th class="hidden px-4 py-3 sm:table-cell">Layanan</th>
                        <th class="px-4 py-3">Selesai</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="hidden px-4 py-3 sm:table-cell">Pembayaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'tenant-revenue-order-'.e($transaction->id).''; ?>wire:key="tenant-revenue-order-<?php echo e($transaction->id); ?>" class="transition hover:bg-slate-50/60">
                            <td class="px-4 py-4">
                                <p class="text-[10px] font-extrabold text-blue-700">#<?php echo e($transaction->order_code); ?></p>
                                <p class="mt-0.5 text-[8px] font-semibold text-slate-400 sm:hidden"><?php echo e($transaction->customer?->name ?? 'Pelanggan'); ?> &middot; <?php echo e($transaction->service?->name ?? 'Layanan'); ?></p>
                            </td>
                            <td class="hidden px-4 py-4 sm:table-cell">
                                <p class="text-[10px] font-extrabold text-slate-900"><?php echo e($transaction->customer?->name ?? 'Pelanggan'); ?></p>
                                <p class="mt-0.5 text-[9px] text-slate-400"><?php echo e($transaction->customer?->phone ?? '-'); ?></p>
                            </td>
                            <td class="hidden px-4 py-4 sm:table-cell">
                                <p class="text-[10px] font-bold text-slate-800"><?php echo e($transaction->service?->name ?? 'Layanan'); ?></p>
                                <p class="mt-0.5 text-[8px] text-slate-400"><?php echo e($transaction->service?->estimated_duration ?? 2); ?> hari</p>
                            </td>
                            <td class="px-4 py-4">
                                <p class="text-[9px] font-semibold text-slate-600"><?php echo e($transaction->updated_at?->locale('id')->translatedFormat('d M Y')); ?></p>
                                <p class="mt-0.5 text-[9px] text-slate-400"><?php echo e($transaction->updated_at?->timezone('Asia/Jakarta')->format('H.i')); ?> WIB</p>
                            </td>
                            <td class="px-4 py-4 text-[10px] font-extrabold text-slate-900">
                                Rp<?php echo e(number_format((float) ($transaction->total_price ?? $transaction->total ?? 0), 0, ',', '.')); ?>

                                <p class="mt-0.5 text-[8px] font-semibold text-emerald-600 sm:hidden"><?php echo e($transaction->payment_status ?: 'Lunas'); ?></p>
                            </td>
                            <td class="hidden px-4 py-4 sm:table-cell">
                                <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-[8px] font-extrabold text-emerald-700"><?php echo e($transaction->payment_status ?: 'Lunas'); ?></span>
                                <p class="mt-1 text-[8px] font-semibold text-slate-400"><?php echo e($transaction->payment_method ?: 'COD'); ?></p>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="6" class="px-4 py-14 text-center">
                                <div class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-slate-50 text-slate-300">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M6 2h9l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Z"/><path d="M14 2v6h6"/></svg>
                                </div>
                                <p class="mt-2 text-xs font-extrabold text-slate-600">Belum ada transaksi selesai</p>
                                <p class="mt-1 text-[10px] text-slate-400">Transaksi yang selesai akan muncul otomatis di sini.</p>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php /**PATH D:\laragon\www\Laundry-Multitenant-terintegrasi\Laundry-Multitenant\resources\views/livewire/tenant-revenue-report.blade.php ENDPATH**/ ?>