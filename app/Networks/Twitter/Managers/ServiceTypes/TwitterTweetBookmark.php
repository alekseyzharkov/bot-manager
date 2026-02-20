<?php

namespace App\Networks\Twitter\Managers\ServiceTypes;

class TwitterTweetBookmark extends TwitterServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 10;

    protected function shouldBookmark(): bool
    {
        return true;
    }
}
