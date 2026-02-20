<?php

namespace App\Networks\Telegram\Models;

use App\Enums\ActionType;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;

class TelegramBotReferralsAction extends TelegramAccountAbstractAction
{
    use HasOrders;
    use HasPromotable;

    public $timestamps = false;

    public function getType(): ActionType
    {
        return ActionType::telegramBotRefer;
    }
}
