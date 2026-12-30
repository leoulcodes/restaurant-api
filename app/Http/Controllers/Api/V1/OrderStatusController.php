<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Orders\TransitionOrderStatusAction;
use App\Enum\OrderStatus;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrderStatusController extends Controller
{
    public function __invoke(Request $request, Order $order, TransitionOrderStatusAction $action): JsonResponse
    {
        Gate::authorize('updateStatus', $order);
        $status = OrderStatus::from($request->string('status')->toString());
        $order = $action->execute($order, $status);

        return response()->json($order);
    }
}
