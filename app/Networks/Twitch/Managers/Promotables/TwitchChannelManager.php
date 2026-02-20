<?php

namespace App\Networks\Twitch\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Twitch\Models\TwitchChannel;

class TwitchChannelManager extends TwitchManager implements PromotableManagerContract
{
    public function getPromotable(string $url): TwitchChannel
    {
        return $this->setUrl($url)->twitchChannel();
    }
}
