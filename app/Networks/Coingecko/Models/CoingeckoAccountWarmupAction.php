<?php

namespace App\Networks\Coingecko\Models;

use App\Enums\ActionType;

class CoingeckoAccountWarmupAction extends CoingeckoAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::coingeckoAccountWarmup;
    }
}
