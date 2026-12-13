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

        DB::transaction(function () use ($payoutId, $reference): void {
            $payout = TenantPayout::query()->lockForUpdate()->findOrFail($payoutId);

            if ($payout->status !== 'Menunggu Penyaluran') {
                return;
            }

            $payout->update([
                'status' => 'Tersalurkan',
                'transfer_reference' => $reference,
                'paid_at' => now(),
                'processed_by' => auth()->id(),
            ]);
        });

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
            'payouts' => (clone $base)->with(['tenant', 'order', 'processor'])
                ->latest('id')->paginate(15),
        ]);
    }
}
