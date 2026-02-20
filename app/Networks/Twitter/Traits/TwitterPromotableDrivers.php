<?php

namespace App\Networks\Twitter\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Twitter\Managers\Promotables\TwitterChannelManager;
use App\Networks\Twitter\Managers\Promotables\TwitterSpaceManager;
use App\Networks\Twitter\Managers\Promotables\TwitterTweetManager;

trait TwitterPromotableDrivers
{
    protected function createTwitterChannelDriver(): PromotableManagerContract
    {
        return app(TwitterChannelManager::class);
    }

    protected function createTwitterTweetDriver(): PromotableManagerContract
    {
        return app(TwitterTweetManager::class);
    }

    protected function createTwitterSpaceDriver(): PromotableManagerContract
    {
        return app(TwitterSpaceManager::class);
    }
}
