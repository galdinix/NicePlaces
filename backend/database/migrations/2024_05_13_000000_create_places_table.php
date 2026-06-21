<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            
            // Coluna de Geografia via PostGIS (ponto) - Apenas para PostgreSQL
            if (config('database.default') === 'pgsql') {
                $table->geography('location', subtype: 'point', srid: 4326);
            } else {
                // Para SQLite (testes), criar coluna text nullable
                $table->text('location')->nullable();
            }
            
            $table->string('place_type'); // ex: restaurante, museu, parque
            $table->timestamps();
            
            // Índice comum para filtros rápidos por tipo
            $table->index('place_type');
        });

        // Índice geoespacial GIST apenas para PostgreSQL
        if (config('database.default') === 'pgsql') {
            DB::statement('CREATE INDEX places_location_gist ON places USING gist(location)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
