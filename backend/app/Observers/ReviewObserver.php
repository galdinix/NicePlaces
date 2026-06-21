<?php

namespace App\Observers;

use App\Models\Review;
use Illuminate\Support\Facades\Storage;

class ReviewObserver
{
    /**
     * Handle the Review "deleting" event.
     * Delete all associated images physically before cascade deletion.
     */
    public function deleting(Review $review): void
    {
        foreach ($review->images as $image) {
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }
        }
    }
}
