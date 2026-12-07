<?php
    $photo = $photo ?? null;
    $existingPhotoPath = $existingPhotoPath ?? null;
    $feedback = $feedback ?? '';
    $title = $title ?? 'Foto Profil';
    $description = $description ?? 'JPG, PNG, atau WebP maks. 4 MB. Atur posisi foto sebelum disimpan.';
    $initial = $initial ?? '?';
    $saveAction = $saveAction ?? 'updatePhoto';
    $removeAction = $removeAction ?? 'removePhoto';
    $photoProperty = $photoProperty ?? 'photo';
?>

<section data-cropper-root data-cropper-property="<?php echo e($photoProperty); ?>" class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-wide text-slate-500"><?php echo e($title); ?></p>
            <p class="mt-1 text-[9px] leading-4 text-slate-500"><?php echo e($description); ?></p>
        </div>
        <span class="shrink-0 rounded-full bg-blue-50 px-2 py-1 text-[8px] font-extrabold uppercase tracking-wide text-blue-600">Pratinjau</span>
    </div>

    <div class="mt-3 flex items-center gap-4">
        <div class="grid h-24 w-24 shrink-0 place-items-center overflow-hidden rounded-2xl border border-slate-200 bg-gradient-to-br from-blue-50 to-cyan-50">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photo): ?>
                <img src="<?php echo e($photo->temporaryUrl()); ?>" alt="Pratinjau foto profil" class="h-full w-full object-cover">
            <?php elseif($existingPhotoPath): ?>
                <img src="<?php echo e(\Illuminate\Support\Facades\Storage::disk('public')->url($existingPhotoPath)); ?>" alt="Foto profil saat ini" class="h-full w-full object-cover">
            <?php else: ?>
                <span class="text-2xl font-extrabold uppercase text-blue-300"><?php echo e($initial); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="min-w-0 flex-1">
            <p class="text-[10px] font-bold text-slate-700">Foto akun</p>
            <p class="mt-1 text-[9px] leading-4 text-slate-500">Pilih foto, lalu geser dan zoom pada jendela pratinjau untuk mengatur posisi yang pas.</p>
            <div class="mt-2 flex flex-wrap gap-2">
                <button type="button" data-cropper-trigger class="rounded-lg bg-slate-900 px-3 py-2 text-[9px] font-extrabold text-white transition hover:bg-slate-800">Pilih / Ganti Foto</button>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photo): ?>
                    <button type="button" wire:click="<?php echo e($saveAction); ?>" wire:loading.attr="disabled" wire:target="<?php echo e($saveAction); ?>" class="rounded-lg bg-blue-600 px-3 py-2 text-[9px] font-extrabold text-white transition hover:bg-blue-700 disabled:opacity-60">
                        <span wire:loading.remove wire:target="<?php echo e($saveAction); ?>">Simpan Foto</span>
                        <span wire:loading wire:target="<?php echo e($saveAction); ?>">Menyimpan...</span>
                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($existingPhotoPath): ?>
                    <button type="button" wire:click="<?php echo e($removeAction); ?>" wire:confirm="Hapus foto profil saat ini?" class="rounded-lg bg-rose-50 px-3 py-2 text-[9px] font-extrabold text-rose-600 transition hover:bg-rose-100">Hapus Foto</button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($feedback !== ''): ?>
        <div class="mt-3 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-[9px] font-semibold text-emerald-700"><?php echo e($feedback); ?></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has($photoProperty)): ?>
        <p class="mt-2 text-[9px] font-semibold text-rose-600"><?php echo e($errors->first($photoProperty)); ?></p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <input type="file" data-cropper-input accept="image/png,image/jpeg,image/webp" class="hidden">

    <div data-cropper-modal class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/70 p-4">
        <div class="w-full max-w-xl overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 px-5 py-4">
                <div>
                    <p class="text-sm font-extrabold tracking-tight text-slate-950">Pratinjau &amp; Atur Foto</p>
                    <p class="mt-0.5 text-[10px] text-slate-500">Geser foto untuk memilih bagian tengah, gunakan zoom untuk memperbesar.</p>
                </div>
                <button type="button" data-cropper-close class="grid h-8 w-8 shrink-0 place-items-center rounded-lg border border-slate-200 text-slate-500 transition hover:bg-slate-50" aria-label="Tutup pratinjau">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>

            <div class="p-4 sm:p-5">
                <div class="relative h-72 w-full overflow-hidden rounded-xl bg-slate-950 sm:h-80">
                    <img data-cropper-image alt="Pratinjau foto profil" class="block max-h-full max-w-full">
                </div>

                <p data-cropper-progress class="mt-2 hidden text-[9px] font-bold text-blue-600"></p>
                <p data-cropper-error class="mt-2 hidden text-[9px] font-semibold text-rose-600"></p>

                <div class="mt-4 flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" data-cropper-close class="rounded-lg border border-slate-200 px-4 py-2.5 text-[10px] font-extrabold text-slate-600 transition hover:bg-slate-50">Batal</button>
                    <button type="button" data-cropper-apply class="rounded-lg bg-blue-600 px-4 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-blue-700 disabled:opacity-60">Gunakan Foto</button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (! $__env->hasRenderedOnce('2cfc64ce-9ab5-47e9-95a4-c284f4299bf7')): $__env->markAsRenderedOnce('2cfc64ce-9ab5-47e9-95a4-c284f4299bf7'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
    <script>
        (function () {
            function bootProfilePhotoCropper() {
                if (window.__profilePhotoCropperBound) {
                    return;
                }

                window.__profilePhotoCropperBound = true;

                function showError(root, message) {
                    const error = root.querySelector('[data-cropper-error]');

                    if (!error) {
                        return;
                    }

                    error.textContent = message;
                    error.classList.remove('hidden');
                }

                function clearStatus(root) {
                    const progress = root.querySelector('[data-cropper-progress]');
                    const error = root.querySelector('[data-cropper-error]');

                    if (progress) {
                        progress.textContent = '';
                        progress.classList.add('hidden');
                    }

                    if (error) {
                        error.textContent = '';
                        error.classList.add('hidden');
                    }
                }

                function closeModal(root) {
                    const modal = root?.querySelector('[data-cropper-modal]');
                    const image = root?.querySelector('[data-cropper-image]');
                    const input = root?.querySelector('[data-cropper-input]');

                    modal?.classList.add('hidden');
                    modal?.classList.remove('flex');

                    if (root?._cropper) {
                        root._cropper.destroy();
                        root._cropper = null;
                    }

                    if (root?._cropperObjectUrl) {
                        URL.revokeObjectURL(root._cropperObjectUrl);
                        root._cropperObjectUrl = null;
                    }

                    if (image) {
                        image.removeAttribute('src');
                    }

                    if (input) {
                        input.value = '';
                    }

                    if (root) {
                        clearStatus(root);
                    }
                }

                function openModal(root, file) {
                    const modal = root.querySelector('[data-cropper-modal]');
                    const image = root.querySelector('[data-cropper-image]');

                    if (!modal || !image) {
                        return;
                    }

                    if (typeof Cropper === 'undefined') {
                        showError(root, 'Pratinjau foto tidak dapat dimuat. Periksa koneksi lalu coba lagi.');

                        return;
                    }

                    clearStatus(root);
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');

                    const objectUrl = URL.createObjectURL(file);

                    if (root._cropperObjectUrl) {
                        URL.revokeObjectURL(root._cropperObjectUrl);
                    }

                    root._cropperObjectUrl = objectUrl;

                    image.onload = function () {
                        if (root._cropper) {
                            root._cropper.destroy();
                        }

                        root._cropper = new Cropper(image, {
                            aspectRatio: 1,
                            viewMode: 1,
                            dragMode: 'move',
                            autoCropArea: 0.9,
                            background: false,
                            responsive: true,
                            guides: true,
                            cropBoxMovable: true,
                            cropBoxResizable: true,
                            toggleDragModeOnDblclick: false,
                        });
                    };

                    image.src = objectUrl;
                }

                function applyCrop(root) {
                    const cropper = root._cropper;
                    const applyButton = root.querySelector('[data-cropper-apply]');
                    const input = root.querySelector('[data-cropper-input]');
                    const progress = root.querySelector('[data-cropper-progress]');

                    if (!cropper || !applyButton) {
                        return;
                    }

                    applyButton.disabled = true;

                    const canvas = cropper.getCroppedCanvas({
                        width: 600,
                        height: 600,
                        fillColor: '#ffffff',
                        imageSmoothingQuality: 'high',
                    });

                    canvas.toBlob(function (blob) {
                        if (!blob) {
                            showError(root, 'Foto gagal diproses. Silakan pilih foto lain.');
                            applyButton.disabled = false;

                            return;
                        }

                        const originalFile = input?.files?.[0];
                        const baseName = originalFile
                            ? originalFile.name.replace(/\.[^.]+$/, '')
                            : 'profile-photo';
                        const croppedFile = new File([blob], baseName + '-cropped.jpg', { type: 'image/jpeg' });
                        const componentElement = root.closest('[wire\\:id]');
                        const wire = componentElement && window.Livewire
                            ? window.Livewire.find(componentElement.getAttribute('wire:id'))
                            : null;

                        if (!wire) {
                            showError(root, 'Koneksi komponen tidak ditemukan. Muat ulang halaman lalu coba lagi.');
                            applyButton.disabled = false;

                            return;
                        }

                        if (progress) {
                            progress.textContent = 'Mengunggah foto...';
                            progress.classList.remove('hidden');
                        }

                        wire.upload(
                            root.dataset.cropperProperty || 'photo',
                            croppedFile,
                            function () {
                                closeModal(root);
                                applyButton.disabled = false;
                            },
                            function () {
                                showError(root, 'Foto gagal diunggah. Coba lagi.');
                                applyButton.disabled = false;

                                if (progress) {
                                    progress.classList.add('hidden');
                                }
                            },
                            function (event) {
                                if (progress) {
                                    progress.textContent = 'Mengunggah foto... ' + (event?.detail?.progress ?? 0) + '%';
                                }
                            }
                        );
                    }, 'image/jpeg', 0.92);
                }

                document.addEventListener('change', function (event) {
                    const input = event.target.closest('[data-cropper-input]');

                    if (!input) {
                        return;
                    }

                    const root = input.closest('[data-cropper-root]');
                    const file = input.files && input.files[0];

                    if (!root || !file) {
                        return;
                    }

                    if (file.size > 4 * 1024 * 1024) {
                        input.value = '';
                        showError(root, 'Ukuran foto maksimal 4 MB.');

                        return;
                    }

                    openModal(root, file);
                });

                document.addEventListener('click', function (event) {
                    const trigger = event.target.closest('[data-cropper-trigger]');

                    if (trigger) {
                        trigger.closest('[data-cropper-root]')?.querySelector('[data-cropper-input]')?.click();

                        return;
                    }

                    const closeButton = event.target.closest('[data-cropper-close]');

                    if (closeButton) {
                        closeModal(closeButton.closest('[data-cropper-root]'));

                        return;
                    }

                    const applyButton = event.target.closest('[data-cropper-apply]');

                    if (applyButton) {
                        applyCrop(applyButton.closest('[data-cropper-root]'));
                    }
                });
            }

            if (window.Livewire) {
                bootProfilePhotoCropper();
            }

            document.addEventListener('livewire:init', bootProfilePhotoCropper, { once: true });
        })();
    </script>
<?php endif; ?>
<?php /**PATH D:\laragon\www\Laundry-Multitenant-terintegrasi\Laundry-Multitenant\resources\views/partials/profile-photo-cropper.blade.php ENDPATH**/ ?>