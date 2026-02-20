<?php

namespace App\Networks\Telegram\Jobs;

use App\Enums\OrderStatus;
use App\Jobs\Job;
use App\Managers\OrderManager;
use App\Models\Order;
use App\Networks\Telegram\Models\TelegramChannel;

class StartOnHoldTelegramBoostOrdersJob extends Job
{
    public function __construct()
    {
    }

    public function handle(): void
    {
        $order = Order::where('status', OrderStatus::onHold)
            ->whereHasMorph('promotable', [TelegramChannel::class])
            ->orderBy('id')
            ->first();

        if ($order) {
            app(OrderManager::class)->setOrder($order)->generateActions();
        }
    }
}
