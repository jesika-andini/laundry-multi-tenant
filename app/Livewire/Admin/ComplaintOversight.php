<?php

namespace App\Livewire\Admin;

use App\Models\Complaint;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Komplain Pelanggan - LaundryMap')]
class ComplaintOversight extends Component
{
    use WithPagination;

    public string $filter = 'semua';

    public string $tenantFilter = 'semua';

    public string $search = '';

    public ?int $selectedComplaintId = null;

    public bool $showModal = false;

    public string $status = 'Diproses';

    public string $response = '';

    public string $feedback = '';

    public function setFilter(string $filter): void
    {
        if (in_array($filter, ['semua', 'menunggu', 'diproses', 'selesai', 'ditutup'], true)) {
            $this->filter = $filter;
            $this->resetPage('complaintsPage');
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage('complaintsPage');
    }

    public function updatedTenantFilter(): void
    {
        $this->resetPage('complaintsPage');
    }

    public function openComplaint(int $complaintId): void
    {
        $complaint = $this->findComplaint($complaintId);

        $this->selectedComplaintId = $complaint->id;
        $this->status = (string) $complaint->status;
        $this->response = (string) ($complaint->response ?? '');
        $this->feedback = '';
        $this->resetValidation();
        $this->showModal = true;
    }

    public function closeComplaint(): void
    {
        $this->showModal = false;
        $this->selectedComplaintId = null;
        $this->response = '';
        $this->feedback = '';
        $this->resetValidation();
    }

    public function saveComplaint(): void
    {
        $data = $this->validate([
            'status' => ['required', 'in:Menunggu,Diproses,Selesai,Ditutup'],
            'response' => ['nullable', 'string', 'max:2000'],
        ]);

        $complaint = $this->findComplaint($this->selectedComplaintId);

        $complaint->update([
            'status' => $data['status'],
            'response' => trim((string) $data['response']) !== '' ? trim((string) $data['response']) : null,
        ]);

        $this->feedback = 'Tanggapan komplain berhasil disimpan.';
    }

    public function render()
    {
        $base = Complaint::query()->withoutGlobalScope('tenant');

        $complaints = (clone $base)
            ->with([
                'tenant',
                'customer',
                    'order' => fn ($query) => $query->withoutGlobalScope('tenant'),
            ])
            ->when($this->filter === 'menunggu', fn (Builder $query) => $query->where('status', 'Menunggu'))
            ->when($this->filter === 'diproses', fn (Builder $query) => $query->where('status', 'Diproses'))
            ->when($this->filter === 'selesai', fn (Builder $query) => $query->where('status', 'Selesai'))
            ->when($this->filter === 'ditutup', fn (Builder $query) => $query->where('status', 'Ditutup'))
            ->when($this->tenantFilter !== 'semua', fn (Builder $query) => $query->where('tenant_id', (int) $this->tenantFilter))
            ->when($this->search !== '', function (Builder $query): void {
                $search = '%'.$this->search.'%';

                $query->where(function (Builder $query) use ($search): void {
                    $query->where('subject', 'like', $search)
                        ->orWhere('description', 'like', $search)
                        ->orWhere('response', 'like', $search);
                });
            })
            ->latest('created_at')
            ->paginate(10, ['*'], 'complaintsPage');

        $selectedComplaint = $this->selectedComplaintId
            ? (clone $base)
                ->with([
                    'tenant',
                    'customer',
                'order' => fn ($query) => $query->withoutGlobalScope('tenant'),
                ])
                ->find($this->selectedComplaintId)
            : null;

        return view('livewire.admin.complaint-oversight', [
            'complaints' => $complaints,
            'selectedComplaint' => $selectedComplaint,
            'tenants' => Tenant::query()->orderBy('name')->get(['id', 'name']),
            'totalComplaints' => (clone $base)->count(),
            'waitingComplaints' => (clone $base)->where('status', 'Menunggu')->count(),
            'processingComplaints' => (clone $base)->where('status', 'Diproses')->count(),
            'finishedComplaints' => (clone $base)->whereIn('status', ['Selesai', 'Ditutup'])->count(),
        ]);
    }

    public function statusClasses(string $status): string
    {
        return match ($status) {
            'Diproses' => 'bg-blue-100 text-blue-700',
            'Selesai' => 'bg-emerald-100 text-emerald-700',
            'Ditutup' => 'bg-slate-100 text-slate-600',
            default => 'bg-amber-100 text-amber-700',
        };
    }

    private function findComplaint(?int $complaintId): Complaint
    {
        abort_if($complaintId === null, 404);

        return Complaint::query()
            ->withoutGlobalScope('tenant')
            ->findOrFail($complaintId);
    }
}
