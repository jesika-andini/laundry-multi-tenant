<?php

namespace Tests\Feature;

use App\Livewire\Admin\TenantPayouts;
use App\Livewire\Checkout;
use App\Livewire\CustomerOrders;
use App\Livewire\OrderTracking;
use App\Livewire\TenantDashboard;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Tenant;
use App\Models\TenantPaymentAccount;
use App\Models\TenantPayout;
use App\Models\User;
use App\Services\MidtransService;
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

        Schema::dropIfExists('complaints');
        Schema::dropIfExists('tenant_payouts');
        Schema::dropIfExists('tenant_payment_accounts');
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('ratings');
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
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('phone')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('Aktif');
            $table->boolean('is_open')->default(true);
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

        Schema::create('ratings', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('order_id')->unique();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedTinyInteger('rating');
            $table->text('review')->nullable();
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
            $table->text('qris_qr_string')->nullable();
            $table->text('qris_image_url')->nullable();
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

        Schema::create('complaints', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('tenant_id');
            $table->string('subject');
            $table->text('description');
            $table->text('response')->nullable();
            $table->string('status')->default('Menunggu');
            $table->timestamps();
        });

        Schema::create('tenant_payouts', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('tenant_id');
            $table->unsignedBigInteger('order_id')->unique();
            $table->decimal('gross_amount', 12, 2);
            $table->decimal('platform_fee', 12, 2);
            $table->decimal('net_amount', 12, 2);
            $table->string('status')->default('Menunggu Penyaluran');
            $table->string('transfer_reference')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('tenant_payouts');
        Schema::dropIfExists('tenant_payment_accounts');
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('services');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('users');

        parent::tearDown();
    }

    public function test_checkout_qris_membuat_kode_qris_custom_dan_payment(): void
    {
        $this->configureMidtrans();
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_status' => 'pending',
                'payment_type' => 'qris',
                'qr_string' => '00020101021226670016COM.GOJEK.WWW01189360000000000000052048993600000000030303UMI51440014ID.CO.QRIS.WWW0215ID10200000000000030503IDN5802ID5910LaundryMap6007Jakarta61051234062070703A016304ABCD',
                'actions' => [
                    [
                        'name' => 'generate-qr-code-v2',
                        'method' => 'GET',
                        'url' => 'https://merchants-app.sbx.midtrans.com/v4/qris/gopay/qr-code',
                    ],
                ],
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
            ->assertSet('showQrisModal', true)
            ->assertSeeHtml('data:image/svg+xml;base64,')
            ->assertDispatched('order-placed');

        $order = Order::query()->withoutGlobalScope('tenant')->firstOrFail();
        $payment = Payment::query()->withoutGlobalScope('tenant')->firstOrFail();

        $this->assertSame('Menunggu Pembayaran', $order->payment_status);
        $this->assertSame('QRIS', $payment->payment_method);
        $this->assertSame('Menunggu Pembayaran', $payment->status);
        $this->assertSame('qris', $payment->payment_type);
        $this->assertSame('00020101021226670016COM.GOJEK.WWW01189360000000000000052048993600000000030303UMI51440014ID.CO.QRIS.WWW0215ID10200000000000030503IDN5802ID5910LaundryMap6007Jakarta61051234062070703A016304ABCD', $payment->qris_qr_string);
        $this->assertSame('https://merchants-app.sbx.midtrans.com/v4/qris/gopay/qr-code', $payment->qris_image_url);
        $this->assertNull($payment->snap_token);
        $this->assertNull($payment->snap_redirect_url);
        $this->assertNotNull($payment->midtrans_order_id);
        $this->assertNotNull($payment->expires_at);
        $this->assertEqualsWithDelta(1800, now()->diffInSeconds($payment->expires_at), 10);

        Http::assertSent(function (ClientRequest $request): bool {
            return $request->url() === 'https://api.sandbox.midtrans.com/v2/charge'
                && $request->hasHeader('Authorization')
                && $request['payment_type'] === 'qris'
                && $request['qris']['acquirer'] === 'gopay'
                && $request['custom_expiry']['expiry_duration'] === 30
                && $request['custom_expiry']['unit'] === 'minute'
                && $request['transaction_details']['gross_amount'] === 24000;
        });
    }

    public function test_checkout_memperbarui_badge_status_setelah_qris_lunas(): void
    {
        $this->configureMidtrans();
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_status' => 'pending',
                'payment_type' => 'qris',
                'qr_string' => '00020101021226670016COM.GOJEK.WWW01189360000000000000052048993600000000030303UMI',
                'actions' => [[
                    'name' => 'generate-qr-code-v2',
                    'method' => 'GET',
                    'url' => 'https://merchants-app.sbx.midtrans.com/v4/qris/gopay/qr-code',
                ]],
            ], 201),
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'status_code' => '200',
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
                'transaction_id' => 'midtrans-transaction-checkout',
                'payment_type' => 'qris',
                'gross_amount' => '12000.00',
            ]),
        ]);

        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $this->actingAs($customer);

        Livewire::test(Checkout::class, ['tenant' => $tenant])
            ->set('weight', 1)
            ->call('placeOrder')
            ->assertSet('placed', true)
            ->assertSee('Menunggu Pembayaran')
            ->call('refreshQrisStatus')
            ->assertSet('paymentNotice', 'Pembayaran QRIS berhasil. Pesanan menunggu konfirmasi mitra.')
            ->assertSee('Menunggu Konfirmasi')
            ->assertDontSee('Menunggu Pembayaran')
            ->assertSee('Pembayaran QRIS berhasil diterima');

        $order = Order::query()->withoutGlobalScope('tenant')->firstOrFail();

        $this->assertSame('Menunggu Konfirmasi', $order->status);
        $this->assertSame('Lunas', $order->payment_status);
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
            ->assertSet('showQrisModal', false);

        $payment = Payment::query()->withoutGlobalScope('tenant')->firstOrFail();
        $order = Order::query()->withoutGlobalScope('tenant')->firstOrFail();

        $this->assertSame('COD', $payment->payment_method);
        $this->assertSame('Menunggu Pembayaran', $payment->status);
        $this->assertSame('Menunggu Konfirmasi', $order->status);
        $this->assertSame('Menunggu Pembayaran', $order->payment_status);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'status' => 'Menunggu Konfirmasi',
            'note' => 'Pesanan COD dibuat dan menunggu konfirmasi mitra.',
        ]);
        Http::assertNothingSent();
    }

    public function test_pesanan_cod_menunggu_konfirmasi_di_halaman_pelanggan(): void
    {
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-COD-KONFIRMASI',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Menunggu Konfirmasi',
            'payment_method' => 'COD',
            'payment_status' => 'Menunggu Pembayaran',
        ]);

        $this->actingAs($customer);

        Livewire::test(CustomerOrders::class)
            ->assertSee('TRX-COD-KONFIRMASI')
            ->assertSee('Menunggu Konfirmasi')
            ->assertDontSee('Menunggu Pembayaran');

        Livewire::test(OrderTracking::class, ['order' => $order->id])
            ->assertSee('Menunggu Konfirmasi')
            ->assertSee('Pesanan COD menunggu konfirmasi mitra sebelum diproses.')
            ->assertDontSee('Selesaikan pembayaran untuk memulai proses cucian.');
    }

    public function test_halaman_pesanan_menampilkan_modal_qris_custom_dan_memperbarui_status(): void
    {
        $this->configureMidtrans();
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-261211-QRIS',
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
            'midtrans_order_id' => 'TRX-261211-QRIS-1-20261211120000abcd',
            'payment_type' => 'qris',
            'qris_qr_string' => '00020101021226670016COM.GOJEK.WWW01189360000000000000052048993600000000030303UMI',
            'expires_at' => now()->addMinutes(15),
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/'.rawurlencode($payment->midtrans_order_id).'/status' => Http::response([
                'status_code' => '200',
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
                'transaction_id' => 'midtrans-transaction-456',
                'payment_type' => 'qris',
                'order_id' => $payment->midtrans_order_id,
                'gross_amount' => '24000.00',
            ]),
        ]);

        $this->actingAs($customer);

        Livewire::test(OrderTracking::class, ['order' => $order->id])
            ->assertSee('Tampilkan QRIS')
            ->assertDontSee('data-midtrans-pay')
            ->assertSee('Belum dibayar')
            ->assertDontSee('Mitra sedang memproses cucianmu')
            ->assertDontSee('Sedang berjalan')
            ->call('openQrisModal')
            ->assertSet('showQrisModal', true)
            ->assertSee('Pembayaran QRIS')
            ->assertSee('Scan QRIS untuk membayar')
            ->call('refreshPaymentStatus')
            ->assertSee('Pembayaran Berhasil')
            ->assertSee('Menunggu Pembayaran')
            ->assertDontSee('Menunggu Konfirmasi Mitra')
            ->assertDontSee('Mitra sedang memproses cucianmu');

        $this->assertSame('Berhasil', $payment->fresh()->status);
        $this->assertSame('Lunas', $order->fresh()->payment_status);
    }

    public function test_detail_pesanan_menampilkan_peta_dan_rute_sesuai_tenant_pesanan(): void
    {
        [$tenantA, $customer] = $this->makeTenantAndCustomer();
        $tenantA->update([
            'latitude' => -8.219227,
            'longitude' => 114.369226,
        ]);

        $tenantB = Tenant::create([
            'name' => 'Laundry Tenant B',
            'address' => 'Jl. Tenant B No. 2',
            'phone' => '081200000002',
            'latitude' => -8.250000,
            'longitude' => 114.390000,
            'status' => 'Aktif',
        ]);

        DB::table('services')->insert([
            'tenant_id' => $tenantB->id,
            'name' => 'Cuci Satuan',
            'price' => 8000,
            'unit' => 'pcs',
            'estimated_duration' => 1,
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $orderA = Order::create([
            'tenant_id' => $tenantA->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->where('tenant_id', $tenantA->id)->value('id'),
            'order_code' => 'TRX-261213-MAPA',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Menunggu Konfirmasi',
            'payment_method' => 'QRIS',
            'payment_status' => 'Lunas',
        ]);

        $orderB = Order::create([
            'tenant_id' => $tenantB->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->where('tenant_id', $tenantB->id)->value('id'),
            'order_code' => 'TRX-261213-MAPB',
            'weight' => 1,
            'total_price' => 8000,
            'status' => 'Menunggu Konfirmasi',
            'payment_method' => 'QRIS',
            'payment_status' => 'Lunas',
        ]);

        $this->actingAs($customer);

        Livewire::test(OrderTracking::class, ['order' => $orderA->id])
            ->assertSee('tenant-outlet-map')
            ->assertSee('Lihat Rute ke Outlet')
            ->assertSeeHtml('data-latitude="-8.219227"')
            ->assertSeeHtml('data-longitude="114.369226"')
            ->assertSeeHtml('data-maps-url="'.e($tenantA->mapsDirectionsUrl()).'"')
            ->assertSee($tenantA->name)
            ->assertDontSee($tenantB->name);

        Livewire::test(OrderTracking::class, ['order' => $orderB->id])
            ->assertSee('tenant-outlet-map')
            ->assertSee('Lihat Rute ke Outlet')
            ->assertSeeHtml('data-latitude="-8.25"')
            ->assertSeeHtml('data-longitude="114.39"')
            ->assertSeeHtml('data-maps-url="'.e($tenantB->mapsDirectionsUrl()).'"')
            ->assertSee($tenantB->name)
            ->assertDontSee($tenantA->name);
    }

    public function test_detail_pesanan_memakai_alamat_jika_koordinat_tenant_belum_tersedia(): void
    {
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-261213-ALAMAT',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Menunggu Konfirmasi',
            'payment_method' => 'QRIS',
            'payment_status' => 'Lunas',
        ]);

        $this->actingAs($customer);

        Livewire::test(OrderTracking::class, ['order' => $order->id])
            ->assertDontSee('tenant-outlet-map')
            ->assertSee('Lokasi berdasarkan alamat outlet')
            ->assertSee('Buka di Google Maps')
            ->assertSeeHtml('href="'.e($tenant->mapsSearchUrl()).'"');
    }

    public function test_detail_pesanan_tetap_normal_jika_lokasi_tenant_tidak_lengkap(): void
    {
        [$tenant, $customer] = $this->makeTenantAndCustomer();
        $tenant->update(['address' => null]);

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-261213-NOLOKASI',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Menunggu Konfirmasi',
            'payment_method' => 'QRIS',
            'payment_status' => 'Lunas',
        ]);

        $this->actingAs($customer);

        Livewire::test(OrderTracking::class, ['order' => $order->id])
            ->assertDontSee('tenant-outlet-map')
            ->assertDontSee('Buka di Google Maps')
            ->assertSee('Alamat outlet akan dikonfirmasi oleh mitra.')
            ->assertSee('Lokasi outlet belum tersedia.');
    }

    public function test_kode_qris_kedaluwarsa_bisa_dibuat_ulang_dari_halaman_pesanan(): void
    {
        $this->configureMidtrans();
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-261211-QRISEXPIRED',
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
            'payment_type' => 'qris',
            'qris_qr_string' => 'QRIS-LAMA-YANG-SUDAH-KEDALUWARSA',
            'expires_at' => now()->subMinute(),
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_status' => 'pending',
                'payment_type' => 'qris',
                'qr_string' => 'QRIS-BARU-SETELAH-REGENERATE',
                'actions' => [
                    [
                        'name' => 'generate-qr-code-v2',
                        'method' => 'GET',
                        'url' => 'https://merchants-app.sbx.midtrans.com/v4/qris/gopay/qr-code-baru-expired',
                    ],
                ],
            ], 201),
        ]);

        $this->actingAs($customer);

        Livewire::test(OrderTracking::class, ['order' => $order->id])
            ->assertSee('Buat Ulang QRIS')
            ->call('openQrisModal')
            ->assertSee('Kode QRIS Kedaluwarsa')
            ->call('payQris')
            ->assertSet('showQrisModal', true)
            ->assertSee('Scan QRIS untuk membayar');

        $payment->refresh();
        $order->refresh();

        $this->assertSame('QRIS-BARU-SETELAH-REGENERATE', $payment->qris_qr_string);
        $this->assertSame('Menunggu Pembayaran', $payment->status);
        $this->assertSame('Menunggu Pembayaran', $order->payment_status);
        $this->assertEqualsWithDelta(1800, now()->diffInSeconds($payment->expires_at), 10);
    }

    public function test_halaman_pesanan_bisa_membuat_kode_qris_baru_untuk_pesanan_lama(): void
    {
        $this->configureMidtrans();
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-261211-QRISBARU',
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
            'midtrans_order_id' => 'TRX-261211-QRISBARU-1-20261211120000abcd',
            'snap_token' => 'snap-token-lama',
            'payment_type' => 'qris',
            'expires_at' => now()->subMinute(),
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'status_code' => '200',
                'transaction_status' => 'pending',
                'order_id' => $payment->midtrans_order_id,
                'gross_amount' => '24000.00',
            ]),
            'https://api.sandbox.midtrans.com/v2/*/cancel' => Http::response([
                'status_code' => '200',
                'transaction_status' => 'cancel',
                'order_id' => $payment->midtrans_order_id,
                'gross_amount' => '24000.00',
            ]),
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code' => '201',
                'transaction_status' => 'pending',
                'payment_type' => 'qris',
                'qr_string' => '00020101021226670016COM.GOJEK.WWW01189360000000000000052048993600000000030303UMI',
                'actions' => [
                    [
                        'name' => 'generate-qr-code-v2',
                        'method' => 'GET',
                        'url' => 'https://merchants-app.sbx.midtrans.com/v4/qris/gopay/qr-code-baru',
                    ],
                ],
            ], 201),
        ]);

        $this->actingAs($customer);

        Livewire::test(OrderTracking::class, ['order' => $order->id])
            ->assertSee('Buat Ulang QRIS')
            ->call('payQris')
            ->assertSet('showQrisModal', true)
            ->assertSee('Scan QRIS untuk membayar');

        $payment->refresh();
        $order->refresh();

        $this->assertSame('Menunggu Pembayaran', $payment->status);
        $this->assertSame('qris', $payment->payment_type);
        $this->assertNotNull($payment->qris_qr_string);
        $this->assertNotNull($payment->qris_image_url);
        $this->assertNull($payment->snap_token);
        $this->assertSame('Menunggu Pembayaran', $order->payment_status);

        Http::assertSent(fn (ClientRequest $request): bool => $request->url() === 'https://api.sandbox.midtrans.com/v2/charge'
            && $request['payment_type'] === 'qris');

        Http::assertSent(fn (ClientRequest $request): bool => $request->method() === 'POST'
            && str_ends_with($request->url(), '/cancel'));
    }

    public function test_dashboard_tenant_hanya_menampilkan_pesanan_yang_sudah_dibayar_atau_cod(): void
    {
        [$tenant, $customer] = $this->makeTenantAndCustomer();
        $serviceId = DB::table('services')->value('id');

        $tenantUser = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin Laundry Midtrans',
            'email' => 'tenant@example.test',
            'password' => 'password',
            'role' => 'tenant',
            'status' => 'Aktif',
        ]);

        $unpaid = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => $serviceId,
            'order_code' => 'TRX-UNPAID',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Menunggu Pembayaran',
            'payment_method' => 'QRIS',
            'payment_status' => 'Menunggu Pembayaran',
        ]);

        $paid = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => $serviceId,
            'order_code' => 'TRX-PAID',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Menunggu Konfirmasi',
            'payment_method' => 'QRIS',
            'payment_status' => 'Lunas',
        ]);

        $cod = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => $serviceId,
            'order_code' => 'TRX-COD',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Menunggu Konfirmasi',
            'payment_method' => 'COD',
            'payment_status' => 'Menunggu Pembayaran',
        ]);

        $this->actingAs($tenantUser);

        Livewire::test(TenantDashboard::class)
            ->assertSee('TRX-PAID')
            ->assertSee('TRX-COD')
            ->assertDontSee('TRX-UNPAID')
            ->call('acceptOrder', $cod->id)
            ->assertSet('feedback', 'Status pesanan berhasil diperbarui menjadi Diterima.')
            ->call('acceptOrder', $unpaid->id)
            ->assertSet('feedback', 'Pesanan belum dibayar. Tunggu pelanggan menyelesaikan pembayaran sebelum diproses.');

        $this->assertSame('Diterima', $cod->fresh()->status);
        $this->assertSame('Menunggu Pembayaran', $unpaid->fresh()->status);

        Livewire::test(TenantDashboard::class)
            ->call('acceptOrder', $paid->id)
            ->assertSet('feedback', 'Status pesanan berhasil diperbarui menjadi Diterima.');

        $this->assertSame('Diterima', $paid->fresh()->status);
    }

    public function test_admin_tenant_dapat_mengubah_status_buka_tutup_outlet(): void
    {
        [$tenant] = $this->makeTenantAndCustomer();
        $tenantUser = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin Outlet',
            'email' => 'admin-outlet@example.test',
            'password' => 'password',
            'role' => 'tenant',
            'status' => 'Aktif',
        ]);

        $this->actingAs($tenantUser);

        Livewire::test(TenantDashboard::class)
            ->assertSee('Outlet Sedang Buka')
            ->call('toggleOutletStatus')
            ->assertSee('Outlet Sedang Tutup')
            ->assertSet('outletStatusFeedback', 'Outlet sekarang ditampilkan sebagai tutup.')
            ->call('toggleOutletStatus')
            ->assertSee('Outlet Sedang Buka');

        $this->assertTrue((bool) $tenant->fresh()->is_open);
    }

    public function test_pelanggan_bisa_menghapus_pesanan_yang_belum_dibayar(): void
    {
        $this->configureMidtrans();
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-261211-HAPUS',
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
            'midtrans_order_id' => 'TRX-261211-HAPUS-1-20261211120000abcd',
            'payment_type' => 'qris',
            'qris_qr_string' => '00020101021226670016COM.GOJEK.WWW',
        ]);

        DB::table('order_status_histories')->insert([
            'order_id' => $order->id,
            'changed_by' => $customer->id,
            'status' => 'Menunggu Pembayaran',
            'note' => 'Pesanan dibuat.',
            'created_at' => now(),
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'status_code' => '200',
                'transaction_status' => 'pending',
                'order_id' => $payment->midtrans_order_id,
                'gross_amount' => '24000.00',
            ]),
            'https://api.sandbox.midtrans.com/v2/*/cancel' => Http::response([
                'status_code' => '200',
                'transaction_status' => 'cancel',
                'order_id' => $payment->midtrans_order_id,
            ]),
        ]);

        $this->actingAs($customer);

        Livewire::test(CustomerOrders::class)
            ->assertSee('Hapus')
            ->call('deleteOrder', $order->id)
            ->assertSet('orderActionType', 'success')
            ->assertSee('Pesanan yang belum dibayar berhasil dihapus.');

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
        $this->assertDatabaseMissing('payments', ['order_id' => $order->id]);
        $this->assertDatabaseMissing('order_status_histories', ['order_id' => $order->id]);

        Http::assertSent(fn (ClientRequest $request): bool => str_ends_with($request->url(), '/cancel'));
    }

    public function test_pelanggan_bisa_menghapus_pesanan_cod_sebelum_dikonfirmasi_mitra(): void
    {
        Http::fake();
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-COD-BELUM-KONFIRMASI',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Menunggu Konfirmasi',
            'payment_method' => 'COD',
            'payment_status' => 'Menunggu Pembayaran',
        ]);

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'COD',
            'amount' => 24000,
            'status' => 'Menunggu Pembayaran',
        ]);

        DB::table('order_status_histories')->insert([
            'order_id' => $order->id,
            'changed_by' => $customer->id,
            'status' => 'Menunggu Konfirmasi',
            'note' => 'Pesanan COD dibuat dan menunggu konfirmasi mitra.',
            'created_at' => now(),
        ]);

        $this->actingAs($customer);

        Livewire::test(CustomerOrders::class)
            ->assertSee('Hapus')
            ->call('deleteOrder', $order->id)
            ->assertSet('orderActionType', 'success')
            ->assertSee('Pesanan yang belum dibayar berhasil dihapus.');

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
        $this->assertDatabaseMissing('payments', ['order_id' => $order->id]);
        $this->assertDatabaseMissing('order_status_histories', ['order_id' => $order->id]);

        Http::assertNothingSent();
    }

    public function test_pesanan_cod_yang_sudah_dikonfirmasi_mitra_tidak_bisa_dihapus(): void
    {
        Http::fake();
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-COD-SUDAH-KONFIRMASI',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Diterima',
            'payment_method' => 'COD',
            'payment_status' => 'Menunggu Pembayaran',
        ]);

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'COD',
            'amount' => 24000,
            'status' => 'Menunggu Pembayaran',
        ]);

        $this->actingAs($customer);

        Livewire::test(CustomerOrders::class)
            ->assertDontSee('Hapus')
            ->call('deleteOrder', $order->id)
            ->assertSet('orderActionType', 'error')
            ->assertSee('Pesanan hanya bisa dihapus sebelum pembayaran berhasil.');

        $this->assertDatabaseHas('orders', ['id' => $order->id]);
        $this->assertDatabaseHas('payments', ['order_id' => $order->id]);

        Http::assertNothingSent();
    }

    public function test_pesanan_qris_selesai_membuat_penyaluran_dana_tenant(): void
    {
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $tenantUser = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin Laundry Payout',
            'email' => 'payout@example.test',
            'password' => 'password',
            'role' => 'tenant',
            'status' => 'Aktif',
        ]);

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-QRIS-SELESAI',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Siap Diambil',
            'payment_method' => 'QRIS',
            'payment_status' => 'Lunas',
            'platform_fee' => 1000,
        ]);

        $this->actingAs($tenantUser);

        Livewire::test(TenantDashboard::class)
            ->call('advanceOrder', $order->id)
            ->assertSet('feedback', 'Status pesanan berhasil diperbarui menjadi Selesai.');

        $this->assertDatabaseHas('tenant_payouts', [
            'tenant_id' => $tenant->id,
            'order_id' => $order->id,
            'gross_amount' => 24000,
            'platform_fee' => 1000,
            'net_amount' => 23000,
            'status' => 'Menunggu Penyaluran',
        ]);

        Livewire::test(TenantDashboard::class)
            ->call('advanceOrder', $order->id)
            ->assertSet('feedback', 'Status pesanan ini sudah final.');

        $this->assertSame(1, TenantPayout::query()->where('order_id', $order->id)->count());
    }

    public function test_pesanan_cod_selesai_tidak_membuat_penyaluran_dana_platform(): void
    {
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $tenantUser = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin Laundry COD',
            'email' => 'payout-cod@example.test',
            'password' => 'password',
            'role' => 'tenant',
            'status' => 'Aktif',
        ]);

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-COD-SELESAI',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Siap Diambil',
            'payment_method' => 'COD',
            'payment_status' => 'Menunggu Pembayaran',
            'platform_fee' => 1000,
        ]);

        $this->actingAs($tenantUser);

        Livewire::test(TenantDashboard::class)
            ->call('advanceOrder', $order->id)
            ->assertSet('feedback', 'Status pesanan berhasil diperbarui menjadi Selesai.');

        $this->assertDatabaseMissing('tenant_payouts', ['order_id' => $order->id]);
    }

    public function test_super_admin_bisa_mencatat_penyaluran_dana_tenant(): void
    {
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $admin = User::create([
            'name' => 'Super Admin Payout',
            'email' => 'admin-payout@example.test',
            'password' => 'password',
            'role' => 'admin',
            'status' => 'Aktif',
        ]);

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-PAYOUT-ADMIN',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Selesai',
            'payment_method' => 'QRIS',
            'payment_status' => 'Lunas',
            'platform_fee' => 1000,
        ]);

        $payout = TenantPayout::create([
            'tenant_id' => $tenant->id,
            'order_id' => $order->id,
            'gross_amount' => 24000,
            'platform_fee' => 1000,
            'net_amount' => 23000,
            'status' => 'Menunggu Penyaluran',
        ]);

        TenantPaymentAccount::create([
            'tenant_id' => $tenant->id,
            'business_name' => $tenant->name,
            'account_owner_name' => $tenant->owner,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'status' => TenantPaymentAccount::STATUS_VERIFIED,
            'provider_account_id' => 'merchant-abc',
            'submitted_at' => now()->subDay(),
            'verified_at' => now(),
        ]);

        $this->actingAs($admin);

        Livewire::test(TenantPayouts::class)
            ->set('transferReferences.'.$payout->id, 'TRF-20261213-001')
            ->call('recordTransfer', $payout->id)
            ->assertSet('feedback', 'Penyaluran dicatat. Pastikan transfer bank sudah dilakukan sesuai referensi.');

        $payout->refresh();

        $this->assertSame('Tersalurkan', $payout->status);
        $this->assertSame('TRF-20261213-001', $payout->transfer_reference);
        $this->assertNotNull($payout->paid_at);
        $this->assertSame($admin->id, $payout->processed_by);
    }

    public function test_penyaluran_dana_ditolak_jika_rekening_tenant_belum_terverifikasi(): void
    {
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $admin = User::create([
            'name' => 'Super Admin Payout',
            'email' => 'admin-payout-unverified@example.test',
            'password' => 'password',
            'role' => 'admin',
            'status' => 'Aktif',
        ]);

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-PAYOUT-UNVERIFIED',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Selesai',
            'payment_method' => 'QRIS',
            'payment_status' => 'Lunas',
            'platform_fee' => 1000,
        ]);

        $payout = TenantPayout::create([
            'tenant_id' => $tenant->id,
            'order_id' => $order->id,
            'gross_amount' => 24000,
            'platform_fee' => 1000,
            'net_amount' => 23000,
            'status' => 'Menunggu Penyaluran',
        ]);

        TenantPaymentAccount::create([
            'tenant_id' => $tenant->id,
            'business_name' => $tenant->name,
            'account_owner_name' => $tenant->owner,
            'bank_name' => 'BCA',
            'account_number' => '1234567890',
            'status' => TenantPaymentAccount::STATUS_PENDING,
            'submitted_at' => now(),
        ]);

        $this->actingAs($admin);

        Livewire::test(TenantPayouts::class)
            ->set('transferReferences.'.$payout->id, 'TRF-BELUM-VERIFIKASI')
            ->call('recordTransfer', $payout->id)
            ->assertHasErrors([
                'transferReferences.'.$payout->id => 'Rekening tenant belum terverifikasi. Selesaikan verifikasi rekening terlebih dahulu.',
            ]);

        $payout->refresh();

        $this->assertSame('Menunggu Penyaluran', $payout->status);
        $this->assertNull($payout->transfer_reference);
        $this->assertNull($payout->paid_at);
        $this->assertNull($payout->processed_by);
    }

    public function test_pesanan_yang_sudah_dibayar_tidak_bisa_dihapus(): void
    {
        Http::fake();
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-261211-LUNAS',
            'weight' => 2,
            'total_price' => 24000,
            'status' => 'Menunggu Konfirmasi',
            'payment_method' => 'QRIS',
            'payment_status' => 'Lunas',
            'platform_fee' => 1000,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => 'QRIS',
            'amount' => 24000,
            'status' => 'Berhasil',
            'paid_at' => now(),
            'midtrans_order_id' => 'TRX-261211-LUNAS-1-20261211120000abcd',
            'payment_type' => 'qris',
        ]);

        $this->actingAs($customer);

        Livewire::test(CustomerOrders::class)
            ->assertSee('Menunggu Pembayaran')
            ->assertDontSee('Menunggu Konfirmasi Mitra')
            ->assertSee('0%')
            ->assertDontSee('50%')
            ->assertDontSee('Sedang Diproses')
            ->assertDontSee('Hapus')
            ->call('deleteOrder', $order->id)
            ->assertSet('orderActionType', 'error')
            ->assertSee('Pesanan hanya bisa dihapus sebelum pembayaran berhasil.');

        $this->assertDatabaseHas('orders', ['id' => $order->id]);
        Http::assertNothingSent();
    }

    public function test_pesanan_tidak_bisa_dihapus_jika_midtrans_sudah_settlement(): void
    {
        $this->configureMidtrans();
        [$tenant, $customer] = $this->makeTenantAndCustomer();

        $order = Order::create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'service_id' => DB::table('services')->value('id'),
            'order_code' => 'TRX-261211-RACE',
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
            'midtrans_order_id' => 'TRX-261211-RACE-1-20261211120000abcd',
            'payment_type' => 'qris',
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'status_code' => '200',
                'transaction_status' => 'settlement',
                'order_id' => $payment->midtrans_order_id,
                'gross_amount' => '24000.00',
            ]),
        ]);

        $this->actingAs($customer);

        Livewire::test(CustomerOrders::class)
            ->call('deleteOrder', $order->id)
            ->assertSet('orderActionType', 'error')
            ->assertSee('pembayaran masih aktif atau gagal dibatalkan');

        $this->assertDatabaseHas('orders', ['id' => $order->id]);
        $this->assertDatabaseHas('payments', ['order_id' => $order->id]);
        Http::assertNotSent(fn (ClientRequest $request): bool => str_ends_with($request->url(), '/cancel'));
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

    public function test_signature_bisa_diverifikasi_dengan_signature_secret_key(): void
    {
        $this->configureMidtrans();

        config([
            'services.midtrans.signature_secret_key' => 'SB-Mid-signature-test',
        ]);

        $orderId = 'TRX-261208-SIGNATURE';
        $statusCode = '200';
        $grossAmount = '24000.00';

        $payload = [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => hash(
                'sha512',
                $orderId.$statusCode.$grossAmount.'SB-Mid-signature-test',
            ),
        ];

        $this->assertTrue(
            (new MidtransService)->verifySignature($payload),
        );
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
            'owner' => 'Siti Aminah',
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
