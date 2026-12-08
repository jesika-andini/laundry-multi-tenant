<?php

namespace Tests\Feature;

use App\Livewire\Checkout;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('services');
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
            $table->string('phone')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->string('name');
            $table->decimal('price', 12, 2)->default(0);
            $table->string('unit')->default('kg');
            $table->integer('estimated_duration')->default(2);
            $table->string('status')->default('Aktif');
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('service_id');
            $table->string('order_code')->unique();
            $table->decimal('weight', 8, 2)->nullable();
            $table->decimal('total_price', 12, 2)->default(0);
            $table->string('status')->default('Menunggu Pembayaran');
            $table->text('customer_note')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('payment_status')->nullable();
            $table->string('pickup_type')->nullable();
            $table->text('address')->nullable();
            $table->dateTime('pickup_at')->nullable();
            $table->string('courier')->nullable();
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('platform_fee', 12, 2)->default(0);
            $table->string('voucher_code')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->string('payment_method')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('status')->default('Menunggu Pembayaran');
            $table->string('transaction_reference')->nullable();
            $table->string('midtrans_order_id')->nullable();
            $table->string('snap_token')->nullable();
            $table->text('snap_redirect_url')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('fraud_status')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->json('raw_response')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_status_histories', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('changed_by');
            $table->string('status');
            $table->text('note')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('services');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_checkout_qris_membuat_snap_redirect_dan_payment(): void
    {
        $this->configureMidtrans();
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v3/redirection/test',
            ], 201),
        ]);

        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $this->actingAs($customer);

        Livewire::test(Checkout::class, ['tenant' => $tenant])
            ->assertSet('paymentMethod', 'qris')
            ->set('weight', 2)
            ->call('placeOrder')
            ->assertHasNoErrors()
            ->assertSet('placed', true)
            ->assertSet('paymentRedirectUrl', 'https://app.sandbox.midtrans.com/snap/v3/redirection/test');

        $order = Order::query()->withoutGlobalScope('tenant')->firstOrFail();
        $payment = Payment::query()->withoutGlobalScope('tenant')->firstOrFail();

        $this->assertSame('Menunggu Pembayaran', $order->payment_status);
        $this->assertSame('QRIS', $payment->payment_method);
        $this->assertSame('Menunggu Pembayaran', $payment->status);
        $this->assertSame('snap-token-123', $payment->snap_token);
        $this->assertNotNull($payment->midtrans_order_id);

        Http::assertSent(function (ClientRequest $request): bool {
            return $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions'
                && $request->hasHeader('Authorization')
                && $request['enabled_payments'] === ['other_qris']
                && $request['transaction_details']['gross_amount'] === 24000;
        });
    }

    public function test_checkout_cod_tidak_memanggil_midtrans(): void
    {
        Http::fake();
        config(['services.midtrans.server_key' => null]);

        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $this->actingAs($customer);

        Livewire::test(Checkout::class, ['tenant' => $tenant])
            ->assertSet('paymentMethod', 'cod')
            ->set('paymentMethod', 'cod')
            ->call('placeOrder')
            ->assertHasNoErrors()
            ->assertSet('placed', true)
            ->assertSet('paymentRedirectUrl', null);

        $payment = Payment::query()->withoutGlobalScope('tenant')->firstOrFail();

        $this->assertSame('COD', $payment->payment_method);
        Http::assertNothingSent();
    }

    public function test_notifikasi_midtrans_menandai_pembayaran_lunas(): void
    {
        $this->configureMidtrans();
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-261208-TEST',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Menunggu Pembayaran',
            'payment_method' => 'QRIS',
            'payment_status' => 'Menunggu Pembayaran',
            'platform_fee' => 1000,
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'QRIS',
            'amount' => 24000,
            'status' => 'Menunggu Pembayaran',
            'midtrans_order_id' => 'TRX-261208-TEST-1-20261208120000abcd',
        ]);

        $payload = $this->notificationPayload($payment->midtrans_order_id);

        $this->postJson('/pembayaran/midtrans/notifikasi', $payload)->assertOk();

        $payment->refresh();
        $order->refresh();

        $this->assertSame('Berhasil', $payment->status);
        $this->assertNotNull($payment->paid_at);
        $this->assertSame('Lunas', $order->payment_status);
        $this->assertSame('Menunggu Konfirmasi', $order->status);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'status' => 'Menunggu Konfirmasi',
        ]);
    }

    public function test_notifikasi_dengan_signature_salah_ditolak(): void
    {
        $this->configureMidtrans();
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-261208-BAD',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Menunggu Pembayaran',
            'payment_method' => 'QRIS',
            'payment_status' => 'Menunggu Pembayaran',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'QRIS',
            'amount' => 24000,
            'status' => 'Menunggu Pembayaran',
            'midtrans_order_id' => 'TRX-261208-BAD-1-20261208120000abcd',
        ]);

        $payload = $this->notificationPayload($payment->midtrans_order_id);
        $payload['signature_key'] = 'signature-palsu';

        $this->postJson('/pembayaran/midtrans/notifikasi', $payload)->assertForbidden();

        $this->assertSame('Menunggu Pembayaran', $payment->fresh()->status);
    }

    private function configureMidtrans(): void
    {
        config([
            'services.midtrans.enabled' => true,
            'services.midtrans.server_key' => 'SB-Mid-server-test',
            'services.midtrans.client_key' => 'SB-Mid-client-test',
            'services.midtrans.snap_base_url' => 'https://app.sandbox.midtrans.com',
            'services.midtrans.api_base_url' => 'https://api.sandbox.midtrans.com',
        ]);
    }

    /**
     * @return array{0: Tenant, 1: User}
     */
    private function makeTenantAndCustomer(): array
    {
        $tenant = Tenant::create([
            'name' => 'Laundry Midtrans',
            'address' => 'Jl. Uji No. 1',
            'phone' => '08123456789',
            'status' => 'Aktif',
        ]);

        DB::table('services')->insert([
            'tenant_id' => $tenant->id,
            'name' => 'Cuci Komplit',
            'price' => 12000,
            'unit' => 'kg',
            'estimated_duration' => 2,
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $customer = User::create([
            'name' => 'Pelanggan Midtrans',
            'email' => 'midtrans@example.test',
            'password' => 'password',
            'phone' => '08129876543',
            'role' => 'customer',
            'status' => 'Aktif',
        ]);

        return [$tenant, $customer];
    }

    /**
     * @return array<string, string>
     */
    private function notificationPayload(string $midtransOrderId): array
    {
        $grossAmount = '24000.00';
        $statusCode = '200';

        return [
            'order_id' => $midtransOrderId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => hash('sha512', $midtransOrderId.$statusCode.$grossAmount.'SB-Mid-server-test'),
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'transaction_id' => 'midtrans-transaction-123',
            'payment_type' => 'qris',
        ];
    }
}
