<?php

namespace App\Console\Commands\Admin;

use App\Enums\OrderCancelReason;
use App\Http\Resources\Admin\OrderResource;
use App\Managers\OrderManager;
use App\Models\Order;
use Illuminate\Console\Command;

class CancelOrderCommand extends Command
{
    protected $signature = 'orders-admin:cancel
                            {orderId : order ID}
                            {reason : Reason (admin, wrong_data, bad_promotable)}';

    protected $description = 'Cancel order by ID with status';

    public function handle(): void
    {
        $order = Order::findOrFail($this->argument('orderId'));

        app(OrderManager::class)
            ->setOrder($order)
            ->cancel(OrderCancelReason::from($this->argument('reason')));

        dump(json_decode((new OrderResource($order->refresh()))->toJson()));
    }
}
