<?php

namespace App\Networks\Coinmarketcap\Models;

use App\Enums\ActionType;

class CoinmarketcapAccountRegistrationAction extends CoinmarketcapAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::coinmarketcapAccountRegistration;
    }
}
