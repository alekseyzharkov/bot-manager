<?php

namespace App\Networks\Yappy\Managers\ServiceTypes;

class YappySubscribers extends YappyVideoServiceTypeManager
{
    protected function shouldSubscribe(): bool
    {
        return true;
    }
}
