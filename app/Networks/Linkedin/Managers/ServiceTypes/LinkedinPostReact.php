<?php

namespace App\Networks\Linkedin\Managers\ServiceTypes;

class LinkedinPostReact extends LinkedinServiceTypeManager
{
    protected function shouldReact(): bool
    {
        return true;
    }
}
