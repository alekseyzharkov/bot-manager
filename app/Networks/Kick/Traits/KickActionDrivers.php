<?php

namespace App\Networks\Kick\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Kick\Managers\Actions\KickAccountRegistrationManager;
use App\Networks\Kick\Managers\Actions\KickActionManager;
use App\Networks\Kick\Managers\Actions\KickChannelFollowersCheckManager;
use App\Networks\Kick\Managers\Actions\KickChannelStreamCheckManager;

trait KickActionDrivers
{
    protected function createKickActionDriver(): ActionTypeContract
    {
        return app(KickActionManager::class);
    }

    protected function createKickAccountRegistrationDriver(): ActionTypeContract
    {
        return app(KickAccountRegistrationManager::class);
    }

    protected function createKickChannelStreamCheckDriver(): ActionTypeContract
    {
        return app(KickChannelStreamCheckManager::class);
    }

    protected function createKickChannelFollowersCheckDriver(): ActionTypeContract
    {
        return app(KickChannelFollowersCheckManager::class);
    }
}
