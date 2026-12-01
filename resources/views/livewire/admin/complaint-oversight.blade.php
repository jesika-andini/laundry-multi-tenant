<div class="space-y-4">
    <section class="flex flex-wrap items-end justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-teal-600">Pusat Pengawasan</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950">Komplain Pelanggan</h1>
            <p class="mt-1 text-[11px] text-slate-500">Pantau dan tanggapi komplain dari seluruh tenant LaundryMap.</p>
        </div>
        <span class="rounded-full bg-slate-100 px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-wide text-slate-500">{{ $totalComplaints }} total komplain</span>
    </section>

    @if ($feedback !== '')
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">{{ $feedback }}</div>
    @endif

    <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        @foreach ([
            ['Total Komplain', $totalComplaints, 'bg-slate-50 text-slate-700', 'border-slate-200'],
            ['Menunggu', $waitingComplaints, 'bg-amber-50 text-amber-700', 'border-amber-100'],
            ['Diproses', $processingComplaints, 'bg-blue-50 text-blue-700', 'border-blue-100'],
            ['Selesai / Ditutup', $finishedComplaints, 'bg-emerald-50 text-emerald-700', 'border-emerald-100'],
        ] as [$label, $count, $classes, $border])
            <div class="rounded-2xl border {{ $border }} {{ $classes }} p-4 shadow-sm">
                <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] opacity-70">{{ $label }}</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight">{{ $count }}</p>
            </div>
        @endforeach
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
            <div>
                <h2 class="text-base font-extrabold tracking-tight text-slate-950">Daftar Komplain</h2>
                <p class="mt-0.5 text-[10px] text-slate-500">Menampilkan {{ $complaints->count() }} dari {{ $complaints->total() }} komplain.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari komplain..." class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-semibold text-slate-700 outline-none placeholder:text-slate-400 focus:border-teal-400 focus:ring-2 focus:ring-teal-100 sm:w-52">
                <select wire:model.live="tenantFilter" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-bold text-slate-600 outline-none focus:border-teal-400 sm:w-44">
                    <option value="semua">Semua Tenant</option>
                    @foreach ($tenants as $tenant)
                        <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex flex-wrap gap-1 border-b border-slate-100 bg-slate-50/60 px-4 py-2.5 sm:px-5">
            @foreach (['semua' => 'Semua', 'menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditutup' => 'Ditutup'] as $key => $label)
                <button type="button" wire:click="setFilter('{{ $key }}')" class="rounded-md px-3 py-1.5 text-[9px] font-extrabold transition {{ $filter === $key ? 'bg-white text-teal-700 shadow-sm' : 'text-slate-500 hover:text-teal-700' }}">{{ $label }}</button>
            @endforeach
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[480px] text-left sm:min-w-[720px] md:min-w-[1000px]">
                <thead>
                    <tr class="bg-slate-50/80 text-[8px] font-extrabold uppercase tracking-[0.08em] text-slate-400">
                        <th class="px-4 py-3">Komplain</th>
                        <th class="hidden px-4 py-3 md:table-cell">Tenant</th>
                        <th class="hidden px-4 py-3 lg:table-cell">Pelanggan</th>
                        <th class="hidden px-4 py-3 lg:table-cell">Pesanan</th>
                        <th class="hidden px-4 py-3 md:table-cell">Tanggal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($complaints as $complaint)
                        <tr wire:key="admin-complaint-{{ $complaint->id }}" class="align-top transition hover:bg-slate-50/60">
                            <td class="max-w-[300px] px-4 py-4">
                                <p class="text-[10px] font-extrabold text-slate-900">{{ $complaint->subject }}</p>
                                <p class="mt-1 line-clamp-2 text-[9px] leading-4 text-slate-500">{{ $complaint->descriptionWithoutAttachment() }}</p>
                                @if ($complaint->response)
                                    <p class="mt-1 inline-flex rounded bg-teal-50 px-1.5 py-0.5 text-[8px] font-bold text-teal-700">Sudah ditanggapi</p>
                                @endif
                                <p class="mt-1 text-[8px] text-slate-400 md:hidden">{{ $complaint->tenant?->name ?? '-' }} &middot; {{ $complaint->created_at?->locale('id')->translatedFormat('d M Y') }}</p>
                            </td>
                            <td class="hidden px-4 py-4 text-[10px] font-extrabold text-teal-700 md:table-cell">{{ $complaint->tenant?->name ?? '-' }}</td>
                            <td class="hidden px-4 py-4 lg:table-cell">
                                <p class="text-[10px] font-bold text-slate-700">{{ $complaint->customer?->name ?? 'Pelanggan' }}</p>
                                <p class="mt-0.5 text-[9px] text-slate-400">{{ $complaint->customer?->email ?? '-' }}</p>
                            </td>
                            <td class="hidden px-4 py-4 lg:table-cell">
                                <p class="text-[10px] font-extrabold text-blue-700">#{{ $complaint->order?->order_code ?? '-' }}</p>
                                <p class="mt-0.5 text-[9px] text-slate-400">{{ $complaint->order?->status ?? '-' }}</p>
                            </td>
                            <td class="hidden px-4 py-4 md:table-cell">
                                <p class="text-[9px] font-semibold text-slate-600">{{ $complaint->created_at?->locale('id')->translatedFormat('d M Y') }}</p>
                                <p class="mt-0.5 text-[9px] text-slate-400">{{ $complaint->created_at?->timezone('Asia/Jakarta')->format('H.i') }} WIB</p>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[8px] font-extrabold {{ $this->statusClasses($complaint->status) }}">{{ $complaint->status }}</span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <button type="button" wire:click="openComplaint({{ $complaint->id }})" class="rounded-lg bg-teal-50 px-3 py-2 text-[9px] font-extrabold text-teal-700 transition hover:bg-teal-100">{{ $complaint->status === 'Menunggu' ? 'Tangani' : 'Lihat' }}</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-14 text-center">
                                <div class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-slate-50 text-slate-300">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V6a3 3 0 0 1 3-3h11a4 4 0 0 1 4 4v8Z"/><path d="M8 9h8M8 13h5"/></svg>
                                </div>
                                <p class="mt-2 text-xs font-extrabold text-slate-600">Belum ada komplain pada filter ini</p>
                                <p class="mt-1 text-[10px] text-slate-400">Komplain baru dari pelanggan akan tampil otomatis.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-4 py-3 sm:px-5">
            <p class="text-[9px] font-semibold text-slate-400">Halaman {{ $complaints->currentPage() }} dari {{ $complaints->lastPage() }}</p>
            @if ($complaints->hasPages())
                <div>{{ $complaints->links() }}</div>
            @endif
        </div>
    </section>

    @if ($showModal && $selectedComplaint)
        <div class="fixed inset-0 z-[100] flex items-end justify-center bg-slate-950/50 p-0 backdrop-blur-sm sm:items-center sm:p-5" wire:key="admin-complaint-modal">
            <button type="button" class="absolute inset-0 h-full w-full cursor-default" wire:click="closeComplaint" aria-label="Tutup detail komplain"></button>
            <div class="relative z-10 max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-t-2xl bg-white shadow-2xl sm:rounded-2xl">
                <div class="flex items-start justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-4">
                    <div>
                        <p class="text-[8px] font-extrabold uppercase tracking-[0.14em] text-teal-600">Detail Komplain</p>
                        <h3 class="mt-0.5 text-base font-extrabold text-slate-950">{{ $selectedComplaint->subject }}</h3>
                        <p class="mt-1 text-[9px] text-slate-500">{{ $selectedComplaint->tenant?->name ?? '-' }} &middot; #{{ $selectedComplaint->order?->order_code ?? '-' }} &middot; {{ $selectedComplaint->created_at?->locale('id')->translatedFormat('d M Y, H:i') }} WIB</p>
                    </div>
                    <button type="button" wire:click="closeComplaint" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:text-slate-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>

                <div class="space-y-3 p-5 text-[10px]">
                    @if ($feedback !== '')
                        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 font-semibold text-emerald-700">{{ $feedback }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 font-semibold text-rose-700">{{ $errors->first() }}</div>
                    @endif

                    <div class="grid gap-2 sm:grid-cols-3">
                        <div class="rounded-lg bg-slate-50 p-2.5"><p class="text-slate-400">Tenant</p><p class="mt-0.5 font-extrabold text-slate-800">{{ $selectedComplaint->tenant?->name ?? '-' }}</p></div>
                        <div class="rounded-lg bg-slate-50 p-2.5"><p class="text-slate-400">Pelanggan</p><p class="mt-0.5 font-extrabold text-slate-800">{{ $selectedComplaint->customer?->name ?? '-' }}</p></div>
                        <div class="rounded-lg bg-slate-50 p-2.5"><p class="text-slate-400">Status saat ini</p><p class="mt-0.5"><span class="inline-flex rounded-full px-2 py-0.5 text-[8px] font-extrabold {{ $this->statusClasses($selectedComplaint->status) }}">{{ $selectedComplaint->status }}</span></p></div>
                    </div>

                    <div class="rounded-lg border border-slate-200 px-3 py-2">
                        <p class="font-extrabold text-slate-700">Isi komplain</p>
                        <p class="mt-1 whitespace-pre-line leading-5 text-slate-500">{{ $selectedComplaint->descriptionWithoutAttachment() }}</p>
                        @if ($selectedComplaint->attachmentUrl())
                            <div class="mt-2 overflow-hidden rounded-lg border border-slate-200 bg-white">
                                @if ($selectedComplaint->attachmentIsImage())
                                    <a href="{{ $selectedComplaint->attachmentUrl() }}" target="_blank" rel="noopener" class="block">
                                        <img src="{{ $selectedComplaint->attachmentUrl() }}" alt="Bukti lampiran komplain" class="max-h-72 w-full object-contain" loading="lazy">
                                    </a>
                                @elseif ($selectedComplaint->attachmentIsVideo())
                                    <video controls preload="metadata" class="max-h-72 w-full bg-black" src="{{ $selectedComplaint->attachmentUrl() }}"></video>
                                @else
                                    <a href="{{ $selectedComplaint->attachmentUrl() }}" target="_blank" rel="noopener" class="block px-3 py-2 font-bold text-teal-700">Buka lampiran bukti</a>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div>
                        <label for="admin-complaint-status" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Ubah Status</label>
                        <select id="admin-complaint-status" wire:model="status" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-[10px] font-semibold text-slate-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100">
                            @foreach (['Menunggu', 'Diproses', 'Selesai', 'Ditutup'] as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="admin-complaint-response" class="mb-1 block text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Tanggapan Super Admin</label>
                        <textarea id="admin-complaint-response" wire:model="response" rows="4" maxlength="2000" placeholder="Tuliskan tanggapan atau arahan untuk tenant..." class="w-full resize-none rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-[10px] leading-5 text-slate-700 outline-none placeholder:text-slate-400 focus:border-teal-400 focus:ring-2 focus:ring-teal-100"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                        <button type="button" wire:click="closeComplaint" class="rounded-lg border border-slate-200 px-4 py-2 text-[9px] font-extrabold text-slate-600">Batal</button>
                        <button type="button" wire:click="saveComplaint" wire:loading.attr="disabled" wire:target="saveComplaint" class="rounded-lg bg-teal-600 px-4 py-2 text-[9px] font-extrabold text-white transition hover:bg-teal-700 disabled:opacity-60">Simpan Tanggapan</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
