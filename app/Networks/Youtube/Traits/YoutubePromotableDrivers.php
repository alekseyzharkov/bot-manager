<?php

namespace App\Networks\Youtube\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Youtube\Managers\Promotables\YoutubeChannelManager;
use App\Networks\Youtube\Managers\Promotables\YoutubeVideoManager;

trait YoutubePromotableDrivers
{
    protected function createYoutubeChannelDriver(): PromotableManagerContract
    {
        return app(YoutubeChannelManager::class);
    }

    protected function createYoutubeVideoDriver(): PromotableManagerContract
    {
        return app(YoutubeVideoManager::class);
    }
}
