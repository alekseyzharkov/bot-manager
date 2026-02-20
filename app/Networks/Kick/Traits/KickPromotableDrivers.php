<?php

namespace App\Networks\Kick\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Kick\Managers\Promotables\KickChannelManager;
use App\Networks\Kick\Managers\Promotables\KickClipManager;

trait KickPromotableDrivers
{
    protected function createKickChannelDriver(): PromotableManagerContract
    {
        return app(KickChannelManager::class);
    }

    protected function createKickClipDriver(): PromotableManagerContract
    {
        return app(KickClipManager::class);
    }
}
