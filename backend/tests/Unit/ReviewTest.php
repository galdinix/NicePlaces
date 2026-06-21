<?php

namespace Tests\Unit;

use App\Models\AccessibilityCriterion;
use App\Models\Comment;
use App\Models\Image;
use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa que o scope approved() filtra corretamente apenas avaliações aprovadas.
     */
    public function test_approved_scope_filters_only_approved_reviews(): void
    {
        $place = Place::factory()->create();
        $user = User::factory()->create();

        // Criar avaliações com diferentes status
        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $user->id,
            'status' => 'approved',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $user->id,
            'status' => 'approved',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => User::factory()->create()->id,
            'status' => 'pending',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => User::factory()->create()->id,
            'status' => 'rejected',
        ]);

        $approvedReviews = Review::approved()->get();

        $this->assertCount(2, $approvedReviews);
        $this->assertTrue($approvedReviews->every(fn($review) => $review->status === 'approved'));
    }

    /**
     * Testa que o scope visibleFor retorna apenas reviews aprovadas para visitantes (usuário null).
     */
    public function test_visible_for_guest_returns_only_approved_reviews(): void
    {
        $place = Place::factory()->create();
        $user = User::factory()->create();

        // Criar avaliações com diferentes status
        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $user->id,
            'status' => 'approved',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $user->id,
            'status' => 'rejected',
        ]);

        $visibleReviews = Review::visibleFor(null)->get();

        $this->assertCount(1, $visibleReviews);
        $this->assertEquals('approved', $visibleReviews->first()->status);
    }

    /**
     * Testa que o scope visibleFor retorna approved + pending próprio para autor.
     */
    public function test_visible_for_author_returns_approved_and_own_pending(): void
    {
        $place = Place::factory()->create();
        $author = User::factory()->create();
        $otherUser = User::factory()->create();

        // Criar avaliações
        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $author->id,
            'status' => 'approved',
        ]);

        $ownPending = Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $author->id,
            'status' => 'pending',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $otherUser->id,
            'status' => 'pending', // Não deve aparecer
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $author->id,
            'status' => 'rejected', // Não deve aparecer
        ]);

        $visibleReviews = Review::visibleFor($author)->get();

        $this->assertCount(2, $visibleReviews);
        $this->assertTrue($visibleReviews->contains($ownPending));
    }

    /**
     * Testa que o scope visibleFor retorna approved + todas pending para admin.
     */
    public function test_visible_for_admin_returns_approved_and_all_pending(): void
    {
        $place = Place::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        // Criar avaliações
        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $user1->id,
            'status' => 'approved',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $user1->id,
            'status' => 'pending',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $user2->id,
            'status' => 'pending',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $user1->id,
            'status' => 'rejected', // Não deve aparecer
        ]);

        $visibleReviews = Review::visibleFor($admin)->get();

        // Admin vê 1 approved + 2 pending = 3 total
        $this->assertCount(3, $visibleReviews);
    }

    /**
     * Testa que rejected nunca aparece, nem para admin.
     */
    public function test_rejected_reviews_never_visible_even_for_admin(): void
    {
        $place = Place::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $user->id,
            'status' => 'rejected',
        ]);

        Review::factory()->create([
            'place_id' => $place->id,
            'user_id' => $admin->id,
            'status' => 'rejected',
        ]);

        $visibleReviews = Review::visibleFor($admin)->get();

        $this->assertCount(0, $visibleReviews);
    }

    /**
     * Testa que o relacionamento images funciona corretamente (polimórfico).
     */
    public function test_review_has_many_images_polymorphic_relationship(): void
    {
        $review = Review::factory()->create();

        $review->images()->create([
            'path' => 'reviews/image1.jpg',
            'url' => 'http://example.com/reviews/image1.jpg',
        ]);

        $review->images()->create([
            'path' => 'reviews/image2.jpg',
            'url' => 'http://example.com/reviews/image2.jpg',
        ]);

        $this->assertCount(2, $review->images);
        $this->assertEquals('reviews/image1.jpg', $review->images[0]->path);
    }

    /**
     * Testa que o relacionamento comments funciona corretamente.
     */
    public function test_review_has_many_comments_relationship(): void
    {
        $review = Review::factory()->create();
        $user = User::factory()->create();

        Comment::factory()->count(3)->create([
            'review_id' => $review->id,
            'user_id' => $user->id,
        ]);

        $this->assertCount(3, $review->comments);
    }

    /**
     * Testa que o relacionamento criteria (N:N) funciona corretamente.
     */
    public function test_review_belongs_to_many_criteria_relationship(): void
    {
        $review = Review::factory()->create();

        $criterion1 = AccessibilityCriterion::factory()->create();
        $criterion2 = AccessibilityCriterion::factory()->create();

        $review->criteria()->attach($criterion1->id, ['is_present' => true]);
        $review->criteria()->attach($criterion2->id, ['is_present' => false]);

        $this->assertCount(2, $review->criteria);
        // SQLite armazena boolean como 1/0, então verificamos com conversão
        $this->assertTrue((bool) $review->criteria->first()->pivot->is_present);
        $this->assertFalse((bool) $review->criteria->last()->pivot->is_present);
    }
}
