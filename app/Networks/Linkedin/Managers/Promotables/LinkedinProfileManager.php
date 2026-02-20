<?php

namespace App\Networks\Linkedin\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Linkedin\Models\LinkedinProfile;

class LinkedinProfileManager extends LinkedinManager implements PromotableManagerContract
{
    public function getPromotable(string $url): LinkedinProfile
    {
        return $this->setUrl($url)->linkedinProfile();
    }
}
