<?php

namespace App\Networks\Coinmarketcap\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Coinmarketcap\Managers\Actions\CoinmarketcapAccountRegistrationManager;
use App\Networks\Coinmarketcap\Managers\Actions\CoinmarketcapAccountWarmupActionManager;
use App\Networks\Coinmarketcap\Managers\Actions\CoinmarketcapActionManager;

trait CoinmarketcapActionDrivers
{
    protected function createCoinmarketcapAccountRegistrationDriver(): ActionTypeContract
    {
        return app(CoinmarketcapAccountRegistrationManager::class);
    }

    protected function createCoinmarketcapDriver(): ActionTypeContract
    {
        return app(CoinmarketcapActionManager::class);
    }

    protected function createCoinmarketcapAccountWarmupDriver(): ActionTypeContract
    {
        return app(CoinmarketcapAccountWarmupActionManager::class);
    }
}
