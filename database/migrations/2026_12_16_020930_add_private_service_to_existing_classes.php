<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('service_type', 24)->nullable()->index();
        });
        Schema::table('batches', function (Blueprint $table) {
            $table->unsignedInteger('batch_number')->nullable();
            $table->boolean('requires_attendance')->default(true);
            $table->unique(['course_id', 'batch_number']);
        });
        Schema::table('course_sessions', function (Blueprint $table) {
            $table->string('location')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('course_sessions', function (Blueprint $table) {
            $table->dropColumn('location');
        });
        Schema::table('batches', function (Blueprint $table) {
            $table->dropUnique(['course_id', 'batch_number']);
            $table->dropColumn(['batch_number', 'requires_attendance']);
        });
        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex(['service_type']);
            $table->dropColumn('service_type');
        });
    }
};
