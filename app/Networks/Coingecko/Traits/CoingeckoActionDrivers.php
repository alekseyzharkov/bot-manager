<?php

namespace App\Networks\Coingecko\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Coingecko\Managers\Actions\CoingeckoAccountRegistrationManager;
use App\Networks\Coingecko\Managers\Actions\CoingeckoAccountWarmupActionManager;
use App\Networks\Coingecko\Managers\Actions\CoingeckoActionManager;

trait CoingeckoActionDrivers
{
    protected function createCoingeckoAccountRegistrationDriver(): ActionTypeContract
    {
        return app(CoingeckoAccountRegistrationManager::class);
    }

    protected function createCoingeckoDriver(): ActionTypeContract
    {
        return app(CoingeckoActionManager::class);
    }

    protected function createCoingeckoAccountWarmupDriver(): ActionTypeContract
    {
        return app(CoingeckoAccountWarmupActionManager::class);
    }
}
