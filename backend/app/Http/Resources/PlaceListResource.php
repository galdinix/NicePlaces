<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlaceListResource extends JsonResource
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
            'name' => $this->name,
            'address' => $this->address,
            'place_type' => $this->place_type,
            'latitude' => (float) $this->latitude,
            'longitude' => (float) $this->longitude,
            'avg_rating' => $this->reviews_avg_rating ? round((float) $this->reviews_avg_rating, 2) : null,
            'approved_reviews_count' => $this->approved_reviews_count ?? 0,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
