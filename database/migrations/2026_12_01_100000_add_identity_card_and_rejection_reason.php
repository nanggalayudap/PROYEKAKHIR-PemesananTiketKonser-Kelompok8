<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('identity_card')->nullable()->after('payment_proof');
        });

        Schema::table('concerts', function (Blueprint $table) {
            $table->text('rejection_reason')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('identity_card');
        });

        Schema::table('concerts', function (Blueprint $table) {
            $table->dropColumn('rejection_reason');
        });
    }
};
