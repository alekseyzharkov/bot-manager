<?php

namespace App\Jobs;

use App\Managers\OrdersManager;

class GenerateActionsForProcessingOrdersJob extends Job
{
    public function __construct()
    {
    }

    public function handle(): void
    {
        app(OrdersManager::class)->generateActionsForProcessingOrders();
    }
}
