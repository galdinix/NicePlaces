<?php

namespace Database\Factories;

use App\Models\Place;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Place>
 */
class PlaceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Real Brazilian city coordinates
        $cities = [
            // São Paulo, SP
            ['lat' => -23.5505, 'lon' => -46.6333, 'city' => 'São Paulo', 'state' => 'SP'],
            // Curitiba, PR
            ['lat' => -25.4284, 'lon' => -49.2733, 'city' => 'Curitiba', 'state' => 'PR'],
            // Rio de Janeiro, RJ
            ['lat' => -22.9068, 'lon' => -43.1729, 'city' => 'Rio de Janeiro', 'state' => 'RJ'],
            // Belo Horizonte, MG
            ['lat' => -19.9191, 'lon' => -43.9386, 'city' => 'Belo Horizonte', 'state' => 'MG'],
            // Porto Alegre, RS
            ['lat' => -30.0346, 'lon' => -51.2177, 'city' => 'Porto Alegre', 'state' => 'RS'],
            // Florianópolis, SC
            ['lat' => -27.5954, 'lon' => -48.5480, 'city' => 'Florianópolis', 'state' => 'SC'],
            // Salvador, BA
            ['lat' => -12.9714, 'lon' => -38.5014, 'city' => 'Salvador', 'state' => 'BA'],
            // Recife, PE
            ['lat' => -8.0476,  'lon' => -34.8770, 'city' => 'Recife', 'state' => 'PE'],
        ];

        $placeTypes = ['restaurante', 'museu', 'parque', 'shopping', 'hospital'];

        $city = fake()->randomElement($cities);

        // Slight coordinate jitter so every factory record is unique within the city
        $latitude  = $city['lat'] + fake()->randomFloat(6, -0.05, 0.05);
        $longitude = $city['lon'] + fake()->randomFloat(6, -0.05, 0.05);

        $placeType = fake()->randomElement($placeTypes);

        $streetNames = [
            'Rua das Flores', 'Avenida Paulista', 'Rua XV de Novembro',
            'Rua da Liberdade', 'Avenida Brasil', 'Rua Sete de Setembro',
            'Rua das Palmeiras', 'Avenida Atlântica', 'Rua do Comércio',
        ];

        $address = fake()->randomElement($streetNames)
            . ', ' . fake()->numberBetween(1, 2000)
            . ' - ' . $city['city']
            . ', ' . $city['state'];

        $attributes = [
            'name'       => fake()->company() . ' ' . ucfirst($placeType),
            'address'    => $address,
            'latitude'   => $latitude,
            'longitude'  => $longitude,
            'place_type' => $placeType,
        ];

        // Only include PostGIS location field when using PostgreSQL
        if (config('database.default') === 'pgsql') {
            $attributes['location'] = \Illuminate\Support\Facades\DB::raw(
                "ST_SetSRID(ST_MakePoint({$longitude}, {$latitude}), 4326)::geography"
            );
        }

        return $attributes;
    }

    /**
     * Factory state for a specific place type.
     */
    public function ofType(string $placeType): static
    {
        return $this->state(fn (array $attributes) => [
            'place_type' => $placeType,
        ]);
    }
}
