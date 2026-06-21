<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlaceRequest;
use App\Http\Resources\PlaceListResource;
use App\Http\Resources\PlaceResource;
use App\Models\Place;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class PlaceController extends Controller
{
    /**
     * Display a listing of places with pagination.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Place::query()
            ->avgRating()
            ->withCount(['reviews as approved_reviews_count' => function ($q) {
                $q->where('status', 'approved');
            }]);

        // Filter by place_type if provided
        if ($request->has('place_type')) {
            $query->where('place_type', $request->place_type);
        }

        // Filter by category (accessibility criteria type)
        if ($request->has('category')) {
            $categories = is_array($request->category) ? $request->category : [$request->category];
            
            $query->whereHas('reviews', function ($q) use ($categories) {
                $q->where('status', 'approved')
                    ->whereHas('criteria', function ($criteriaQuery) use ($categories) {
                        $criteriaQuery->whereIn('type', $categories)
                            ->where('is_present', true);
                    });
            });
        }

        // Sorting
        $sort = $request->input('sort', 'created_at_desc');
        
        switch ($sort) {
            case 'rating_desc':
                $query->orderByRaw('reviews_avg_rating DESC NULLS LAST');
                break;
            case 'rating_asc':
                $query->orderByRaw('reviews_avg_rating ASC NULLS LAST');
                break;
            case 'created_at_desc':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $places = $query->paginate(15);

        return PlaceListResource::collection($places);
    }

    /**
     * Store a newly created place in storage.
     */
    public function store(StorePlaceRequest $request): JsonResponse
    {
        $validated = $request->validated();

        // Create location field for PostgreSQL
        if (config('database.default') === 'pgsql') {
            $validated['location'] = DB::raw(
                "ST_SetSRID(ST_MakePoint({$validated['longitude']}, {$validated['latitude']}), 4326)::geography"
            );
        }

        $place = Place::create($validated);

        // Reload to get computed fields
        $place = Place::avgRating()
            ->withCount(['reviews as approved_reviews_count' => function ($q) {
                $q->where('status', 'approved');
            }])
            ->find($place->id);

        return response()->json([
            'message' => 'Local criado com sucesso.',
            'place' => new PlaceListResource($place),
        ], 201);
    }

    /**
     * Display the specified place.
     */
    public function show(string $id): JsonResponse
    {
        $place = Place::with(['images', 'reviews.user', 'reviews.images', 'reviews.criteria'])
            ->avgRating()
            ->withCount(['reviews as approved_reviews_count' => function ($q) {
                $q->where('status', 'approved');
            }])
            ->findOrFail($id);

        return response()->json([
            'place' => new PlaceResource($place),
        ]);
    }
}
