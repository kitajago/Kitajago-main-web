<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('kind', 10);
            $table->unsignedBigInteger('price')->nullable();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
        Schema::create('learning_product_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('learning_product_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('kind', 10);
            $table->string('file_path')->nullable();
            $table->text('body')->nullable();
            $table->timestamps();
        });
        Schema::create('learning_product_access', function (Blueprint $table) {
            $table->foreignId('learning_product_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('granted_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
            $table->primary(['learning_product_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_product_access');
        Schema::dropIfExists('learning_product_assets');
        Schema::dropIfExists('learning_products');
    }
};
