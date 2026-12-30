<?php

namespace App\Actions\Orders;

use App\Enum\OrderStatus;
use App\Events\OrderPlaced;
use App\Exceptions\DomainConflictException;
use App\Models\Dish;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PlaceOrderAction
{
    public function execute(User $user, array $data): Order
    {
        $dishIds = collect($data['items'])->pluck('dish_id')->unique()->values()->all();

        $order = DB::transaction(function () use ($user, $data, $dishIds) {
            $dishes = Dish::query()->whereKey($dishIds)->lockForUpdate()->get()->keyBy('id');

            if ($dishes->count() !== count(array_unique($dishIds))) {
                throw new DomainConflictException('DISH_NOT_FOUND', 'One or more dishes no longer exist.');
            }

            $mismatched = $dishes->contains(fn (Dish $dish) => $dish->restaurant_id !== (int) $data['restaurant_id']);
            if ($mismatched) {
                throw new DomainConflictException('RESTAURANT_MISMATCH', 'All dishes must belong to the selected restaurant.');
            }

            $total = 0;
            $order = Order::create([
                'user_id' => $user->id,
                'restaurant_id' => $data['restaurant_id'],
                'status' => OrderStatus::Placed,
                'delivery_area' => $data['delivery_area'],
                'total_amount' => 0,
            ]);

            foreach ($data['items'] as $item) {
                $dish = $dishes->get((int) $item['dish_id']);
                $quantity = (int) $item['quantity'];
                $lineTotal = (int) $dish->price * $quantity;
                $total += $lineTotal;

                $order->items()->create([
                    'dish_id' => $dish->id,
                    'quantity' => $quantity,
                    'unit_price' => $dish->price,
                    'line_total' => $lineTotal,
                ]);
            }

            $order->update(['total_amount' => $total]);

            return $order->load(['items', 'restaurant']);
        }, 3);

        DB::afterCommit(fn () => OrderPlaced::dispatch($order));

        return $order;
    }
}
