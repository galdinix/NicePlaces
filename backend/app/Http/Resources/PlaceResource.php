<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlaceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Get current authenticated user for review visibility filtering
        $user = $request->user();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'place_type' => $this->place_type,
            'latitude' => (float) $this->latitude,
            'longitude' => (float) $this->longitude,
            'avg_rating' => $this->reviews_avg_rating ? round((float) $this->reviews_avg_rating, 2) : null,
            'approved_reviews_count' => $this->approved_reviews_count ?? 0,
            'images' => ImageResource::collection($this->whenLoaded('images')),
            'criteria_present' => $this->whenLoaded('reviews', function () {
                // Get unique accessibility criteria from approved reviews
                $criteria = $this->reviews()
                    ->where('status', 'approved')
                    ->with('criteria')
                    ->get()
                    ->pluck('criteria')
                    ->flatten()
                    ->filter(fn($criterion) => $criterion->pivot->is_present)
                    ->unique('id')
                    ->values();
                
                return $criteria->map(fn($criterion) => [
                    'id' => $criterion->id,
                    'name' => $criterion->name,
                    'type' => $criterion->type,
                ]);
            }),
            'reviews' => $this->whenLoaded('reviews', function () use ($user) {
                // Filter reviews by visibility rules
                return ReviewResource::collection(
                    $this->reviews->filter(function ($review) use ($user) {
                        if ($review->status === 'approved') {
                            return true;
                        }
                        if ($review->status === 'pending' && $user) {
                            if ($user->is_admin || $review->user_id === $user->id) {
                                return true;
                            }
                        }
                        return false;
                    })->values()
                );
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
