<?php

namespace App\Networks\Rutube\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Rutube\Managers\Promotables\RutubeChannelManager;
use App\Networks\Rutube\Managers\Promotables\RutubeVideoManager;

trait RutubePromotableDrivers
{
    protected function createRutubeChannelDriver(): PromotableManagerContract
    {
        return app(RutubeChannelManager::class);
    }

    protected function createRutubeVideoDriver(): PromotableManagerContract
    {
        return app(RutubeVideoManager::class);
    }
}
