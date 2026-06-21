<?php

namespace App\Observers;

use App\Models\Place;
use Illuminate\Support\Facades\Storage;

class PlaceObserver
{
    /**
     * Handle the Place "deleting" event.
     * Delete all associated images physically before cascade deletion.
     */
    public function deleting(Place $place): void
    {
        foreach ($place->images as $image) {
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }
        }
    }
}
