<div class="space-y-4">
    <section class="flex flex-wrap items-end justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-teal-600">Keuangan Platform</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950">Laporan Omzet</h1>
            <p class="mt-1 text-[11px] text-slate-500">Rekap omzet dari pesanan selesai seluruh tenant LaundryMap.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <label for="revenue-month" class="text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Periode</label>
            <select id="revenue-month" wire:model.live="month" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-[10px] font-bold text-slate-700 outline-none focus:border-teal-400">
                @foreach ($availableMonths as $availableMonth)
                    <option value="{{ $availableMonth['value'] }}" @selected($availableMonth['value'] === $this->month)>{{ $availableMonth['label'] }}</option>
                @endforeach
            </select>
        </div>
    </section>

    <section class="grid gap-3 sm:grid-cols-2 xl:grid-cols-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">Omzet Tenant {{ $selectedMonth->locale('id')->translatedFormat('F Y') }}</p>
            <p class="mt-2 truncate text-2xl font-extrabold tracking-tight text-slate-950">Rp{{ number_format($selectedRevenue, 0, ',', '.') }}</p>
            <p class="mt-3 text-[9px] font-bold {{ $revenueGrowth >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $revenueGrowth >= 0 ? '+' : '' }}{{ $revenueGrowth }}% <span class="font-semibold text-slate-400">vs bulan lalu</span></p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">Pesanan Selesai</p>
            <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950">{{ $completedOrders }}</p>
            <p class="mt-3 text-[9px] font-bold text-blue-600">transaksi <span class="font-semibold text-slate-400">pada periode ini</span></p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">Rata-rata Transaksi</p>
            <p class="mt-2 truncate text-2xl font-extrabold tracking-tight text-slate-950">Rp{{ number_format($averageOrder, 0, ',', '.') }}</p>
            <p class="mt-3 text-[9px] font-bold text-violet-600">per pesanan <span class="font-semibold text-slate-400">selesai</span></p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-slate-400">Komisi Platform (Bulan Ini)</p>
            <p class="mt-2 truncate text-2xl font-extrabold tracking-tight text-slate-950">Rp{{ number_format($platformFee, 0, ',', '.') }}</p>
            <p class="mt-3 text-[9px] font-bold text-teal-600">total komisi <span class="font-semibold text-slate-400">Rp{{ number_format($totalPlatformFee, 0, ',', '.') }}</span></p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
            <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-amber-700">Dana Tenant Menunggu</p>
            <p class="mt-2 truncate text-2xl font-extrabold tracking-tight text-amber-950">Rp{{ number_format($pendingPayout, 0, ',', '.') }}</p>
            <a href="{{ route('admin.payouts.index') }}" class="mt-3 inline-block text-[9px] font-extrabold text-amber-700 hover:underline">Buka penyaluran →</a>
        </div>

        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
            <p class="text-[9px] font-extrabold uppercase tracking-[0.08em] text-emerald-700">Dana Tenant Tersalurkan</p>
            <p class="mt-2 truncate text-2xl font-extrabold tracking-tight text-emerald-950">Rp{{ number_format($paidPayout, 0, ',', '.') }}</p>
            <p class="mt-3 text-[9px] font-semibold text-emerald-700">akumulasi seluruh periode</p>
        </div>
    </section>

    <section class="grid gap-4 xl:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)]">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-slate-950">Tren 6 Bulan</h2>
                    <p class="mt-1 text-[10px] text-slate-500">Omzet pesanan selesai sampai {{ $selectedMonth->locale('id')->translatedFormat('F Y') }}.</p>
                </div>
                <span class="rounded-full bg-teal-50 px-2.5 py-1 text-[8px] font-extrabold uppercase tracking-wide text-teal-700">Omzet</span>
            </div>

            <div class="mt-7 flex h-52 items-end gap-2 rounded-xl bg-slate-50/70 px-3 pb-3 pt-5 sm:gap-4 sm:px-4">
                @foreach ($revenueTrend as $trend)
                    @php
                        $barHeight = $trend['revenue'] > 0 ? max(6, (int) round(($trend['revenue'] / $maxTrendRevenue) * 100)) : 3;
                    @endphp
                    <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2" title="{{ $trend['full_label'] }}: Rp{{ number_format($trend['revenue'], 0, ',', '.') }}">
                        <p class="w-full truncate text-center text-[7px] font-extrabold text-slate-500">Rp{{ number_format($trend['revenue'] / 1000, 0, ',', '.') }}k</p>
                        <div class="w-full max-w-16 rounded-t-lg bg-gradient-to-t from-teal-700 to-emerald-400 transition-all" style="height: {{ $barHeight }}%"></div>
                        <p class="text-[8px] font-extrabold uppercase tracking-wide text-slate-400">{{ $trend['label'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-slate-50 px-3.5 py-2.5 text-[9px] font-semibold text-slate-500">
                <span>Bulan sebelumnya: <strong class="text-slate-800">Rp{{ number_format($previousRevenue, 0, ',', '.') }}</strong></span>
                <span>Selisih: <strong class="{{ $revenueGrowth >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $revenueGrowth >= 0 ? '+' : '' }}{{ $revenueGrowth }}%</strong></span>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
            <h2 class="text-base font-extrabold tracking-tight text-slate-950">Ringkasan Periode</h2>
            <p class="mt-1 text-[10px] text-slate-500">Omzet dihitung dari total pesanan berstatus Selesai berdasarkan waktu penyelesaian.</p>

            <div class="mt-4 space-y-2.5">
                <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/70 px-3.5 py-3">
                    <span class="text-[9px] font-bold text-slate-500">Periode laporan</span>
                    <span class="text-[10px] font-extrabold text-slate-800">{{ $monthStart->locale('id')->translatedFormat('d M') }} - {{ $monthEnd->locale('id')->translatedFormat('d M Y') }}</span>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/70 px-3.5 py-3">
                    <span class="text-[9px] font-bold text-slate-500">Omzet tenant</span>
                    <span class="text-[10px] font-extrabold text-slate-900">Rp{{ number_format($selectedRevenue, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50/70 px-3.5 py-3">
                    <span class="text-[9px] font-bold text-slate-500">Komisi platform</span>
                    <span class="text-[10px] font-extrabold text-violet-700">Rp{{ number_format($platformFee, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between rounded-xl border border-teal-100 bg-teal-50 px-3.5 py-3">
                    <span class="text-[9px] font-extrabold text-teal-700">Pendapatan bersih mitra</span>
                    <span class="text-[11px] font-extrabold text-teal-800">Rp{{ number_format(max(0, $selectedRevenue - $platformFee), 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-5">
            <div>
                <h2 class="text-base font-extrabold tracking-tight text-slate-950">Omzet per Tenant</h2>
                <p class="mt-0.5 text-[10px] text-slate-500">Kontribusi masing-masing tenant pada {{ $selectedMonth->locale('id')->translatedFormat('F Y') }}.</p>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-[9px] font-extrabold uppercase tracking-wide text-slate-500">{{ $tenantBreakdown->count() }} tenant</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-0 text-left sm:min-w-[800px]">
                <thead>
                    <tr class="bg-slate-50/80 text-[8px] font-extrabold uppercase tracking-[0.08em] text-slate-400">
                        <th class="px-4 py-3">Tenant</th>
                        <th class="hidden px-4 py-3 sm:table-cell">Status</th>
                        <th class="hidden px-4 py-3 sm:table-cell">Pesanan Selesai</th>
                        <th class="px-4 py-3">Omzet</th>
                        <th class="hidden px-4 py-3 sm:table-cell">Kontribusi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($tenantBreakdown as $tenant)
                        @php
                            $revenue = (float) ($tenant->monthly_revenue ?? 0);
                            $contribution = $selectedRevenue > 0 ? ($revenue / $selectedRevenue) * 100 : 0;
                            $statusClasses = match ($tenant->status) {
                                'Aktif' => 'bg-emerald-100 text-emerald-700',
                                'Nonaktif' => 'bg-rose-100 text-rose-700',
                                default => 'bg-amber-100 text-amber-700',
                            };
                        @endphp
                        <tr wire:key="revenue-tenant-{{ $tenant->id }}" class="transition hover:bg-slate-50/60">
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2.5">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-teal-50 text-[10px] font-extrabold text-teal-700">{{ mb_substr($tenant->name, 0, 1) }}</span>
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-extrabold text-slate-900">{{ $tenant->name }}</p>
                                        <p class="mt-0.5 text-[8px] text-slate-400">ID {{ $tenant->id }}</p>
                                        <p class="mt-0.5 text-[8px] font-semibold text-slate-400 sm:hidden">{{ $tenant->status ?: 'Pending' }} &middot; {{ $tenant->monthly_completed_orders }} pesanan</p>
                                    </div>
                                </div>
                            </td>
                            <td class="hidden px-4 py-4 sm:table-cell">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-[8px] font-extrabold {{ $statusClasses }}">{{ $tenant->status ?: 'Pending' }}</span>
                            </td>
                            <td class="hidden px-4 py-4 text-[10px] font-bold text-slate-700 sm:table-cell">{{ $tenant->monthly_completed_orders }}</td>
                            <td class="px-4 py-4 text-[10px] font-extrabold text-slate-900">Rp{{ number_format($revenue, 0, ',', '.') }}</td>
                            <td class="hidden px-4 py-4 sm:table-cell">
                                <div class="flex items-center gap-2">
                                    <div class="h-1.5 w-16 overflow-hidden rounded-full bg-slate-200 sm:w-28">
                                        <div class="h-full rounded-full bg-teal-500" style="width: {{ min(100, (int) round(($revenue / $maxTenantRevenue) * 100)) }}%"></div>
                                    </div>
                                    <span class="text-[9px] font-bold text-slate-500">{{ number_format($contribution, 1, ',', '.') }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-14 text-center">
                                <div class="mx-auto grid h-12 w-12 place-items-center rounded-xl bg-slate-50 text-slate-300">
                                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg>
                                </div>
                                <p class="mt-2 text-xs font-extrabold text-slate-600">Belum ada data omzet pada periode ini</p>
                                <p class="mt-1 text-[10px] text-slate-400">Pilih periode lain atau selesaikan pesanan terlebih dahulu.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
