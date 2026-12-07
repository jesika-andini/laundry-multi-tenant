<x-layouts.admin title="Tambah Akun Login Tenant">
    <div class="mx-auto max-w-2xl">
        <div class="mb-5">
            <a href="{{ route('admin.tenant-admins.index') }}" class="text-[10px] font-extrabold text-teal-700">&larr; Kembali ke Akun Login Tenant</a>
            <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-950">Tambah Akun Login Tenant</h1>
            <p class="mt-1 text-[11px] text-slate-500">Buat email/username dan password pengelola untuk salah satu tenant LaundryMap.</p>
        </div>

        <form method="POST" action="{{ route('admin.tenant-admins.store') }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nama Admin</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="100" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100">
                    @error('name') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="tenant_id" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Tenant Laundry</label>
                    <select id="tenant_id" name="tenant_id" required class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-[11px] font-bold text-slate-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100">
                        <option value="">Pilih tenant</option>
                        @foreach ($tenants as $tenant)
                            <option value="{{ $tenant->id }}" @selected((string) old('tenant_id', $defaultTenantId ?: '') === (string) $tenant->id)>{{ $tenant->name }} ({{ $tenant->status }})</option>
                        @endforeach
                    </select>
                    @error('tenant_id') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="email" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Email / Username Login</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="255" placeholder="admin@laundry.com" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100">
                    <p class="mt-1 text-[8px] font-semibold text-slate-400">Email ini dipakai untuk login ke panel tenant.</p>
                    @error('email') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="phone" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nomor Telepon</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required maxlength="30" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100">
                    @error('phone') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Password</label>
                    <input id="password" type="password" name="password" required minlength="8" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100">
                    @error('password') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100">
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                <a href="{{ route('admin.tenant-admins.index') }}" class="rounded-lg border border-slate-200 px-4 py-2.5 text-[10px] font-extrabold text-slate-600">Batal</a>
                <button type="submit" class="rounded-lg bg-teal-600 px-5 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-teal-700">Simpan Akun</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
