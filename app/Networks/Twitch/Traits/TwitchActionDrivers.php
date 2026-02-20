<?php

namespace App\Networks\Twitch\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Twitch\Managers\Actions\TwitchAccountRegistrationManager;
use App\Networks\Twitch\Managers\Actions\TwitchActionManager;
use App\Networks\Twitch\Managers\Actions\TwitchChannelFollowersCheckManager;
use App\Networks\Twitch\Managers\Actions\TwitchChannelStreamCheckManager;

trait TwitchActionDrivers
{
    protected function createTwitchAccountRegistrationDriver(): ActionTypeContract
    {
        return app(TwitchAccountRegistrationManager::class);
    }

    protected function createTwitchChannelFollowersCheckDriver(): ActionTypeContract
    {
        return app(TwitchChannelFollowersCheckManager::class);
    }

    protected function createTwitchChannelStreamCheckDriver(): ActionTypeContract
    {
        return app(TwitchChannelStreamCheckManager::class);
    }

    protected function createTwitchActionDriver(): ActionTypeContract
    {
        return app(TwitchActionManager::class);
    }
}
