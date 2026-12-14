
<div>
    <section class="bg-gradient-to-b from-[#eef5ff] to-[#f6f8fc]">
        <div class="mx-auto max-w-7xl px-5 pb-7 pt-7">
            <nav class="flex items-center gap-2 text-[11px] font-semibold text-slate-500">
                <a href="<?php echo e(route('customer.home')); ?>" class="transition hover:text-blue-600">Beranda</a>
                <span class="text-slate-300">/</span>
                <a href="<?php echo e(route('customer.orders.index')); ?>" class="transition hover:text-blue-600">Pesanan Saya</a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-700">Detail Pesanan</span>
            </nav>

            <div class="mt-5 overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-lg shadow-blue-950/5">
                <div class="h-1 bg-gradient-to-r from-blue-600 via-cyan-400 to-emerald-400"></div>
                <div class="flex flex-wrap items-start justify-between gap-5 p-5 sm:p-6">
                    <div class="min-w-0">
                        <p class="flex flex-wrap items-center gap-2 text-[9px] font-extrabold uppercase tracking-[0.16em] text-blue-600">
                            <span class="inline-flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>Status Pesanan Pelanggan</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-slate-500"><?php echo e($order->tenant?->name ?? 'Mitra Laundry'); ?> Verified</span>
                        </p>
                        <h1 class="mt-2 break-words text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Detail Pesanan <span class="text-blue-700">#<?php echo e($order->order_code); ?></span></h1>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span class="rounded-full px-3 py-1 text-[10px] font-extrabold ring-1 <?php echo e($this->statusClasses($order->status)); ?>"><?php echo e($this->statusLabel($order->status, $paymentMethod)); ?></span>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-[10px] font-bold text-slate-600">Estimasi selesai: <?php echo e($estimatedReady); ?></span>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-500">Status diperbarui oleh mitra outlet. Terakhir diperbarui <?php echo e($order->updated_at?->locale('id')->diffForHumans() ?? 'baru saja'); ?>.</p>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="<?php echo e($whatsappUrl); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-emerald-600">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 15L2 22l5.15-1.5A9.94 9.94 0 1 0 12.04 2Zm0 1.8a8.14 8.14 0 1 1-4.1 15.15l-.3-.18-3.05.9.9-2.98-.2-.31A8.14 8.14 0 0 1 12.04 3.8Zm-3.1 4.3c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.32.98 2.48c.12.16 1.65 2.63 4.08 3.58 2.02.8 2.43.64 2.87.6.44-.04 1.42-.58 1.62-1.14.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28-.24-.12-1.42-.7-1.64-.78-.22-.08-.38-.12-.54.12-.16.24-.62.78-.76.94-.14.16-.28.18-.52.06-.24-.12-1.01-.37-1.93-1.19-.71-.64-1.19-1.42-1.33-1.66-.14-.24-.02-.37.1-.49.1-.1.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.46-.4-.4-.54-.4h-.46Z"/></svg>
                            Hubungi Mitra
                        </a>
                        <button type="button" wire:click="toggleDetail" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-[11px] font-bold text-slate-700 shadow-sm transition hover:border-blue-200 hover:text-blue-700">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2h9l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>
                            Rincian Nota Digital
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-5 pb-16">
        <div class="grid gap-5 lg:grid-cols-[minmax(0,1.55fr)_minmax(0,1fr)]">
            <div class="space-y-5">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-extrabold tracking-tight text-slate-950">Status Pesanan</h2>
                            <p class="mt-1 text-[11px] text-slate-500">Pemantauan tersedia saat cucian sedang diproses dan saat siap diambil atau selesai.</p>
                        </div>
                        <div class="rounded-xl bg-blue-50 px-3.5 py-2 text-right">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($preProcess): ?>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.12em] text-amber-500">Status</p>
                                <p class="text-[11px] font-extrabold leading-5 text-amber-700"><?php echo e($waitingConfirmation ? 'Menunggu konfirmasi' : ($waitingPayment ? 'Belum dibayar' : 'Belum diproses')); ?></p>
                            <?php else: ?>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.12em] text-blue-500">Tahap <?php echo e($currentStep); ?> dari 2</p>
                                <p class="text-lg font-extrabold leading-none text-blue-700"><?php echo e($progress); ?>%</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>

                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-gradient-to-r from-blue-600 to-cyan-400 transition-all" style="width: <?php echo e($progress); ?>%"></div>
                    </div>

                    <ol class="mt-6">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php
                                $circle = match ($step['state']) {
                                    'done' => 'border-emerald-500 bg-emerald-500 text-white',
                                    'active' => 'border-blue-600 bg-blue-600 text-white ring-4 ring-blue-100',
                                    'waiting' => 'border-amber-400 bg-amber-100 text-amber-600 ring-4 ring-amber-50',
                                    default => 'border-slate-200 bg-white text-slate-300',
                                };
                                $line = $step['state'] === 'done' ? 'bg-emerald-200' : 'bg-slate-200';
                                $title = $step['state'] === 'pending' ? 'text-slate-400' : 'text-slate-900';
                            ?>
                            <li <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'step-'.e($step['number']).''; ?>wire:key="step-<?php echo e($step['number']); ?>" class="relative flex gap-4 pb-6 last:pb-0">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(! $loop->last): ?>
                                    <span class="absolute left-[15px] top-9 h-[calc(100%-1.35rem)] w-0.5 <?php echo e($line); ?>"></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span class="relative z-10 mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full border-2 <?php echo e($circle); ?>">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step['state'] === 'done'): ?>
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4L19 6"/></svg>
                                    <?php elseif($step['state'] === 'active'): ?>
                                        <span class="h-2.5 w-2.5 rounded-full bg-white"></span>
                                    <?php elseif($step['state'] === 'waiting'): ?>
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                    <?php else: ?>
                                        <span class="text-[10px] font-extrabold"><?php echo e($step['number']); ?></span>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </span>

                                <div class="min-w-0 flex-1 pt-0.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-xs font-extrabold <?php echo e($title); ?>"><?php echo e($step['title']); ?></h3>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step['state'] === 'active'): ?>
                                            <span class="rounded-full px-2 py-0.5 text-[8px] font-extrabold uppercase tracking-wide <?php echo e($currentStep === 2 ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700'); ?>"><?php echo e($currentStep === 2 ? 'Siap diambil' : 'Sedang berjalan'); ?></span>
                                        <?php elseif($step['state'] === 'waiting'): ?>
                                            <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[8px] font-extrabold uppercase tracking-wide text-amber-700"><?php echo e($waitingConfirmation ? 'Menunggu konfirmasi' : ($waitingPayment ? 'Belum dibayar' : 'Belum diproses')); ?></span>
                                        <?php elseif($step['state'] === 'pending'): ?>
                                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[8px] font-extrabold uppercase tracking-wide text-slate-400">Menunggu</span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <p class="mt-1 text-[11px] leading-5 <?php echo e($step['state'] === 'pending' ? 'text-slate-400' : 'text-slate-500'); ?>"><?php echo e($step['description']); ?></p>
                                    <p class="mt-1.5 text-[10px] font-semibold <?php echo e($step['state'] === 'active' ? 'text-blue-600' : ($step['state'] === 'waiting' ? 'text-amber-600' : 'text-slate-400')); ?>"><?php echo e($step['time']); ?></p>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($step['state'] === 'active'): ?>
                                        <div class="mt-3 rounded-xl border px-3.5 py-3 <?php echo e($currentStep === 2 ? 'border-emerald-100 bg-emerald-50/70' : 'border-blue-100 bg-blue-50/70'); ?>">
                                            <p class="text-[10px] leading-4 <?php echo e($currentStep === 2 ? 'text-emerald-700' : 'text-blue-700/80'); ?>"><?php echo e($currentStep === 2 ? 'Cucian sudah siap. Silakan ambil langsung di outlet mitra.' : 'Mitra sedang memproses cucianmu. Status akan diperbarui oleh mitra.'); ?></p>
                                        </div>
                                    <?php elseif($step['state'] === 'waiting'): ?>
                                        <div class="mt-3 rounded-xl border border-amber-100 bg-amber-50/70 px-3.5 py-3">
                                            <p class="text-[10px] leading-4 text-amber-700"><?php echo e($waitingConfirmation ? 'Pesanan COD menunggu konfirmasi mitra sebelum diproses.' : ($waitingPayment ? 'Pembayaran belum diterima. Selesaikan QRIS untuk memulai proses.' : 'Pesanan sudah dibayar dan menunggu konfirmasi mitra.')); ?></p>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ol>
                </div>

                <div class="rounded-2xl border border-amber-200 bg-amber-50/60 p-5">
                    <div class="flex gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-amber-100 text-amber-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 3 9 16H3L12 3Z"/><path d="M12 9v4M12 16h.01"/></svg>
                        </span>
                        <div>
                            <h3 class="text-xs font-extrabold text-amber-900">Kebijakan Pembatalan &amp; Garansi</h3>
                            <p class="mt-1 text-[11px] leading-5 text-amber-800/80">Pesanan dapat dibatalkan sebelum status berubah menjadi <strong>Dicuci</strong>. Jika ada kendala hasil cucian, hubungi mitra melalui tombol WhatsApp agar dapat ditindaklanjuti langsung.</p>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="space-y-5">
                <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/60 px-5 py-3.5">
                        <h2 class="text-xs font-extrabold uppercase tracking-[0.12em] text-slate-500">Rincian Paket Cucian</h2>
                        <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-[8px] font-extrabold uppercase tracking-wide text-emerald-700">SOP Higienis</span>
                    </div>

                    <div class="p-5">
                        <div class="flex items-center gap-3">
                            <div class="relative grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-xl bg-gradient-to-br from-blue-600 to-cyan-500 text-white shadow-md">
                                <svg class="h-8 w-8 opacity-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="M8 6.5c1.5-1 6.5-1 8 0"/></svg>
                                <span class="absolute bottom-1 rounded bg-white/20 px-1 text-[6px] font-extrabold">PREMIUM</span>
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-extrabold text-slate-900"><?php echo e($order->service?->name ?? 'Layanan Laundry'); ?></p>
                                <p class="mt-0.5 text-[10px] text-slate-500"><?php echo e($weightLabel); ?> kg × Rp<?php echo e(number_format((float) ($order->service?->price ?? 0), 0, ',', '.')); ?>/kg</p>
                                <p class="mt-1 text-[9px] font-semibold text-blue-600"><?php echo e($order->service?->estimated_duration ?? 2); ?> hari pengerjaan • <?php echo e($pickupLabel); ?></p>
                            </div>
                        </div>

                        <dl class="mt-4 space-y-2 border-t border-dashed border-slate-200 pt-3 text-[11px]">
                            <?php $subtotal = (float) ($order->service?->price ?? 0) * (float) $order->weight; ?>
                            <div class="flex justify-between gap-3"><dt class="text-slate-500">Subtotal cucian</dt><dd class="font-bold text-slate-800">Rp<?php echo e(number_format($subtotal, 0, ',', '.')); ?></dd></div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if((float) ($order->platform_fee ?? 0) > 0 && (float) ($order->total_price ?? 0) > $subtotal + 0.01): ?>
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">Biaya layanan platform</dt><dd class="font-bold text-slate-800">Rp<?php echo e(number_format((float) $order->platform_fee, 0, ',', '.')); ?></dd></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="flex items-baseline justify-between gap-3 border-t border-slate-200 pt-3">
                                <dt class="text-[10px] font-extrabold uppercase tracking-wide text-slate-500">Total dibayar</dt>
                                <dd class="text-xl font-extrabold tracking-tight text-blue-700">Rp<?php echo e($totalLabel); ?></dd>
                            </div>
                        </dl>

                        <div class="mt-4 rounded-xl bg-slate-50 p-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[10px] font-semibold text-slate-500"><?php echo e($paymentMethod); ?></span>
                                <span class="rounded-full px-2 py-0.5 text-[8px] font-extrabold uppercase tracking-wide <?php echo e($this->paymentClasses($paymentStatus)); ?>"><?php echo e($paymentStatus); ?></span>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canPayQris): ?>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <button
                                        type="button"
                                        wire:click="payQris"
                                        wire:loading.attr="disabled"
                                        wire:target="payQris"
                                        class="inline-flex flex-1 items-center justify-center rounded-lg bg-emerald-600 px-3 py-2 text-[10px] font-extrabold text-white transition hover:bg-emerald-700 disabled:cursor-wait disabled:opacity-70"
                                    >
                                        <span wire:loading.remove wire:target="payQris">
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($qrisCanBeShown): ?>
                                                Tampilkan QRIS
                                            <?php elseif($qrisExpired || $qrisQrString || $qrisImageUrl): ?>
                                                Buat Ulang QRIS
                                            <?php else: ?>
                                                Bayar QRIS
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </span>
                                        <span wire:loading wire:target="payQris">Menyiapkan QRIS...</span>
                                    </button>
                                    <button type="button" wire:click="refreshPaymentStatus" wire:loading.attr="disabled" wire:target="refreshPaymentStatus" class="inline-flex flex-1 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-extrabold text-slate-600 transition hover:border-blue-200 hover:text-blue-700 disabled:opacity-60">
                                        <span wire:loading.remove wire:target="refreshPaymentStatus">Cek Status Pembayaran</span>
                                        <span wire:loading wire:target="refreshPaymentStatus">Memeriksa...</span>
                                    </button>
                                </div>
                                <p class="mt-2 text-[9px] leading-4 text-slate-500">Kode QRIS berlaku maksimal <?php echo e($expiryMinutes); ?> menit. Jika kedaluwarsa, buat ulang kode untuk melanjutkan pembayaran.</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($paymentRefreshMessage): ?>
                                <p class="mt-2 text-[9px] font-semibold text-blue-600"><?php echo e($paymentRefreshMessage); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($paymentMessage): ?>
                                <p class="mt-2 text-[9px] font-semibold text-emerald-600"><?php echo e($paymentMessage); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($orderActionMessage): ?>
                                <p class="mt-2 text-[9px] font-semibold text-rose-600"><?php echo e($orderActionMessage); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canDeleteOrder): ?>
                                <button
                                    type="button"
                                    wire:click="deleteOrder"
                                    wire:confirm="Hapus pesanan <?php echo e($order->order_code); ?>? Kode pembayaran aktif akan dibatalkan dan pesanan tidak dapat dikembalikan."
                                    class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-[10px] font-extrabold text-rose-700 transition hover:bg-rose-100"
                                >
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                                    Hapus Pesanan
                                </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($order->customer_note): ?>
                                <p class="mt-2 border-t border-slate-200 pt-2 text-[10px] leading-4 text-slate-500"><span class="font-extrabold text-slate-700">Catatan:</span> <?php echo e($order->customer_note); ?></p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <div class="mt-4 grid gap-2">
                            <a href="<?php echo e(route('customer.orders.invoice', $order->id)); ?>" target="_blank" class="inline-flex items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-[10px] font-extrabold text-blue-700 transition hover:bg-blue-100">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v12M7 10l5 5 5-5"/><path d="M5 21h14"/></svg>
                                Unduh Invoice PDF
                            </a>

                            
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($existingRating): ?>
                                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-xs font-extrabold text-emerald-800">
                                            Penilaian Terkirim
                                        </p>
                                        <span class="text-xs font-bold text-emerald-700">
                                            <?php echo e($existingRating->rating); ?>/5
                                        </span>
                                    </div>

                                    <div class="mt-2 flex gap-1 text-xl text-amber-400">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <span><?php echo e($i <= $existingRating->rating ? '★' : '☆'); ?></span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    </div>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($existingRating->review): ?>
                                        <p class="mt-2 text-[11px] leading-5 text-slate-600">
                                            "<?php echo e($existingRating->review); ?>"
                                        </p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                    <p class="mt-2 text-[9px] font-semibold text-emerald-700">
                                        Terima kasih sudah memberikan penilaian.
                                    </p>
                                </div>

                            <?php elseif($order->status === 'Selesai'): ?>
                                <button
                                    type="button"
                                    wire:click="openRatingForm"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-[10px] font-extrabold text-amber-700 transition hover:bg-amber-100"
                                >
                                    <span class="text-amber-400">★★★★★</span>
                                    Beri Penilaian
                                </button>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ratingMessage): ?>
                                    <p class="text-center text-[10px] font-semibold text-emerald-600">
                                        <?php echo e($ratingMessage); ?>

                                    </p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showRatingForm): ?>
                                    <div class="mt-3 rounded-xl border border-slate-200 bg-white p-4">
                                        <h3 class="text-sm font-extrabold text-slate-900">
                                            Berikan Penilaian
                                        </h3>

                                        <p class="mt-1 text-[10px] text-slate-500">
                                            Bagaimana pengalaman laundry kamu?
                                        </p>

                                        <div class="mt-4">
                                            <p class="text-[10px] font-bold text-slate-600">
                                                Pilih bintang
                                            </p>

                                            <div class="mt-2 flex items-center gap-2">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 1; $i <= 5; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                                    <button
                                                        type="button"
                                                        wire:click="$set('ratingScore', <?php echo e($i); ?>)"
                                                        class="text-3xl transition hover:scale-110 <?php echo e($ratingScore >= $i ? 'text-amber-400' : 'text-slate-300'); ?>"
                                                        aria-label="Beri <?php echo e($i); ?> bintang"
                                                    >
                                                        ★
                                                    </button>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                            </div>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['ratingScore'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <p class="mt-1 text-[10px] text-rose-600">
                                                    <?php echo e($message); ?>

                                                </p>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>

                                        <div class="mt-4">
                                            <label class="text-[10px] font-bold text-slate-600">
                                                Ulasan (opsional)
                                            </label>

                                            <textarea
                                                wire:model="review"
                                                rows="3"
                                                maxlength="1000"
                                                placeholder="Ceritakan pengalaman kamu menggunakan layanan ini..."
                                                class="mt-2 w-full rounded-lg border border-slate-200 px-3 py-2 text-xs text-slate-700 outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100"
                                            ></textarea>

                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['review'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                <p class="mt-1 text-[10px] text-rose-600">
                                                    <?php echo e($message); ?>

                                                </p>
                                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>

                                        <div class="mt-4 flex gap-2">
                                            <button
                                                type="button"
                                                wire:click="closeRatingForm"
                                                class="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-[10px] font-bold text-slate-600 transition hover:bg-slate-50"
                                            >
                                                Batal
                                            </button>

                                            <button
                                                type="button"
                                                wire:click="submitRating"
                                                wire:loading.attr="disabled"
                                                wire:target="submitRating"
                                                class="flex-1 rounded-lg bg-blue-600 px-3 py-2 text-[10px] font-extrabold text-white transition hover:bg-blue-700 disabled:opacity-60"
                                            >
                                                <span wire:loading.remove wire:target="submitRating">
                                                    Kirim Penilaian
                                                </span>

                                                <span wire:loading wire:target="submitRating">
                                                    Mengirim...
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php else: ?>
                                <button
                                    type="button"
                                    disabled
                                    class="inline-flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-[10px] font-extrabold text-slate-400"
                                >
                                    <span class="text-slate-300">★★★★★</span>
                                    Beri Penilaian
                                </button>

                                <p class="text-center text-[9px] text-slate-400">
                                    Penilaian tersedia setelah pesanan selesai.
                                </p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <h2 class="text-[10px] font-extrabold uppercase tracking-[0.12em] text-slate-400">Info Drop Off</h2>
                    <div class="mt-3 flex items-center gap-3">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-blue-100 text-blue-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-extrabold text-slate-900"><?php echo e($order->tenant?->name ?? 'Mitra Laundry'); ?></p>
                            <p class="mt-0.5 text-[10px] text-slate-500"><?php echo e($pickupLabel); ?></p>
                        </div>
                    </div>
                    <p class="mt-3 rounded-lg bg-slate-50 px-3 py-2 text-[10px] leading-4 text-slate-500"><?php echo e($order->tenant?->address ?: 'Alamat outlet akan dikonfirmasi oleh mitra.'); ?></p>
                    <div class="mt-3 flex items-center justify-between gap-2 border-t border-slate-100 pt-3 text-[10px]">
                        <span class="font-semibold text-slate-500">Kontak mitra</span>
                        <a href="tel:<?php echo e($order->tenant?->phone ?: '-'); ?>" class="font-extrabold text-blue-700"><?php echo e($order->tenant?->phone ?: '-'); ?></a>
                    </div>
                </div>

                <?php
                    $outlet = $order->tenant;
                    $outletHasCoordinates = $outlet?->hasCoordinates() ?? false;
                    $outletMapsUrl = $outlet && ($outletHasCoordinates || filled($outlet->address))
                        ? $outlet->mapsDirectionsUrl()
                        : null;
                    $outletName = $outlet?->name ?? 'Mitra Laundry';
                    $outletAddress = $outlet?->address ?: 'Alamat outlet akan dikonfirmasi oleh mitra.';
                ?>

                <div class="relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($outletHasCoordinates): ?>
                        <div
                            id="tenant-outlet-map"
                            wire:ignore
                            class="relative z-0 h-44 w-full cursor-pointer bg-slate-100"
                            data-latitude="<?php echo e($outlet->latitude); ?>"
                            data-longitude="<?php echo e($outlet->longitude); ?>"
                            data-maps-url="<?php echo e($outletMapsUrl); ?>"
                            data-outlet-name="<?php echo e($outletName); ?>"
                            data-outlet-address="<?php echo e($outletAddress); ?>"
                            role="link"
                            tabindex="0"
                            aria-label="Buka rute ke <?php echo e($outletName); ?> di Google Maps"
                        ></div>
                        <span class="pointer-events-none absolute bottom-3 left-3 z-[500] rounded-md bg-white/95 px-2.5 py-1 text-[9px] font-extrabold text-slate-600 shadow ring-1 ring-slate-200">Klik peta untuk membuka rute</span>
                    <?php else: ?>
                        <div class="relative h-44 overflow-hidden bg-gradient-to-br from-[#dbeafe] via-[#e0f2fe] to-[#dcfce7]">
                            <div class="absolute inset-0 opacity-60" style="background-image: linear-gradient(rgba(255,255,255,.55) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.55) 1px, transparent 1px); background-size: 26px 26px;"></div>
                            <div class="absolute left-[22%] top-0 h-full w-5 rotate-12 bg-white/70"></div>
                            <div class="absolute left-0 top-[58%] h-4 w-full -rotate-3 bg-white/70"></div>
                            <div class="absolute inset-0 flex flex-col items-center justify-center px-5 text-center">
                                <span class="grid h-10 w-10 place-items-center rounded-full border-4 border-white bg-blue-600 text-white shadow-lg">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 20l-5.5 2V6L9 4l6 2 5.5-2v16L15 22l-6-2Z"/><path d="M9 4v16M15 6v16"/></svg>
                                </span>
                                <span class="mt-2 rounded-md bg-white/95 px-2.5 py-1 text-[10px] font-extrabold text-slate-700 shadow">Lokasi berdasarkan alamat outlet</span>
                                <span class="mt-1 line-clamp-2 max-w-[85%] text-[9px] font-semibold leading-4 text-slate-500"><?php echo e($outletAddress); ?></span>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($outletMapsUrl): ?>
                                <a href="<?php echo e($outletMapsUrl); ?>" target="_blank" rel="noopener noreferrer" class="absolute inset-0" aria-label="Buka <?php echo e($outletName); ?> di Google Maps"></a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div class="p-5">
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.12em] text-slate-400">Lokasi Outlet Mitra</p>
                        <p class="mt-1 text-xs font-extrabold text-slate-900"><?php echo e($outletName); ?></p>
                        <p class="mt-1 text-[10px] leading-4 text-slate-500"><?php echo e($outletAddress); ?></p>
                        <div class="mt-2 flex items-center justify-between gap-2 text-[10px]">
                            <span class="font-semibold text-slate-500">Jam operasional</span>
                            <span class="font-extrabold text-emerald-600">Buka • 08.00–21.00</span>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($outletMapsUrl): ?>
                            <a href="<?php echo e($outletMapsUrl); ?>" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-3 py-2.5 text-[10px] font-extrabold text-white shadow-sm transition hover:bg-blue-700">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                                <?php echo e($outletHasCoordinates ? 'Lihat Rute ke Outlet' : 'Buka di Google Maps'); ?>

                            </a>
                        <?php else: ?>
                            <p class="mt-3 rounded-lg bg-slate-50 px-3 py-2 text-center text-[9px] font-semibold text-slate-400">Lokasi outlet belum tersedia.</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </aside>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
            <a href="<?php echo e(route('customer.orders.index')); ?>" class="inline-flex items-center gap-2 text-[11px] font-extrabold text-slate-500 transition hover:text-blue-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m15 6-6 6 6 6"/></svg>
                Kembali ke Pesanan Saya
            </a>
            <a href="<?php echo e($whatsappUrl); ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-slate-800">
                Butuh bantuan? Chat mitra
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </div>
    </section>

    <?php echo $__env->make('components.qris-payment-modal', [
        'show' => $showQrisModal,
        'qrString' => $qrisQrString,
        'imageUrl' => $qrisImageUrl,
        'orderCode' => $order->order_code,
        'amount' => (float) ($order->total_price ?? 0),
        'status' => $qrisStatus,
        'expiresAt' => $qrisExpiresAt,
        'paid' => $qrisPaid,
        'merchantName' => $order->tenant?->name ?? 'Mitra Laundry',
        'closeMethod' => 'closeQrisModal',
        'refreshMethod' => 'refreshPaymentStatus',
        'regenerateMethod' => 'payQris',
        'errorMessage' => $orderActionMessage,
        'expiryMinutes' => $expiryMinutes,
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showDetail): ?>
        <div class="fixed inset-0 z-[100] flex items-end justify-center bg-slate-950/50 p-0 backdrop-blur-sm sm:items-center sm:p-5" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'invoice-modal'; ?>wire:key="invoice-modal">
            <button type="button" class="absolute inset-0 h-full w-full cursor-default" wire:click="toggleDetail" aria-label="Tutup rincian"></button>
            <div class="relative z-10 max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-t-2xl bg-white shadow-2xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-4">
                    <div>
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-blue-600">Nota Digital</p>
                        <h3 class="mt-0.5 text-base font-extrabold text-slate-900">#<?php echo e($order->order_code); ?></h3>
                    </div>
                    <button type="button" wire:click="toggleDetail" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:text-slate-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>
                <div class="space-y-3 p-5 text-[11px]">
                    <div class="flex justify-between gap-3"><span class="text-slate-500">Mitra</span><span class="text-right font-bold text-slate-900"><?php echo e($order->tenant?->name); ?></span></div>
                    <div class="flex justify-between gap-3"><span class="text-slate-500">Tanggal</span><span class="font-bold text-slate-900"><?php echo e($order->created_at?->locale('id')->translatedFormat('d M Y, H:i')); ?> WIB</span></div>
                    <div class="flex justify-between gap-3"><span class="text-slate-500">Layanan</span><span class="font-bold text-slate-900"><?php echo e($order->service?->name); ?></span></div>
                    <div class="flex justify-between gap-3"><span class="text-slate-500">Berat</span><span class="font-bold text-slate-900"><?php echo e($weightLabel); ?> kg</span></div>
                    <div class="flex justify-between gap-3"><span class="text-slate-500">Metode bayar</span><span class="font-bold text-slate-900"><?php echo e($paymentMethod); ?></span></div>
                    <div class="flex justify-between gap-3"><span class="text-slate-500">Status bayar</span><span class="rounded-full px-2 py-0.5 text-[9px] font-extrabold <?php echo e($this->paymentClasses($paymentStatus)); ?>"><?php echo e($paymentStatus); ?></span></div>
                    <div class="flex items-baseline justify-between gap-3 border-t border-dashed border-slate-200 pt-3"><span class="font-extrabold uppercase tracking-wide text-slate-500">Total</span><span class="text-lg font-extrabold text-blue-700">Rp<?php echo e($totalLabel); ?></span></div>
                    <a href="<?php echo e(route('customer.orders.invoice', $order->id)); ?>" target="_blank" class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-[11px] font-bold text-white transition hover:bg-blue-700">Buka Invoice</a>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($outletHasCoordinates): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            (() => {
                const bootOutletMap = () => {
                    const element = document.getElementById('tenant-outlet-map');

                    if (!element || element.dataset.mapReady === '1' || typeof window.L === 'undefined') {
                        return;
                    }

                    const latitude = Number.parseFloat(element.dataset.latitude);
                    const longitude = Number.parseFloat(element.dataset.longitude);

                    if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
                        return;
                    }

                    element.dataset.mapReady = '1';

                    const map = window.L.map(element, {
                        scrollWheelZoom: false,
                        zoomControl: true,
                    }).setView([latitude, longitude], 16);

                    window.L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors',
                    }).addTo(map);

                    const icon = window.L.divIcon({
                        className: '',
                        html: '<div style="display:grid;width:36px;height:36px;place-items:center;border-radius:9999px;border:4px solid #fff;background:#2563eb;box-shadow:0 8px 20px rgba(15,23,42,.28)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></div>',
                        iconSize: [36, 36],
                        iconAnchor: [18, 36],
                        popupAnchor: [0, -36],
                    });

                    const marker = window.L.marker([latitude, longitude], {
                        icon,
                        title: element.dataset.outletName || 'Outlet',
                    }).addTo(map);

                    const popup = document.createElement('div');
                    const popupTitle = document.createElement('p');
                    popupTitle.textContent = element.dataset.outletName || 'Outlet';
                    popupTitle.style.cssText = 'margin:0;font-size:12px;font-weight:800;color:#0f172a;';
                    const popupAddress = document.createElement('p');
                    popupAddress.textContent = element.dataset.outletAddress || '';
                    popupAddress.style.cssText = 'margin:4px 0 0;font-size:10px;line-height:1.4;color:#64748b;';
                    popup.append(popupTitle, popupAddress);
                    marker.bindPopup(popup);

                    const openMaps = () => {
                        if (element.dataset.mapsUrl) {
                            window.open(element.dataset.mapsUrl, '_blank', 'noopener,noreferrer');
                        }
                    };

                    map.on('click', openMaps);

                    marker.on('click', (event) => {
                        if (event.originalEvent) {
                            window.L.DomEvent.stopPropagation(event.originalEvent);
                        }

                        openMaps();
                    });

                    element.addEventListener('keydown', (event) => {
                        if (event.key === 'Enter' || event.key === ' ') {
                            event.preventDefault();
                            openMaps();
                        }
                    });

                    window.setTimeout(() => map.invalidateSize(), 200);
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', bootOutletMap, { once: true });
                } else {
                    bootOutletMap();
                }
            })();
        </script>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH D:\laragon\www\Laundry-Multitenant-terintegrasi\Laundry-Multitenant\resources\views/livewire/order-tracking.blade.php ENDPATH**/ ?>