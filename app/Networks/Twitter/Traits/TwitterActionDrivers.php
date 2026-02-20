<?php

namespace App\Networks\Twitter\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Twitter\Managers\Actions\TwitterAccountRegistrationManager;
use App\Networks\Twitter\Managers\Actions\TwitterAccountWarmupActionManager;
use App\Networks\Twitter\Managers\Actions\TwitterActionManager;
use App\Networks\Twitter\Managers\Actions\TwitterChannelFollowersCheckManager;
use App\Networks\Twitter\Managers\Actions\TwitterTweetRetweetsCheckManager;

trait TwitterActionDrivers
{
    protected function createTwitterAccountRegistrationDriver(): ActionTypeContract
    {
        return app(TwitterAccountRegistrationManager::class);
    }

    protected function createTwitterAccountWarmupDriver(): ActionTypeContract
    {
        return app(TwitterAccountWarmupActionManager::class);
    }

    protected function createTwitterDriver(): ActionTypeContract
    {
        return app(TwitterActionManager::class);
    }

    protected function createTwitterChannelFollowersCheckDriver(): ActionTypeContract
    {
        return app(TwitterChannelFollowersCheckManager::class);
    }

    protected function createTwitterTweetRetweetsCheckDriver(): ActionTypeContract
    {
        return app(TwitterTweetRetweetsCheckManager::class);
    }
}
