<?php

namespace App\Networks\Linkedin\Managers\ServiceTypes;

class LinkedinProfileFollow extends LinkedinServiceTypeManager
{
    protected function shouldFollowProfile(): bool
    {
        return true;
    }
}
