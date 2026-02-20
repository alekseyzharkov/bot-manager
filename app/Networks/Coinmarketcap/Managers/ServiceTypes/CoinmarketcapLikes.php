<?php

namespace App\Networks\Coinmarketcap\Managers\ServiceTypes;

class CoinmarketcapLikes extends CoinmarketcapServiceTypeManager
{
    protected function shouldLike(): bool
    {
        return true;
    }
}
