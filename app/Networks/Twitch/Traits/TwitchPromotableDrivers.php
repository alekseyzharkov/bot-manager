<?php

namespace App\Networks\Twitch\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Twitch\Managers\Promotables\TwitchChannelManager;

trait TwitchPromotableDrivers
{
    protected function createTwitchChannelDriver(): PromotableManagerContract
    {
        return app(TwitchChannelManager::class);
    }
}
