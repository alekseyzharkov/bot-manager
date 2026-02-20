<?php

namespace App\Networks\Kick\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Kick\Managers\ServiceTypes\KickChannelChannelWatchers;
use App\Networks\Kick\Managers\ServiceTypes\KickChannelComments;
use App\Networks\Kick\Managers\ServiceTypes\KickChannelMassLikes;
use App\Networks\Kick\Managers\ServiceTypes\KickChannelPositiveChannelComments;
use App\Networks\Kick\Managers\ServiceTypes\KickChannelSubscribers;
use App\Networks\Kick\Managers\ServiceTypes\KickClipLikes;

trait KickServiceDrivers
{
    protected function createKickSubscribersDriver(): ServiceTypeContract
    {
        return app(KickChannelSubscribers::class);
    }

    protected function createKickWatchersDriver(): ServiceTypeContract
    {
        return app(KickChannelChannelWatchers::class);
    }

    protected function createKickLikesDriver(): ServiceTypeContract
    {
        return app(KickClipLikes::class);
    }

    protected function createKickMassLikesDriver(): ServiceTypeContract
    {
        return app(KickChannelMassLikes::class);
    }

    protected function createKickCommentsDriver(): ServiceTypeContract
    {
        return app(KickChannelComments::class);
    }

    protected function createKickPositiveCommentsDriver(): ServiceTypeContract
    {
        return app(KickChannelPositiveChannelComments::class);
    }
}
