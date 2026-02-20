<?php

namespace App\Networks\Vkontakte\Managers\ServiceTypes;

class VkontakteLikes extends VkontakteServiceTypeManager
{
    protected function shouldLike(): bool
    {
        return true;
    }
}
