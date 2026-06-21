<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ],
            'place_id' => $this->place_id,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'status' => $this->status,
            'images' => ImageResource::collection($this->whenLoaded('images')),
            'criteria' => $this->whenLoaded('criteria', function () {
                return $this->criteria->map(fn($criterion) => [
                    'id' => $criterion->id,
                    'name' => $criterion->name,
                    'type' => $criterion->type,
                    'is_present' => (bool) $criterion->pivot->is_present,
                ]);
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
