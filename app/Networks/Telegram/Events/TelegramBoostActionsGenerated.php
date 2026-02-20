<?php

namespace App\Networks\Telegram\Events;

use App\Models\Order;
use Illuminate\Queue\SerializesModels;

class TelegramBoostActionsGenerated
{
    use SerializesModels;

    public function __construct(public Order $order)
    {
    }
}
