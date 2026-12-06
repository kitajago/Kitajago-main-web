<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('disabled_at')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('education')->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('guardian_phone')->nullable();
            $table->string('avatar_path')->nullable();
            $table->boolean('two_factor_enabled')->default(false);
            $table->timestamp('invited_at')->nullable();
            $table->timestamp('activated_at')->nullable();
        });
        Schema::table('batches', function (Blueprint $table) {
            $table->foreignId('operator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('group_url')->nullable();
            $table->unsignedBigInteger('price')->nullable();
        });
        Schema::table('batch_students', function (Blueprint $table) {
            $table->unsignedTinyInteger('final_score')->nullable();
        });
        Schema::create('portal_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_settings');
        Schema::table('batch_students', function (Blueprint $table) {
            $table->dropColumn('final_score');
        });
        Schema::table('batches', function (Blueprint $table) {
            $table->dropConstrainedForeignId('operator_id');
            $table->dropColumn(['group_url', 'price']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['disabled_at', 'birth_date', 'two_factor_enabled', 'education', 'guardian_name', 'guardian_phone', 'avatar_path', 'invited_at', 'activated_at']);
        });
    }
};
