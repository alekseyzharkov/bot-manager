<?php

namespace App\Networks\Twitch\Jobs;

use App\Enums\OrderStatus;
use App\Jobs\Job;
use App\Managers\OrderManager;
use App\Models\Order;
use App\Networks\Twitch\Managers\Actions\TwitchChannelStreamCheckManager;

class PauseTwitchCommentsOrderJob extends Job
{
    public $queue = 'default';

    public function __construct(private readonly Order $order)
    {
    }

    public function handle(): void
    {
        $order = $this->order->refresh();

        if ($order->status == OrderStatus::inProcess) {
            app(OrderManager::class)->setOrder($order)->pauseWithStatus(OrderStatus::onHold);
            app(TwitchChannelStreamCheckManager::class)->createCheck($order->promotable);
        }
    }
}
