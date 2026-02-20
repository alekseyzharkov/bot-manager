<?php

namespace App\Networks\Rutube\Managers\ServiceTypes;

class RutubeTops extends RutubeServiceTypeManager
{
    protected function shouldTop(): bool
    {
        return true;
    }
}
