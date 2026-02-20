<?php

namespace App\Networks\Vkontakte\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Vkontakte\Models\VkontakteProfile;

class VkontakteProfileManager extends VkontakteManager implements PromotableManagerContract
{
    public function getPromotable(string $url): VkontakteProfile
    {
        return $this->setUrl($url)->vkontakteProfile();
    }
}
