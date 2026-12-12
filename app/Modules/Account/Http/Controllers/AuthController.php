<?php

namespace App\Modules\Account\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('account.login');
    }

    public function showRegister(): View
    {
        return view('account.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.home')
            ->with('success', 'Akun berhasil dibuat. Selamat datang di LaundryMap.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $user = $request->user();

        if ($user->status !== 'Aktif') {
            Auth::logout();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Akun belum aktif. Tunggu persetujuan Super Admin.'])
                ->onlyInput('email');
        }

        if (
            in_array($user->role, ['tenant', 'tenant_admin'], true)
            && $user->tenant?->status !== 'Aktif'
        ) {
            Auth::logout();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Tenant laundry belum diaktifkan oleh Super Admin.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $destination = match ($user->role) {
            'admin', 'super_admin' => route('admin.dashboard'),
            'tenant', 'tenant_admin' => route('tenant.dashboard'),
            default => route('customer.home'),
        };

        return redirect()->intended($destination);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.home')
            ->with('success', 'Kamu berhasil keluar dari LaundryMap.');
    }
}
