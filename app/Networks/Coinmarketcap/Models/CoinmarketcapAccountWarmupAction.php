<?php

namespace App\Networks\Coinmarketcap\Models;

use App\Enums\ActionType;

class CoinmarketcapAccountWarmupAction extends CoinmarketcapAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::coinmarketcapAccountWarmup;
    }
}
