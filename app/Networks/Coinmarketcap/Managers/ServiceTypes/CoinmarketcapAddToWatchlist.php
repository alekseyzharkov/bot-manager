<?php

namespace App\Networks\Coinmarketcap\Managers\ServiceTypes;

class CoinmarketcapAddToWatchlist extends CoinmarketcapServiceTypeManager
{
    protected function shouldAddToWatchlist(): bool
    {
        return true;
    }
}
