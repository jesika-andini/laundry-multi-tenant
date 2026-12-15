<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table): void {
                $table->id();
                $table->string('order_code', 30)->unique();
                $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
                $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
                $table->foreignId('service_id')->constrained('services')->restrictOnDelete();
                $table->decimal('weight', 8, 2)->nullable();
                $table->decimal('total_price', 12, 2)->default(0);
                $table->string('status', 40)->default('Pesanan Dibuat');
                $table->text('customer_note')->nullable();
                $table->string('pickup_type', 30)->nullable();
                $table->text('address')->nullable();
                $table->string('payment_method', 50)->nullable();
                $table->string('payment_status', 30)->nullable()->default('Menunggu Pembayaran');
                $table->dateTime('pickup_at')->nullable();
                $table->string('courier', 100)->nullable();
                $table->decimal('delivery_fee', 12, 2)->default(0);
                $table->decimal('discount', 12, 2)->default(0);
                $table->decimal('platform_fee', 12, 2)->default(0);
                $table->string('voucher_code', 50)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('order_status_histories')) {
            Schema::create('order_status_histories', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $table->foreignId('changed_by')->constrained('users')->restrictOnDelete();
                $table->string('status', 40);
                $table->text('note')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('complaints')) {
            Schema::create('complaints', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
                $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
                $table->string('subject', 150);
                $table->text('description');
                $table->string('status', 30)->default('Menunggu');
                $table->text('response')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('orders');
    }
};
