<?php

namespace Database\Factories;

use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'  => User::factory(),
            'place_id' => Place::factory(),
            'rating'   => fake()->numberBetween(1, 5),
            'comment'  => fake()->optional(0.7)->sentence(fake()->numberBetween(5, 20)),
            'status'   => 'pending',
        ];
    }

    /**
     * State: review já aprovada pela moderação.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
        ]);
    }

    /**
     * State: review rejeitada pela moderação.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }
}
