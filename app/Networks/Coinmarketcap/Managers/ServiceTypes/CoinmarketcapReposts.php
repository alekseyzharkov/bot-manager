<?php

namespace App\Networks\Coinmarketcap\Managers\ServiceTypes;

class CoinmarketcapReposts extends CoinmarketcapServiceTypeManager
{
    protected function shouldRepost(): bool
    {
        return true;
    }
}
