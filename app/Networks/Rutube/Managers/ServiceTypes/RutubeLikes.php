<?php

namespace App\Networks\Rutube\Managers\ServiceTypes;

class RutubeLikes extends RutubeServiceTypeManager
{
    protected function shouldLike(): bool
    {
        return true;
    }
}
