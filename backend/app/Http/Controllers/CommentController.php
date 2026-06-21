<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Place;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CommentController extends Controller
{
    /**
     * Display a listing of comments for a place (from approved reviews).
     */
    public function index(string $placeId): AnonymousResourceCollection
    {
        $place = Place::findOrFail($placeId);

        $comments = Comment::whereHas('review', function ($query) use ($place) {
            $query->where('place_id', $place->id)
                ->where('status', 'approved');
        })
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return CommentResource::collection($comments);
    }

    /**
     * Store a newly created comment in storage.
     */
    public function store(StoreCommentRequest $request, string $reviewId): JsonResponse
    {
        $review = Review::findOrFail($reviewId);

        // Check if review is approved
        if ($review->status !== 'approved') {
            return response()->json([
                'message' => 'Não é possível comentar em uma avaliação não aprovada.',
            ], 404);
        }

        $validated = $request->validated();

        $comment = Comment::create([
            'user_id' => $request->user()->id,
            'review_id' => $review->id,
            'body' => $validated['body'],
        ]);

        $comment->load('user');

        return response()->json([
            'message' => 'Comentário criado com sucesso.',
            'comment' => new CommentResource($comment),
        ], 201);
    }

    /**
     * Remove the specified comment from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $comment = Comment::findOrFail($id);

        // Authorization handled by CommentPolicy
        $this->authorize('delete', $comment);

        $comment->delete();

        return response()->json([
            'message' => 'Comentário excluído com sucesso.',
        ]);
    }
}
