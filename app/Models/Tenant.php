<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Model Tenant tunggal yang dipakai bersama oleh halaman web, modul Admin,
 * API, dan relasi data aplikasi.
 */
class Tenant extends Model
{
    protected $table = 'tenants';

    protected $fillable = [
        // Kolom utama yang dipakai aplikasi.
        'name',
        'owner',
        'email',
        'phone',
        'address',
        'latitude',
        'longitude',
        'description',
        'image_path',
        'is_open',
        'status',

        // Kolom lama dipertahankan agar kompatibel dengan database versi awal.
        'nama',
        'alamat',
        'no_telepon',
        'jenis_laundry',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_open' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        // Database awal LaundryMap memiliki empat kolom lama yang wajib diisi.
        // Nilainya diselaraskan otomatis dari field baru ketika data dibuat/diubah.
        static::saving(function (Tenant $tenant): void {
            // Jaga kompatibilitas dengan tabel lama tanpa mengasumsikan kolom
            // legacy masih ada pada database yang pernah disesuaikan manual.
            $columns = Schema::getColumnListing($tenant->getTable());

            if (in_array('nama', $columns, true)) {
                $tenant->nama = $tenant->name ?: ($tenant->nama ?: 'Laundry');
            }

            if (in_array('alamat', $columns, true)) {
                $tenant->alamat = Str::limit($tenant->address ?: ($tenant->alamat ?: '-'), 250, '');
            }

            if (in_array('no_telepon', $columns, true)) {
                $tenant->no_telepon = $tenant->phone ?: ($tenant->no_telepon ?: '-');
            }

            if (in_array('jenis_laundry', $columns, true)) {
                $tenant->jenis_laundry = Str::limit(
                    $tenant->description ?: ($tenant->jenis_laundry ?: 'Umum'),
                    250,
                    '',
                );
            }

            $tenant->status = $tenant->status ?: 'Pending';
        });

        // Akun pengelola hanya ada setelah tenant diaktifkan Super Admin.
        static::updated(function (Tenant $tenant): void {
            if ($tenant->wasChanged('status')) {
                $tenant->syncAdminAccounts();
            }
        });
    }

    public function syncAdminAccounts(): void
    {
        if ($this->status === 'Aktif') {
            $this->provisionAdminAccounts();

            return;
        }

        if ($this->status === 'Pending') {
            $this->moveAdminAccountsToRegistration();

            return;
        }

        $this->adminUsers()->update(['status' => 'Nonaktif']);
    }

    private function provisionAdminAccounts(): void
    {
        foreach ($this->adminRegistrations()->get() as $registration) {
            $existing = User::query()
                ->where('email', $registration->email)
                ->first();

            if ($existing && (int) $existing->tenant_id !== (int) $this->id) {
                continue;
            }

            if ($existing) {
                $existing->update([
                    'tenant_id' => $this->id,
                    'name' => $registration->name,
                    'phone' => $registration->phone,
                    'role' => 'tenant_admin',
                    'status' => 'Aktif',
                ]);
            } else {
                User::query()->create([
                    'tenant_id' => $this->id,
                    'name' => $registration->name,
                    'email' => $registration->email,
                    'phone' => $registration->phone,
                    'password' => $registration->password,
                    'role' => 'tenant_admin',
                    'status' => 'Aktif',
                ]);
            }

            $registration->delete();
        }

        $this->adminUsers()->update(['status' => 'Aktif']);
    }

    private function moveAdminAccountsToRegistration(): void
    {
        foreach ($this->adminUsers()->get() as $user) {
            DB::table('tenant_admin_registrations')->insertOrIgnore([
                'tenant_id' => $this->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'password' => $user->getRawOriginal('password'),
                'created_at' => $user->created_at,
                'updated_at' => now(),
            ]);

            $user->delete();
        }
    }

    public function imageUrl(): ?string
    {
        return $this->image_path
            ? Storage::disk('public')->url($this->image_path)
            : null;
    }

    public function hasCoordinates(): bool
    {
        if (! is_numeric($this->latitude) || ! is_numeric($this->longitude)) {
            return false;
        }

        $latitude = (float) $this->latitude;
        $longitude = (float) $this->longitude;

        return $latitude >= -90
            && $latitude <= 90
            && $longitude >= -180
            && $longitude <= 180;
    }

    public function coordinatesQuery(): ?string
    {
        if (! $this->hasCoordinates()) {
            return null;
        }

        return number_format((float) $this->latitude, 7, '.', '')
            .','.number_format((float) $this->longitude, 7, '.', '');
    }

    public function mapsQuery(): string
    {
        return $this->coordinatesQuery()
            ?? trim((string) ($this->address ?: $this->name));
    }

    public function mapsDirectionsUrl(): string
    {
        $coordinates = $this->coordinatesQuery();

        if ($coordinates !== null) {
            return 'https://www.google.com/maps/dir/?api=1&destination='.$coordinates;
        }

        return $this->mapsSearchUrl();
    }

    public function mapsSearchUrl(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($this->mapsQuery());
    }

    public function mapsEmbedUrl(): string
    {
        return 'https://www.google.com/maps?q='.rawurlencode($this->mapsQuery()).'&z=16&output=embed';
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function adminUsers(): HasMany
    {
        return $this->hasMany(User::class)
            ->whereIn('role', ['tenant_admin', 'tenant']);
    }

    public function adminRegistrations(): HasMany
    {
        return $this->hasMany(TenantAdminRegistration::class);
    }

    public function paymentAccount(): HasOne
    {
        return $this->hasOne(TenantPaymentAccount::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(TenantFacility::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }
}
