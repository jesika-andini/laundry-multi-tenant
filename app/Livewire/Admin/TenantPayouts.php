<?php

namespace App\Livewire\Admin;

use App\Models\TenantPayout;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Penyaluran Dana Tenant - LaundryMap')]
class TenantPayouts extends Component
{
    use WithPagination;

    public array $transferReferences = [];

    public string $feedback = '';

    public function recordTransfer(int $payoutId): void
    {
        $referenceField = 'transferReferences.'.$payoutId;

        $this->validate([
            $referenceField => ['required', 'string', 'max:100'],
        ], [
            $referenceField.'.required' => 'Masukkan nomor referensi/bukti transfer terlebih dahulu.',
        ]);

        $reference = trim((string) $this->transferReferences[$payoutId]);

        $result = DB::transaction(function () use ($payoutId, $reference): string {
            $payout = TenantPayout::query()
                ->with('tenant.paymentAccount')
                ->lockForUpdate()
                ->findOrFail($payoutId);

            if ($payout->status !== 'Menunggu Penyaluran') {
                return 'not_pending';
            }

            if (! $payout->tenant?->paymentAccount?->isVerified()) {
                return 'unverified';
            }

            $payout->update([
                'status' => 'Tersalurkan',
                'transfer_reference' => $reference,
                'paid_at' => now(),
                'processed_by' => auth()->id(),
            ]);

            return 'recorded';
        });

        if ($result === 'unverified') {
            $this->addError($referenceField, 'Rekening tenant belum terverifikasi. Selesaikan verifikasi rekening terlebih dahulu.');

            return;
        }

        if ($result === 'not_pending') {
            $this->feedback = 'Penyaluran ini sudah pernah dicatat.';

            return;
        }

        $this->feedback = 'Penyaluran dicatat. Pastikan transfer bank sudah dilakukan sesuai referensi.';
        unset($this->transferReferences[$payoutId]);
    }

    public function render()
    {
        $base = TenantPayout::query();

        return view('livewire.admin.tenant-payouts', [
            'pendingAmount' => (float) (clone $base)->where('status', 'Menunggu Penyaluran')->sum('net_amount'),
            'pendingCount' => (clone $base)->where('status', 'Menunggu Penyaluran')->count(),
            'paidAmount' => (float) (clone $base)->where('status', 'Tersalurkan')->sum('net_amount'),
            'payouts' => (clone $base)->with(['tenant.paymentAccount', 'order', 'processor'])
                ->latest('id')->paginate(15),
        ]);
    }
}
