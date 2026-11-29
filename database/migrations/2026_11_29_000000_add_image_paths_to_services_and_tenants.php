<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('services') && !Schema::hasColumn('services', 'image_path')) {
            Schema::table('services', function (Blueprint $table): void {
                $table->string('image_path')->nullable()->after('description');
            });
        }

        if (Schema::hasTable('tenants') && !Schema::hasColumn('tenants', 'image_path')) {
            Schema::table('tenants', function (Blueprint $table): void {
                $table->string('image_path')->nullable()->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('services') && Schema::hasColumn('services', 'image_path')) {
            Schema::table('services', function (Blueprint $table): void {
                $table->dropColumn('image_path');
            });
        }

        if (Schema::hasTable('tenants') && Schema::hasColumn('tenants', 'image_path')) {
            Schema::table('tenants', function (Blueprint $table): void {
                $table->dropColumn('image_path');
            });
        }
    }
};
