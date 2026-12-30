<?php

namespace App\Queries;

use App\Http\Requests\IndexDishRequest;
use App\Models\Dish;
use App\Support\ApiQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListDishesQuery
{
    public function execute(IndexDishRequest $request): LengthAwarePaginator
    {
        $query = Dish::query()
            ->with('restaurant:id,name,phone')
            ->filter($request->filters());

        ApiQuery::applySort($query, $request, ['id', 'name', 'price', 'created_at'], 'created_at');

        return $query->paginate(ApiQuery::perPage($request));
    }
}
