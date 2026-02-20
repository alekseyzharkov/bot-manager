<?php

namespace App\Networks\Coinmarketcap\Managers\ServiceTypes;

class CoinmarketcapFollowers extends CoinmarketcapServiceTypeManager
{
    protected function shouldFollow(): bool
    {
        return true;
    }
}
