<div class="space-y-4">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-teal-600">Keuangan Platform</p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950">Penyaluran Dana Tenant</h1>
        <p class="mt-1 max-w-3xl text-[11px] leading-5 text-slate-500">Pesanan QRIS yang sudah selesai tercatat sebagai kewajiban kepada tenant setelah dikurangi fee platform Rp1.000. Lakukan transfer melalui kanal bank yang disepakati, lalu catat nomor referensinya di sini.</p>
    </section>

    <section class="grid gap-3 sm:grid-cols-3">
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
            <p class="text-[9px] font-extrabold uppercase tracking-wide text-amber-700">Menunggu penyaluran</p>
            <p class="mt-2 text-2xl font-extrabold text-amber-950">Rp{{ number_format($pendingAmount, 0, ',', '.') }}</p>
            <p class="mt-1 text-[10px] font-semibold text-amber-700">{{ $pendingCount }} pesanan</p>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
            <p class="text-[9px] font-extrabold uppercase tracking-wide text-emerald-700">Sudah disalurkan</p>
            <p class="mt-2 text-2xl font-extrabold text-emerald-950">Rp{{ number_format($paidAmount, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-[9px] font-extrabold uppercase tracking-wide text-slate-500">Mekanisme</p>
            <p class="mt-2 text-sm font-extrabold text-slate-800">Transfer manual tercatat</p>
            <p class="mt-1 text-[10px] text-slate-500">Pencatatan ini tidak mengirim uang secara otomatis.</p>
        </div>
    </section>

    @if ($feedback !== '')
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700">{{ $feedback }}</div>
    @endif

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1080px] text-left text-[10px]">
                <thead class="bg-slate-50 text-[8px] font-extrabold uppercase tracking-wide text-slate-500">
                    <tr><th class="px-4 py-3">Pesanan / Tenant</th><th class="px-4 py-3">Rekening Tujuan</th><th class="px-4 py-3">Pembayaran</th><th class="px-4 py-3">Fee</th><th class="px-4 py-3">Hak Tenant</th><th class="px-4 py-3">Status / Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payouts as $payout)
                        @php
                            $account = $payout->tenant?->paymentAccount;
                            $accountBadge = match ($account?->status) {
                                \App\Models\TenantPaymentAccount::STATUS_VERIFIED => 'bg-emerald-50 text-emerald-700',
                                \App\Models\TenantPaymentAccount::STATUS_REJECTED => 'bg-rose-50 text-rose-700',
                                \App\Models\TenantPaymentAccount::STATUS_PENDING => 'bg-amber-50 text-amber-700',
                                default => 'bg-slate-100 text-slate-500',
                            };
                        @endphp
                        <tr wire:key="tenant-payout-{{ $payout->id }}" class="align-top transition hover:bg-slate-50/60">
                            <td class="px-4 py-3"><p class="font-extrabold text-slate-800">{{ $payout->order?->order_code ?? 'Pesanan dihapus' }}</p><p class="mt-1 text-slate-500">{{ $payout->tenant?->name ?? 'Tenant dihapus' }}</p><p class="mt-1 text-[8px] text-slate-400">ID Tenant {{ $payout->tenant_id }}</p></td>
                            <td class="px-4 py-3">
                                @if ($account)
                                    <p class="font-extrabold text-slate-800">{{ $account->bank_name }}</p>
                                    <p class="mt-0.5 font-mono text-[11px] font-bold tracking-wide text-slate-900">{{ $account->account_number }}</p>
                                    <p class="mt-0.5 text-[9px] text-slate-500">a.n. {{ $account->account_owner_name }}</p>
                                    <span class="mt-1.5 inline-flex rounded-full px-2 py-0.5 text-[8px] font-extrabold {{ $accountBadge }}">{{ $account->status }}</span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-50 px-2 py-0.5 text-[8px] font-extrabold text-amber-700">Rekening belum diatur</span>
                                @endif
                                @if (! $account?->isVerified())
                                    <a href="{{ route('admin.payment-accounts.index') }}" class="mt-1.5 block text-[8px] font-extrabold text-teal-700 hover:underline">Buka verifikasi rekening →</a>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-semibold text-slate-700">Rp{{ number_format((float) $payout->gross_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 font-semibold text-teal-700">Rp{{ number_format((float) $payout->platform_fee, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 font-extrabold text-slate-900">Rp{{ number_format((float) $payout->net_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                @if ($payout->status === 'Menunggu Penyaluran')
                                    @if ($account?->isVerified())
                                        <form wire:submit="recordTransfer({{ $payout->id }})" class="min-w-[280px]">
                                            <div class="flex gap-2">
                                                <input wire:model="transferReferences.{{ $payout->id }}" type="text" maxlength="100" required placeholder="No. referensi transfer" class="min-w-0 flex-1 rounded-lg border border-slate-200 px-2.5 py-2 text-[9px] outline-none focus:border-teal-400">
                                                <button type="submit" wire:loading.attr="disabled" wire:target="recordTransfer({{ $payout->id }})" class="rounded-lg bg-teal-600 px-3 py-2 text-[9px] font-extrabold text-white hover:bg-teal-700 disabled:opacity-60">Catat</button>
                                            </div>
                                            @error('transferReferences.'.$payout->id)
                                                <p class="mt-1 text-[8px] font-semibold text-rose-600">{{ $message }}</p>
                                            @enderror
                                        </form>
                                    @else
                                        <div class="min-w-[220px] rounded-lg border border-amber-200 bg-amber-50 px-3 py-2">
                                            <p class="text-[9px] font-extrabold text-amber-800">Belum dapat disalurkan</p>
                                            <p class="mt-1 text-[8px] leading-4 text-amber-700">Verifikasi rekening tenant terlebih dahulu sebelum mencatat transfer.</p>
                                        </div>
                                    @endif
                                @else
                                    <span class="rounded-full bg-emerald-50 px-2 py-1 text-[8px] font-extrabold text-emerald-700">Tersalurkan</span>
                                    <p class="mt-1 text-slate-500">{{ $payout->transfer_reference }} · {{ $payout->paid_at?->format('d/m/Y H:i') }}</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-12 text-center text-xs font-semibold text-slate-500">Belum ada pembayaran tenant yang perlu disalurkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">{{ $payouts->links() }}</div>
    </section>
</div>
