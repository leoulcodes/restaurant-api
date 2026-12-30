<?php

namespace App\Policies;

use App\Enum\UserRole;
use App\Models\Dish;
use App\Models\User;

class DishPolicy
{
    public function create(User $user, int $restaurantId): bool
    {
        return $user->role === UserRole::Admin
            || ($user->role === UserRole::RestaurantOwner && $user->restaurant_id === $restaurantId);
    }

    public function update(User $user, Dish $dish): bool
    {
        return $this->ownsRestaurant($user, $dish->restaurant_id);
    }

    public function delete(User $user, Dish $dish): bool
    {
        return $this->ownsRestaurant($user, $dish->restaurant_id);
    }

    private function ownsRestaurant(User $user, int $restaurantId): bool
    {
        return $user->role === UserRole::Admin
            || ($user->role === UserRole::RestaurantOwner && $user->restaurant_id === $restaurantId);
    }
}
