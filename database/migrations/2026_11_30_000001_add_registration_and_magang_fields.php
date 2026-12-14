<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'google_id')) {
                $table->string('google_id')->nullable()->unique()->after('email');
            }
            if (! Schema::hasColumn('users', 'google_avatar')) {
                $table->string('google_avatar')->nullable()->after('avatar');
            }
        });

        Schema::table('member_profiles', function (Blueprint $table) {
            $table->string('email_aktif')->nullable()->after('user_id');
            $table->string('status_nikah_singkat', 30)->nullable()->after('status_pernikahan');
            $table->string('status_ptkp', 10)->nullable()->after('status_nikah_singkat');
            $table->string('golongan_darah', 5)->nullable()->after('status_ptkp');
            $table->string('no_kk', 30)->nullable()->after('nik');
            $table->string('kewarganegaraan', 20)->nullable()->after('no_kk');
            $table->string('tinggi_badan', 20)->nullable()->after('kewarganegaraan');
            $table->string('berat_badan', 20)->nullable()->after('tinggi_badan');
            $table->string('provinsi_ktp')->nullable()->after('berat_badan');
            $table->string('kota_ktp')->nullable()->after('provinsi_ktp');
            $table->text('alamat_ktp')->nullable()->after('alamat');
            $table->text('alamat_domisili')->nullable()->after('alamat_ktp');
            $table->string('nama_ibu')->nullable()->after('alamat_domisili');
            $table->string('pekerjaan_ibu')->nullable()->after('nama_ibu');
            $table->string('nama_ayah')->nullable()->after('pekerjaan_ibu');
            $table->string('pekerjaan_ayah')->nullable()->after('nama_ayah');
            $table->string('no_telepon_keluarga', 30)->nullable()->after('no_hp');
            $table->string('nama_keluarga_darurat')->nullable()->after('no_telepon_keluarga');
            $table->string('hubungan_keluarga', 20)->nullable()->after('nama_keluarga_darurat');
            $table->string('sekolah_dasar')->nullable()->after('pendidikan_terakhir');
            $table->string('sekolah_smp')->nullable()->after('sekolah_dasar');
            $table->string('sekolah_sma')->nullable()->after('sekolah_smp');
            $table->string('jurusan_sma')->nullable()->after('jurusan');
            $table->string('universitas')->nullable()->after('jurusan_sma');
            $table->string('no_npwp', 40)->nullable()->after('universitas');
            $table->text('alamat_npwp')->nullable()->after('no_npwp');
            $table->string('agama', 40)->nullable()->after('alamat_npwp');
            $table->string('tujuan_perusahaan')->nullable()->after('agama');
            $table->date('tanggal_vaksin_1')->nullable()->after('tujuan_perusahaan');
            $table->string('jenis_vaksin_1', 100)->nullable()->after('tanggal_vaksin_1');
            $table->string('tempat_vaksin_1', 150)->nullable()->after('jenis_vaksin_1');
            $table->string('bukti_follow_ig_1')->nullable()->after('cv_path');
            $table->string('bukti_follow_ig_2')->nullable()->after('bukti_follow_ig_1');
            $table->boolean('joined_wa_channel')->default(false)->after('bukti_follow_ig_2');
        });
    }

    public function down(): void
    {
        Schema::table('member_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'email_aktif',
                'status_nikah_singkat',
                'status_ptkp',
                'golongan_darah',
                'no_kk',
                'kewarganegaraan',
                'tinggi_badan',
                'berat_badan',
                'provinsi_ktp',
                'kota_ktp',
                'alamat_ktp',
                'alamat_domisili',
                'nama_ibu',
                'pekerjaan_ibu',
                'nama_ayah',
                'pekerjaan_ayah',
                'no_telepon_keluarga',
                'nama_keluarga_darurat',
                'hubungan_keluarga',
                'sekolah_dasar',
                'sekolah_smp',
                'sekolah_sma',
                'jurusan_sma',
                'universitas',
                'no_npwp',
                'alamat_npwp',
                'agama',
                'tujuan_perusahaan',
                'tanggal_vaksin_1',
                'jenis_vaksin_1',
                'tempat_vaksin_1',
                'bukti_follow_ig_1',
                'bukti_follow_ig_2',
                'joined_wa_channel',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'google_id')) {
                $table->dropUnique(['google_id']);
                $table->dropColumn('google_id');
            }
            if (Schema::hasColumn('users', 'google_avatar')) {
                $table->dropColumn('google_avatar');
            }
        });
    }
};
