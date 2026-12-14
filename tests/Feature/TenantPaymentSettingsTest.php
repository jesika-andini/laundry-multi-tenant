<?php

namespace Tests\Feature;

use App\Livewire\TenantPaymentSettings;
use App\Models\Tenant;
use App\Models\TenantPaymentAccount;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class TenantPaymentSettingsTest extends TestCase
{
    private Tenant $tenant;

    private User $tenantAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('complaints');
        Schema::dropIfExists('tenant_payment_accounts');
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
            $table->string('role')->default('tenant_admin');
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
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });

        Schema::create('tenant_payment_accounts', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->unique();
            $table->string('business_name', 100);
            $table->string('account_owner_name', 100);
            $table->string('bank_name', 50);
            $table->string('account_number', 40);
            $table->string('status', 30)->default('Menunggu Verifikasi');
            $table->string('provider_account_id', 100)->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_note')->nullable();
            $table->timestamps();
        });

        Schema::create('complaints', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('tenant_id');
            $table->string('subject')->nullable();
            $table->text('description')->nullable();
            $table->text('response')->nullable();
            $table->string('status')->default('Menunggu');
            $table->timestamps();
        });

        $this->tenant = Tenant::query()->create([
            'name' => 'Laundry Bersih',
            'owner' => 'Siti Aminah',
            'status' => 'Aktif',
        ]);

        $this->tenantAdmin = User::query()->create([
            'tenant_id' => $this->tenant->id,
            'name' => 'Admin Laundry Bersih',
            'email' => 'admin@laundrybersih.test',
            'password' => 'password',
            'role' => 'tenant_admin',
            'status' => 'Aktif',
        ]);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('tenant_payment_accounts');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_tenant_dapat_menyimpan_rekening_dan_status_menunggu_verifikasi(): void
    {
        $this->actingAs($this->tenantAdmin);

        Livewire::test(TenantPaymentSettings::class)
            ->assertSet('businessName', 'Laundry Bersih')
            ->assertSet('accountOwnerName', 'Siti Aminah')
            ->set('bankName', 'BCA')
            ->set('accountNumber', '123-456 7890')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('accountNumber', '1234567890')
            ->assertSet('feedback', 'Data rekening berhasil disimpan dan sedang menunggu verifikasi merchant.');

        $account = TenantPaymentAccount::query()->where('tenant_id', $this->tenant->id)->first();

        $this->assertNotNull($account);
        $this->assertSame('Laundry Bersih', $account->business_name);
        $this->assertSame('Siti Aminah', $account->account_owner_name);
        $this->assertSame('BCA', $account->bank_name);
        $this->assertSame('1234567890', $account->account_number);
        $this->assertSame(TenantPaymentAccount::STATUS_PENDING, $account->status);
        $this->assertNotNull($account->submitted_at);
        $this->assertNull($account->verified_at);
    }

    public function test_perubahan_rekening_terverifikasi_mengulang_verifikasi(): void
    {
        TenantPaymentAccount::query()->create([
            'tenant_id' => $this->tenant->id,
            'business_name' => 'Laundry Bersih',
            'account_owner_name' => 'Siti Aminah',
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'status' => TenantPaymentAccount::STATUS_VERIFIED,
            'provider_account_id' => 'merchant-abc',
            'submitted_at' => now()->subDay(),
            'verified_at' => now(),
        ]);

        $this->actingAs($this->tenantAdmin);

        Livewire::test(TenantPaymentSettings::class)
            ->set('bankName', 'BRI')
            ->call('save')
            ->assertHasNoErrors();

        $account = TenantPaymentAccount::query()->where('tenant_id', $this->tenant->id)->first();

        $this->assertSame(TenantPaymentAccount::STATUS_PENDING, $account->status);
        $this->assertSame('BRI', $account->bank_name);
        $this->assertNull($account->provider_account_id);
        $this->assertNull($account->verified_at);
        $this->assertNotNull($account->submitted_at);
    }

    public function test_data_terverifikasi_yang_tidak_berubah_tetap_terverifikasi(): void
    {
        TenantPaymentAccount::query()->create([
            'tenant_id' => $this->tenant->id,
            'business_name' => 'Laundry Bersih',
            'account_owner_name' => 'Siti Aminah',
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'status' => TenantPaymentAccount::STATUS_VERIFIED,
            'provider_account_id' => 'merchant-abc',
            'submitted_at' => now()->subDay(),
            'verified_at' => now(),
        ]);

        $this->actingAs($this->tenantAdmin);

        Livewire::test(TenantPaymentSettings::class)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('feedback', 'Data rekening berhasil diperbarui.');

        $account = TenantPaymentAccount::query()->where('tenant_id', $this->tenant->id)->first();

        $this->assertSame(TenantPaymentAccount::STATUS_VERIFIED, $account->status);
        $this->assertSame('merchant-abc', $account->provider_account_id);
        $this->assertNotNull($account->verified_at);
    }

    public function test_nomor_rekening_tidak_valid_ditolak(): void
    {
        $this->actingAs($this->tenantAdmin);

        Livewire::test(TenantPaymentSettings::class)
            ->set('bankName', 'BCA')
            ->set('accountNumber', '12AB')
            ->call('save')
            ->assertHasErrors(['accountNumber' => 'digits_between']);

        $this->assertDatabaseCount('tenant_payment_accounts', 0);
    }
}
