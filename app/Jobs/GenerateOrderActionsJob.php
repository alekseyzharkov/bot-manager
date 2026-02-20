<?php

namespace App\Jobs;

use App\Managers\OrderManager;
use App\Models\Order;

class GenerateOrderActionsJob extends Job
{
    public $queue = 'generator';

    public function __construct(private readonly Order $order)
    {
    }

    public function handle(): void
    {
        app(OrderManager::class)->setOrder($this->order)->generateActions();
    }
}
