<div class="mx-auto max-w-6xl px-5 py-8 sm:py-10">
    <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-gradient-to-br from-[#1e3a8a] via-blue-700 to-cyan-500 px-6 py-7 text-white shadow-xl shadow-blue-950/10 sm:px-8 sm:py-8">
        <div class="flex flex-wrap items-start justify-between gap-5">
            <div class="flex items-center gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($user->profilePhotoUrl()): ?>
                    <img src="<?php echo e($user->profilePhotoUrl()); ?>" alt="Foto profil <?php echo e($user->name); ?>" class="h-16 w-16 shrink-0 rounded-2xl object-cover ring-1 ring-white/30">
                <?php else: ?>
                    <span class="grid h-16 w-16 shrink-0 place-items-center rounded-2xl bg-white/15 text-2xl font-extrabold uppercase ring-1 ring-white/20"><?php echo e(mb_substr($user->name, 0, 1)); ?></span>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-blue-100">Profil Saya</p>
                    <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl"><?php echo e($user->name); ?></h1>
                    <p class="mt-1 text-xs font-semibold text-blue-50/80"><?php echo e($user->email); ?></p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1.5 text-[10px] font-extrabold text-white ring-1 ring-white/20">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                <?php echo e($roleLabel); ?>

            </span>
        </div>
    </section>

    <section class="mt-4 grid gap-3 sm:grid-cols-3">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
            ['Total Pesanan', $totalOrders, 'blue'],
            ['Pesanan Aktif', $activeOrders, 'amber'],
            ['Pesanan Selesai', $completedOrders, 'emerald'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $tone]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
                <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400"><?php echo e($label); ?></p>
                <p class="mt-2 text-2xl font-extrabold tracking-tight <?php echo e($tone === 'amber' ? 'text-amber-600' : ($tone === 'emerald' ? 'text-emerald-600' : 'text-blue-700')); ?>"><?php echo e($value); ?></p>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
    </section>

    <div class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1fr)_360px]">
        <div class="space-y-4">
            <form wire:submit="saveProfile" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-extrabold tracking-tight text-slate-950">Informasi Akun</h2>
                        <p class="mt-0.5 text-[10px] text-slate-500">Perbarui nama, email, dan nomor telepon yang terhubung ke akunmu.</p>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($profileFeedback !== ''): ?>
                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700"><?php echo e($profileFeedback); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="profile-name" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nama Lengkap</label>
                        <input id="profile-name" type="text" wire:model="name" maxlength="100" autocomplete="name" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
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
                        <label for="profile-email" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Email / Username Login</label>
                        <input id="profile-email" type="email" wire:model="email" maxlength="255" autocomplete="email" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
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
                        <label for="profile-phone" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nomor Telepon</label>
                        <input id="profile-phone" type="text" wire:model="phone" maxlength="30" autocomplete="tel" placeholder="08xxxxxxxxxx" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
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

                <div class="mt-4 flex justify-end border-t border-slate-100 pt-4">
                    <button type="submit" wire:loading.attr="disabled" wire:target="saveProfile" class="rounded-lg bg-blue-600 px-5 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-blue-700 disabled:opacity-60">
                        <span wire:loading.remove wire:target="saveProfile">Simpan Profil</span>
                        <span wire:loading wire:target="saveProfile">Menyimpan...</span>
                    </button>
                </div>
            </form>

            <form wire:submit="updatePassword" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <h2 class="text-base font-extrabold tracking-tight text-slate-950">Ubah Password</h2>
                <p class="mt-0.5 text-[10px] text-slate-500">Gunakan password yang kuat dan tidak dipakai di akun lain.</p>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($passwordFeedback !== ''): ?>
                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700"><?php echo e($passwordFeedback); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="profile-current-password" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Password Saat Ini</label>
                        <input id="profile-current-password" type="password" wire:model="current_password" autocomplete="current-password" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label for="profile-password" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Password Baru</label>
                        <input id="profile-password" type="password" wire:model="password" autocomplete="new-password" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label for="profile-password-confirmation" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Konfirmasi Password Baru</label>
                        <input id="profile-password-confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    </div>
                </div>

                <div class="mt-4 flex justify-end border-t border-slate-100 pt-4">
                    <button type="submit" wire:loading.attr="disabled" wire:target="updatePassword" class="rounded-lg bg-slate-900 px-5 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-slate-800 disabled:opacity-60">
                        <span wire:loading.remove wire:target="updatePassword">Ubah Password</span>
                        <span wire:loading wire:target="updatePassword">Memproses...</span>
                    </button>
                </div>
            </form>
        </div>

        <aside class="space-y-4">
            <?php echo $__env->make('partials.profile-photo-cropper', [
                'photo' => $photo,
                'existingPhotoPath' => $existingPhotoPath,
                'feedback' => $photoFeedback,
                'title' => 'Foto Profil',
                'description' => 'Foto akun pelanggan yang tampil di header. Pilih foto, atur posisi, lalu simpan.',
                'initial' => mb_substr($user->name, 0, 1),
                'saveAction' => 'updatePhoto',
                'removeAction' => 'removePhoto',
                'photoProperty' => 'photo',
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Ringkasan Akun</p>
                <div class="mt-3 space-y-2 text-[10px]">
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Status akun</span><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[8px] font-extrabold text-emerald-700"><?php echo e($user->status ?: 'Aktif'); ?></span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Peran</span><span class="font-bold text-slate-700"><?php echo e($roleLabel); ?></span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Bergabung</span><span class="font-bold text-slate-700"><?php echo e($user->created_at?->locale('id')->translatedFormat('d M Y') ?? '-'); ?></span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Telepon</span><span class="font-bold text-slate-700"><?php echo e($user->phone ?: '-'); ?></span></div>
                </div>
            </section>

            <section class="rounded-2xl border border-blue-100 bg-blue-50/70 p-5 shadow-sm">
                <p class="text-[9px] font-extrabold uppercase tracking-wide text-blue-700">Pesanan Saya</p>
                <p class="mt-2 text-[10px] leading-5 text-slate-500">Lihat status cucian, riwayat pesanan, dan invoice dari akun ini.</p>
                <a href="<?php echo e(route('customer.orders.index')); ?>" class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-blue-700">
                    Buka Pesanan Saya
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </section>
        </aside>
    </div>
</div>
<?php /**PATH D:\laragon\www\Laundry-Multitenant-terintegrasi\Laundry-Multitenant\resources\views/livewire/customer-profile.blade.php ENDPATH**/ ?>