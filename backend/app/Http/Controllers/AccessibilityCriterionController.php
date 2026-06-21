<?php

namespace App\Http\Controllers;

use App\Http\Resources\AccessibilityCriterionResource;
use App\Models\AccessibilityCriterion;
use Illuminate\Http\JsonResponse;

class AccessibilityCriterionController extends Controller
{
    /**
     * Display a listing of all accessibility criteria grouped by type.
     */
    public function index(): JsonResponse
    {
        $criteria = AccessibilityCriterion::all();

        // Group by type
        $grouped = $criteria->groupBy('type')->map(function ($items) {
            return AccessibilityCriterionResource::collection($items);
        });

        return response()->json([
            'criteria' => $grouped,
        ]);
    }
}
