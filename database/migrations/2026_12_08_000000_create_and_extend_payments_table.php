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
                $table->unsignedBigInteger('order_id');
                $table->string('payment_method', 50)->nullable();
                $table->decimal('amount', 12, 2)->default(0);
                $table->string('status', 50)->default('Menunggu Pembayaran');
                $table->string('transaction_reference', 100)->nullable();
                $table->string('midtrans_order_id', 50)->nullable();
                $table->string('snap_token', 100)->nullable();
                $table->text('snap_redirect_url')->nullable();
                $table->string('payment_type', 30)->nullable();
                $table->string('fraud_status', 30)->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->json('raw_response')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();

                $table->index('order_id');
                $table->index('midtrans_order_id');
            });

            return;
        }

        $this->addColumnIfMissing('midtrans_order_id', fn (Blueprint $table) => $table->string('midtrans_order_id', 50)->nullable()->after('transaction_reference'));
        $this->addColumnIfMissing('snap_token', fn (Blueprint $table) => $table->string('snap_token', 100)->nullable()->after('midtrans_order_id'));
        $this->addColumnIfMissing('snap_redirect_url', fn (Blueprint $table) => $table->text('snap_redirect_url')->nullable()->after('snap_token'));
        $this->addColumnIfMissing('payment_type', fn (Blueprint $table) => $table->string('payment_type', 30)->nullable()->after('snap_redirect_url'));
        $this->addColumnIfMissing('fraud_status', fn (Blueprint $table) => $table->string('fraud_status', 30)->nullable()->after('payment_type'));
        $this->addColumnIfMissing('expires_at', fn (Blueprint $table) => $table->timestamp('expires_at')->nullable()->after('fraud_status'));
        $this->addColumnIfMissing('raw_response', fn (Blueprint $table) => $table->json('raw_response')->nullable()->after('expires_at'));
    }

    public function down(): void
    {
        if (! Schema::hasTable('payments')) {
            return;
        }

        $columns = array_values(array_filter(
            ['midtrans_order_id', 'snap_token', 'snap_redirect_url', 'payment_type', 'fraud_status', 'expires_at', 'raw_response'],
            fn (string $column): bool => Schema::hasColumn('payments', $column),
        ));

        if ($columns !== []) {
            Schema::table('payments', function (Blueprint $table) use ($columns): void {
                $table->dropColumn($columns);
            });
        }
    }

    private function addColumnIfMissing(string $column, Closure $callback): void
    {
        if (Schema::hasColumn('payments', $column)) {
            return;
        }

        Schema::table('payments', $callback);
    }
};
