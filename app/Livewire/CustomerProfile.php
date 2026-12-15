<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.customer')]
#[Title('Profil Saya — LaundryMap')]
class CustomerProfile extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $profileFeedback = '';

    public string $passwordFeedback = '';

    public string $photoFeedback = '';

    public $photo = null;

    public ?string $existingPhotoPath = null;

    public function mount(): void   //Mengambil dan mengisi data awal pelanggan
    {
        $user = $this->user();

        $this->name = (string) $user->name;
        $this->email = (string) $user->email;
        $this->phone = (string) ($user->phone ?? '');
        $this->existingPhotoPath = $user->profile_photo_path;
    }

    public function updatePhoto(): void
    {
        $user = $this->user();

        $this->validate([   //validasi foto
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'photo.required' => 'Pilih foto profil terlebih dahulu.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $oldPhotoPath = $user->profile_photo_path;
        $newPhotoPath = $this->photo->store('profile-photos', 'public');

        try {
            $user->update(['profile_photo_path' => $newPhotoPath]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($newPhotoPath);    //lokasi penyimpanan new photo

            throw $e;
        }

        if ($oldPhotoPath && $oldPhotoPath !== $newPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        $this->existingPhotoPath = $newPhotoPath;
        $this->photo = null;
        $this->photoFeedback = 'Foto profil berhasil diperbarui.';
        $this->resetValidation();
    }

    public function removePhoto(): void
    {
        $user = $this->user();

        $oldPhotoPath = $user->profile_photo_path;

        if ($oldPhotoPath) {
            $user->update(['profile_photo_path' => null]);  //menghapus foto profile
            Storage::disk('public')->delete($oldPhotoPath);
        }

        $this->existingPhotoPath = null;
        $this->photo = null;
        $this->photoFeedback = 'Foto profil berhasil dihapus.';
        $this->resetValidation();
    }

    public function saveProfile(): void
    {
        $user = $this->user();

        $data = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan akun lain.',
            'phone.max' => 'Nomor telepon maksimal 30 karakter.',
        ]);

        $data['phone'] = $data['phone'] ?: null;

        $user->update($data);

        $this->profileFeedback = 'Profil berhasil diperbarui.';
        $this->passwordFeedback = '';
        $this->resetValidation();
    }

    public function updatePassword(): void
    {
        $user = $this->user();      //menyimpan data user ketika login

        if (! Hash::check($this->current_password, $user->password)) {    //memasukkan passsword lama
            $this->addError('current_password', 'Password saat ini tidak sesuai.');

            return;
        }

        $data = $this->validate([       //validasi password
            'password' => ['required', 'string', 'min:8', 'confirmed'], //konfirmasi password harus sama dgn yg baru
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->update(['password' => $data['password']]);  //password telah disimpan

        $this->reset(['current_password', 'password', 'password_confirmation']);    //mengosongkan formulir
        $this->resetValidation();
        $this->passwordFeedback = 'Password berhasil diubah.';  //menampilkan pesan berhasil
        $this->profileFeedback = '';
    }

    public function render()
    {
        $user = $this->user();

        $orders = Order::query()
            ->withoutGlobalScope('tenant')
            ->where('customer_id', $user->id);

        return view('livewire.customer-profile', [  //menampilkan halaman melalui livewire
            'user' => $user,
            'totalOrders' => (clone $orders)->count(),
            'activeOrders' => (clone $orders)->whereNotIn('status', ['Selesai'])->count(),
            'completedOrders' => (clone $orders)->where('status', 'Selesai')->count(),
            'roleLabel' => match ($user->role) {
                'tenant_admin', 'tenant' => 'Mitra Laundry',
                'super_admin', 'admin' => 'Super Admin',
                default => 'Pelanggan',
            },
        ]);
    }

    private function user(): User
    {
        $user = Auth::user();   //mengambil data akun pengguna yang sedang login berdasarkan sesi autentikasinya

        abort_unless($user instanceof User, 403);

        return $user;   //data dikembalikan agar bisa digunakan method lain
    }
}
