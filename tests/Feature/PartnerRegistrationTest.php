<?php

namespace Tests\Feature;

use App\Livewire\Admin\TenantManager;
use App\Livewire\CustomerLogin;
use App\Livewire\PartnerRegistration;
use App\Models\Tenant;
use App\Models\TenantAdminRegistration;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class PartnerRegistrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('complaints');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('services');
        Schema::dropIfExists('tenant_admin_registrations');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('role')->default('customer');
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });

        Schema::create('tenants', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('owner')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('phone')->nullable();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('status')->default('Pending');
            $table->timestamps();
        });

        Schema::create('tenant_admin_registrations', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->string('status')->default('Menunggu Pembayaran');
            $table->decimal('total_price', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('complaints', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->string('status')->default('Menunggu');
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('services');
        Schema::dropIfExists('tenant_admin_registrations');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_pendaftaran_mitra_membuat_tenant_pending_dan_menampilkan_popup(): void
    {
        Livewire::test(PartnerRegistration::class)
            ->set('name', 'Laundry Uji Mitra')
            ->set('owner', 'Jesika Andini')
            ->set('email', 'jesika.uji@example.test')
            ->set('phone', '081234567890')
            ->set('address', 'Jl. Uji No. 10')
            ->set('description', 'Cuci kiloan dan setrika')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->set('agree', true)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true)
            ->assertSet('showSuccessModal', true)
            ->assertSet('successTenantName', 'Laundry Uji Mitra')
            ->call('closeSuccessModal')
            ->assertSet('showSuccessModal', false);

        $tenant = Tenant::query()->firstOrFail();
        $registration = TenantAdminRegistration::query()->firstOrFail();

        $this->assertSame('Laundry Uji Mitra', $tenant->name);
        $this->assertSame('Pending', $tenant->status);
        $this->assertSame(0, User::query()->count());
        $this->assertSame($tenant->id, $registration->tenant_id);
        $this->assertSame('Jesika Andini', $registration->name);
        $this->assertSame('jesika.uji@example.test', $registration->email);
        $this->assertTrue(Hash::check('password123', $registration->password));
    }

    public function test_akun_dibuat_saat_tenant_diaktifkan_dan_akun_menjadi_nonaktif_saat_tenant_dinonaktifkan(): void
    {
        $tenant = Tenant::create([
            'name' => 'Laundry Status',
            'owner' => 'Pemilik Status',
            'email' => 'status@example.test',
            'address' => 'Jl. Status No. 2',
            'status' => 'Pending',
        ]);

        TenantAdminRegistration::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Pemilik Status',
            'email' => 'status@example.test',
            'phone' => '081200000001',
            'password' => 'password123',
        ]);

        $tenant->update(['status' => 'Aktif']);

        $user = User::query()->firstOrFail();

        $this->assertSame('tenant_admin', $user->role);
        $this->assertSame('Aktif', $user->status);
        $this->assertSame(0, TenantAdminRegistration::query()->count());

        $tenant->update(['status' => 'Nonaktif']);

        $this->assertSame('Nonaktif', $user->fresh()->status);

        $tenant->update(['status' => 'Pending']);

        $this->assertSame(0, User::query()->count());
        $registration = TenantAdminRegistration::query()->firstOrFail();
        $this->assertTrue(Hash::check('password123', $registration->password));
    }

    public function test_akun_tenant_pending_tidak_bisa_login(): void
    {
        $tenant = Tenant::create([
            'name' => 'Laundry Pending',
            'owner' => 'Pemilik Pending',
            'email' => 'pending@example.test',
            'address' => 'Jl. Pending No. 3',
            'status' => 'Pending',
        ]);

        TenantAdminRegistration::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Pemilik Pending',
            'email' => 'pending@example.test',
            'phone' => '081200000002',
            'password' => 'password123',
        ]);

        $this->assertSame(0, User::query()->count());

        Livewire::test(CustomerLogin::class)
            ->set('email', 'pending@example.test')
            ->set('password', 'password123')
            ->call('login')
            ->assertHasErrors('email');

        $this->assertGuest();
    }

    public function test_akun_tenant_aktif_bisa_login(): void
    {
        $tenant = Tenant::create([
            'name' => 'Laundry Aktif',
            'owner' => 'Pemilik Aktif',
            'email' => 'aktif@example.test',
            'address' => 'Jl. Aktif No. 4',
            'status' => 'Aktif',
        ]);

        User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Pemilik Aktif',
            'email' => 'aktif@example.test',
            'password' => 'password123',
            'role' => 'tenant_admin',
            'status' => 'Aktif',
        ]);

        Livewire::test(CustomerLogin::class)
            ->set('email', 'aktif@example.test')
            ->set('password', 'password123')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('tenant.dashboard'));
    }

    public function test_super_admin_dapat_menyimpan_koordinat_tenant(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin-koordinat@example.test',
            'password' => 'password123',
            'role' => 'super_admin',
            'status' => 'Aktif',
        ]);

        $this->actingAs($superAdmin);

        Livewire::test(TenantManager::class)
            ->call('openCreate')
            ->set('name', 'Laundry Koordinat')
            ->set('address', 'Giri, Banyuwangi')
            ->set('latitude', '-8.219227')
            ->set('longitude', '114.369226')
            ->call('save')
            ->assertHasNoErrors();

        $tenant = Tenant::query()->where('name', 'Laundry Koordinat')->firstOrFail();

        $this->assertEqualsWithDelta(-8.219227, $tenant->latitude, 0.0000001);
        $this->assertEqualsWithDelta(114.369226, $tenant->longitude, 0.0000001);
    }

    public function test_koordinat_tenant_harus_lengkap_dan_valid(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin-validasi@example.test',
            'password' => 'password123',
            'role' => 'super_admin',
            'status' => 'Aktif',
        ]);

        $this->actingAs($superAdmin);

        Livewire::test(TenantManager::class)
            ->call('openCreate')
            ->set('name', 'Laundry Validasi Koordinat')
            ->set('address', 'Giri, Banyuwangi')
            ->set('latitude', '91')
            ->set('longitude', '')
            ->call('save')
            ->assertHasErrors(['latitude', 'longitude']);

        $this->assertDatabaseMissing('tenants', ['name' => 'Laundry Validasi Koordinat']);
    }

    public function test_data_pendaftar_tampil_di_super_admin(): void
    {
        $tenant = Tenant::create([
            'name' => 'Laundry Calon Tenant',
            'owner' => 'Pemilik Calon',
            'email' => 'calon@example.test',
            'phone' => '081200000000',
            'address' => 'Jl. Calon No. 1',
            'status' => 'Pending',
        ]);

        TenantAdminRegistration::query()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Pemilik Calon',
            'email' => 'calon@example.test',
            'phone' => '081200000000',
            'password' => 'password123',
        ]);

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.test',
            'password' => 'password123',
            'role' => 'super_admin',
            'status' => 'Aktif',
        ]);

        $this->actingAs($superAdmin);

        Livewire::test(TenantManager::class)
            ->assertSee('Laundry Calon Tenant')
            ->assertSee('Pemilik Calon')
            ->assertSee('Akun dibuat setelah aktivasi');
    }
}
