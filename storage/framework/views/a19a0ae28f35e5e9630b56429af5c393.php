<?php
    $adminUser = auth()->user();
    $openComplaints = \Illuminate\Support\Facades\Schema::hasTable('complaints')
        ? \App\Models\Complaint::query()
            ->withoutGlobalScope('tenant')
            ->whereIn('status', ['Menunggu', 'Diproses'])
            ->count()
        : 0;
    $pendingTenants = \App\Models\Tenant::query()->where('status', 'Pending')->count();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'Super Admin'); ?> - LaundryMap</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

</head>
<body class="bg-[#f5f7fb] font-sans text-slate-800 antialiased">
    <div class="min-h-screen lg:flex">
        <div id="admin-sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-950/50 backdrop-blur-sm lg:hidden" onclick="toggleAdminSidebar(false)"></div>
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-[284px] -translate-x-full overflow-y-auto border-r border-slate-200 bg-white transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:w-[272px] lg:translate-x-0">
            <div class="flex min-h-full flex-col">
                <div class="flex items-center gap-3 px-5 py-5">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-teal-600 to-emerald-500 text-white shadow-lg shadow-teal-600/20">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v5c0 5 3.5 8.5 8 10 4.5-1.5 8-5 8-10V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <div>
                        <p class="text-base font-extrabold tracking-tight text-slate-950">Laundry<span class="text-teal-600">MAP</span></p>
                        <p class="text-[8px] font-extrabold uppercase tracking-[0.18em] text-slate-400">Super Admin Panel</p>
                    </div>
                    <button type="button" onclick="toggleAdminSidebar(false)" class="ml-auto grid h-8 w-8 place-items-center rounded-lg border border-slate-200 text-slate-500 lg:hidden" aria-label="Tutup menu">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>

                <div class="px-4">
                    <div class="rounded-xl border border-teal-100 bg-teal-50/70 px-3.5 py-3">
                        <p class="text-[8px] font-extrabold uppercase tracking-[0.14em] text-teal-600">Pusat Kendali</p>
                        <p class="mt-1 text-xs font-extrabold text-slate-900">Operasional Platform</p>
                        <p class="mt-1 text-[9px] leading-4 text-slate-500">Pantau tenant, omzet, dan komplain dalam satu tempat.</p>
                    </div>
                </div>

                <nav class="mt-4 grid grid-cols-2 gap-1 px-3 pb-4 sm:grid-cols-3 lg:grid-cols-1">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3 rounded-lg px-3.5 py-3 text-[11px] font-bold transition <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-teal-600 text-white shadow-md shadow-teal-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-700'); ?>">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                        Dashboard
                    </a>
                    <a href="<?php echo e(route('admin.tenants.index')); ?>" class="flex items-center gap-3 rounded-lg px-3.5 py-3 text-[11px] font-bold transition <?php echo e(request()->routeIs('admin.tenants.*') ? 'bg-teal-600 text-white shadow-md shadow-teal-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-700'); ?>">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 21V8l8-5 8 5v13"/><path d="M9 21v-6h6v6"/></svg>
                        Data Tenant
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingTenants > 0): ?>
                            <span class="ml-auto rounded-full bg-amber-100 px-1.5 py-0.5 text-[8px] font-extrabold text-amber-700"><?php echo e($pendingTenants); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </a>
                    <a href="<?php echo e(route('admin.revenue.index')); ?>" class="flex items-center gap-3 rounded-lg px-3.5 py-3 text-[11px] font-bold transition <?php echo e(request()->routeIs('admin.revenue.*') ? 'bg-teal-600 text-white shadow-md shadow-teal-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-700'); ?>">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg>
                        Laporan Omzet
                    </a>
                    <a href="<?php echo e(route('admin.complaints.index')); ?>" class="flex items-center gap-3 rounded-lg px-3.5 py-3 text-[11px] font-bold transition <?php echo e(request()->routeIs('admin.complaints.*') ? 'bg-teal-600 text-white shadow-md shadow-teal-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-700'); ?>">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V6a3 3 0 0 1 3-3h11a4 4 0 0 1 4 4v8Z"/><path d="M8 9h8M8 13h5"/></svg>
                        Komplain
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($openComplaints > 0): ?>
                            <span class="ml-auto rounded-full bg-rose-100 px-1.5 py-0.5 text-[8px] font-extrabold text-rose-700"><?php echo e($openComplaints); ?></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </a>
                    <a href="<?php echo e(route('admin.tenant-admins.index')); ?>" class="flex items-center gap-3 rounded-lg px-3.5 py-3 text-[11px] font-bold transition <?php echo e(request()->routeIs('admin.tenant-admins.*') ? 'bg-teal-600 text-white shadow-md shadow-teal-600/20' : 'text-slate-600 hover:bg-slate-50 hover:text-teal-700'); ?>">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 21a6.5 6.5 0 0 1 13 0"/><path d="M16 8h5M18.5 5.5v5"/></svg>
                        Akun Admin Laundry
                    </a>
                    <a href="<?php echo e(route('customer.home')); ?>" class="flex items-center gap-3 rounded-lg px-3.5 py-3 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50 hover:text-teal-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                        Website Publik
                    </a>
                </nav>

                <div class="mt-auto hidden border-t border-slate-100 p-3 lg:block">
                    <div class="flex items-center gap-2.5 rounded-xl bg-slate-50 px-3 py-3">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-gradient-to-br from-slate-700 to-slate-900 text-[10px] font-extrabold uppercase text-white"><?php echo e(mb_substr($adminUser?->name ?? 'S', 0, 1)); ?></span>
                        <div class="min-w-0">
                            <p class="truncate text-[10px] font-extrabold text-slate-800"><?php echo e($adminUser?->name); ?></p>
                            <p class="text-[8px] font-semibold text-teal-600">Super Admin</p>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur-xl">
                <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="toggleAdminSidebar(true)" class="grid h-9 w-9 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 lg:hidden" aria-label="Buka menu admin">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                        </button>
                        <div>
                            <p class="text-[8px] font-extrabold uppercase tracking-[0.16em] text-teal-600">Panel Super Admin</p>
                            <p class="mt-0.5 text-[11px] font-bold text-slate-600"><?php echo e(now()->locale('id')->translatedFormat('l, d F Y')); ?></p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <a href="<?php echo e(route('admin.complaints.index')); ?>" class="relative grid h-9 w-9 place-items-center rounded-full border border-slate-200 bg-white text-slate-500 transition hover:border-teal-200 hover:text-teal-600" title="Komplain aktif">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></svg>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($openComplaints > 0): ?>
                                <span class="absolute -right-0.5 -top-0.5 grid h-4 min-w-[1rem] place-items-center rounded-full bg-rose-500 px-1 text-[8px] font-extrabold text-white ring-2 ring-white"><?php echo e($openComplaints); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>
                        <a href="<?php echo e(route('admin.tenants.index')); ?>" class="hidden rounded-lg bg-teal-600 px-4 py-2 text-[10px] font-extrabold text-white shadow-sm transition hover:bg-teal-700 sm:inline-flex">Kelola Tenant</a>
                        <form method="POST" action="<?php echo e(route('customer.logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-extrabold text-slate-600 transition hover:border-rose-200 hover:text-rose-600">Keluar</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-[1600px] px-4 py-5 sm:px-6 lg:px-8">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700"><?php echo e(session('success')); ?></div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">
                        <p>Periksa kembali data yang dimasukkan:</p>
                        <ul class="mt-1 list-inside list-disc font-medium">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li><?php echo e($error); ?></li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php echo e($slot); ?>

            </main>
        </div>
    </div>
    <script>
        function toggleAdminSidebar(open) {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-sidebar-overlay');

            if (!sidebar || !overlay) return;

            const isOpen = typeof open === 'boolean' ? open : sidebar.classList.contains('-translate-x-full');

            sidebar.classList.toggle('-translate-x-full', !isOpen);
            overlay.classList.toggle('hidden', !isOpen);
            document.body.classList.toggle('overflow-hidden', isOpen);
        }

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                toggleAdminSidebar(false);
            }
        });
    </script>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
</html>
<?php /**PATH D:\laragon\www\Laundry-Multitenant-terintegrasi\Laundry-Multitenant\resources\views/components/layouts/admin.blade.php ENDPATH**/ ?>