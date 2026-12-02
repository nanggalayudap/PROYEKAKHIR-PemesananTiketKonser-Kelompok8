<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_status_check');
            DB::statement('ALTER TABLE concerts DROP CONSTRAINT IF EXISTS concerts_status_check');
        }
    }

    public function down(): void
    {
        // No-op: keep flexible varchar status columns on PostgreSQL.
    }
};
