<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    /**
     * Determine whether the user can delete the review.
     */
    public function delete(?User $user, Review $review): bool
    {
        // Guest cannot delete
        if (!$user) {
            return false;
        }

        // Admin can delete any review
        if ($user->is_admin) {
            return true;
        }

        // Author can delete their own review
        return $review->user_id === $user->id;
    }
}
