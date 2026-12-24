<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('member_profiles', 'nama_sekolah')) {
                $table->string('nama_sekolah')->nullable()->after('pendidikan_terakhir');
            }
            if (! Schema::hasColumn('member_profiles', 'tahun_lulus')) {
                $table->string('tahun_lulus', 10)->nullable()->after('jurusan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('member_profiles', 'nama_sekolah') ? 'nama_sekolah' : null,
                Schema::hasColumn('member_profiles', 'tahun_lulus') ? 'tahun_lulus' : null,
            ]));

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
