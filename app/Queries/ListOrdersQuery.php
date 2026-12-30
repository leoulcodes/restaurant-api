<?php

namespace App\Queries;

use App\Models\Order;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListOrdersQuery
{
    public function execute(User $user): LengthAwarePaginator
    {
        return Order::query()
            ->with(['items', 'restaurant'])
            ->visibleTo($user)
            ->latest()
            ->paginate(15);
    }
}
