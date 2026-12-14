<?php

namespace Tests\Feature;

use App\Livewire\LaundrySearch;
use App\Models\Tenant;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Tests\TestCase;

class LaundrySearchMapTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('services');
        Schema::dropIfExists('tenants');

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
            $table->string('status')->default('Aktif');
            $table->boolean('is_open')->default(true);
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
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('services');
        Schema::dropIfExists('tenants');

        parent::tearDown();
    }

    public function test_peta_hanya_memuat_outlet_aktif_yang_memiliki_koordinat(): void
    {
        $near = Tenant::query()->create([
            'name' => 'Laundry Terdekat',
            'address' => 'Ketapang, Banyuwangi',
            'latitude' => -8.219227,
            'longitude' => 114.369226,
            'status' => 'Aktif',
        ]);

        $far = Tenant::query()->create([
            'name' => 'Laundry Agak Jauh',
            'address' => 'Genteng, Banyuwangi',
            'latitude' => -8.350000,
            'longitude' => 114.150000,
            'status' => 'Aktif',
        ]);

        Tenant::query()->create([
            'name' => 'Laundry Tanpa Koordinat',
            'address' => 'Banyuwangi',
            'status' => 'Aktif',
        ]);

        Tenant::query()->create([
            'name' => 'Laundry Nonaktif',
            'address' => 'Banyuwangi',
            'latitude' => -8.220000,
            'longitude' => 114.370000,
            'status' => 'Nonaktif',
        ]);

        Livewire::test(LaundrySearch::class)
            ->set('location', 'Ketapang')
            ->assertViewHas('mapTenants', function ($tenants) use ($near, $far): bool {
                return $tenants->pluck('id')->sort()->values()->all() === collect([$near->id, $far->id])->sort()->values()->all();
            })
            ->assertSeeHtml('id="laundry-map"')
            ->assertSeeHtml('id="laundry-map-shell"')
            ->assertSeeHtml('id="laundry-show-all-outlets"')
            ->assertSeeHtml('data-tenants="')
            ->assertSeeHtml('is-open')
            ->assertSeeHtml('is-closed')
            ->assertSeeHtml('draggable: true')
            ->assertSeeHtml('id="laundry-use-location"')
            ->assertSeeHtml('navigator.geolocation.getCurrentPosition')
            ->assertSeeHtml('id="laundry-fullscreen-map"')
            ->assertSeeHtml('requestFullscreen')
            ->assertSeeHtml('exitFullscreen')
            ->assertSeeHtml('fullscreenchange')
            ->assertSeeHtml('Lokasi Anda');
    }
}
