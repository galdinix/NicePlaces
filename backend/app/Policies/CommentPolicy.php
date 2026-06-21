<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    /**
     * Determine whether the user can delete the comment.
     */
    public function delete(?User $user, Comment $comment): bool
    {
        // Guest cannot delete
        if (!$user) {
            return false;
        }

        // Admin can delete any comment
        if ($user->is_admin) {
            return true;
        }

        // Author can delete their own comment
        return $comment->user_id === $user->id;
    }
}
