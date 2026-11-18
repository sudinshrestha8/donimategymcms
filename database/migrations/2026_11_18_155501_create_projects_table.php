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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->string('slug')->unique();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->string('category')->index();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('period')->nullable();
            $table->json('summary')->nullable();
            $table->json('body')->nullable();
            $table->string('cover_image')->nullable();
            $table->decimal('amount', 14, 2)->nullable();
            $table->boolean('show_amount')->default(false);
            $table->boolean('is_featured')->default(false)->index();
            $table->string('status')->default('published')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
