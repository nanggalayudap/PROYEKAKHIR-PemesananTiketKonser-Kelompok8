<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'eo_status')) {
                $table->string('eo_status', 30)->nullable()->after('is_active');
            }

            if (! Schema::hasColumn('users', 'eo_rejection_reason')) {
                $table->text('eo_rejection_reason')->nullable()->after('eo_status');
            }

            if (! Schema::hasColumn('users', 'identity_type')) {
                $table->string('identity_type', 30)->nullable()->after('whatsapp');
            }

            if (! Schema::hasColumn('users', 'identity_number')) {
                $table->string('identity_number', 50)->nullable()->after('identity_type');
            }
        });

        Schema::table('concerts', function (Blueprint $table): void {
            if (! Schema::hasColumn('concerts', 'terms_and_conditions')) {
                $table->text('terms_and_conditions')->nullable()->after('description');
            }
        });

        // Pastikan akun organizer yang sudah ada sebelumnya tetap berstatus approved.
        if (Schema::hasTable('roles') && Schema::hasTable('model_has_roles')) {
            $organizerRoleId = DB::table('roles')->where('name', 'organizer')->value('id');

            if ($organizerRoleId) {
                $organizerUserIds = DB::table('model_has_roles')
                    ->where('role_id', $organizerRoleId)
                    ->pluck('model_id');

                if ($organizerUserIds->isNotEmpty()) {
                    DB::table('users')
                        ->whereIn('id', $organizerUserIds)
                        ->whereNull('eo_status')
                        ->update(['eo_status' => 'approved']);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $columns = array_filter([
                Schema::hasColumn('users', 'eo_status') ? 'eo_status' : null,
                Schema::hasColumn('users', 'eo_rejection_reason') ? 'eo_rejection_reason' : null,
                Schema::hasColumn('users', 'identity_type') ? 'identity_type' : null,
                Schema::hasColumn('users', 'identity_number') ? 'identity_number' : null,
            ]);

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });

        Schema::table('concerts', function (Blueprint $table): void {
            if (Schema::hasColumn('concerts', 'terms_and_conditions')) {
                $table->dropColumn('terms_and_conditions');
            }
        });
    }
};
