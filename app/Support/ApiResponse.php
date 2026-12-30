<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiResponse
{
    public static function created(JsonResource $resource, string $location): JsonResponse
    {
        return $resource->response()->header('Location', $location)->setStatusCode(201);
    }

    public static function deleted(): JsonResponse
    {
        return response()->json(['message' => 'Deleted'], 204);
    }
}
