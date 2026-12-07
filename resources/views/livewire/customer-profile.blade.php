<div class="mx-auto max-w-6xl px-5 py-8 sm:py-10">
    <section class="overflow-hidden rounded-3xl border border-slate-200/80 bg-gradient-to-br from-[#1e3a8a] via-blue-700 to-cyan-500 px-6 py-7 text-white shadow-xl shadow-blue-950/10 sm:px-8 sm:py-8">
        <div class="flex flex-wrap items-start justify-between gap-5">
            <div class="flex items-center gap-4">
                @if ($user->profilePhotoUrl())
                    <img src="{{ $user->profilePhotoUrl() }}" alt="Foto profil {{ $user->name }}" class="h-16 w-16 shrink-0 rounded-2xl object-cover ring-1 ring-white/30">
                @else
                    <span class="grid h-16 w-16 shrink-0 place-items-center rounded-2xl bg-white/15 text-2xl font-extrabold uppercase ring-1 ring-white/20">{{ mb_substr($user->name, 0, 1) }}</span>
                @endif
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-blue-100">Profil Saya</p>
                    <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $user->name }}</h1>
                    <p class="mt-1 text-xs font-semibold text-blue-50/80">{{ $user->email }}</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1.5 text-[10px] font-extrabold text-white ring-1 ring-white/20">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                {{ $roleLabel }}
            </span>
        </div>
    </section>

    <section class="mt-4 grid gap-3 sm:grid-cols-3">
        @foreach ([
            ['Total Pesanan', $totalOrders, 'blue'],
            ['Pesanan Aktif', $activeOrders, 'amber'],
            ['Pesanan Selesai', $completedOrders, 'emerald'],
        ] as [$label, $value, $tone])
            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
                <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">{{ $label }}</p>
                <p class="mt-2 text-2xl font-extrabold tracking-tight {{ $tone === 'amber' ? 'text-amber-600' : ($tone === 'emerald' ? 'text-emerald-600' : 'text-blue-700') }}">{{ $value }}</p>
            </div>
        @endforeach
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

                @if ($profileFeedback !== '')
                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">{{ $profileFeedback }}</div>
                @endif

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="profile-name" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nama Lengkap</label>
                        <input id="profile-name" type="text" wire:model="name" maxlength="100" autocomplete="name" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        @error('name') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="profile-email" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Email / Username Login</label>
                        <input id="profile-email" type="email" wire:model="email" maxlength="255" autocomplete="email" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        @error('email') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="profile-phone" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nomor Telepon</label>
                        <input id="profile-phone" type="text" wire:model="phone" maxlength="30" autocomplete="tel" placeholder="08xxxxxxxxxx" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        @error('phone') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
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

                @if ($passwordFeedback !== '')
                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">{{ $passwordFeedback }}</div>
                @endif

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="profile-current-password" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Password Saat Ini</label>
                        <input id="profile-current-password" type="password" wire:model="current_password" autocomplete="current-password" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        @error('current_password') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="profile-password" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Password Baru</label>
                        <input id="profile-password" type="password" wire:model="password" autocomplete="new-password" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                        @error('password') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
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
            @include('partials.profile-photo-cropper', [
                'photo' => $photo,
                'existingPhotoPath' => $existingPhotoPath,
                'feedback' => $photoFeedback,
                'title' => 'Foto Profil',
                'description' => 'Foto akun pelanggan yang tampil di header. Pilih foto, atur posisi, lalu simpan.',
                'initial' => mb_substr($user->name, 0, 1),
                'saveAction' => 'updatePhoto',
                'removeAction' => 'removePhoto',
                'photoProperty' => 'photo',
            ])

            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                <p class="text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Ringkasan Akun</p>
                <div class="mt-3 space-y-2 text-[10px]">
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Status akun</span><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[8px] font-extrabold text-emerald-700">{{ $user->status ?: 'Aktif' }}</span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Peran</span><span class="font-bold text-slate-700">{{ $roleLabel }}</span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Bergabung</span><span class="font-bold text-slate-700">{{ $user->created_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}</span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Telepon</span><span class="font-bold text-slate-700">{{ $user->phone ?: '-' }}</span></div>
                </div>
            </section>

            <section class="rounded-2xl border border-blue-100 bg-blue-50/70 p-5 shadow-sm">
                <p class="text-[9px] font-extrabold uppercase tracking-wide text-blue-700">Pesanan Saya</p>
                <p class="mt-2 text-[10px] leading-5 text-slate-500">Lihat status cucian, riwayat pesanan, dan invoice dari akun ini.</p>
                <a href="{{ route('customer.orders.index') }}" class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-blue-700">
                    Buka Pesanan Saya
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </section>
        </aside>
    </div>
</div>
