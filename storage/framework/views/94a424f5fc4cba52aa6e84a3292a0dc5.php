<div class="space-y-4">
    <section class="flex flex-wrap items-end justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-teal-600">Keuangan Platform</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950">Verifikasi Rekening Tenant</h1>
            <p class="mt-1 max-w-3xl text-[11px] leading-5 text-slate-500">Periksa data usaha dan rekening tenant. Rekening yang sudah terverifikasi dapat dipakai sebagai tujuan pencairan dana.</p>
        </div>
        <span class="inline-flex items-center gap-2 rounded-full border border-teal-100 bg-teal-50 px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-wide text-teal-700">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 4.5 6v6c0 4.5 3.2 7.6 7.5 9 4.3-1.4 7.5-4.5 7.5-9V6L12 3Z"/><path d="m9 12 2 2 4-4"/></svg>
            Verifikasi Merchant
        </span>
    </section>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($feedback !== ''): ?>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700"><?php echo e($feedback); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[9px] font-extrabold uppercase tracking-wide text-slate-400">Total rekening</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-950"><?php echo e($totalCount); ?></p>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
            <p class="text-[9px] font-extrabold uppercase tracking-wide text-amber-700">Menunggu verifikasi</p>
            <p class="mt-2 text-2xl font-extrabold text-amber-950"><?php echo e($pendingCount); ?></p>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
            <p class="text-[9px] font-extrabold uppercase tracking-wide text-emerald-700">Terverifikasi</p>
            <p class="mt-2 text-2xl font-extrabold text-emerald-950"><?php echo e($verifiedCount); ?></p>
        </div>
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
            <p class="text-[9px] font-extrabold uppercase tracking-wide text-rose-700">Ditolak</p>
            <p class="mt-2 text-2xl font-extrabold text-rose-950"><?php echo e($rejectedCount); ?></p>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
            <div>
                <h2 class="text-base font-extrabold tracking-tight text-slate-950">Daftar Rekening</h2>
                <p class="mt-0.5 text-[10px] text-slate-500">Data rekening ditampilkan lengkap untuk kebutuhan verifikasi dan transfer manual.</p>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <?php
                    $filters = [
                        '' => ['label' => 'Semua', 'count' => $totalCount],
                        \App\Models\TenantPaymentAccount::STATUS_PENDING => ['label' => 'Menunggu', 'count' => $pendingCount],
                        \App\Models\TenantPaymentAccount::STATUS_VERIFIED => ['label' => 'Terverifikasi', 'count' => $verifiedCount],
                        \App\Models\TenantPaymentAccount::STATUS_REJECTED => ['label' => 'Ditolak', 'count' => $rejectedCount],
                    ];
                ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $filter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <button type="button" wire:click="$set('statusFilter', '<?php echo e($value); ?>')" class="rounded-lg border px-2.5 py-1.5 text-[9px] font-extrabold transition <?php echo e($statusFilter === $value ? 'border-teal-600 bg-teal-600 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-teal-200 hover:text-teal-700'); ?>">
                        <?php echo e($filter['label']); ?> (<?php echo e($filter['count']); ?>)
                    </button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-[10px]">
                <thead class="bg-slate-50 text-[8px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Tenant / Usaha</th>
                        <th class="px-4 py-3">Rekening Pencairan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $accounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $account): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <tr <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'payment-account-'.e($account->id).''; ?>wire:key="payment-account-<?php echo e($account->id); ?>" class="align-top transition hover:bg-slate-50/60">
                            <td class="px-4 py-4">
                                <div class="flex items-start gap-2.5">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-teal-50 text-[11px] font-extrabold text-teal-700"><?php echo e(mb_substr($account->business_name ?: ($account->tenant?->name ?? 'T'), 0, 1)); ?></span>
                                    <div class="min-w-0">
                                        <p class="font-extrabold text-slate-900"><?php echo e($account->business_name); ?></p>
                                        <p class="mt-0.5 text-[9px] font-semibold text-slate-500"><?php echo e($account->tenant?->name ?? 'Tenant dihapus'); ?></p>
                                        <p class="mt-1 text-[8px] text-slate-400">ID Tenant <?php echo e($account->tenant_id); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <p class="font-extrabold text-slate-800"><?php echo e($account->bank_name); ?></p>
                                <p class="mt-0.5 font-mono text-[11px] font-bold tracking-wide text-slate-900"><?php echo e($account->account_number); ?></p>
                                <p class="mt-1 text-[9px] text-slate-500">a.n. <?php echo e($account->account_owner_name); ?></p>
                                <p class="mt-0.5 text-[8px] text-slate-400">Diajukan <?php echo e($account->submitted_at?->format('d/m/Y H:i') ?? '—'); ?></p>
                            </td>
                            <td class="px-4 py-4">
                                <?php
                                    $badge = match ($account->status) {
                                        \App\Models\TenantPaymentAccount::STATUS_VERIFIED => 'bg-emerald-50 text-emerald-700',
                                        \App\Models\TenantPaymentAccount::STATUS_REJECTED => 'bg-rose-50 text-rose-700',
                                        default => 'bg-amber-50 text-amber-700',
                                    };
                                ?>
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[8px] font-extrabold <?php echo e($badge); ?>"><?php echo e($account->status); ?></span>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($account->isVerified()): ?>
                                    <p class="mt-1.5 text-[8px] text-slate-400">Diverifikasi <?php echo e($account->verified_at?->format('d/m/Y H:i') ?? '—'); ?></p>
                                    <p class="mt-1 max-w-[170px] break-all text-[8px] font-semibold text-slate-500">ID Merchant: <?php echo e($account->provider_account_id ?: 'Belum diisi'); ?></p>
                                <?php elseif($account->status === \App\Models\TenantPaymentAccount::STATUS_REJECTED): ?>
                                    <p class="mt-1.5 max-w-[190px] text-[8px] leading-4 text-rose-600"><?php echo e($account->verification_note ?: 'Tanpa catatan.'); ?></p>
                                <?php else: ?>
                                    <p class="mt-1.5 max-w-[170px] text-[8px] leading-4 text-slate-400">Rekening belum dapat dipakai untuk pencairan.</p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                            <td class="px-4 py-4">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($account->isVerified()): ?>
                                    <span class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-2 text-[9px] font-extrabold text-emerald-700">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg>
                                        Aktif untuk pencairan
                                    </span>
                                <?php else: ?>
                                    <div class="min-w-[300px] space-y-2">
                                        <div class="flex gap-2">
                                            <input type="text" wire:model="providerAccountIds.<?php echo e($account->id); ?>" maxlength="100" placeholder="ID merchant (opsional)" class="min-w-0 flex-1 rounded-lg border border-slate-200 px-2.5 py-2 text-[9px] outline-none focus:border-teal-400">
                                            <button type="button" wire:click="approve(<?php echo e($account->id); ?>)" wire:loading.attr="disabled" wire:target="approve(<?php echo e($account->id); ?>)" class="rounded-lg bg-teal-600 px-3 py-2 text-[9px] font-extrabold text-white transition hover:bg-teal-700 disabled:opacity-60">Setujui</button>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['providerAccountIds.'.$account->id];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <p class="text-[8px] font-semibold text-rose-600"><?php echo e($message); ?></p>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <div class="flex gap-2">
                                            <input type="text" wire:model="verificationNotes.<?php echo e($account->id); ?>" maxlength="500" placeholder="Alasan penolakan" class="min-w-0 flex-1 rounded-lg border border-slate-200 px-2.5 py-2 text-[9px] outline-none focus:border-rose-400">
                                            <button type="button" wire:click="reject(<?php echo e($account->id); ?>)" wire:loading.attr="disabled" wire:target="reject(<?php echo e($account->id); ?>)" class="rounded-lg border border-rose-200 bg-white px-3 py-2 text-[9px] font-extrabold text-rose-600 transition hover:bg-rose-50 disabled:opacity-60">Tolak</button>
                                        </div>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['verificationNotes.'.$account->id];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <p class="text-[8px] font-semibold text-rose-600"><?php echo e($message); ?></p>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </td>
                        </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <tr>
                            <td colspan="4" class="px-4 py-12 text-center">
                                <p class="text-xs font-extrabold text-slate-600">Belum ada rekening tenant pada filter ini.</p>
                                <p class="mt-1 text-[10px] text-slate-400">Rekening akan muncul setelah tenant menyimpan data pembayaran.</p>
                            </td>
                        </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-100 px-4 py-3"><?php echo e($accounts->links()); ?></div>
    </section>
</div>
<?php /**PATH D:\laragon\www\Laundry-Multitenant-terintegrasi\Laundry-Multitenant\resources\views/livewire/admin/tenant-payment-accounts.blade.php ENDPATH**/ ?>