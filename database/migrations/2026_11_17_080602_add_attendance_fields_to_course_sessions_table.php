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
        Schema::table('course_sessions', function (Blueprint $table) {
            $table->string('attendance_status')->default('unfilled')->after('status');
            $table->timestamp('attendance_filled_at')->nullable()->after('attendance_status');
            $table->timestamp('attendance_locked_at')->nullable()->after('attendance_filled_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_sessions', function (Blueprint $table) {
            $table->dropColumn(['attendance_status', 'attendance_filled_at', 'attendance_locked_at']);
        });
    }
};
