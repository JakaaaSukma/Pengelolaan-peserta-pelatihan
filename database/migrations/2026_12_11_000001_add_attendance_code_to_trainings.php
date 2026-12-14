<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->text('attendance_code_encrypted')->nullable()->after('platform');
            $table->string('attendance_code_hash', 64)->nullable()->after('attendance_code_encrypted');
            $table->string('attendance_code_hint', 32)->nullable()->after('attendance_code_hash');
            $table->dateTime('attendance_code_updated_at')->nullable()->after('attendance_code_hint');
        });

        Schema::table('training_attendances', function (Blueprint $table) {
            $table->dateTime('checked_in_at')->nullable()->after('catatan');
        });
    }

    public function down(): void
    {
        Schema::table('training_attendances', function (Blueprint $table) {
            $table->dropColumn('checked_in_at');
        });

        Schema::table('trainings', function (Blueprint $table) {
            $table->dropColumn([
                'attendance_code_encrypted',
                'attendance_code_hash',
                'attendance_code_hint',
                'attendance_code_updated_at',
            ]);
        });
    }
};
