<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Queries\ListRestaurantsQuery;
use Illuminate\Http\JsonResponse;

class RestaurantController extends Controller
{
    public function index(ListRestaurantsQuery $query): JsonResponse
    {
        return response()->json($query->execute());
    }

    public function show(Restaurant $restaurant): JsonResponse
    {
        return response()->json($restaurant->load('dishes'));
    }

    public function store(): JsonResponse
    {
        abort(403);
    }

    public function update(): JsonResponse
    {
        abort(403);
    }

    public function destroy(): JsonResponse
    {
        abort(403);
    }
}
