<?php

namespace App\Networks\Twitter\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Twitter\Managers\ServiceTypes\TwitterChannelFollow;
use App\Networks\Twitter\Managers\ServiceTypes\TwitterSpaceListen;
use App\Networks\Twitter\Managers\ServiceTypes\TwitterTweetBookmark;
use App\Networks\Twitter\Managers\ServiceTypes\TwitterTweetComment;
use App\Networks\Twitter\Managers\ServiceTypes\TwitterTweetLike;
use App\Networks\Twitter\Managers\ServiceTypes\TwitterTweetRetweet;

trait TwitterServiceDrivers
{
    protected function createTwitterFollowersDriver(): ServiceTypeContract
    {
        return app(TwitterChannelFollow::class);
    }

    protected function createTwitterRetweetsDriver(): ServiceTypeContract
    {
        return app(TwitterTweetRetweet::class);
    }

    protected function createTwitterLikesDriver(): ServiceTypeContract
    {
        return app(TwitterTweetLike::class);
    }

    protected function createTwitterBookmarksDriver(): ServiceTypeContract
    {
        return app(TwitterTweetBookmark::class);
    }

    protected function createTwitterCommentsDriver(): ServiceTypeContract
    {
        return app(TwitterTweetComment::class);
    }

    protected function createTwitterListeners15MinDriver(): ServiceTypeContract
    {
        return app(TwitterSpaceListen::class, ['shouldListenMinutes' => 15]);
    }

    protected function createTwitterListeners30MinDriver(): ServiceTypeContract
    {
        return app(TwitterSpaceListen::class, ['shouldListenMinutes' => 30]);
    }

    protected function createTwitterListeners60MinDriver(): ServiceTypeContract
    {
        return app(TwitterSpaceListen::class, ['shouldListenMinutes' => 60]);
    }
}
