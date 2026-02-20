<?php

namespace App\Networks\Twitch\Managers\ServiceTypes;

class TwitchChannelSubscribers extends TwitchServiceTypeManager
{
    protected function shouldSubscribe(): bool
    {
        return true;
    }
}
