<?php

namespace App\Networks\Twitter\Managers\ServiceTypes;

class TwitterTweetRetweet extends TwitterServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 10;

    protected function shouldRetweet(): bool
    {
        return true;
    }
}
