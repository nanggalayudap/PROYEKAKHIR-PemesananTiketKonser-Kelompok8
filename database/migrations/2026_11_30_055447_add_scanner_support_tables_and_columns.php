<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('organizer_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();
            $table->boolean('is_active')
                ->default(true)
                ->after('password');
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->string('status', 20)
                ->default('active')
                ->after('attendee_name');
            $table->foreignId('checked_in_by')
                ->nullable()
                ->after('checked_in_at')
                ->constrained('users')
                ->nullOnDelete();
        });

        Schema::create('scanner_access_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('scanner_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('code', 64)->unique();
            $table->string('label', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamps();

            $table->index(['organizer_id', 'is_active']);
        });

        Schema::create('ticket_scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('scanner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('concert_id')->nullable()->constrained('concerts')->nullOnDelete();
            $table->foreignId('ticket_id')->nullable()->constrained('tickets')->nullOnDelete();
            $table->string('ticket_code');
            $table->string('result', 30);
            $table->string('message')->nullable();
            $table->timestamp('scanned_at');
            $table->timestamps();

            $table->index(['organizer_id', 'scanned_at']);
            $table->index(['scanner_id', 'scanned_at']);
            $table->index('ticket_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_scans');
        Schema::dropIfExists('scanner_access_codes');

        Schema::table('tickets', function (Blueprint $table) {
            $table->dropConstrainedForeignId('checked_in_by');
            $table->dropColumn('status');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('organizer_id');
            $table->dropColumn('is_active');
        });
    }
};
