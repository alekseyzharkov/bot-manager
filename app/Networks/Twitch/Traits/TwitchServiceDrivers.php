<?php

namespace App\Networks\Twitch\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Twitch\Managers\ServiceTypes\TwitchChannelComments;
use App\Networks\Twitch\Managers\ServiceTypes\TwitchChannelPositiveChannelComments;
use App\Networks\Twitch\Managers\ServiceTypes\TwitchChannelSubscribers;

trait TwitchServiceDrivers
{
    protected function createTwitchSubscribersDriver(): ServiceTypeContract
    {
        return app(TwitchChannelSubscribers::class);
    }

    protected function createTwitchCommentsDriver(): ServiceTypeContract
    {
        return app(TwitchChannelComments::class);
    }

    protected function createTwitchPositiveCommentsDriver(): ServiceTypeContract
    {
        return app(TwitchChannelPositiveChannelComments::class);
    }
}
