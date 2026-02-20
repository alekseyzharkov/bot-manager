<?php

namespace App\Networks\Twitter\Managers\ServiceTypes;

class TwitterChannelFollow extends TwitterServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 10;

    protected function shouldFollow(): bool
    {
        return true;
    }
}
