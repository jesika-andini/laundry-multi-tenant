<div class="space-y-4">
    <section class="flex flex-wrap items-end justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-blue-600">Identitas Outlet</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950">Profil Outlet</h1>
            <p class="mt-1 max-w-2xl text-[11px] leading-5 text-slate-500">Perbarui nama, lokasi, kontak, deskripsi, dan foto fasilitas yang tampil di halaman pelanggan.</p>
        </div>
        <a href="{{ route('customer.tenant.show', $tenant) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-[10px] font-extrabold text-slate-600 transition hover:border-blue-200 hover:text-blue-700">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/></svg>
            Lihat Halaman Outlet
        </a>
    </section>

    @if ($feedback !== '')
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">{{ $feedback }}</div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700">{{ $errors->first() }}</div>
    @endif

    <form wire:submit="save" class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_340px]">
        <section class="order-2 space-y-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-5 xl:order-1">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="profile-name" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nama Outlet</label>
                    <input id="profile-name" type="text" wire:model="name" maxlength="100" placeholder="Contoh: Mawar Laundry" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    @error('name') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="profile-owner" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nama Pemilik / Admin</label>
                    <input id="profile-owner" type="text" wire:model="owner" maxlength="100" placeholder="Nama penanggung jawab" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    @error('owner') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="profile-phone" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Nomor Telepon</label>
                    <input id="profile-phone" type="text" wire:model="phone" maxlength="20" placeholder="08xxxxxxxxxx" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    @error('phone') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="profile-email" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Email Outlet</label>
                    <input id="profile-email" type="email" wire:model="email" maxlength="100" placeholder="outlet@email.com" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    @error('email') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="profile-address" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Lokasi / Alamat Outlet</label>
                    <textarea id="profile-address" wire:model="address" rows="3" maxlength="1000" placeholder="Alamat lengkap outlet" class="w-full resize-none rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100"></textarea>
                    @error('address') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="profile-latitude" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Latitude</label>
                    <input id="profile-latitude" type="text" inputmode="decimal" wire:model="latitude" placeholder="-8.219227" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    @error('latitude') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="profile-longitude" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Longitude</label>
                    <input id="profile-longitude" type="text" inputmode="decimal" wire:model="longitude" placeholder="114.369226" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100">
                    @error('longitude') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>

                <p class="text-[9px] leading-4 text-slate-400 sm:col-span-2">Opsional. Isi kedua koordinat agar peta outlet tampil tepat. Ambil dari Google Maps dengan klik kanan titik outlet. Jika kosong, pelanggan tetap diarahkan lewat alamat outlet.</p>

                <div class="sm:col-span-2">
                    <label for="profile-description" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Deskripsi Outlet</label>
                    <textarea id="profile-description" wire:model="description" rows="4" maxlength="2000" placeholder="Ceritakan keunggulan, jenis laundry, atau fasilitas outlet..." class="w-full resize-none rounded-lg border border-slate-200 px-3 py-2.5 text-[11px] leading-5 font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-blue-400 focus:ring-2 focus:ring-blue-100"></textarea>
                    @error('description') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="submit" wire:loading.attr="disabled" wire:target="save,image" class="rounded-lg bg-blue-600 px-5 py-2.5 text-[10px] font-extrabold text-white transition hover:bg-blue-700 disabled:opacity-60">
                    <span wire:loading.remove wire:target="save">Simpan Profil</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </button>
            </div>
        </section>

        <aside class="order-1 space-y-4 xl:order-2">
            <section class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-5">
                <p class="text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Foto Outlet / Fasilitas</p>
                <div class="mt-3 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                    @if ($image)
                        <img src="{{ $image->temporaryUrl() }}" alt="Pratinjau foto outlet" class="h-44 w-full object-cover">
                    @elseif ($existingImagePath && ! $removeImage)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existingImagePath) }}" alt="Foto {{ $tenant->name }}" class="h-44 w-full object-cover">
                    @else
                        <div class="grid h-44 place-items-center bg-gradient-to-br from-blue-50 to-cyan-50 text-blue-300">
                            <div class="text-center">
                                <svg class="mx-auto h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 15-5-5L5 19"/></svg>
                                <p class="mt-1 text-[9px] font-extrabold">Belum ada foto outlet</p>
                            </div>
                        </div>
                    @endif
                </div>

                <input type="file" wire:model="image" accept="image/png,image/jpeg,image/webp" class="mt-3 block w-full text-[10px] font-semibold text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-2 file:text-[9px] file:font-extrabold file:text-white hover:file:bg-blue-700">
                <p class="mt-1 text-[8px] leading-4 text-slate-400">JPG, PNG, atau WebP maks. 4 MB. Foto ini tampil sebagai gambar utama outlet dan fasilitas pelanggan.</p>
                <span wire:loading wire:target="image" class="mt-1 block text-[8px] font-bold text-blue-600">Mengunggah...</span>
                @error('image') <p class="mt-1 text-[9px] font-semibold text-rose-600">{{ $message }}</p> @enderror

                <div class="mt-2 flex flex-wrap items-center gap-2">
                    @if ($existingImagePath && ! $removeImage)
                        <button type="button" wire:click="$set('removeImage', true)" class="rounded-md bg-rose-50 px-2 py-1 text-[8px] font-extrabold text-rose-600">Hapus foto</button>
                    @elseif ($removeImage)
                        <button type="button" wire:click="$set('removeImage', false)" class="rounded-md bg-slate-100 px-2 py-1 text-[8px] font-extrabold text-slate-600">Batal hapus</button>
                    @endif
                </div>
            </section>

            @include('partials.profile-photo-cropper', [
                'photo' => $profilePhoto,
                'existingPhotoPath' => $existingProfilePhotoPath,
                'feedback' => $photoFeedback,
                'title' => 'Foto Profil Akun',
                'description' => 'Foto admin tenant yang tampil di header portal. Berbeda dari foto outlet/fasilitas.',
                'initial' => mb_substr($tenant->name, 0, 1),
                'saveAction' => 'updateProfilePhoto',
                'removeAction' => 'removeProfilePhoto',
                'photoProperty' => 'profilePhoto',
            ])

            <section class="rounded-2xl border border-blue-100 bg-blue-50/60 p-4 shadow-sm">
                <p class="text-[9px] font-extrabold uppercase tracking-wide text-blue-700">Ringkasan Profil</p>
                <div class="mt-3 space-y-2 text-[10px]">
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Nama outlet</span><span class="max-w-[60%] text-right font-extrabold text-slate-800">{{ $name ?: '-' }}</span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Lokasi</span><span class="max-w-[60%] text-right font-bold text-slate-700">{{ $address ?: '-' }}</span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Telepon</span><span class="font-bold text-slate-700">{{ $phone ?: '-' }}</span></div>
                    <div class="flex items-start justify-between gap-3"><span class="text-slate-500">Status</span><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[8px] font-extrabold text-emerald-700">{{ $tenant->status ?: 'Aktif' }}</span></div>
                </div>
            </section>
        </aside>
    </form>
</div>
