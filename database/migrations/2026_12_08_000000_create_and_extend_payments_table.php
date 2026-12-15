<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $table->string('payment_method', 50)->nullable();
                $table->decimal('amount', 12, 2)->default(0);
                $table->string('status', 50)->default('Menunggu Pembayaran');
                $table->string('transaction_reference', 100)->nullable();
                $table->string('midtrans_order_id', 50)->nullable();
                $table->string('snap_token', 100)->nullable();
                $table->text('snap_redirect_url')->nullable();
                $table->string('payment_type', 30)->nullable();
                $table->text('qris_qr_string')->nullable();
                $table->text('qris_image_url')->nullable();
                $table->string('fraud_status', 30)->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->json('raw_response')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();

                $table->index('midtrans_order_id');
            });

            return;
        }

        $this->addColumnIfMissing('midtrans_order_id', fn (Blueprint $table) => $table->string('midtrans_order_id', 50)->nullable()->after('transaction_reference'));
        $this->addColumnIfMissing('snap_token', fn (Blueprint $table) => $table->string('snap_token', 100)->nullable()->after('midtrans_order_id'));
        $this->addColumnIfMissing('snap_redirect_url', fn (Blueprint $table) => $table->text('snap_redirect_url')->nullable()->after('snap_token'));
        $this->addColumnIfMissing('payment_type', fn (Blueprint $table) => $table->string('payment_type', 30)->nullable()->after('snap_redirect_url'));
        $this->addColumnIfMissing('qris_qr_string', fn (Blueprint $table) => $table->text('qris_qr_string')->nullable()->after('payment_type'));
        $this->addColumnIfMissing('qris_image_url', fn (Blueprint $table) => $table->text('qris_image_url')->nullable()->after('qris_qr_string'));
        $this->addColumnIfMissing('fraud_status', fn (Blueprint $table) => $table->string('fraud_status', 30)->nullable()->after('qris_image_url'));
        $this->addColumnIfMissing('expires_at', fn (Blueprint $table) => $table->timestamp('expires_at')->nullable()->after('fraud_status'));
        $this->addColumnIfMissing('raw_response', fn (Blueprint $table) => $table->json('raw_response')->nullable()->after('expires_at'));
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }

    private function addColumnIfMissing(string $column, Closure $callback): void
    {
        if (Schema::hasColumn('payments', $column)) {
            return;
        }

        Schema::table('payments', $callback);
    }
};
