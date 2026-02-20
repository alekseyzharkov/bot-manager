<?php

namespace App\Networks\Linkedin\Managers\ServiceTypes;

class LinkedinCompanyFollow extends LinkedinServiceTypeManager
{
    protected function shouldFollowCompany(): bool
    {
        return true;
    }
}
