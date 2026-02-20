<?php

namespace App\Networks\Coingecko\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Coingecko\Managers\ServiceTypes\CoingeckoAddToWatchlist;

trait CoingeckoServiceDrivers
{
    protected function createCoingeckoAddToWatchlistDriver(): ServiceTypeContract
    {
        return app(CoingeckoAddToWatchlist::class);
    }
}
