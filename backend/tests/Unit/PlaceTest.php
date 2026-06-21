<?php

namespace Tests\Unit;

use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlaceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa que avgRating retorna a média correta quando há N avaliações aprovadas.
     */
    public function test_avg_rating_calculates_correctly_with_approved_reviews(): void
    {
        $place = Place::factory()->create();
        $user = User::factory()->create();

        // Criar 3 avaliações aprovadas com ratings: 5, 4, 3 → média = 4.0
        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $user->id,
            'rating' => 5,
            'status' => 'approved',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 4,
            'status' => 'approved',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 3,
            'status' => 'approved',
        ]);

        // Criar uma avaliação pendente que NÃO deve ser incluída no cálculo
        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 1,
            'status' => 'pending',
        ]);

        $result = Place::avgRating()->find($place->id);

        // Média de 5, 4, 3 = 12/3 = 4.0
        $this->assertEqualsWithDelta(4.0, $result->reviews_avg_rating, 0.01);
    }

    /**
     * Testa que avgRating retorna null quando não há avaliações aprovadas (N=0).
     */
    public function test_avg_rating_returns_null_when_no_approved_reviews(): void
    {
        $place = Place::factory()->create();
        $user = User::factory()->create();

        // Criar apenas avaliações pendentes e rejeitadas
        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $user->id,
            'rating' => 5,
            'status' => 'pending',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => User::factory()->create()->id,
            'rating' => 3,
            'status' => 'rejected',
        ]);

        $result = Place::avgRating()->find($place->id);

        // Sem avaliações aprovadas, deve retornar null
        $this->assertNull($result->reviews_avg_rating);
    }

    /**
     * Testa que avgRating retorna null quando o local não possui avaliações.
     */
    public function test_avg_rating_returns_null_when_place_has_no_reviews(): void
    {
        $place = Place::factory()->create();

        $result = Place::avgRating()->find($place->id);

        // Sem avaliações, deve retornar null
        $this->assertNull($result->reviews_avg_rating);
    }

    /**
     * Testa que o relacionamento images funciona corretamente (polimórfico).
     */
    public function test_place_has_many_images_polymorphic_relationship(): void
    {
        $place = Place::factory()->create();

        // Criar imagens polimórficas para o local
        $place->images()->create([
            'path' => 'places/image1.jpg',
            'url' => 'http://example.com/places/image1.jpg',
        ]);

        $place->images()->create([
            'path' => 'places/image2.jpg',
            'url' => 'http://example.com/places/image2.jpg',
        ]);

        $this->assertCount(2, $place->images);
        $this->assertEquals('places/image1.jpg', $place->images[0]->path);
    }

    /**
     * Testa que o relacionamento reviews funciona corretamente.
     */
    public function test_place_has_many_reviews_relationship(): void
    {
        $place = Place::factory()->create();
        $user = User::factory()->create();

        Review::factory()->count(3)->create([
            'place_id' => $place->id,
            'user_id' => $user->id,
        ]);

        $this->assertCount(3, $place->reviews);
    }
}
