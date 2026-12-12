<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($show): ?>
    <?php
        $isExpired = ! $paid && $expiresAt && \Illuminate\Support\Carbon::parse($expiresAt)->isPast();
        $expiryMinutes = $expiryMinutes ?? 30;
        $errorMessage = $errorMessage ?? '';
        $regenerateMethod = $regenerateMethod ?? null;
        $qrDataUri = \App\Support\QrisRenderer::dataUri($qrString ?? null);
    ?>

    <div
        class="fixed inset-0 z-[150] flex items-end justify-center bg-slate-950/70 p-0 backdrop-blur-sm sm:items-center sm:p-5"
        role="dialog"
        aria-modal="true"
        aria-label="Pembayaran QRIS LaundryMap"
        <?php if(! $paid): ?> wire:poll.10s="<?php echo e($refreshMethod); ?>" <?php endif; ?>
    >
        <button type="button" class="absolute inset-0 h-full w-full cursor-default" wire:click="<?php echo e($closeMethod); ?>" aria-label="Tutup pembayaran QRIS"></button>

        <div class="relative z-10 max-h-[92vh] w-full max-w-md overflow-y-auto rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl">
            <div class="relative overflow-hidden bg-gradient-to-br from-blue-700 via-blue-600 to-cyan-500 px-6 py-5 text-white">
                <div class="absolute -right-8 -top-10 h-32 w-32 rounded-full bg-white/10"></div>
                <div class="absolute -bottom-16 left-8 h-32 w-32 rounded-full bg-white/5"></div>

                <div class="relative flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-blue-100">LaundryMap</p>
                        <h2 class="mt-1 text-lg font-extrabold tracking-tight">Pembayaran QRIS</h2>
                        <p class="mt-1 text-[10px] font-semibold text-blue-100"><?php echo e($merchantName); ?></p>
                    </div>
                    <button type="button" wire:click="<?php echo e($closeMethod); ?>" class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white/15 text-white transition hover:bg-white/25" aria-label="Tutup">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>

                <div class="relative mt-5 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-white/10 px-3 py-2.5 ring-1 ring-white/15">
                        <p class="text-[9px] font-bold uppercase tracking-wide text-blue-100">Total</p>
                        <p class="mt-0.5 text-lg font-extrabold">Rp<?php echo e(number_format((float) $amount, 0, ',', '.')); ?></p>
                    </div>
                    <div class="rounded-xl bg-white/10 px-3 py-2.5 ring-1 ring-white/15">
                        <p class="text-[9px] font-bold uppercase tracking-wide text-blue-100">Kode Pesanan</p>
                        <p class="mt-0.5 truncate text-xs font-extrabold"><?php echo e($orderCode); ?></p>
                    </div>
                </div>
            </div>

            <div class="p-5">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errorMessage !== ''): ?>
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-[10px] font-semibold leading-5 text-rose-700"><?php echo e($errorMessage); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($paid): ?>
                    <div class="py-6 text-center">
                        <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-emerald-100 text-emerald-600 ring-8 ring-emerald-50">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m5 12 4 4L19 6"/></svg>
                        </span>
                        <h3 class="mt-4 text-lg font-extrabold text-slate-900">Pembayaran Berhasil</h3>
                        <p class="mt-1 text-[11px] leading-5 text-slate-500">Pembayaran QRIS sudah diterima. Pesanan menunggu konfirmasi mitra.</p>
                        <button type="button" wire:click="<?php echo e($closeMethod); ?>" class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-blue-700 px-4 py-3 text-xs font-extrabold text-white transition hover:bg-blue-800">Lihat Detail Pesanan</button>
                    </div>
                <?php elseif($isExpired): ?>
                    <div class="py-4 text-center">
                        <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-amber-100 text-amber-600 ring-8 ring-amber-50">
                            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        </span>
                        <h3 class="mt-4 text-lg font-extrabold text-slate-900">Kode QRIS Kedaluwarsa</h3>
                        <p class="mt-1 text-[11px] leading-5 text-slate-500">Kode QRIS hanya berlaku maksimal <?php echo e($expiryMinutes); ?> menit. Buat kode baru untuk melanjutkan pembayaran.</p>
                    </div>

                    <div class="mt-4 grid gap-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($regenerateMethod): ?>
                            <button
                                type="button"
                                wire:click="<?php echo e($regenerateMethod); ?>"
                                wire:loading.attr="disabled"
                                wire:target="<?php echo e($regenerateMethod); ?>"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-[11px] font-extrabold text-white transition hover:bg-emerald-700 disabled:cursor-wait disabled:opacity-70"
                            >
                                <span wire:loading.remove wire:target="<?php echo e($regenerateMethod); ?>">Buat Ulang QRIS</span>
                                <span wire:loading wire:target="<?php echo e($regenerateMethod); ?>">Membuat QRIS...</span>
                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <button
                            type="button"
                            wire:click="<?php echo e($refreshMethod); ?>"
                            wire:loading.attr="disabled"
                            wire:target="<?php echo e($refreshMethod); ?>"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-[11px] font-extrabold text-white transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-70"
                        >
                            <span wire:loading.remove wire:target="<?php echo e($refreshMethod); ?>">Cek Status</span>
                            <span wire:loading wire:target="<?php echo e($refreshMethod); ?>">Memeriksa...</span>
                        </button>
                        <button type="button" wire:click="<?php echo e($closeMethod); ?>" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-3 text-[11px] font-extrabold text-slate-600 transition hover:border-blue-200 hover:text-blue-700">Tutup</button>
                    </div>
                <?php else: ?>
                    <div class="rounded-2xl border border-blue-100 bg-blue-50/50 p-4">
                        <div class="text-center">
                            <p class="text-xs font-extrabold text-slate-900">Scan QRIS untuk membayar</p>
                            <p class="mt-1 text-[10px] leading-4 text-slate-500">Gunakan aplikasi mobile banking atau e-wallet yang mendukung QRIS. Kode berlaku maksimal <?php echo e($expiryMinutes); ?> menit.</p>
                        </div>

                        <div class="mx-auto mt-4 w-fit">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($qrDataUri): ?>
                                <img src="<?php echo e($qrDataUri); ?>" alt="Kode QRIS <?php echo e($orderCode); ?>" class="h-[208px] w-[208px]">
                            <?php elseif($imageUrl): ?>
                                <img src="<?php echo e($imageUrl); ?>" alt="Kode QRIS <?php echo e($orderCode); ?>" class="h-[208px] w-[208px] object-contain">
                            <?php else: ?>
                                <p class="px-4 text-center text-[10px] leading-4 text-slate-500">Kode QRIS belum tersedia. Silakan buat ulang kode pembayaran.</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="mt-4 flex items-center justify-center gap-2">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-500"></span>
                            <p class="text-[10px] font-bold text-slate-600"><?php echo e($status); ?></p>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($expiresAt): ?>
                            <p class="mt-1 text-center text-[10px] text-slate-500">
                                Bayar sebelum
                                <span class="font-extrabold text-slate-700" data-qris-expires-at="<?php echo e(\Illuminate\Support\Carbon::parse($expiresAt)->toIso8601String()); ?>"><?php echo e(\Illuminate\Support\Carbon::parse($expiresAt)->timezone('Asia/Jakarta')->format('H:i')); ?> WIB</span>
                            </p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="mt-4 grid gap-2 sm:grid-cols-2">
                        <button
                            type="button"
                            wire:click="<?php echo e($refreshMethod); ?>"
                            wire:loading.attr="disabled"
                            wire:target="<?php echo e($refreshMethod); ?>"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-3 text-[11px] font-extrabold text-white transition hover:bg-blue-800 disabled:cursor-wait disabled:opacity-70"
                        >
                            <span wire:loading.remove wire:target="<?php echo e($refreshMethod); ?>">Cek Status</span>
                            <span wire:loading wire:target="<?php echo e($refreshMethod); ?>">Memeriksa...</span>
                        </button>
                        <button type="button" wire:click="<?php echo e($closeMethod); ?>" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-3 text-[11px] font-extrabold text-slate-600 transition hover:border-blue-200 hover:text-blue-700">Tutup</button>
                    </div>

                    <p class="mt-3 text-center text-[9px] leading-4 text-slate-400">Status pembayaran diperiksa otomatis. Jangan menutup halaman sebelum pembayaran selesai.</p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(app()->environment('local') && $imageUrl): ?>
                        <div class="mt-2 text-center">
                            <button
                                type="button"
                                class="text-[9px] font-bold text-blue-600 underline decoration-dotted underline-offset-2 transition hover:text-blue-700"
                                onclick="navigator.clipboard.writeText(<?php echo \Illuminate\Support\Js::from($imageUrl)->toHtml() ?>).then(() => { this.textContent = 'URL simulator disalin'; });"
                            >
                                Salin URL simulator Midtrans
                            </button>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH D:\laragon\www\Laundry-Multitenant-terintegrasi\Laundry-Multitenant\resources\views/components/qris-payment-modal.blade.php ENDPATH**/ ?>