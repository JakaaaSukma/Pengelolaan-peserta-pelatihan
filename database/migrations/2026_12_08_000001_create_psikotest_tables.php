<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('psikotest_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('test_type', 64)->default('matematika_dasar')->index();
            $table->string('status', 32)->default('in_progress')->index(); // in_progress, submitted, expired
            $table->unsignedSmallInteger('total_questions')->default(20);
            $table->unsignedSmallInteger('answered_count')->default(0);
            $table->unsignedSmallInteger('correct_count')->default(0);
            $table->unsignedSmallInteger('wrong_count')->default(0);
            $table->unsignedSmallInteger('unanswered_count')->default(20);
            $table->decimal('score_percentage', 5, 2)->default(0);
            $table->dateTime('started_at');
            $table->dateTime('expires_at');
            $table->dateTime('submitted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('psikotest_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('psikotest_attempts')->cascadeOnDelete();
            $table->unsignedSmallInteger('question_order');
            $table->unsignedSmallInteger('question_number');
            $table->string('question_group', 16);
            $table->text('question_text');
            $table->string('expected_display', 64);
            $table->string('member_answer', 100)->nullable();
            $table->boolean('is_correct')->nullable();
            $table->dateTime('answered_at')->nullable();
            $table->timestamps();

            $table->unique(['attempt_id', 'question_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('psikotest_answers');
        Schema::dropIfExists('psikotest_attempts');
    }
};
