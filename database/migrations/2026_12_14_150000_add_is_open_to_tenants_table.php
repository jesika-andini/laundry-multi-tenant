<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tenants') && ! Schema::hasColumn('tenants', 'is_open')) {
            Schema::table('tenants', function (Blueprint $table): void {
                $table->boolean('is_open')->default(true)->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tenants') && Schema::hasColumn('tenants', 'is_open')) {
            Schema::table('tenants', function (Blueprint $table): void {
                $table->dropColumn('is_open');
            });
        }
    }
};
