<?php

namespace App\Networks\Twitter\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Twitter\Models\TwitterChannel;

class TwitterChannelManager extends TwitterManager implements PromotableManagerContract
{
    public function getPromotable(string $url): TwitterChannel
    {
        return $this->setUrl($url)->twitterChannel();
    }
}
