<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            // Chaves estrangeiras com restrições
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('place_id')->constrained()->cascadeOnDelete();
            
            $table->tinyInteger('rating')->unsigned(); // 1 a 5
            $table->text('comment')->nullable();
            $table->enum('status', ['approved', 'pending', 'rejected'])->default('pending');
            $table->timestamps();
            
            // Índices para performance
            $table->index(['place_id', 'status']);
            $table->index('user_id');
        });

        // Tabela Pivô: review_criteria
        Schema::create('review_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained('reviews')->cascadeOnDelete();
            $table->foreignId('criteria_id')->constrained('accessibility_criteria')->cascadeOnDelete();
            $table->boolean('is_present')->default(false);
            $table->timestamps();
            
            // Garantir que um critério só seja avaliado uma vez por review
            $table->unique(['review_id', 'criteria_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_criteria');
        Schema::dropIfExists('reviews');
    }
};
