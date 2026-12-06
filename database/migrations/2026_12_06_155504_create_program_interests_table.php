<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_interests', function (Blueprint $table) {
            $table->id();
            $table->string('format', 30);
            $table->string('name');
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->timestamp('contacted_at')->nullable();
            $table->timestamps();
            $table->unique(['email', 'format']);
        });
        Schema::table('courses', function (Blueprint $table) {
            $table->string('study_format', 30)->nullable();
            $table->string('level', 100)->nullable();
        });
        Schema::table('batch_students', function (Blueprint $table) {
            $table->text('testimonial')->nullable();
            $table->timestamp('testimonial_published_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('batch_students', function (Blueprint $table) {
            $table->dropColumn(['testimonial', 'testimonial_published_at']);
        });
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['study_format', 'level']);
        });
        Schema::dropIfExists('program_interests');
    }
};
