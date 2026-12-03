<div class="space-y-4">
    <section class="flex flex-wrap items-end justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-blue-600">Katalog Outlet</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950">Layanan Tenant</h1>
            <p class="mt-1 text-[11px] text-slate-500">Kelola paket layanan, harga, dan estimasi pengerjaan <?php echo e($tenant->name); ?>.</p>
        </div>
        <button type="button" wire:click="openCreate" class="rounded-lg bg-blue-600 px-5 py-3 text-[10px] font-extrabold text-white shadow-sm transition hover:bg-blue-700">+ Tambah Layanan</button>
    </section>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($feedback !== ''): ?>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700"><?php echo e($feedback); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
            ['Total Layanan', $totalServices, 'bg-slate-50 text-slate-700', 'border-slate-200'],
            ['Aktif', $activeServices, 'bg-emerald-50 text-emerald-700', 'border-emerald-100'],
            ['Nonaktif', $inactiveServices, 'bg-rose-50 text-rose-700', 'border-rose-100'],
            ['Rata-rata Harga', 'Rp'.number_format($averagePrice, 0, ',', '.'), 'bg-blue-50 text-blue-700', 'border-blue-100'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $classes, $border]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="rounded-2xl border <?php echo e($border); ?> <?php echo e($classes); ?> p-4 shadow-sm">
                <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] opacity-70"><?php echo e($label); ?></p>
                <p class="mt-2 text-2xl font-extrabold tracking-tight"><?php echo e($value); ?></p>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-base font-extrabold tracking-tight text-slate-950">Fasilitas Workshop</h2>
                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[8px] font-extrabold text-blue-700"><?php echo e($facilityCount); ?>/<?php echo e($facilityLimit); ?> foto</span>
                </div>
                <p class="mt-0.5 text-[10px] text-slate-500">Foto ini tampil di bagian fasilitas workshop pada halaman detail outlet pelanggan.</p>
            </div>
            <button type="button" wire:click="openFacilityCreate" <?php if($facilityCount >= $facilityLimit): echo 'disabled'; endif; ?> class="rounded-lg bg-blue-600 px-4 py-2.5 text-[9px] font-extrabold text-white shadow-sm transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">+ Tambah Foto Fasilitas</button>
        </div>

        <div class="p-4 sm:p-5">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($facilities->isNotEmpty()): ?>
                <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $facilities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <figure <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'tenant-facility-'.e($facility->id).''; ?>wire:key="tenant-facility-<?php echo e($facility->id); ?>" class="group overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                            <div class="relative">
                                <img src="<?php echo e($facility->imageUrl()); ?>" alt="<?php echo e($facility->title); ?>" class="h-40 w-full object-cover" loading="lazy">
                                <div class="absolute inset-x-0 top-0 flex justify-end gap-1.5 bg-gradient-to-b from-slate-950/50 to-transparent p-2">
                                    <button type="button" wire:click="openFacilityEdit(<?php echo e($facility->id); ?>)" class="rounded-lg bg-white/95 px-2.5 py-1.5 text-[8px] font-extrabold text-slate-700 shadow-sm transition hover:text-blue-700">Edit</button>
                                    <button type="button" wire:click="deleteFacility(<?php echo e($facility->id); ?>)" wire:confirm="Hapus foto fasilitas ini?" class="rounded-lg bg-white/95 px-2.5 py-1.5 text-[8px] font-extrabold text-rose-600 shadow-sm transition hover:bg-rose-50">Hapus</button>
                                </div>
                            </div>
                            <figcaption class="p-3">
                                <p class="text-[11px] font-extrabold text-slate-900"><?php echo e($facility->title); ?></p>
                                <p class="mt-1 line-clamp-2 text-[9px] leading-4 text-slate-500"><?php echo e($facility->caption ?: 'Foto fasilitas workshop '.$tenant->name.'.'); ?></p>
                            </figcaption>
                        </figure>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-10 text-center">
                    <div class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-white text-slate-300 shadow-sm">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 15-5-5L5 19"/></svg>
                    </div>
                    <p class="mt-3 text-xs font-extrabold text-slate-600">Belum ada foto fasilitas workshop</p>
                    <p class="mx-auto mt-1 max-w-sm text-[10px] leading-4 text-slate-400">Tambahkan foto mesin, area produksi, atau perlengkapan outlet. Selama belum ada foto, halaman pelanggan memakai galeri bawaan.</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
            <div>
                <h2 class="text-base font-extrabold tracking-tight text-slate-950">Daftar Layanan</h2>
                <p class="mt-0.5 text-[10px] text-slate-500">Layanan aktif otomatis tampil di halaman pelanggan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari layanan..." class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 sm:w-48">
                <select wire:model.live="statusFilter" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-bold text-slate-600 outline-none focus:border-blue-400">
                    <option value="semua">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[480px] text-left sm:min-w-[680px] md:min-w-[860px]">
                <thead>
                    <tr class="bg-slate-50/80 text-[8px] font-extrabold uppercase tracking-[0.08em] text-slate-400">
                        <th class="px-4 py-3">Layanan</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="hidden px-4 py-3 md:table-cell">Estimasi</th>
                        <th class="hidden px-4 py-3 md:table-cell">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'tenant-service-'.e($service->id).''; ?>wire:key="tenant-service-<?php echo e($service->id); ?>" class="align-top transition hover:bg-slate-50/60">
                            <td class="px-4 py-4">
                                <div class="flex items-start gap-2.5">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($service->image_path): ?>
                                        <img src="<?php echo e($service->imageUrl()); ?>" alt="<?php echo e($service->name); ?>" class="h-11 w-11 shrink-0 rounded-xl object-cover ring-1 ring-slate-200" loading="lazy">
                                    <?php else: ?>
                                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-blue-50 text-blue-600">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/></svg>
                                        </span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-extrabold text-slate-900"><?php echo e($service->name); ?></p>
                                        <p class="mt-0.5 max-w-[220px] text-[9px] leading-4 text-slate-400 sm:max-w-[320px]"><?php echo e($service->description ?: 'Belum ada deskripsi layanan.'); ?></p>
                                        <p class="mt-1 text-[8px] font-bold text-slate-500 md:hidden"><?php echo e((int) ($service->estimated_duration ?? 2)); ?> hari &middot; <span class="<?php echo e($this->statusClasses($service->status)); ?> rounded-full px-1.5 py-0.5"><?php echo e($service->status ?: 'Nonaktif'); ?></span></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <p class="text-[10px] font-extrabold text-slate-900">Rp<?php echo e(number_format((float) $service->price, 0, ',', '.')); ?></p>
                                <p class="mt-0.5 text-[8px] font-semibold text-slate-400">per <?php echo e($this->unitLabel($service->unit)); ?></p>
                            </td>
                            <td class="hidden px-4 py-4 md:table-cell">
                                <p class="text-[10px] font-bold text-slate-700"><?php echo e((int) ($service->estimated_duration ?? 2)); ?> hari</p>
                                <p class="mt-0.5 text-[8px] font-semibold text-slate-400">waktu pengerjaan</p>
                            </td>
                            <td class="hidden px-4 py-4 md:table-cell">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[8px] font-extrabold <?php echo e($this->statusClasses($service->status)); ?>"><?php echo e($service->status ?: 'Nonaktif'); ?></span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <button type="button" wire:click="openEdit(<?php echo e($service->id); ?>)" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[9px] font-extrabold text-slate-600 transition hover:border-blue-200 hover:text-blue-700">Edit</button>
                                    <button type="button" wire:click="toggleStatus(<?php echo e($service->id); ?>)" class="rounded-lg px-3 py-2 text-[9px] font-extrabold transition <?php echo e($service->status === 'Aktif' ? 'bg-rose-50 text-rose-600 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100'); ?>"><?php echo e($service->status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan'); ?></button>
                                    <button type="button" wire:click="deleteService(<?php echo e($service->id); ?>)" wire:confirm="Hapus layanan ini?" class="rounded-lg bg-slate-100 px-3 py-2 text-[9px] font-extrabold text-slate-500 transition hover:bg-slate-200 hover:text-slate-700">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="5" class="px-4 py-14 text-center">
                                <div class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-slate-50 text-slate-300">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V4h9l8.6 8.6a1.1 1.1 0 0 1 0 1.8Z"/><circle cx="7.5" cy="8.5" r="1.2"/></svg>
                                </div>
                                <p class="mt-2 text-xs font-extrabold text-slate-600">Belum ada layanan pada filter ini</p>
                                <p class="mt-1 text-[10px] text-slate-400">Tambahkan layanan baru agar pelanggan bisa memesan.</p>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-4 py-3 sm:px-5">
            <p class="text-[9px] font-semibold text-slate-400">Menampilkan <?php echo e($services->count()); ?> layanan untuk <?php echo e($tenant->name); ?>.</p>
        </div>
    </section>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showModal): ?>
        <div class="fixed inset-0 z-[100] flex items-end justify-center bg-slate-950/50 p-0 backdrop-blur-sm sm:items-center sm:p-5" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'tenant-service-modal'; ?>wire:key="tenant-service-modal">
            <button type="button" class="absolute inset-0 h-full w-full cursor-default" wire:click="closeModal" aria-label="Tutup form layanan"></button>
            <form wire:submit="save" class="relative z-10 max-h-[92vh] w-full max-w-xl overflow-y-auto rounded-t-2xl bg-white shadow-2xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-4">
                    <div>
                        <p class="text-[8px] font-extrabold uppercase tracking-[0.14em] text-blue-600"><?php echo e($editingServiceId ? 'Perbarui Layanan' : 'Layanan Baru'); ?></p>
                        <h3 class="mt-0.5 text-base font-extrabold text-slate-950"><?php echo e($editingServiceId ? 'Edit Layanan' : 'Tambah Layanan'); ?></h3>
                        <p class="mt-1 text-[9px] text-slate-500">Layanan aktif akan langsung muncul di katalog pelanggan.</p>
                    </div>
                    <button type="button" wire:click="closeModal" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:text-slate-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>

                <div class="space-y-4 p-5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                        <div class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[10px] font-semibold text-rose-700"><?php echo e($errors->first()); ?></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div>
                        <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nama Layanan</label>
                        <input type="text" wire:model="name" maxlength="100" placeholder="Contoh: Cuci Setrika Express" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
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
                        <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Deskripsi</label>
                        <textarea wire:model="description" rows="3" maxlength="500" placeholder="Jelaskan proses atau keunggulan layanan..." class="w-full resize-none rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100"></textarea>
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
                        <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Foto Layanan / Fasilitas</label>
                        <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 p-3">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                <div class="grid h-28 w-full shrink-0 place-items-center overflow-hidden rounded-lg border border-slate-200 bg-white sm:h-20 sm:w-28">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($image): ?>
                                        <img src="<?php echo e($image->temporaryUrl()); ?>" alt="Pratinjau foto layanan" class="h-full w-full object-cover">
                                    <?php elseif($existingImagePath && ! $removeImage): ?>
                                        <img src="<?php echo e(\Illuminate\Support\Facades\Storage::disk('public')->url($existingImagePath)); ?>" alt="Foto layanan" class="h-full w-full object-cover">
                                    <?php else: ?>
                                        <div class="text-center text-slate-300">
                                            <svg class="mx-auto h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 15-5-5L5 19"/></svg>
                                            <p class="mt-1 text-[8px] font-bold">Belum ada foto</p>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <input type="file" wire:model="image" accept="image/png,image/jpeg,image/webp" class="block w-full text-[10px] font-semibold text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-2 file:text-[9px] file:font-extrabold file:text-white hover:file:bg-blue-700">
                                    <p class="mt-1 text-[8px] leading-4 text-slate-400">JPG, PNG, atau WebP maks. 2 MB. Foto tampil di katalog dan galeri fasilitas pelanggan.</p>
                                    <div class="mt-1 flex flex-wrap items-center gap-2">
                                        <span wire:loading wire:target="image" class="text-[8px] font-bold text-blue-600">Mengunggah...</span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($existingImagePath && ! $removeImage): ?>
                                            <button type="button" wire:click="$set('removeImage', true)" class="rounded-md bg-rose-50 px-2 py-1 text-[8px] font-extrabold text-rose-600">Hapus foto</button>
                                        <?php elseif($removeImage): ?>
                                            <button type="button" wire:click="$set('removeImage', false)" class="rounded-md bg-slate-100 px-2 py-1 text-[8px] font-extrabold text-slate-600">Batal hapus</button>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Harga</label>
                            <input type="number" wire:model="price" min="0" max="10000000" step="500" placeholder="15000" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Satuan</label>
                            <select wire:model="unit" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-[11px] font-bold text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                                <option value="kg">Kilogram (kg)</option>
                                <option value="satuan">Satuan</option>
                            </select>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['unit'];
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
                            <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Estimasi Pengerjaan</label>
                            <div class="flex items-center gap-2">
                                <input type="number" wire:model="estimatedDuration" min="1" max="30" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                                <span class="shrink-0 text-[10px] font-bold text-slate-500">hari</span>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['estimatedDuration'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Status</label>
                            <select wire:model="status" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-[11px] font-bold text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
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
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="button" wire:click="closeModal" class="rounded-lg border border-slate-200 px-4 py-2.5 text-[10px] font-extrabold text-slate-600">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="save" class="rounded-lg bg-blue-600 px-5 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-blue-700 disabled:opacity-60"><?php echo e($editingServiceId ? 'Simpan Perubahan' : 'Simpan Layanan'); ?></button>
                    </div>
                </div>
            </form>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showFacilityModal): ?>
        <div class="fixed inset-0 z-[100] flex items-end justify-center bg-slate-950/50 p-0 backdrop-blur-sm sm:items-center sm:p-5" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'tenant-facility-modal'; ?>wire:key="tenant-facility-modal">
            <button type="button" class="absolute inset-0 h-full w-full cursor-default" wire:click="closeFacilityModal" aria-label="Tutup form fasilitas"></button>
            <form wire:submit="saveFacility" class="relative z-10 max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-t-2xl bg-white shadow-2xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-4">
                    <div>
                        <p class="text-[8px] font-extrabold uppercase tracking-[0.14em] text-blue-600"><?php echo e($editingFacilityId ? 'Perbarui Fasilitas' : 'Fasilitas Baru'); ?></p>
                        <h3 class="mt-0.5 text-base font-extrabold text-slate-950"><?php echo e($editingFacilityId ? 'Edit Foto Fasilitas' : 'Tambah Foto Fasilitas'); ?></h3>
                        <p class="mt-1 text-[9px] text-slate-500">Foto dan keterangan akan tampil di halaman detail outlet pelanggan.</p>
                    </div>
                    <button type="button" wire:click="closeFacilityModal" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:text-slate-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>

                <div class="space-y-4 p-5">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                        <div class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[10px] font-semibold text-rose-700"><?php echo e($errors->first()); ?></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div>
                        <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nama Fasilitas</label>
                        <input type="text" wire:model="facilityTitle" maxlength="100" placeholder="Contoh: Mesin Cuci Industri" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['facilityTitle'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Keterangan Singkat</label>
                        <textarea wire:model="facilityCaption" rows="2" maxlength="200" placeholder="Contoh: Kapasitas besar, hemat listrik, dan aman untuk semua bahan." class="w-full resize-none rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100"></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['facilityCaption'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Foto Fasilitas</label>
                        <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 p-3">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                <div class="grid h-32 w-full shrink-0 place-items-center overflow-hidden rounded-lg border border-slate-200 bg-white sm:h-24 sm:w-32">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($facilityImage): ?>
                                        <img src="<?php echo e($facilityImage->temporaryUrl()); ?>" alt="Pratinjau foto fasilitas" class="h-full w-full object-cover">
                                    <?php elseif($existingFacilityImagePath && ! $removeFacilityImage): ?>
                                        <img src="<?php echo e(\Illuminate\Support\Facades\Storage::disk('public')->url($existingFacilityImagePath)); ?>" alt="Foto fasilitas" class="h-full w-full object-cover">
                                    <?php else: ?>
                                        <div class="text-center text-slate-300">
                                            <svg class="mx-auto h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 15-5-5L5 19"/></svg>
                                            <p class="mt-1 text-[8px] font-bold">Belum ada foto</p>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <input type="file" wire:model="facilityImage" accept="image/png,image/jpeg,image/webp" class="block w-full text-[10px] font-semibold text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-2 file:text-[9px] file:font-extrabold file:text-white hover:file:bg-blue-700">
                                    <p class="mt-1 text-[8px] leading-4 text-slate-400">JPG, PNG, atau WebP maks. 2 MB. Gunakan foto landscape agar tampilan galeri rapi.</p>
                                    <div class="mt-1 flex flex-wrap items-center gap-2">
                                        <span wire:loading wire:target="facilityImage" class="text-[8px] font-bold text-blue-600">Mengunggah...</span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($existingFacilityImagePath && ! $removeFacilityImage): ?>
                                            <button type="button" wire:click="$set('removeFacilityImage', true)" class="rounded-md bg-rose-50 px-2 py-1 text-[8px] font-extrabold text-rose-600">Hapus foto</button>
                                        <?php elseif($removeFacilityImage): ?>
                                            <button type="button" wire:click="$set('removeFacilityImage', false)" class="rounded-md bg-slate-100 px-2 py-1 text-[8px] font-extrabold text-slate-600">Batal hapus</button>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['facilityImage'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="button" wire:click="closeFacilityModal" class="rounded-lg border border-slate-200 px-4 py-2.5 text-[10px] font-extrabold text-slate-600">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="saveFacility,facilityImage" class="rounded-lg bg-blue-600 px-5 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-blue-700 disabled:opacity-60"><?php echo e($editingFacilityId ? 'Simpan Perubahan' : 'Simpan Foto'); ?></button>
                    </div>
                </div>
            </form>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\laragon\www\Laundry-Multitenant-terintegrasi\Laundry-Multitenant\resources\views\livewire\tenant-services.blade.php ENDPATH**/ ?>