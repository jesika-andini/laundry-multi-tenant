<div class="space-y-4">
    <section class="flex flex-wrap items-end justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-teal-600">Manajemen Mitra</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950">Data Tenant</h1>
            <p class="mt-1 text-[11px] text-slate-500">Tambah, ubah, dan atur status seluruh usaha laundry di LaundryMap.</p>
        </div>
        <button type="button" wire:click="openCreate" class="rounded-lg bg-teal-600 px-5 py-3 text-[10px] font-extrabold text-white shadow-sm transition hover:bg-teal-700">+ Tambah Tenant</button>
    </section>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($feedback !== ''): ?>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700"><?php echo e($feedback); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
            ['Total Tenant', $totalTenants, 'bg-slate-50 text-slate-700', 'border-slate-200'],
            ['Aktif', $activeTenants, 'bg-emerald-50 text-emerald-700', 'border-emerald-100'],
            ['Pending', $pendingTenants, 'bg-amber-50 text-amber-700', 'border-amber-100'],
            ['Nonaktif', $inactiveTenants, 'bg-rose-50 text-rose-700', 'border-rose-100'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $count, $classes, $border]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="rounded-2xl border <?php echo e($border); ?> <?php echo e($classes); ?> p-4 shadow-sm">
                <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] opacity-70"><?php echo e($label); ?></p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight"><?php echo e($count); ?></p>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
            <div>
                <h2 class="text-base font-extrabold tracking-tight text-slate-950">Daftar Tenant</h2>
                <p class="mt-0.5 text-[10px] text-slate-500">Menampilkan <?php echo e($tenants->count()); ?> dari <?php echo e($tenants->total()); ?> tenant.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari nama, owner, kontak..." class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 sm:w-56">
                <select wire:model.live="statusFilter" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-bold text-slate-600 outline-none focus:border-teal-400">
                    <option value="semua">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Pending">Pending</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[480px] text-left sm:min-w-[720px] md:min-w-[1050px]">
                <thead>
                    <tr class="bg-slate-50/80 text-[8px] font-extrabold uppercase tracking-[0.08em] text-slate-400">
                        <th class="px-4 py-3">Tenant</th>
                        <th class="hidden px-4 py-3 md:table-cell">Kontak</th>
                        <th class="hidden px-4 py-3 lg:table-cell">Operasional</th>
                        <th class="px-4 py-3">Omzet Selesai</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $tenants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tenant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $statusClasses = match ($tenant->status) {
                                'Aktif' => 'bg-emerald-100 text-emerald-700',
                                'Nonaktif' => 'bg-rose-100 text-rose-700',
                                default => 'bg-amber-100 text-amber-700',
                            };
                            $tenantAdmin = $tenant->adminUsers->first();
                        ?>
                        <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'tenant-row-'.e($tenant->id).''; ?>wire:key="tenant-row-<?php echo e($tenant->id); ?>" class="align-top transition hover:bg-slate-50/60">
                            <td class="px-4 py-4">
                                <div class="flex items-start gap-2.5">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-teal-50 text-xs font-extrabold text-teal-700"><?php echo e(mb_substr($tenant->name, 0, 1)); ?></span>
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-extrabold text-slate-900"><?php echo e($tenant->name); ?></p>
                                        <p class="mt-0.5 text-[9px] text-slate-400">ID <?php echo e($tenant->id); ?> &middot; <?php echo e($tenant->owner ?: 'Pemilik belum diisi'); ?></p>
                                        <p class="mt-1 text-[8px] font-semibold <?php echo e($tenantAdmin ? 'text-teal-600' : 'text-amber-600'); ?>">
                                            <?php echo e($tenantAdmin ? 'Login: '.$tenantAdmin->email : ($tenant->status === 'Pending' ? 'Akun dibuat setelah aktivasi' : 'Akun login belum dibuat')); ?>

                                        </p>
                                        <p class="mt-1 text-[8px] text-slate-400 md:hidden"><?php echo e($tenant->phone ?: '-'); ?> &middot; <?php echo e($tenant->address ?: '-'); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="hidden px-4 py-4 md:table-cell">
                                <p class="text-[10px] font-semibold text-slate-700"><?php echo e($tenant->phone ?: '-'); ?></p>
                                <p class="mt-0.5 text-[9px] text-slate-400"><?php echo e($tenant->email ?: '-'); ?></p>
                                <p class="mt-1 max-w-[220px] truncate text-[8px] text-slate-400"><?php echo e($tenant->address ?: '-'); ?></p>
                            </td>
                            <td class="hidden px-4 py-4 lg:table-cell">
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="rounded-md bg-slate-100 px-2 py-1 text-[8px] font-bold text-slate-600"><?php echo e($tenant->services_count); ?> layanan</span>
                                    <span class="rounded-md bg-blue-50 px-2 py-1 text-[8px] font-bold text-blue-600"><?php echo e($tenant->orders_count); ?> pesanan</span>
                                    <span class="rounded-md bg-amber-50 px-2 py-1 text-[8px] font-bold text-amber-600"><?php echo e($tenant->complaints_count); ?> komplain</span>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <p class="text-[10px] font-extrabold text-slate-900">Rp<?php echo e(number_format((float) ($tenant->total_revenue ?? 0), 0, ',', '.')); ?></p>
                                <p class="mt-0.5 text-[8px] font-semibold text-slate-400">dari pesanan selesai</p>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[8px] font-extrabold <?php echo e($statusClasses); ?>"><?php echo e($tenant->status ?: 'Pending'); ?></span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tenantAdmin): ?>
                                        <a href="<?php echo e(route('admin.tenant-admins.edit', $tenantAdmin->id)); ?>" class="rounded-lg bg-teal-50 px-3 py-2 text-[9px] font-extrabold text-teal-700 transition hover:bg-teal-100">Akun</a>
                                    <?php elseif($tenant->status === 'Pending'): ?>
                                        <span class="rounded-lg bg-amber-50 px-3 py-2 text-[9px] font-extrabold text-amber-700">Menunggu aktivasi</span>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('admin.tenant-admins.create', ['tenant_id' => $tenant->id])); ?>" class="rounded-lg bg-amber-50 px-3 py-2 text-[9px] font-extrabold text-amber-700 transition hover:bg-amber-100">+ Akun</a>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <button type="button" wire:click="openEdit(<?php echo e($tenant->id); ?>)" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[9px] font-extrabold text-slate-600 transition hover:border-teal-200 hover:text-teal-700">Edit</button>
                                    <button type="button" wire:click="toggleStatus(<?php echo e($tenant->id); ?>)" class="rounded-lg px-3 py-2 text-[9px] font-extrabold transition <?php echo e($tenant->status === 'Aktif' ? 'bg-rose-50 text-rose-600 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100'); ?>"><?php echo e($tenant->status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan'); ?></button>
                                </div>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="6" class="px-4 py-14 text-center">
                                <div class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-slate-50 text-slate-300">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 21V8l8-5 8 5v13"/><path d="M9 21v-6h6v6"/></svg>
                                </div>
                                <p class="mt-2 text-xs font-extrabold text-slate-600">Belum ada tenant pada filter ini</p>
                                <p class="mt-1 text-[10px] text-slate-400">Tambahkan tenant baru atau ubah kata kunci pencarian.</p>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-4 py-3 sm:px-5">
            <p class="text-[9px] font-semibold text-slate-400">Halaman <?php echo e($tenants->currentPage()); ?> dari <?php echo e($tenants->lastPage()); ?></p>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tenants->hasPages()): ?>
                <div><?php echo e($tenants->links()); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showModal): ?>
        <div class="fixed inset-0 z-[100] flex items-end justify-center bg-slate-950/50 p-0 backdrop-blur-sm sm:items-center sm:p-5" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'tenant-form-modal'; ?>wire:key="tenant-form-modal">
            <button type="button" class="absolute inset-0 h-full w-full cursor-default" wire:click="closeModal" aria-label="Tutup form tenant"></button>
            <form wire:submit="save" class="relative z-10 max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-t-2xl bg-white shadow-2xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-4">
                    <div>
                        <p class="text-[8px] font-extrabold uppercase tracking-[0.14em] text-teal-600"><?php echo e($editingTenantId ? 'Perbarui Data' : 'Tenant Baru'); ?></p>
                        <h3 class="mt-0.5 text-base font-extrabold text-slate-950"><?php echo e($editingTenantId ? 'Edit Tenant' : 'Tambah Tenant'); ?></h3>
                        <p class="mt-1 text-[9px] text-slate-500">Lengkapi informasi usaha laundry di bawah ini.</p>
                    </div>
                    <button type="button" wire:click="closeModal" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:text-slate-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>

                <div class="space-y-4 p-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nama Laundry</label>
                            <input type="text" wire:model="name" maxlength="100" placeholder="Nama usaha laundry" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-teal-400 focus:ring-2 focus:ring-teal-100">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nama Pemilik</label>
                            <input type="text" wire:model="owner" maxlength="100" placeholder="Nama pemilik outlet" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-teal-400 focus:ring-2 focus:ring-teal-100">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['owner'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Email</label>
                            <input type="email" wire:model="email" maxlength="100" placeholder="email@laundry.com" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-teal-400 focus:ring-2 focus:ring-teal-100">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nomor Telepon</label>
                            <input type="text" wire:model="phone" maxlength="20" placeholder="08xxxxxxxxxx" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-teal-400 focus:ring-2 focus:ring-teal-100">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Alamat</label>
                        <textarea wire:model="address" rows="2" maxlength="1000" placeholder="Alamat lengkap outlet" class="w-full resize-none rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-teal-400 focus:ring-2 focus:ring-teal-100"></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Deskripsi</label>
                        <textarea wire:model="description" rows="2" maxlength="2000" placeholder="Jenis layanan atau deskripsi singkat" class="w-full resize-none rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-teal-400 focus:ring-2 focus:ring-teal-100"></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Status Tenant</label>
                        <select wire:model="status" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-[11px] font-bold text-slate-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100">
                            <option value="Pending">Pending</option>
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editingTenantId): ?>
                        <div class="rounded-xl border border-teal-100 bg-teal-50/70 px-3.5 py-3">
                            <p class="text-[9px] font-extrabold uppercase tracking-wide text-teal-700">Akun Login Tenant</p>
                            <p class="mt-1 text-[9px] leading-4 text-slate-500">Email/username dan password akun pengelola tenant dikelola terpisah dari data outlet.</p>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editingAdminId): ?>
                                <a href="<?php echo e(route('admin.tenant-admins.edit', $editingAdminId)); ?>" class="mt-2 inline-flex items-center gap-1 text-[9px] font-extrabold text-teal-700 hover:underline">Ubah email/username atau password &rarr;</a>
                            <?php else: ?>
                                <a href="<?php echo e(route('admin.tenant-admins.create', ['tenant_id' => $editingTenantId])); ?>" class="mt-2 inline-flex items-center gap-1 text-[9px] font-extrabold text-amber-700 hover:underline">Buat akun login tenant &rarr;</a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="button" wire:click="closeModal" class="rounded-lg border border-slate-200 px-4 py-2.5 text-[10px] font-extrabold text-slate-600">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="save" class="rounded-lg bg-teal-600 px-5 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-teal-700 disabled:opacity-60"><?php echo e($editingTenantId ? 'Simpan Perubahan' : 'Simpan Tenant'); ?></button>
                    </div>
                </div>
            </form>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\laragon\www\Laundry-Multitenant-terintegrasi\Laundry-Multitenant\resources\views/livewire/admin/tenant-manager.blade.php ENDPATH**/ ?>