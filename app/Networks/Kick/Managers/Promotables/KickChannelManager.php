<?php

namespace App\Networks\Kick\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Kick\Models\KickChannel;

class KickChannelManager extends KickManager implements PromotableManagerContract
{
    public function getPromotable(string $url): KickChannel
    {
        return $this->setUrl($url)->kickChannel();
    }
}
