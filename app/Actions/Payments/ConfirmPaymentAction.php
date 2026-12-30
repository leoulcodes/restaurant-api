<?php

namespace App\Actions\Payments;

use App\Events\PaymentConfirmed;
use App\Exceptions\DomainConflictException;
use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\DB;

class ConfirmPaymentAction
{
    public function execute(array $data): PaymentTransaction
    {
        return DB::transaction(function () use ($data) {
            $existing = PaymentTransaction::query()
                ->where('reference', $data['reference'])
                ->lockForUpdate()
                ->first();

            if ($existing?->status === 'paid') {
                return $existing;
            }

            $order = Order::query()->whereKey($data['order_id'])->lockForUpdate()->firstOrFail();
            if ((int) $data['amount'] !== (int) $order->total_amount) {
                throw new DomainConflictException('PAYMENT_AMOUNT_MISMATCH', 'Payment amount does not match the order total.');
            }

            $payment = $existing ?: new PaymentTransaction();
            $payment->fill([
                'order_id' => $order->id,
                'gateway' => 'telebirr',
                'reference' => $data['reference'],
                'amount' => $data['amount'],
                'status' => 'paid',
                'processed_at' => now(),
            ]);
            $payment->save();

            DB::afterCommit(fn () => PaymentConfirmed::dispatch($order));

            return $payment;
        }, 3);
    }
}
