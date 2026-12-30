<?php

namespace App\Providers;

use App\Models\Dish;
use App\Models\Order;
use App\Policies\DishPolicy;
use App\Policies\OrderPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Dish::class, DishPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
    }
}
