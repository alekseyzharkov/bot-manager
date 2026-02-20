<?php

namespace App\Networks\Coingecko\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Coingecko\Managers\Promotables\CoingeckoCurrencyManager;

trait CoingeckoPromotableDrivers
{
    protected function createCoingeckoCurrencyDriver(): PromotableManagerContract
    {
        return app(CoingeckoCurrencyManager::class);
    }
}
