<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE `training_attendances` MODIFY COLUMN `status_kehadiran` VARCHAR(32) NOT NULL DEFAULT 'belum_mulai'");
            DB::statement("ALTER TABLE `placements` MODIFY COLUMN `status` VARCHAR(32) NOT NULL DEFAULT 'proses'");
        }

        Schema::table('training_attendances', function (Blueprint $table) {
            $table->text('reschedule_reason')->nullable()->after('catatan');
            $table->timestamp('reschedule_requested_at')->nullable()->after('reschedule_reason');
            $table->text('rejection_reason')->nullable()->after('reschedule_requested_at');
            $table->timestamp('rejected_at')->nullable()->after('rejection_reason');
        });

        Schema::table('placements', function (Blueprint $table) {
            $table->text('rejection_reason')->nullable()->after('status');
            $table->timestamp('rejected_at')->nullable()->after('rejection_reason');
        });
    }

    public function down(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            $table->dropColumn(['rejection_reason', 'rejected_at']);
        });

        Schema::table('training_attendances', function (Blueprint $table) {
            $table->dropColumn([
                'reschedule_reason',
                'reschedule_requested_at',
                'rejection_reason',
                'rejected_at',
            ]);
        });
    }
};
