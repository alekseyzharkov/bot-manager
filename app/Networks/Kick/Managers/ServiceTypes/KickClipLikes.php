<?php

namespace App\Networks\Kick\Managers\ServiceTypes;

class KickClipLikes extends KickServiceTypeManager
{
    protected function shouldSubscribe(): bool
    {
        return false;
    }

    protected function shouldLike(): bool
    {
        return true;
    }
}
