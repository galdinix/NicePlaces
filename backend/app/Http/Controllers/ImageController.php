<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreImageRequest;
use App\Http\Resources\ImageResource;
use App\Models\Image;
use App\Models\Place;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    /**
     * Store a newly uploaded image for a place.
     */
    public function storeForPlace(StoreImageRequest $request, string $placeId): JsonResponse
    {
        $place = Place::findOrFail($placeId);

        // Check image limit (max 10 images per entity)
        if ($place->images()->count() >= 10) {
            return response()->json([
                'message' => 'O local já possui o número máximo de 10 imagens.',
            ], 422);
        }

        return $this->uploadImage($request, $place);
    }

    /**
     * Store a newly uploaded image for a review.
     */
    public function storeForReview(StoreImageRequest $request, string $reviewId): JsonResponse
    {
        $review = Review::findOrFail($reviewId);

        // Check image limit (max 10 images per entity)
        if ($review->images()->count() >= 10) {
            return response()->json([
                'message' => 'A avaliação já possui o número máximo de 10 imagens.',
            ], 422);
        }

        return $this->uploadImage($request, $review);
    }

    /**
     * Remove the specified image from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $image = Image::findOrFail($id);

        // Delete physical file
        if (Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        // Delete database record
        $image->delete();

        return response()->json([
            'message' => 'Imagem excluída com sucesso.',
        ]);
    }

    /**
     * Upload image helper method.
     */
    private function uploadImage(StoreImageRequest $request, $entity): JsonResponse
    {
        $file = $request->file('image');

        // Store file in public disk
        $path = $file->store('images', 'public');
        $url = Storage::disk('public')->url($path);

        // Create image record
        $image = $entity->images()->create([
            'path' => $path,
            'url' => $url,
        ]);

        return response()->json([
            'message' => 'Imagem enviada com sucesso.',
            'image' => new ImageResource($image),
        ], 201);
    }
}
