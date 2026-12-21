<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 10);
            $table->text('prompt');
            $table->json('options');
            $table->json('answer_key');
            $table->text('explanation');
            $table->string('image_path')->nullable();
            $table->string('audio_path')->nullable();
            $table->string('status', 20)->index();
            $table->text('review_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kind', 10);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status', 20);
            $table->text('review_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamp('deadline')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->nullable();
            $table->string('participant_mode', 10)->nullable();
            $table->timestamps();
            $table->index(['kind', 'status']);
        });

        Schema::create('assessment_question', function (Blueprint $table) {
            $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('position');
            $table->primary(['assessment_id', 'question_id']);
            $table->unique(['assessment_id', 'position']);
        });

        Schema::create('assessment_batch', function (Blueprint $table) {
            $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('batch_id')->constrained()->restrictOnDelete();
            $table->primary(['assessment_id', 'batch_id']);
        });

        Schema::create('assessment_course', function (Blueprint $table) {
            $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->primary(['assessment_id', 'course_id']);
        });

        Schema::create('assessment_participants', function (Blueprint $table) {
            $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->primary(['assessment_id', 'user_id']);
        });

        Schema::create('assessment_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('batch_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('sequence');
            $table->timestamp('started_at');
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->unsignedSmallInteger('correct_count')->nullable();
            $table->unsignedSmallInteger('total_questions');
            $table->boolean('timed_out')->default(false);
            $table->timestamps();
            $table->unique(['assessment_id', 'user_id', 'sequence'], 'assessment_attempt_sequence_unique');
            $table->index(['submitted_at', 'expires_at']);
        });

        Schema::create('assessment_answers', function (Blueprint $table) {
            $table->foreignId('assessment_attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->restrictOnDelete();
            $table->json('selections');
            $table->primary(['assessment_attempt_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_answers');
        Schema::dropIfExists('assessment_attempts');
        Schema::dropIfExists('assessment_participants');
        Schema::dropIfExists('assessment_course');
        Schema::dropIfExists('assessment_batch');
        Schema::dropIfExists('assessment_question');
        Schema::dropIfExists('assessments');
        Schema::dropIfExists('questions');
    }
};
