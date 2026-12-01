<?php if (isset($component)) { $__componentOriginal713903a1ae72dd2a9e62629038144506 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal713903a1ae72dd2a9e62629038144506 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.customer','data' => ['title' => 'Masuk — LaundryMap']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.customer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Masuk — LaundryMap']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <section class="mx-auto max-w-md px-5 py-12">
        <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm">
            <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-blue-600">Akun Pelanggan</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950">Masuk</h1>
            <p class="mt-1 text-sm text-slate-500">Masuk ke akun LaundryMap.</p>

            <form method="POST" action="<?php echo e(route('customer.login.submit')); ?>" class="mt-6 space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label for="legacy-login-email" class="mb-1 block text-sm font-semibold text-slate-700">Email</label>
                    <input id="legacy-login-email" name="email" type="email" value="<?php echo e(old('email')); ?>" required autocomplete="email" class="w-full rounded-lg border border-slate-200 px-3 py-3 text-sm outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label for="legacy-login-password" class="mb-1 block text-sm font-semibold text-slate-700">Password</label>
                    <div class="relative">
                        <input id="legacy-login-password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-lg border border-slate-200 px-3 py-3 pr-12 text-sm outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        <button type="button" onclick="toggleLoginPassword()" aria-label="Tampilkan atau sembunyikan password" class="absolute inset-y-0 right-0 grid w-11 place-items-center text-slate-400 transition hover:text-slate-700">
                            <svg id="legacy-login-eye-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                            <svg id="legacy-login-eye-closed" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m3 3 18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.5 10.5 0 0 1 12 5c6.5 0 10 7 10 7a17.7 17.7 0 0 1-3.1 4.1"/><path d="M6.1 6.1C3.4 7.8 2 12 2 12s3.5 7 10 7c1.7 0 3.2-.4 4.5-1.1"/></svg>
                        </button>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                    <p class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-700"><?php echo e($errors->first()); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    Ingat saya
                </label>

                <button type="submit" class="w-full rounded-lg bg-blue-600 py-3 text-sm font-extrabold text-white transition hover:bg-blue-700">Masuk</button>
            </form>

            <p class="mt-5 text-sm text-slate-500">Belum punya akun? <a class="font-bold text-blue-600" href="<?php echo e(route('customer.register')); ?>">Daftar</a></p>
        </div>
    </section>

    <script>
        function toggleLoginPassword() {
            const input = document.getElementById('legacy-login-password');
            const eyeOpen = document.getElementById('legacy-login-eye-open');
            const eyeClosed = document.getElementById('legacy-login-eye-closed');

            if (!input) return;

            const showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            eyeOpen?.classList.toggle('hidden', !showPassword);
            eyeClosed?.classList.toggle('hidden', showPassword);
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal713903a1ae72dd2a9e62629038144506)): ?>
<?php $attributes = $__attributesOriginal713903a1ae72dd2a9e62629038144506; ?>
<?php unset($__attributesOriginal713903a1ae72dd2a9e62629038144506); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal713903a1ae72dd2a9e62629038144506)): ?>
<?php $component = $__componentOriginal713903a1ae72dd2a9e62629038144506; ?>
<?php unset($__componentOriginal713903a1ae72dd2a9e62629038144506); ?>
<?php endif; ?>
<?php /**PATH D:\laragon\www\Laundry-Multitenant-terintegrasi\Laundry-Multitenant\resources\views\account\login.blade.php ENDPATH**/ ?>