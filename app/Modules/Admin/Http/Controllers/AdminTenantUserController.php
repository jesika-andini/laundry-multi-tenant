<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use App\Modules\Admin\Http\Requests\StoreTenantAdminRequest;
use App\Modules\Admin\Http\Requests\UpdateTenantAdminRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminTenantUserController extends Controller
{
    /**
     * Menampilkan daftar akun Admin Laundry.
     */
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        $users = User::query()
            ->with('tenant')
            ->where('role', 'tenant_admin')
            ->orderBy('name')
            ->paginate(10);

        return view(
            'admin::tenant-admins.index',
            compact('users')
        );
    }

    /**
     * Menampilkan form tambah akun.
     */
    public function create(Request $request): View
    {
        Gate::authorize('create', User::class);

        $tenants = Tenant::query()
            ->where('status', '!=', 'Pending')
            ->orderBy('name')
            ->get(['id', 'name', 'status']);

        $defaultTenantId = (int) $request->integer('tenant_id');

        return view(
            'admin::tenant-admins.create',
            compact('tenants', 'defaultTenantId')
        );
    }

    /**
     * Menyimpan akun Admin Laundry baru.
     */
    public function store(
        StoreTenantAdminRequest $request
    ): RedirectResponse {

        $data = $request->validated();
        $tenant = Tenant::query()->findOrFail($data['tenant_id']);

        if ($tenant->status === 'Pending') {
            return back()
                ->withErrors([
                    'tenant_id' => 'Tenant masih Pending. Aktifkan tenant terlebih dahulu.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($data, $tenant): void {

            User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'tenant_id' => $tenant->id,
                'role' => 'tenant_admin',
                'status' => $tenant->status === 'Aktif' ? 'Aktif' : 'Nonaktif',
            ]);

        });

        return redirect()
            ->route('admin.tenant-admins.index')
            ->with('success', 'Akun login tenant berhasil dibuat.');
    }

    /**
     * Menampilkan form edit akun.
     */
    public function edit(User $user): View
    {
        Gate::authorize('view', $user);

        $tenants = Tenant::query()
            ->orderBy('name')
            ->get(['id', 'name', 'status']);

        return view(
            'admin::tenant-admins.edit',
            compact('user', 'tenants')
        );
    }

    /**
     * Memperbarui akun Admin Laundry.
     */
    public function update(
        UpdateTenantAdminRequest $request,
        User $user
    ): RedirectResponse {

        $data = $request->validated();

        // Jika password kosong, gunakan password lama.
        if (empty($data['password'])) {
            unset($data['password']);
        }

        DB::transaction(function () use ($user, $data) {
            $user->update($data);
        });

        return redirect()
            ->route('admin.tenant-admins.index')
            ->with('success', 'Data akun login tenant berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan akun.
     */
    public function changeStatus(
        Request $request,
        User $user
    ): RedirectResponse {

        Gate::authorize('update', $user);

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['Aktif', 'Nonaktif']),
            ],
        ]);

        if ($data['status'] === 'Aktif' && $user->tenant?->status !== 'Aktif') {
            return back()->withErrors([
                'status' => 'Aktifkan tenant terlebih dahulu sebelum mengaktifkan akun login.',
            ]);
        }

        DB::transaction(function () use ($user, $data) {
            $user->update([
                'status' => $data['status'],
            ]);
        });

        $message = $data['status'] === 'Aktif'
            ? 'Akun login tenant berhasil diaktifkan.'
            : 'Akun login tenant berhasil dinonaktifkan.';

        return redirect()
            ->route('admin.tenant-admins.index')
            ->with('success', $message);
    }
}
