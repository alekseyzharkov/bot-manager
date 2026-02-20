<?php

namespace App\Networks\Yappy\Managers\ServiceTypes;

class YappyLikes extends YappyVideoServiceTypeManager
{
    protected function shouldLike(): bool
    {
        return true;
    }
}
