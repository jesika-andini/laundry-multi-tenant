<?php

namespace App\Livewire\Admin;

use App\Models\Tenant;
use App\Modules\Admin\Services\ChangeTenantStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
#[Title('Data Tenant - LaundryMap')]
class TenantManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = 'semua';

    public bool $showModal = false;

    public ?int $editingTenantId = null;

    public ?int $editingAdminId = null;

    public string $name = '';

    public string $owner = '';

    public string $email = '';

    public string $phone = '';

    public string $address = '';

    public string $latitude = '';

    public string $longitude = '';

    public string $description = '';

    public string $status = 'Pending';

    public string $feedback = '';

    public function mount(): void
    {
        Gate::authorize('viewAny', Tenant::class);
    }

    public function updatedSearch(): void
    {
        $this->resetPage('tenantsPage');
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage('tenantsPage');
    }

    public function openCreate(): void
    {
        Gate::authorize('create', Tenant::class);

        $this->resetValidation();
        $this->editingTenantId = null;
        $this->editingAdminId = null;
        $this->name = '';
        $this->owner = '';
        $this->email = '';
        $this->phone = '';
        $this->address = '';
        $this->latitude = '';
        $this->longitude = '';
        $this->description = '';
        $this->status = 'Pending';
        $this->feedback = '';
        $this->showModal = true;
    }

    public function openEdit(int $tenantId): void
    {
        $tenant = Tenant::query()->findOrFail($tenantId);

        Gate::authorize('update', $tenant);

        $this->resetValidation();
        $this->editingTenantId = $tenant->id;
        $this->editingAdminId = $tenant->adminUsers()->value('id');
        $this->name = (string) $tenant->name;
        $this->owner = (string) ($tenant->owner ?? '');
        $this->email = (string) ($tenant->email ?? '');
        $this->phone = (string) ($tenant->phone ?? '');
        $this->address = (string) ($tenant->address ?? '');
        $this->latitude = $tenant->latitude !== null ? (string) $tenant->latitude : '';
        $this->longitude = $tenant->longitude !== null ? (string) $tenant->longitude : '';
        $this->description = (string) ($tenant->description ?? '');
        $this->status = (string) ($tenant->status ?: 'Pending');
        $this->feedback = '';
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editingTenantId = null;
        $this->editingAdminId = null;
        $this->resetValidation();
    }

    public function save(): void
    {
        $emailRule = Rule::unique('tenants', 'email');

        if ($this->editingTenantId !== null) {
            $emailRule->ignore($this->editingTenantId);
        }

        $data = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'owner' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100', $emailRule],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['Aktif', 'Pending', 'Nonaktif'])],
        ], [
            'latitude.numeric' => 'Latitude harus berupa angka.',
            'latitude.between' => 'Latitude harus berada di antara -90 dan 90.',
            'latitude.required_with' => 'Isi latitude jika longitude sudah diisi.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Longitude harus berada di antara -180 dan 180.',
            'longitude.required_with' => 'Isi longitude jika latitude sudah diisi.',
        ]);

        $data['email'] = $data['email'] ?: null;
        $data['phone'] = $data['phone'] ?: null;
        $data['owner'] = $data['owner'] ?: null;
        $data['latitude'] = $data['latitude'] !== '' ? $data['latitude'] : null;
        $data['longitude'] = $data['longitude'] !== '' ? $data['longitude'] : null;
        $data['description'] = $data['description'] ?: null;

        if ($this->editingTenantId !== null) {
            $tenant = Tenant::query()->findOrFail($this->editingTenantId);

            Gate::authorize('update', $tenant);

            $tenant->update($data);
            $this->feedback = 'Data tenant berhasil diperbarui.';
        } else {
            Gate::authorize('create', Tenant::class);

            Tenant::query()->create($data);
            $this->feedback = 'Tenant baru berhasil ditambahkan. Buat akun login lewat tombol Akun pada tabel tenant.';
        }

        $this->showModal = false;
        $this->editingTenantId = null;
        $this->editingAdminId = null;
        $this->resetValidation();
        $this->resetPage('tenantsPage');
    }

    public function toggleStatus(int $tenantId, ChangeTenantStatus $service): void
    {
        $tenant = Tenant::query()->findOrFail($tenantId);

        Gate::authorize('update', $tenant);

        $nextStatus = $tenant->status === 'Aktif' ? 'Nonaktif' : 'Aktif';

        $service->handle($tenant, $nextStatus);

        $this->feedback = $nextStatus === 'Aktif'
            ? 'Tenant berhasil diaktifkan.'
            : 'Tenant berhasil dinonaktifkan.';
    }

    public function render()
    {
        $tenants = Tenant::query()
            ->when($this->search !== '', function (Builder $query): void {
                $search = '%'.$this->search.'%';

                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', $search)
                        ->orWhere('owner', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('phone', 'like', $search)
                        ->orWhere('address', 'like', $search);
                });
            })
            ->when($this->statusFilter !== 'semua', fn (Builder $query) => $query->where('status', $this->statusFilter))
            ->withCount([
                'services as services_count' => fn (Builder $query) => $query->withoutGlobalScope('tenant'),
                'orders as orders_count' => fn (Builder $query) => $query->withoutGlobalScope('tenant'),
                'complaints as complaints_count' => fn (Builder $query) => $query->withoutGlobalScope('tenant'),
            ])
            ->withSum([
                'orders as total_revenue' => fn (Builder $query) => $query
                    ->withoutGlobalScope('tenant')
                    ->where('status', 'Selesai'),
            ], 'total_price')
            ->with(['adminUsers' => fn ($query) => $query->orderBy('name')])
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'tenantsPage');

        return view('livewire.admin.tenant-manager', [
            'tenants' => $tenants,
            'totalTenants' => Tenant::query()->count(),
            'activeTenants' => Tenant::query()->where('status', 'Aktif')->count(),
            'pendingTenants' => Tenant::query()->where('status', 'Pending')->count(),
            'inactiveTenants' => Tenant::query()->where('status', 'Nonaktif')->count(),
        ]);
    }
}
