<?php

namespace App\Networks\Yappy\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Yappy\Models\YappyProfile;

class YappyProfileManager extends YappyManager implements PromotableManagerContract
{
    public function getPromotable(string $url): YappyProfile
    {
        return $this->setUrl($url)->yappyProfile();
    }
}
