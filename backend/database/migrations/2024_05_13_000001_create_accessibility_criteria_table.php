<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accessibility_criteria', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // ex: Rampa de Acesso, Cardápio em Braille
            $table->enum('type', ['fisica', 'visual', 'auditiva', 'intelectual']);
            $table->timestamps();
            
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accessibility_criteria');
    }
};
