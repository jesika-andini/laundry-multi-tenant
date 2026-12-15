<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tenant_admin_registrations')) {
            Schema::create('tenant_admin_registrations', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('phone')->nullable();
                $table->string('password');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'tenant_id')) {
            return;
        }

        $pendingUsers = DB::table('users')
            ->join('tenants', 'users.tenant_id', '=', 'tenants.id')
            ->whereIn('users.role', ['tenant', 'tenant_admin'])
            ->where('tenants.status', 'Pending')
            ->select('users.*')
            ->orderBy('users.id')
            ->get();

        foreach ($pendingUsers as $user) {
            DB::table('tenant_admin_registrations')->insertOrIgnore([
                'tenant_id' => $user->tenant_id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'password' => $user->password,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ]);

            DB::table('users')->where('id', $user->id)->delete();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_admin_registrations');
    }
};
