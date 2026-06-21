<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->string('imageable_type'); // e.g. 'App\Models\Place' or 'App\Models\Review'
            $table->unsignedBigInteger('imageable_id');
            $table->string('path');           // caminho relativo no storage
            $table->string('url')->nullable(); // URL pública (opcional, gerada pelo accessor se null)
            $table->timestamps();

            // Índice composto para lookups polimórficos
            $table->index(['imageable_type', 'imageable_id'], 'images_imageable_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
