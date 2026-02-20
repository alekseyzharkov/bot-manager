<?php

namespace App\Networks\Youtube\Managers\ServiceTypes;

class YoutubeSubscribers extends YoutubeVideoServiceTypeManager
{
    protected const LIKE_CHANCE = 0.03;

    protected function shouldSubscribe(): bool
    {
        return true;
    }
}
