<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('psikotest_attempts', function (Blueprint $table) {
            $table->longText('meta_json')->nullable()->after('score_percentage');
            $table->unsignedInteger('duration_seconds')->nullable()->after('meta_json');
        });
    }

    public function down(): void
    {
        Schema::table('psikotest_attempts', function (Blueprint $table) {
            $table->dropColumn(['meta_json', 'duration_seconds']);
        });
    }
};
