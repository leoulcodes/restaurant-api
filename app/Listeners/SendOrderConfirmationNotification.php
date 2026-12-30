<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Throwable;
use Illuminate\Support\Facades\Log;

class SendOrderConfirmationNotification implements ShouldQueue, ShouldQueueAfterCommit
{
    public int $tries = 3;
    public array $backoff = [10, 60];

    public function handle(OrderPlaced $event): void
    {
        Log::info('Order placed', ['order_id' => $event->order->id]);
    }

    public function failed(OrderPlaced $event, Throwable $exception): void
    {
        Log::error('Order confirmation failed', [
            'order_id' => $event->order->id,
            'exception' => $exception->getMessage(),
        ]);
    }
}
