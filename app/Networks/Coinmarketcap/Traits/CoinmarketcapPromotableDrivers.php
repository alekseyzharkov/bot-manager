<?php

namespace App\Networks\Coinmarketcap\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Coinmarketcap\Managers\Promotables\CoinmarketcapCurrencyManager;
use App\Networks\Coinmarketcap\Managers\Promotables\CoinmarketcapPostManager;
use App\Networks\Coinmarketcap\Managers\Promotables\CoinmarketcapProfileManager;

trait CoinmarketcapPromotableDrivers
{
    protected function createCoinmarketcapCurrencyDriver(): PromotableManagerContract
    {
        return app(CoinmarketcapCurrencyManager::class);
    }

    protected function createCoinmarketcapPostDriver(): PromotableManagerContract
    {
        return app(CoinmarketcapPostManager::class);
    }

    protected function createCoinmarketcapProfileDriver(): PromotableManagerContract
    {
        return app(CoinmarketcapProfileManager::class);
    }
}
