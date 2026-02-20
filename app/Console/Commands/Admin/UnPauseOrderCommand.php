<?php

namespace App\Console\Commands\Admin;

use App\Managers\OrderManager;
use App\Models\Order;
use Illuminate\Console\Command;

class UnPauseOrderCommand extends Command
{
    protected $signature = 'orders-admin:unpause
                            {orderId : order ID}';

    protected $description = 'Unpause order by ID';

    public function handle(): void
    {
        $order = Order::findOrFail($this->argument('orderId'));

        app(OrderManager::class)->setOrder($order)->unPause();
    }
}
