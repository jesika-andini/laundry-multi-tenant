<?php

namespace App\Livewire;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.tenant')]
#[Title('Profil Outlet — LaundryMap')]
class TenantProfile extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $owner = '';

    public string $email = '';

    public string $phone = '';

    public string $address = '';

    public string $latitude = '';

    public string $longitude = '';

    public string $description = '';

    public $image = null;

    public ?string $existingImagePath = null;

    public bool $removeImage = false;

    public string $feedback = '';

    public string $photoFeedback = '';

    public $profilePhoto = null;

    public ?string $existingProfilePhotoPath = null;

    public function mount(): void
    {
        $tenant = $this->tenant();

        $this->name = (string) $tenant->name;
        $this->owner = (string) ($tenant->owner ?? '');
        $this->email = (string) ($tenant->email ?? '');
        $this->phone = (string) ($tenant->phone ?? '');
        $this->address = (string) ($tenant->address ?? '');
        $this->latitude = $tenant->latitude !== null ? (string) $tenant->latitude : '';
        $this->longitude = $tenant->longitude !== null ? (string) $tenant->longitude : '';
        $this->description = (string) ($tenant->description ?? '');
        $this->existingImagePath = $tenant->image_path;
        $this->existingProfilePhotoPath = $this->user()->profile_photo_path;
    }

    public function updateProfilePhoto(): void
    {
        $user = $this->user();

        $this->validate([
            'profilePhoto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'profilePhoto.required' => 'Pilih foto profil terlebih dahulu.',
            'profilePhoto.image' => 'File harus berupa gambar.',
            'profilePhoto.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'profilePhoto.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $oldPhotoPath = $user->profile_photo_path;
        $newPhotoPath = $this->profilePhoto->store('profile-photos', 'public');

        try {
            $user->update(['profile_photo_path' => $newPhotoPath]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($newPhotoPath);

            throw $e;
        }

        if ($oldPhotoPath && $oldPhotoPath !== $newPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        $this->existingProfilePhotoPath = $newPhotoPath;
        $this->profilePhoto = null;
        $this->photoFeedback = 'Foto profil berhasil diperbarui.';
        $this->resetValidation();
    }

    public function removeProfilePhoto(): void
    {
        $user = $this->user();

        $oldPhotoPath = $user->profile_photo_path;

        if ($oldPhotoPath) {
            $user->update(['profile_photo_path' => null]);
            Storage::disk('public')->delete($oldPhotoPath);
        }

        $this->existingProfilePhotoPath = null;
        $this->profilePhoto = null;
        $this->photoFeedback = 'Foto profil berhasil dihapus.';
        $this->resetValidation();
    }

    public function save(): void
    {
        $tenant = $this->tenant();

        $data = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'owner' => ['nullable', 'string', 'max:100'],
            'email' => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('tenants', 'email')->ignore($tenant->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'name.required' => 'Nama outlet wajib diisi.',
            'address.required' => 'Lokasi atau alamat outlet wajib diisi.',
            'latitude.numeric' => 'Latitude harus berupa angka.',
            'latitude.between' => 'Latitude harus berada di antara -90 dan 90.',
            'latitude.required_with' => 'Isi latitude jika longitude sudah diisi.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Longitude harus berada di antara -180 dan 180.',
            'longitude.required_with' => 'Isi longitude jika latitude sudah diisi.',
            'email.unique' => 'Email ini sudah digunakan outlet lain.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $data['email'] = $data['email'] ?: null;
        $data['phone'] = $data['phone'] ?: null;
        $data['owner'] = $data['owner'] ?: null;
        $data['latitude'] = $data['latitude'] !== '' ? $data['latitude'] : null;
        $data['longitude'] = $data['longitude'] !== '' ? $data['longitude'] : null;
        $data['description'] = $data['description'] ?: null;

        $oldImagePath = $tenant->image_path;
        $newImagePath = $this->image
            ? $this->image->store('tenant-images', 'public')
            : null;

        $imagePath = $newImagePath ?? ($this->removeImage ? null : $oldImagePath);
        $data['image_path'] = $imagePath;

        try {
            $tenant->update($data);
        } catch (\Throwable $e) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $e;
        }

        if ($oldImagePath && $oldImagePath !== $imagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        $this->existingImagePath = $imagePath;
        $this->image = null;
        $this->removeImage = false;
        $this->feedback = 'Profil outlet berhasil diperbarui.';
    }

    public function render()
    {
        return view('livewire.tenant-profile', [
            'tenant' => $this->tenant(),
        ]);
    }

    private function user(): User
    {
        $user = Auth::user();

        abort_unless($user instanceof User, 403);

        return $user;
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
}
