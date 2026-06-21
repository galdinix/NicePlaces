<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReviewResource;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ModerationController extends Controller
{
    /**
     * Display a listing of pending reviews.
     */
    public function pendingReviews(): AnonymousResourceCollection
    {
        $reviews = Review::where('status', 'pending')
            ->with(['user', 'place', 'images', 'criteria'])
            ->orderBy('created_at', 'desc')
            ->get();

        return ReviewResource::collection($reviews);
    }

    /**
     * Approve a review.
     */
    public function approve(string $id): JsonResponse
    {
        $review = Review::findOrFail($id);

        $review->update(['status' => 'approved']);
        $review->load(['user', 'place', 'images', 'criteria']);

        return response()->json([
            'message' => 'Avaliação aprovada com sucesso.',
            'review' => new ReviewResource($review),
        ]);
    }

    /**
     * Reject a review.
     */
    public function reject(string $id): JsonResponse
    {
        $review = Review::findOrFail($id);

        $review->update(['status' => 'rejected']);
        $review->load(['user', 'place', 'images', 'criteria']);

        return response()->json([
            'message' => 'Avaliação rejeitada com sucesso.',
            'review' => new ReviewResource($review),
        ]);
    }
}
