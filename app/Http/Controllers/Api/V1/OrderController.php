<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Orders\PlaceOrderAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\PlaceOrderRequest;
use App\Models\Order;
use App\Queries\ListOrdersQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    public function index(Request $request, ListOrdersQuery $query): JsonResponse
    {
        return response()->json($query->execute($request->user()));
    }

    public function store(PlaceOrderRequest $request, PlaceOrderAction $action): JsonResponse
    {
        $order = $action->execute($request->user(), $request->validated());

        return response()->json($order, 201);
    }

    public function show(Order $order): JsonResponse
    {
        Gate::authorize('view', $order);

        return response()->json($order->load(['items', 'restaurant']));
    }
}
