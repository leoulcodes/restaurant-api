<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Dishes\CreateDishAction;
use App\Actions\Dishes\UpdateDishAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\IndexDishRequest;
use App\Http\Requests\StoreDishRequest;
use App\Http\Requests\UpdateDishRequest;
use App\Http\Resources\DishResource;
use App\Models\Dish;
use App\Queries\ListDishesQuery;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class DishController extends Controller
{
    public function index(IndexDishRequest $request, ListDishesQuery $query): AnonymousResourceCollection
    {
        return DishResource::collection($query->execute($request));
    }

    public function store(StoreDishRequest $request, CreateDishAction $action): JsonResponse
    {
        Gate::authorize('create', [Dish::class, $request->integer('restaurant_id')]);
        $dish = $action->execute($request->validated());

        return ApiResponse::created(new DishResource($dish), route('v1.dishes.show', $dish));
    }

    public function show(Dish $dish): DishResource
    {
        return new DishResource($dish->load('restaurant'));
    }

    public function update(UpdateDishRequest $request, Dish $dish, UpdateDishAction $action): DishResource
    {
        Gate::authorize('update', $dish);
        $dish = $action->execute($dish, $request->validated());

        return new DishResource($dish);
    }

    public function destroy(Dish $dish): JsonResponse
    {
        Gate::authorize('delete', $dish);
        $dish->delete();

        return ApiResponse::deleted();
    }
}
