<?php

namespace App\Actions\Orders;

use App\Exceptions\DomainConflictException;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class TransitionOrderStatusAction
{
    public function execute(Order $order, \App\Enum\OrderStatus $next): Order
    {
        return DB::transaction(function () use ($order, $next) {
            $locked = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();
            if (! $locked->status->canTransitionTo($next)) {
                throw new DomainConflictException(
                    'INVALID_STATUS_TRANSITION',
                    "Cannot transition order from {$locked->status->value} to {$next->value}.",
                );
            }

            $locked->update(['status' => $next]);

            return $locked;
        }, 3);
    }
}
