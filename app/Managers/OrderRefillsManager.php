<?php

namespace App\Managers;

use App\Enums\OrderRefillStatus;
use App\Models\Order;
use App\Models\OrderRefill;

class OrderRefillsManager
{
    public function refillsCancel(Order $order): void
    {
        $order->refills()->update([
            'status' => OrderRefillStatus::canceled,
        ]);
    }

    public function incrementQuantity(OrderRefill $orderRefill): void
    {
        ++$orderRefill->quantity;
        $orderRefill->save();
    }
}
