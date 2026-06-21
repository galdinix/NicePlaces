<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class PlaceSearchController extends Controller
{
    /**
     * Busca locais em um raio de 5km de uma coordenada.
     * Utiliza a extensão PostGIS para busca geoespacial eficiente.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function searchNearby(Request $request): JsonResponse
    {
        // Validate input
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'min:-90', 'max:90'],
            'longitude' => ['required', 'numeric', 'min:-180', 'max:180'],
            'radius' => ['nullable', 'numeric', 'min:1', 'max:50'], // km
        ]);

        $lat = $validated['latitude'];
        $lng = $validated['longitude'];
        $radiusKm = $validated['radius'] ?? 5; // Default 5km
        $radiusMeters = $radiusKm * 1000; // Convert to meters

        // Check if using PostgreSQL (PostGIS required)
        if (config('database.default') !== 'pgsql') {
            return response()->json([
                'message' => 'Busca geoespacial requer PostgreSQL com PostGIS.',
            ], 500);
        }

        // ST_DWithin uses GiST index from PostGIS for high performance
        $query = Place::query()
            ->select('places.*')
            ->selectRaw(
                'ST_Distance(location, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography) as distance',
                [$lng, $lat]
            )
            ->whereRaw(
                'ST_DWithin(location, ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography, ?)',
                [$lng, $lat, $radiusMeters]
            )
            ->orderBy('distance');

        // Add average rating and approved reviews count
        $query->avgRating()
            ->withCount(['reviews as approved_reviews_count' => function ($q) {
                $q->where('status', 'approved');
            }]);

        $places = $query->paginate(15);

        return response()->json([
            'data' => $places->items(),
            'meta' => [
                'current_page' => $places->currentPage(),
                'last_page' => $places->lastPage(),
                'per_page' => $places->perPage(),
                'total' => $places->total(),
            ]
        ]);
    }
}
