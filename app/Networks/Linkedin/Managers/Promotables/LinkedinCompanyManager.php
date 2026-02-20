<?php

namespace App\Networks\Linkedin\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Linkedin\Models\LinkedinCompany;

class LinkedinCompanyManager extends LinkedinManager implements PromotableManagerContract
{
    public function getPromotable(string $url): LinkedinCompany
    {
        return $this->setUrl($url)->linkedinCompany();
    }
}
