<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            $table->string('berkas_lamaran_path')->nullable()->after('cv_path');
            $table->string('berkas_lamaran_nama')->nullable()->after('berkas_lamaran_path');
            $table->timestamp('berkas_lamaran_uploaded_at')->nullable()->after('berkas_lamaran_nama');
        });
    }

    public function down(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'berkas_lamaran_path',
                'berkas_lamaran_nama',
                'berkas_lamaran_uploaded_at',
            ]);
        });
    }
};
