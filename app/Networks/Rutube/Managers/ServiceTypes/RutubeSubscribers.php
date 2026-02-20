<?php

namespace App\Networks\Rutube\Managers\ServiceTypes;

class RutubeSubscribers extends RutubeServiceTypeManager
{
    protected function shouldSubscribe(): bool
    {
        return true;
    }
}
