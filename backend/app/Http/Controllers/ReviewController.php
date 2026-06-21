<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Place;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReviewController extends Controller
{
    /**
     * Display a listing of reviews for a place.
     */
    public function index(Request $request, string $placeId): AnonymousResourceCollection
    {
        $place = Place::findOrFail($placeId);
        $user = $request->user();

        $query = $place->reviews()
            ->with(['user', 'images', 'criteria'])
            ->visibleFor($user)
            ->orderBy('created_at', 'desc');

        $reviews = $query->get();

        return ReviewResource::collection($reviews);
    }

    /**
     * Store a newly created review in storage.
     */
    public function store(StoreReviewRequest $request, string $placeId): JsonResponse
    {
        $place = Place::findOrFail($placeId);
        $user = $request->user();

        // Check if user already reviewed this place
        $existingReview = Review::where('user_id', $user->id)
            ->where('place_id', $place->id)
            ->first();

        if ($existingReview) {
            return response()->json([
                'message' => 'Você já avaliou este local.',
            ], 422);
        }

        $validated = $request->validated();

        // Create review with pending status
        $review = Review::create([
            'user_id' => $user->id,
            'place_id' => $place->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'status' => 'pending',
        ]);

        // Attach accessibility criteria
        foreach ($validated['criteria'] as $criterion) {
            $review->criteria()->attach($criterion['id'], [
                'is_present' => $criterion['is_present'],
            ]);
        }

        // Load relationships
        $review->load(['user', 'images', 'criteria']);

        return response()->json([
            'message' => 'Avaliação criada com sucesso. Aguardando moderação.',
            'review' => new ReviewResource($review),
        ], 201);
    }
}
