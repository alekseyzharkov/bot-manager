<?php

namespace App\Networks\Twitter\Managers\ServiceTypes;

class TwitterTweetLike extends TwitterServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 10;

    protected function shouldLike(): bool
    {
        return true;
    }
}
