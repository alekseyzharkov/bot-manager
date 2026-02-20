<?php

namespace App\Jobs;

use App\Enums\OrderStatus;
use App\Managers\OrderManager;
use App\Models\Order;

class ResumePausedOrder extends Job
{
    public function __construct(private readonly Order $order)
    {
    }

    public function handle(): void
    {
        $this->order->refresh();

        if ($this->order->status == OrderStatus::onHold) {
            app(OrderManager::class)->setOrder($this->order)->unPause();
        }
    }
}
