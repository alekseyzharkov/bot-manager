<?php

namespace App\Networks\Kick\Managers\ServiceTypes;

class KickChannelSubscribers extends KickServiceTypeManager
{
    protected function shouldSubscribe(): bool
    {
        return true;
    }
}
