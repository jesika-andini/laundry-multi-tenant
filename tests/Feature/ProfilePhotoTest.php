<?php

namespace Tests\Feature;

use App\Livewire\CustomerProfile;
use App\Livewire\TenantProfile;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProfilePhotoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        Schema::dropIfExists('complaints');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('users');

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('profile_photo_path')->nullable();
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
            $table->string('phone')->nullable();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('status')->default('Menunggu Pembayaran');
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
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_customer_dapat_mengunggah_dan_menghapus_foto_profil(): void
    {
        $user = User::create([
            'name' => 'Pelanggan Uji',
            'email' => 'pelanggan.foto@example.test',
            'password' => 'password',
            'role' => 'customer',
            'status' => 'Aktif',
        ]);

        $this->actingAs($user);

        Livewire::test(CustomerProfile::class)
            ->set('photo', UploadedFile::fake()->image('avatar.jpg', 20, 20))
            ->call('updatePhoto')
            ->assertHasNoErrors();

        $user->refresh();

        $this->assertNotNull($user->profile_photo_path);
        Storage::disk('public')->assertExists($user->profile_photo_path);

        $storedPath = $user->profile_photo_path;

        Livewire::test(CustomerProfile::class)
            ->call('removePhoto')
            ->assertHasNoErrors();

        $user->refresh();

        $this->assertNull($user->profile_photo_path);
        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_tenant_dapat_mengunggah_dan_menghapus_foto_profil(): void
    {
        $tenantId = DB::table('tenants')->insertGetId([
            'name' => 'Laundry Uji',
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user = User::create([
            'tenant_id' => $tenantId,
            'name' => 'Admin Tenant Uji',
            'email' => 'tenant.foto@example.test',
            'password' => 'password',
            'role' => 'tenant_admin',
            'status' => 'Aktif',
        ]);

        $this->actingAs($user);

        Livewire::test(TenantProfile::class)
            ->set('profilePhoto', UploadedFile::fake()->image('tenant-avatar.png', 20, 20))
            ->call('updateProfilePhoto')
            ->assertHasNoErrors();

        $user->refresh();

        $this->assertNotNull($user->profile_photo_path);
        Storage::disk('public')->assertExists($user->profile_photo_path);

        $storedPath = $user->profile_photo_path;

        Livewire::test(TenantProfile::class)
            ->call('removeProfilePhoto')
            ->assertHasNoErrors();

        $user->refresh();

        $this->assertNull($user->profile_photo_path);
        Storage::disk('public')->assertMissing($storedPath);
    }
}
