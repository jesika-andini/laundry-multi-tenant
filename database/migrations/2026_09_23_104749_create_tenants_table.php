<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tenants')) {
            Schema::create('tenants', function (Blueprint $table): void {
                $table->id();
                $table->string('name', 100);
                $table->string('owner', 100)->nullable();
                $table->string('email', 100)->nullable();
                $table->text('address')->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->string('phone', 20)->nullable();
                $table->text('description')->nullable();
                $table->string('image_path')->nullable();
                $table->string('status', 30)->default('Pending');
                $table->boolean('is_open')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
                $table->string('name', 100);
                $table->text('description')->nullable();
                $table->string('image_path')->nullable();
                $table->decimal('price', 12, 2);
                $table->string('unit', 30);
                $table->integer('estimated_duration')->nullable();
                $table->string('status', 30)->default('Aktif');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('users') && ! $this->usersHasTenantForeignKey()) {
            Schema::table('users', function (Blueprint $table): void {
                $table->foreign('tenant_id', 'fk_users_tenant')
                    ->references('id')
                    ->on('tenants')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users')) {
            $foreignKey = collect(Schema::getForeignKeys('users'))
                ->first(fn (array $foreignKey): bool => in_array('tenant_id', $foreignKey['columns'], true));

            if ($foreignKey !== null) {
                Schema::table('users', function (Blueprint $table) use ($foreignKey): void {
                    $table->dropForeign($foreignKey['name']);
                });
            }
        }

        Schema::dropIfExists('services');
        Schema::dropIfExists('tenants');
    }

    private function usersHasTenantForeignKey(): bool
    {
        return collect(Schema::getForeignKeys('users'))
            ->contains(fn (array $foreignKey): bool => in_array('tenant_id', $foreignKey['columns'], true));
    }
};
