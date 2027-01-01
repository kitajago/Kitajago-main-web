<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('course_materials', function (Blueprint $table) {
            $table->foreignId('course_id')->nullable()->after('id')->constrained('courses')->nullOnDelete();
            $table->foreignId('batch_id')->nullable()->change();
            $table->string('source', 16)->default('teacher')->after('type');
            $table->boolean('is_annotated')->default(false)->after('source');
        });

        Schema::table('assessments', function (Blueprint $table) {
            $table->foreignId('course_session_id')->nullable()->after('reviewed_by')->constrained('course_sessions')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('course_session_id');
        });

        Schema::table('course_materials', function (Blueprint $table) {
            $table->dropColumn(['source', 'is_annotated']);
            $table->dropConstrainedForeignId('course_id');
            $table->foreignId('batch_id')->nullable(false)->change();
        });
    }
};
