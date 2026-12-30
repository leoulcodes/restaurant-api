<?php

namespace App\Actions\Dishes;

use App\Models\Dish;
use Illuminate\Support\Facades\DB;

class CreateDishAction
{
    public function execute(array $data): Dish
    {
        return DB::transaction(function () use ($data) {
            $dish = Dish::create($data);

            return $dish->load('restaurant');
        });
    }
}
