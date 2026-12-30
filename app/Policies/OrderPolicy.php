<?php

namespace App\Policies;

use App\Enum\UserRole;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $this->canAccess($user, $order);
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $this->canAccess($user, $order);
    }

    private function canAccess(User $user, Order $order): bool
    {
        return $user->role === UserRole::Admin
            || $order->user_id === $user->id
            || ($user->role === UserRole::RestaurantOwner && $order->restaurant_id === $user->restaurant_id);
    }
}
