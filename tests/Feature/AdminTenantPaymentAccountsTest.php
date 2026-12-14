<?php

namespace Tests\Feature;

use App\Livewire\Admin\TenantPaymentAccounts;
use App\Models\Tenant;
use App\Models\TenantPaymentAccount;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTenantPaymentAccountsTest extends TestCase
{
    private Tenant $tenant;

    private TenantPaymentAccount $account;

    private User $superadmin;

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
            $table->string('role')->default('superadmin');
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

        $this->account = TenantPaymentAccount::query()->create([
            'tenant_id' => $this->tenant->id,
            'business_name' => 'Laundry Bersih',
            'account_owner_name' => 'Siti Aminah',
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'status' => TenantPaymentAccount::STATUS_PENDING,
            'submitted_at' => now(),
        ]);

        $this->superadmin = User::query()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@laundrymap.test',
            'password' => 'password',
            'role' => 'superadmin',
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

    public function test_superadmin_dapat_memverifikasi_rekening_dan_menyimpan_id_merchant(): void
    {
        $this->actingAs($this->superadmin);

        Livewire::test(TenantPaymentAccounts::class)
            ->assertSee('Laundry Bersih')
            ->set('providerAccountIds.'.$this->account->id, '  merchant-abc  ')
            ->call('approve', $this->account->id)
            ->assertHasNoErrors()
            ->assertSet('feedback', 'Rekening tenant berhasil diverifikasi.');

        $this->account->refresh();

        $this->assertSame(TenantPaymentAccount::STATUS_VERIFIED, $this->account->status);
        $this->assertSame('merchant-abc', $this->account->provider_account_id);
        $this->assertNotNull($this->account->verified_at);
        $this->assertNull($this->account->verification_note);
    }

    public function test_superadmin_dapat_menolak_rekening_dengan_alasan(): void
    {
        $this->actingAs($this->superadmin);

        Livewire::test(TenantPaymentAccounts::class)
            ->set('verificationNotes.'.$this->account->id, 'Nama pemilik rekening tidak sesuai.')
            ->call('reject', $this->account->id)
            ->assertHasNoErrors()
            ->assertSet('feedback', 'Pengajuan rekening ditolak. Alasan sudah dicatat untuk tenant.');

        $this->account->refresh();

        $this->assertSame(TenantPaymentAccount::STATUS_REJECTED, $this->account->status);
        $this->assertSame('Nama pemilik rekening tidak sesuai.', $this->account->verification_note);
        $this->assertNull($this->account->verified_at);
        $this->assertNull($this->account->provider_account_id);
    }

    public function test_penolakan_rekening_wajib_memakai_alasan(): void
    {
        $this->actingAs($this->superadmin);

        Livewire::test(TenantPaymentAccounts::class)
            ->call('reject', $this->account->id)
            ->assertHasErrors(['verificationNotes.'.$this->account->id => 'required']);

        $this->assertSame(TenantPaymentAccount::STATUS_PENDING, $this->account->fresh()->status);
    }
}
