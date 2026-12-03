<?php

namespace App\Livewire;

use App\Models\Service;
use App\Models\Tenant;
use App\Models\TenantFacility;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.tenant')]
#[Title('Layanan Tenant — LaundryMap')]
class TenantServices extends Component
{
    use WithFileUploads;

    private const MAX_FACILITIES = 6;

    public bool $showModal = false;

    public bool $showFacilityModal = false;

    public ?int $editingFacilityId = null;

    public string $facilityTitle = '';

    public string $facilityCaption = '';

    public $facilityImage = null;

    public ?string $existingFacilityImagePath = null;

    public bool $removeFacilityImage = false;

    public ?int $editingServiceId = null;

    public string $name = '';

    public string $description = '';

    public string $price = '';

    public string $unit = 'kg';

    public string $estimatedDuration = '2';

    public string $status = 'Aktif';

    public $image = null;

    public ?string $existingImagePath = null;

    public bool $removeImage = false;

    public string $feedback = '';

    public string $search = '';

    public string $statusFilter = 'semua';

    public function mount(): void
    {
        $this->tenant();
    }

    public function openCreate(): void
    {
        $this->resetValidation();
        $this->editingServiceId = null;
        $this->name = '';
        $this->description = '';
        $this->price = '';
        $this->unit = 'kg';
        $this->estimatedDuration = '2';
        $this->status = 'Aktif';
        $this->image = null;
        $this->existingImagePath = null;
        $this->removeImage = false;
        $this->feedback = '';
        $this->showModal = true;
    }

    public function openEdit(int $serviceId): void
    {
        $service = $this->findService($serviceId);

        $this->resetValidation();
        $this->editingServiceId = $service->id;
        $this->name = $service->name;
        $this->description = (string) ($service->description ?? '');
        $this->price = (string) $service->price;
        $this->unit = $service->unit ?: 'kg';
        $this->estimatedDuration = (string) ($service->estimated_duration ?? 2);
        $this->status = $service->status ?: 'Aktif';
        $this->image = null;
        $this->existingImagePath = $service->image_path;
        $this->removeImage = false;
        $this->feedback = '';
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->editingServiceId = null;
        $this->image = null;
        $this->existingImagePath = null;
        $this->removeImage = false;
        $this->resetValidation();
    }

    public function openFacilityCreate(): void
    {
        $this->resetValidation();
        $this->feedback = '';

        if ($this->facilityCount() >= self::MAX_FACILITIES) {
            $this->feedback = 'Maksimal '.self::MAX_FACILITIES.' foto fasilitas. Hapus salah satu foto terlebih dahulu.';

            return;
        }

        $this->editingFacilityId = null;
        $this->facilityTitle = '';
        $this->facilityCaption = '';
        $this->facilityImage = null;
        $this->existingFacilityImagePath = null;
        $this->removeFacilityImage = false;
        $this->showFacilityModal = true;
    }

    public function openFacilityEdit(int $facilityId): void
    {
        $facility = $this->findFacility($facilityId);

        $this->resetValidation();
        $this->feedback = '';
        $this->editingFacilityId = $facility->id;
        $this->facilityTitle = $facility->title;
        $this->facilityCaption = (string) ($facility->caption ?? '');
        $this->facilityImage = null;
        $this->existingFacilityImagePath = $facility->image_path;
        $this->removeFacilityImage = false;
        $this->showFacilityModal = true;
    }

    public function closeFacilityModal(): void
    {
        $this->showFacilityModal = false;
        $this->editingFacilityId = null;
        $this->facilityImage = null;
        $this->existingFacilityImagePath = null;
        $this->removeFacilityImage = false;
        $this->resetValidation();
    }

    public function saveFacility(): void
    {
        $tenant = $this->tenant();
        $isEditing = $this->editingFacilityId !== null;

        $this->validate([
            'facilityTitle' => ['required', 'string', 'max:100'],
            'facilityCaption' => ['nullable', 'string', 'max:200'],
            'facilityImage' => [
                $isEditing ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'facilityTitle.required' => 'Nama fasilitas wajib diisi.',
            'facilityImage.required' => 'Foto fasilitas wajib diunggah.',
            'facilityImage.image' => 'File harus berupa gambar.',
            'facilityImage.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'facilityImage.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $facility = $isEditing ? $this->findFacility((int) $this->editingFacilityId) : null;
        $oldImagePath = $facility?->image_path;
        $newImagePath = $this->facilityImage
            ? $this->facilityImage->store('facility-images', 'public')
            : null;
        $imagePath = $newImagePath ?? ($this->removeFacilityImage ? null : $oldImagePath);

        if (! $imagePath) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            $this->addError('facilityImage', 'Foto fasilitas wajib diunggah.');

            return;
        }

        $payload = [
            'title' => trim($this->facilityTitle),
            'caption' => trim($this->facilityCaption) !== '' ? trim($this->facilityCaption) : null,
            'image_path' => $imagePath,
        ];

        try {
            if ($facility) {
                $facility->update($payload);
                $this->feedback = 'Foto fasilitas berhasil diperbarui.';
            } else {
                TenantFacility::create($payload + [
                    'tenant_id' => $tenant->id,
                    'sort_order' => $this->facilityCount() + 1,
                ]);
                $this->feedback = 'Foto fasilitas berhasil ditambahkan.';
            }
        } catch (\Throwable $e) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $e;
        }

        if ($oldImagePath && $oldImagePath !== $imagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        $this->closeFacilityModal();
    }

    public function deleteFacility(int $facilityId): void
    {
        $facility = $this->findFacility($facilityId);

        if ($facility->image_path) {
            Storage::disk('public')->delete($facility->image_path);
        }

        $facility->delete();
        $this->feedback = 'Foto fasilitas berhasil dihapus.';
    }

    public function save(): void
    {
        $tenant = $this->tenant();

        $this->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('services', 'name')
                    ->where(fn ($query) => $query->where('tenant_id', $tenant->id))
                    ->ignore($this->editingServiceId),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'price' => ['required', 'numeric', 'min:0', 'max:10000000'],
            'unit' => ['required', Rule::in(['kg', 'satuan'])],
            'estimatedDuration' => ['required', 'integer', 'min:1', 'max:30'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ], [
            'name.unique' => 'Nama layanan ini sudah ada di outlet Anda.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $payload = [
            'name' => trim($this->name),
            'description' => trim($this->description) !== '' ? trim($this->description) : null,
            'price' => round((float) $this->price, 2),
            'unit' => $this->unit,
            'estimated_duration' => (int) $this->estimatedDuration,
            'status' => $this->status,
        ];

        $service = $this->editingServiceId
            ? $this->findService($this->editingServiceId)
            : null;

        $oldImagePath = $service?->image_path;
        $newImagePath = $this->image
            ? $this->image->store('service-images', 'public')
            : null;

        $imagePath = $newImagePath ?? ($this->removeImage ? null : $oldImagePath);
        $payload['image_path'] = $imagePath;

        try {
            if ($service) {
                $service->update($payload);
                $this->feedback = 'Layanan berhasil diperbarui.';
            } else {
                Service::create($payload + ['tenant_id' => $tenant->id]);
                $this->feedback = 'Layanan baru berhasil ditambahkan.';
            }
        } catch (\Throwable $e) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $e;
        }

        if ($oldImagePath && $oldImagePath !== $imagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        $this->closeModal();
    }

    public function toggleStatus(int $serviceId): void
    {
        $service = $this->findService($serviceId);
        $service->update([
            'status' => $service->status === 'Aktif' ? 'Nonaktif' : 'Aktif',
        ]);

        $this->feedback = 'Status layanan berhasil diubah menjadi '.$service->status.'.';
    }

    public function deleteService(int $serviceId): void
    {
        $service = $this->findService($serviceId);

        if ($service->orders()->withoutGlobalScope('tenant')->exists()) {
            $this->feedback = 'Layanan sudah memiliki pesanan. Nonaktifkan layanan ini alih-alih menghapusnya.';

            return;
        }

        if ($service->image_path) {
            Storage::disk('public')->delete($service->image_path);
        }

        $service->delete();
        $this->feedback = 'Layanan berhasil dihapus.';
    }

    public function render()
    {
        $tenant = $this->tenant();

        $base = Service::query()
            ->withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id);

        $services = (clone $base)
            ->when($this->search !== '', fn ($query) => $query->where('name', 'like', '%'.$this->search.'%'))
            ->when(in_array($this->statusFilter, ['Aktif', 'Nonaktif'], true), fn ($query) => $query->where('status', $this->statusFilter))
            ->orderBy('name')
            ->get();

        $facilities = TenantFacility::query()
            ->withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('livewire.tenant-services', [
            'tenant' => $tenant,
            'services' => $services,
            'facilities' => $facilities,
            'facilityCount' => $facilities->count(),
            'facilityLimit' => self::MAX_FACILITIES,
            'totalServices' => (clone $base)->count(),
            'activeServices' => (clone $base)->where('status', 'Aktif')->count(),
            'inactiveServices' => (clone $base)->where('status', 'Nonaktif')->count(),
            'averagePrice' => (float) (clone $base)->avg('price'),
        ]);
    }

    public function unitLabel(string $unit): string
    {
        return strtolower($unit) === 'kg' ? 'kg' : 'satuan';
    }

    public function statusClasses(string $status): string
    {
        return $status === 'Aktif'
            ? 'bg-emerald-100 text-emerald-700'
            : 'bg-rose-100 text-rose-700';
    }

    private function tenant(): Tenant
    {
        $user = Auth::user();

        abort_unless($user && in_array($user->role, ['tenant', 'tenant_admin'], true), 403);
        abort_unless($user->tenant_id !== null, 403, 'Akun ini belum terhubung ke tenant.');

        $tenant = $user->tenant;

        abort_unless($tenant && $tenant->status === 'Aktif', 403, 'Tenant tidak aktif.');

        return $tenant;
    }

    private function findService(int $serviceId): Service
    {
        return Service::query()
            ->withoutGlobalScope('tenant')
            ->where('tenant_id', $this->tenant()->id)
            ->findOrFail($serviceId);
    }

    private function findFacility(int $facilityId): TenantFacility
    {
        return TenantFacility::query()
            ->withoutGlobalScope('tenant')
            ->where('tenant_id', $this->tenant()->id)
            ->findOrFail($facilityId);
    }

    private function facilityCount(): int
    {
        return TenantFacility::query()
            ->withoutGlobalScope('tenant')
            ->where('tenant_id', $this->tenant()->id)
            ->count();
    }
}
