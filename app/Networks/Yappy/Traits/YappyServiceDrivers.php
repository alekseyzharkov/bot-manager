<?php

namespace App\Networks\Yappy\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Yappy\Managers\ServiceTypes\YappyLikes;
use App\Networks\Yappy\Managers\ServiceTypes\YappySubscribers;
use App\Networks\Yappy\Managers\ServiceTypes\YappyViews;

trait YappyServiceDrivers
{
    protected function createYappySubscribersDriver(): ServiceTypeContract
    {
        return app(YappySubscribers::class);
    }

    protected function createYappyViewsDriver(): ServiceTypeContract
    {
        return app(YappyViews::class);
    }

    protected function createYappyLikesDriver(): ServiceTypeContract
    {
        return app(YappyLikes::class);
    }
}
