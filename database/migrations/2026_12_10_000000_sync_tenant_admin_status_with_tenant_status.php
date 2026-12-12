<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->whereIn('role', ['tenant', 'tenant_admin'])
            ->whereIn('tenant_id', function ($query): void {
                $query->select('id')
                    ->from('tenants')
                    ->where('status', '!=', 'Aktif');
            })
            ->update([
                'status' => 'Nonaktif',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        //
    }
};
