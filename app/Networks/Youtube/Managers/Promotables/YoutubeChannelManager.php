<?php

namespace App\Networks\Youtube\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Youtube\Models\YoutubeChannel;

class YoutubeChannelManager extends YoutubeManager implements PromotableManagerContract
{
    public function getPromotable(string $url): YoutubeChannel
    {
        return $this->setUrl($url)->youtubeChannel();
    }
}
