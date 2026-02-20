<?php

namespace App\Networks\Linkedin\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Linkedin\Models\LinkedinPost;

class LinkedinPostManager extends LinkedinManager implements PromotableManagerContract
{
    public function getPromotable(string $url): LinkedinPost
    {
        return $this->setUrl($url)->linkedinPost();
    }
}
