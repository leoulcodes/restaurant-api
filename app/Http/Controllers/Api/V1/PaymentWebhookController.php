<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Payments\ConfirmPaymentAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __invoke(Request $request, ConfirmPaymentAction $action): JsonResponse
    {
        $data = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'reference' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:0'],
        ]);

        $payment = $action->execute($data);

        return response()->json([
            'id' => $payment->id,
            'reference' => $payment->reference,
            'status' => $payment->status,
        ]);
    }
}
