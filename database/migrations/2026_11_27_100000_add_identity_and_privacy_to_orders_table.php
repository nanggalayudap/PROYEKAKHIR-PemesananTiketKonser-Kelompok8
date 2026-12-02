<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('identity_type', 20)->nullable()->after('payment_proof');
            $table->string('identity_document')->nullable()->after('identity_type');
            $table->timestamp('privacy_accepted_at')->nullable()->after('identity_document');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['identity_type', 'identity_document', 'privacy_accepted_at']);
        });
    }
};
