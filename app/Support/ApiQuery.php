<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ApiQuery
{
    public static function applySort(Builder $query, Request $request, array $allowed, string $default): Builder
    {
        $sort = $request->string('sort')->toString();
        $direction = strtolower($request->string('direction')->toString()) === 'asc' ? 'asc' : 'desc';

        if (! in_array($sort, $allowed, true)) {
            $sort = $default;
        }

        return $query->orderBy($sort, $direction);
    }

    public static function perPage(Request $request, int $default = 15, int $max = 100): int
    {
        $perPage = filter_var($request->integer('per_page', $default), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => $max],
        ]);

        return $perPage === false ? $default : $perPage;
    }
}
