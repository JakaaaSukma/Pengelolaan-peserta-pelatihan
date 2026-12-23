<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('member_deletion_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_user_id')->nullable()->index();
            $table->string('member_name');
            $table->string('member_email')->index();
            $table->string('code_reff', 50)->nullable()->index();
            $table->string('no_hp', 30)->nullable();
            $table->string('nik', 30)->nullable();
            $table->text('alamat')->nullable();
            $table->string('pendidikan', 150)->nullable();
            $table->string('tahap_terakhir', 64)->nullable();
            $table->string('status_penempatan', 64)->nullable();
            $table->timestamp('member_registered_at')->nullable();
            $table->json('member_snapshot')->nullable();
            $table->string('deleted_by_type', 24)->index(); // instruktur | sistem
            $table->foreignId('deleted_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('deleted_by_name');
            $table->string('ip_address', 45)->index();
            $table->string('user_agent', 255)->nullable();
            $table->string('alasan', 500)->nullable();
            $table->timestamp('deleted_at')->useCurrent()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_deletion_histories');
    }
};
