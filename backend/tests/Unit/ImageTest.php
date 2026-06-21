<?php

namespace Tests\Unit;

use App\Models\Image;
use App\Models\Place;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa que o accessor url retorna o valor armazenado quando presente.
     */
    public function test_url_accessor_returns_stored_value_when_present(): void
    {
        $image = Image::factory()->create([
            'path' => 'places/test.jpg',
            'url' => 'http://example.com/storage/places/test.jpg',
        ]);

        $this->assertEquals('http://example.com/storage/places/test.jpg', $image->url);
    }

    /**
     * Testa que o accessor url gera URL via Storage quando não armazenado.
     */
    public function test_url_accessor_generates_url_via_storage_when_null(): void
    {
        Storage::fake('public');

        // Criar imagem sem URL armazenada (forçar null no campo url)
        $image = new Image([
            'path' => 'places/test.jpg',
        ]);
        $image->imageable_type = Place::class;
        $image->imageable_id = 1;
        $image->save();

        // Recarregar para simular que o campo url está null no banco
        $image = $image->fresh();

        // O accessor deve gerar a URL via Storage
        $generatedUrl = Storage::disk('public')->url('places/test.jpg');
        
        $this->assertEquals($generatedUrl, $image->url);
    }

    /**
     * Testa que o relacionamento polimórfico imageable funciona para Place.
     */
    public function test_image_belongs_to_place_polymorphic_relationship(): void
    {
        $place = Place::factory()->create();

        $image = $place->images()->create([
            'path' => 'places/image.jpg',
            'url' => 'http://example.com/places/image.jpg',
        ]);

        $this->assertInstanceOf(Place::class, $image->imageable);
        $this->assertEquals($place->id, $image->imageable->id);
    }

    /**
     * Testa que o relacionamento polimórfico imageable funciona para Review.
     */
    public function test_image_belongs_to_review_polymorphic_relationship(): void
    {
        $review = Review::factory()->create();

        $image = $review->images()->create([
            'path' => 'reviews/image.jpg',
            'url' => 'http://example.com/reviews/image.jpg',
        ]);

        $this->assertInstanceOf(Review::class, $image->imageable);
        $this->assertEquals($review->id, $image->imageable->id);
    }

    /**
     * Testa que múltiplas imagens podem ser associadas à mesma entidade (Place).
     */
    public function test_multiple_images_can_belong_to_same_place(): void
    {
        $place = Place::factory()->create();

        $image1 = $place->images()->create([
            'path' => 'places/image1.jpg',
            'url' => 'http://example.com/places/image1.jpg',
        ]);

        $image2 = $place->images()->create([
            'path' => 'places/image2.jpg',
            'url' => 'http://example.com/places/image2.jpg',
        ]);

        $this->assertCount(2, $place->images);
        $this->assertEquals($place->id, $image1->imageable_id);
        $this->assertEquals($place->id, $image2->imageable_id);
    }

    /**
     * Testa que o tipo polimórfico é armazenado corretamente.
     */
    public function test_polymorphic_type_is_stored_correctly(): void
    {
        $place = Place::factory()->create();
        $review = Review::factory()->create();

        $placeImage = $place->images()->create([
            'path' => 'places/image.jpg',
            'url' => 'http://example.com/places/image.jpg',
        ]);

        $reviewImage = $review->images()->create([
            'path' => 'reviews/image.jpg',
            'url' => 'http://example.com/reviews/image.jpg',
        ]);

        $this->assertEquals(Place::class, $placeImage->imageable_type);
        $this->assertEquals(Review::class, $reviewImage->imageable_type);
    }
}
