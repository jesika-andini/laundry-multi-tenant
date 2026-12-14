<div class="space-y-4">
    <section class="flex flex-wrap items-end justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-blue-600">Keuangan Outlet</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950">Pengaturan Pembayaran</h1>
            <p class="mt-1 max-w-2xl text-[11px] leading-5 text-slate-500">Lengkapi data usaha dan rekening agar dana pesanan QRIS dapat diverifikasi dan disalurkan ke rekening outlet.</p>
        </div>
        <span class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-blue-50 px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-wide text-blue-700">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2.5" y="5" width="19" height="14" rx="2.5"/><path d="M2.5 10h19"/><path d="M7 15h4"/></svg>
            Rekening Pencairan
        </span>
    </section>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($feedback !== ''): ?>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700"><?php echo e($feedback); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700"><?php echo e($errors->first()); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <form wire:submit="save" class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_340px]">
        <section class="space-y-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-5">
            <div>
                <h2 class="text-sm font-extrabold text-slate-900">Informasi Merchant</h2>
                <p class="mt-1 text-[10px] leading-5 text-slate-500">Data ini digunakan untuk pendaftaran merchant dan verifikasi rekening pencairan.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="payment-business-name" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nama usaha</label>
                    <input id="payment-business-name" type="text" wire:model="businessName" maxlength="100" placeholder="Contoh: Laundry Mawar" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['businessName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="sm:col-span-2">
                    <label for="payment-account-owner" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nama pemilik rekening</label>
                    <input id="payment-account-owner" type="text" wire:model="accountOwnerName" maxlength="100" placeholder="Nama sesuai buku tabungan" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['accountOwnerName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div>
                    <label for="payment-bank-name" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nama bank</label>
                    <input id="payment-bank-name" type="text" wire:model="bankName" maxlength="50" list="payment-bank-options" placeholder="Contoh: BCA" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    <datalist id="payment-bank-options">
                        <option value="BCA"></option>
                        <option value="BRI"></option>
                        <option value="BNI"></option>
                        <option value="Mandiri"></option>
                        <option value="BSI"></option>
                        <option value="CIMB Niaga"></option>
                        <option value="Permata Bank"></option>
                        <option value="Bank Jatim"></option>
                    </datalist>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['bankName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div x-data="{ showAccountNumber: false }">
                    <label for="payment-account-number" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nomor rekening</label>
                    <div class="relative">
                        <input id="payment-account-number" type="password" x-bind:type="showAccountNumber ? 'text' : 'password'" wire:model="accountNumber" inputmode="numeric" maxlength="20" autocomplete="off" placeholder="Nomor rekening" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 pr-10 text-[11px] font-semibold tracking-wider text-slate-700 outline-none placeholder:tracking-normal placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        <button type="button" @click="showAccountNumber = ! showAccountNumber" class="absolute inset-y-0 right-0 grid w-10 place-items-center text-slate-400 transition hover:text-blue-600" :aria-label="showAccountNumber ? 'Sembunyikan nomor rekening' : 'Tampilkan nomor rekening'">
                            <svg x-show="! showAccountNumber" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                            <svg x-show="showAccountNumber" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m3 3 18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a18.5 18.5 0 0 1-3.1 4.2"/><path d="M6.6 6.6A18.6 18.6 0 0 0 2 12s3.5 7 10 7a10.7 10.7 0 0 0 5.4-1.4"/></svg>
                        </button>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['accountNumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-[9px] font-semibold text-rose-600"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                <p class="text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Catatan</p>
                <p class="mt-1 text-[10px] leading-5 text-slate-500">Pastikan nama pemilik rekening sesuai dengan data usaha. Perubahan data rekening akan mengulang proses verifikasi merchant.</p>
            </div>

            <div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="submit" wire:loading.attr="disabled" wire:target="save" class="rounded-lg bg-blue-600 px-5 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-blue-700 disabled:opacity-60">
                    <span wire:loading.remove wire:target="save">Simpan Data Rekening</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </button>
            </div>
        </section>

        <aside class="space-y-4">
            <section class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-5">
                <p class="text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Status Rekening</p>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $account): ?>
                    <div class="mt-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <p class="text-xs font-extrabold text-slate-700">Belum terdaftar</p>
                        <p class="mt-1 text-[10px] leading-5 text-slate-500">Lengkapi data rekening untuk memulai verifikasi merchant.</p>
                    </div>
                <?php elseif($account->status === \App\Models\TenantPaymentAccount::STATUS_VERIFIED): ?>
                    <div class="mt-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3">
                        <p class="flex items-center gap-2 text-xs font-extrabold text-emerald-800">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg>
                            Terverifikasi
                        </p>
                        <p class="mt-1 text-[10px] leading-5 text-emerald-700">Rekening sudah dapat digunakan untuk pencairan dana tenant.</p>
                    </div>
                <?php elseif($account->status === \App\Models\TenantPaymentAccount::STATUS_REJECTED): ?>
                    <div class="mt-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3">
                        <p class="text-xs font-extrabold text-rose-800">Verifikasi ditolak</p>
                        <p class="mt-1 text-[10px] leading-5 text-rose-700"><?php echo e($account->verification_note ?: 'Periksa kembali data rekening, lalu ajukan ulang.'); ?></p>
                    </div>
                <?php else: ?>
                    <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
                        <p class="flex items-center gap-2 text-xs font-extrabold text-amber-900">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16.5h.01"/></svg>
                            Menunggu verifikasi
                        </p>
                        <p class="mt-1 text-[10px] leading-5 text-amber-800">Rekening belum dapat digunakan untuk pencairan sampai verifikasi merchant selesai.</p>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($account): ?>
                    <div class="mt-4 space-y-2 text-[10px]">
                        <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Nama usaha</span><span class="max-w-[60%] text-right font-bold text-slate-800"><?php echo e($account->business_name); ?></span></div>
                        <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Bank</span><span class="font-bold text-slate-800"><?php echo e($account->bank_name); ?></span></div>
                        <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Nomor rekening</span><span class="font-bold tracking-wider text-slate-800"><?php echo e($account->maskedAccountNumber()); ?></span></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($account->provider_account_id): ?>
                            <div class="flex items-start justify-between gap-3"><span class="text-slate-500">ID Merchant</span><span class="max-w-[60%] break-all text-right font-bold text-slate-800"><?php echo e($account->provider_account_id); ?></span></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($account->submitted_at): ?>
                            <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Diajukan</span><span class="font-bold text-slate-700"><?php echo e($account->submitted_at->locale('id')->translatedFormat('d M Y, H:i')); ?></span></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </section>

            <section class="rounded-2xl border border-blue-100 bg-blue-50/60 p-4 shadow-sm">
                <p class="text-[9px] font-extrabold uppercase tracking-wide text-blue-700">Alur Verifikasi</p>
                <ol class="mt-3 space-y-2.5 text-[10px] leading-5 text-slate-600">
                    <li class="flex gap-2"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-blue-600 text-[8px] font-extrabold text-white">1</span> Data usaha dan rekening disimpan.</li>
                    <li class="flex gap-2"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-blue-600 text-[8px] font-extrabold text-white">2</span> Data diteruskan ke payment gateway untuk pendaftaran merchant.</li>
                    <li class="flex gap-2"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-blue-600 text-[8px] font-extrabold text-white">3</span> Payment gateway memverifikasi identitas dan rekening.</li>
                    <li class="flex gap-2"><span class="grid h-5 w-5 shrink-0 place-items-center rounded-full bg-blue-600 text-[8px] font-extrabold text-white">4</span> Setelah disetujui, ID merchant disimpan dan terhubung ke tenant.</li>
                </ol>
            </section>
        </aside>
    </form>
</div>
<?php /**PATH D:\laragon\www\Laundry-Multitenant-terintegrasi\Laundry-Multitenant\resources\views/livewire/tenant-payment-settings.blade.php ENDPATH**/ ?>