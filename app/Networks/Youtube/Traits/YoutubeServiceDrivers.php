<?php

namespace App\Networks\Youtube\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Youtube\Managers\ServiceTypes\YoutubeComments;
use App\Networks\Youtube\Managers\ServiceTypes\YoutubeCtr;
use App\Networks\Youtube\Managers\ServiceTypes\YoutubeLikes;
use App\Networks\Youtube\Managers\ServiceTypes\YoutubeOrganicSubscribers;
use App\Networks\Youtube\Managers\ServiceTypes\YoutubePositiveComments;
use App\Networks\Youtube\Managers\ServiceTypes\YoutubeSubscribers;
use App\Networks\Youtube\Managers\ServiceTypes\YoutubeViews;

trait YoutubeServiceDrivers
{
    protected function createYoutubePositiveCommentsDriver(): ServiceTypeContract
    {
        return app(YoutubePositiveComments::class);
    }

    protected function createYoutubeCtrDriver(): ServiceTypeContract
    {
        return app(YoutubeCtr::class);
    }

    protected function createYoutubeSubscribersDriver(): ServiceTypeContract
    {
        return app(YoutubeSubscribers::class);
    }

    protected function createYoutubeLikesDriver(): ServiceTypeContract
    {
        return app(YoutubeLikes::class);
    }

    protected function createYoutubeViewsDriver(): ServiceTypeContract
    {
        return app(YoutubeViews::class);
    }

    protected function createYoutubeCommentsDriver(): ServiceTypeContract
    {
        return app(YoutubeComments::class);
    }

    protected function createYoutubeOrganicSubscribersDriver(): ServiceTypeContract
    {
        return app(YoutubeOrganicSubscribers::class);
    }
}
