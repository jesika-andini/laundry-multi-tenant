<?php

namespace App\Livewire\Admin;

use App\Models\TenantPaymentAccount;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Verifikasi Rekening Tenant - LaundryMap')]
class TenantPaymentAccounts extends Component
{
    use WithPagination;

    public array $providerAccountIds = [];

    public array $verificationNotes = [];

    public string $statusFilter = '';

    public string $feedback = '';

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function approve(int $accountId): void
    {
        $providerField = 'providerAccountIds.'.$accountId;

        $this->validate([
            $providerField => ['nullable', 'string', 'max:100'],
        ], [
            $providerField.'.max' => 'ID merchant maksimal 100 karakter.',
        ]);

        $providerAccountId = trim((string) ($this->providerAccountIds[$accountId] ?? ''));

        DB::transaction(function () use ($accountId, $providerAccountId): void {
            $account = TenantPaymentAccount::query()->lockForUpdate()->findOrFail($accountId);

            if ($account->status === TenantPaymentAccount::STATUS_VERIFIED) {
                return;
            }

            $account->update([
                'status' => TenantPaymentAccount::STATUS_VERIFIED,
                'provider_account_id' => $providerAccountId !== '' ? $providerAccountId : null,
                'verified_at' => now(),
                'verification_note' => null,
            ]);
        });

        unset($this->providerAccountIds[$accountId], $this->verificationNotes[$accountId]);
        $this->feedback = 'Rekening tenant berhasil diverifikasi.';
    }

    public function reject(int $accountId): void
    {
        $noteField = 'verificationNotes.'.$accountId;

        $this->validate([
            $noteField => ['required', 'string', 'max:500'],
        ], [
            $noteField.'.required' => 'Masukkan alasan penolakan terlebih dahulu.',
            $noteField.'.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        $note = trim((string) $this->verificationNotes[$accountId]);

        DB::transaction(function () use ($accountId, $note): void {
            $account = TenantPaymentAccount::query()->lockForUpdate()->findOrFail($accountId);

            $account->update([
                'status' => TenantPaymentAccount::STATUS_REJECTED,
                'provider_account_id' => null,
                'verified_at' => null,
                'verification_note' => $note,
            ]);
        });

        unset($this->providerAccountIds[$accountId], $this->verificationNotes[$accountId]);
        $this->feedback = 'Pengajuan rekening ditolak. Alasan sudah dicatat untuk tenant.';
    }

    public function render()
    {
        $base = TenantPaymentAccount::query();

        $accounts = (clone $base)
            ->with('tenant')
            ->when($this->statusFilter !== '', fn ($query) => $query->where('status', $this->statusFilter))
            ->orderByRaw('CASE WHEN status = ? THEN 0 WHEN status = ? THEN 1 ELSE 2 END', [
                TenantPaymentAccount::STATUS_REJECTED,
                TenantPaymentAccount::STATUS_PENDING,
            ])
            ->latest('id')
            ->paginate(15);

        return view('livewire.admin.tenant-payment-accounts', [
            'accounts' => $accounts,
            'pendingCount' => (clone $base)->where('status', TenantPaymentAccount::STATUS_PENDING)->count(),
            'verifiedCount' => (clone $base)->where('status', TenantPaymentAccount::STATUS_VERIFIED)->count(),
            'rejectedCount' => (clone $base)->where('status', TenantPaymentAccount::STATUS_REJECTED)->count(),
            'totalCount' => (clone $base)->count(),
        ]);
    }
}
