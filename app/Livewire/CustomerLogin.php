<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.customer')]
#[Title('Masuk — LaundryMap')]
class CustomerLogin extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public bool $showPassword = false;

    public function togglePasswordVisibility(): void
    {
        $this->showPassword = ! $this->showPassword;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function login(): void
    {
        $this->validate();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->addError('email', 'Email atau password salah.');

            return;
        }

        $user = Auth::user();

        if ($user->status !== 'Aktif') {
            Auth::logout();
            session()->regenerateToken();

            $this->addError('email', 'Akun belum aktif. Tunggu persetujuan Super Admin.');

            return;
        }

        if (
            in_array($user->role, ['tenant', 'tenant_admin'], true)
            && $user->tenant?->status !== 'Aktif'
        ) {
            Auth::logout();
            session()->regenerateToken();

            $this->addError('email', 'Tenant laundry belum diaktifkan oleh Super Admin.');

            return;
        }

        session()->regenerate();

        $destination = match (Auth::user()->role) {
            'admin', 'super_admin' => route('admin.dashboard'),
            'tenant', 'tenant_admin' => route('tenant.dashboard'),
            default => route('customer.home'),
        };

        $this->redirectIntended(default: $destination, navigate: true);
    }

    public function render()
    {
        return view('livewire.customer-login');
    }
}
