<?php

namespace App\Networks\Coingecko\Models;

use App\Enums\ActionType;

class CoingeckoAccountRegistrationAction extends CoingeckoAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::coingeckoAccountRegistration;
    }
}
