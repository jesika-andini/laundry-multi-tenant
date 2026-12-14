<?php

namespace App\Livewire;

use App\Models\Tenant;
use App\Models\TenantPaymentAccount;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.tenant')]
#[Title('Pengaturan Pembayaran — LaundryMap')]
class TenantPaymentSettings extends Component
{
    public string $businessName = '';

    public string $accountOwnerName = '';

    public string $bankName = '';

    public string $accountNumber = '';

    public string $feedback = '';

    public function mount(): void
    {
        $tenant = $this->tenant();
        $account = $tenant->paymentAccount;

        $this->businessName = (string) ($account?->business_name ?? $tenant->name);
        $this->accountOwnerName = (string) ($account?->account_owner_name ?? $tenant->owner);
        $this->bankName = (string) ($account?->bank_name ?? '');
        $this->accountNumber = (string) ($account?->account_number ?? '');
    }

    public function save(): void
    {
        $this->accountNumber = preg_replace('/\D+/', '', $this->accountNumber) ?? '';

        $this->validate([
            'businessName' => ['required', 'string', 'max:100'],
            'accountOwnerName' => ['required', 'string', 'max:100'],
            'bankName' => ['required', 'string', 'max:50'],
            'accountNumber' => ['required', 'digits_between:6,20'],
        ], [
            'businessName.required' => 'Nama usaha wajib diisi.',
            'accountOwnerName.required' => 'Nama pemilik rekening wajib diisi.',
            'bankName.required' => 'Nama bank wajib diisi.',
            'accountNumber.required' => 'Nomor rekening wajib diisi.',
            'accountNumber.digits_between' => 'Nomor rekening harus berupa 6–20 digit angka.',
        ]);

        $tenant = $this->tenant();
        $account = $tenant->paymentAccount()->firstOrNew();
        $isNew = ! $account->exists;

        $accountChanged = $isNew
            || $account->business_name !== $this->businessName
            || $account->account_owner_name !== $this->accountOwnerName
            || $account->bank_name !== $this->bankName
            || $account->account_number !== $this->accountNumber;

        $shouldResetVerification = $isNew
            || $accountChanged
            || $account->status === TenantPaymentAccount::STATUS_REJECTED;

        $account->fill([
            'business_name' => $this->businessName,
            'account_owner_name' => $this->accountOwnerName,
            'bank_name' => $this->bankName,
            'account_number' => $this->accountNumber,
        ]);

        if ($shouldResetVerification) {
            $account->status = TenantPaymentAccount::STATUS_PENDING;
            $account->provider_account_id = null;
            $account->submitted_at = now();
            $account->verified_at = null;
            $account->verification_note = null;
        }

        $account->save();

        $this->feedback = $shouldResetVerification
            ? 'Data rekening berhasil disimpan dan sedang menunggu verifikasi merchant.'
            : 'Data rekening berhasil diperbarui.';
    }

    public function render()
    {
        $tenant = $this->tenant();

        return view('livewire.tenant-payment-settings', [
            'tenant' => $tenant,
            'account' => $tenant->paymentAccount()->first(),
        ]);
    }

    private function tenant(): Tenant
    {
        $user = Auth::user();

        abort_unless($user instanceof User && in_array($user->role, ['tenant', 'tenant_admin'], true), 403);
        abort_unless($user->tenant_id !== null, 403, 'Akun ini belum terhubung ke tenant.');

        $tenant = $user->tenant;

        abort_unless($tenant && $tenant->status === 'Aktif', 403, 'Tenant tidak aktif.');

        return $tenant;
    }
}
