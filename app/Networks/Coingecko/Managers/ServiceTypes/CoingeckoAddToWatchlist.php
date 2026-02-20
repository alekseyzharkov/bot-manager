<?php

namespace App\Networks\Coingecko\Managers\ServiceTypes;

class CoingeckoAddToWatchlist extends CoingeckoServiceTypeManager
{
    protected function shouldAddToWatchlist(): bool
    {
        return true;
    }
}
