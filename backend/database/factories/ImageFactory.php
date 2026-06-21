<?php

namespace Database\Factories;

use App\Models\Image;
use App\Models\Place;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Image>
 */
class ImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * Defaults to a Place morphable. Use forPlace() or forReview() states
     * to associate with a specific parent, or set imageable_type/imageable_id
     * manually when calling the factory.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $uuid = Str::uuid()->toString();
        $path = "images/places/fake-{$uuid}.jpg";
        $url  = "http://localhost/storage/{$path}";

        return [
            'imageable_type' => 'App\\Models\\Place',
            'imageable_id'   => Place::factory(),
            'path'           => $path,
            'url'            => $url,
        ];
    }

    /**
     * State: image belonging to a Place.
     */
    public function forPlace(Place $place): static
    {
        $uuid = Str::uuid()->toString();
        $path = "images/places/fake-{$uuid}.jpg";

        return $this->state(fn (array $attributes) => [
            'imageable_type' => 'App\\Models\\Place',
            'imageable_id'   => $place->id,
            'path'           => $path,
            'url'            => "http://localhost/storage/{$path}",
        ]);
    }

    /**
     * State: image belonging to a Review.
     */
    public function forReview(\App\Models\Review $review): static
    {
        $uuid = Str::uuid()->toString();
        $path = "images/reviews/fake-{$uuid}.jpg";

        return $this->state(fn (array $attributes) => [
            'imageable_type' => 'App\\Models\\Review',
            'imageable_id'   => $review->id,
            'path'           => $path,
            'url'            => "http://localhost/storage/{$path}",
        ]);
    }
}
