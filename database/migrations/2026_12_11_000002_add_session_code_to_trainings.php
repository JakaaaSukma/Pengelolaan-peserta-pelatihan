<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->string('session_code', 20)->nullable()->unique()->after('trainer_id');
        });

        $existing = DB::table('trainings')->orderBy('id')->get(['id', 'session_code']);
        $counter = 1;
        foreach ($existing as $row) {
            if (empty($row->session_code)) {
                $code = '#plth' . str_pad((string) $counter, 2, '0', STR_PAD_LEFT);
                DB::table('trainings')->where('id', $row->id)->update(['session_code' => $code]);
            }
            $counter++;
        }
    }

    public function down(): void
    {
        Schema::table('trainings', function (Blueprint $table) {
            $table->dropUnique(['session_code']);
            $table->dropColumn('session_code');
        });
    }
};
