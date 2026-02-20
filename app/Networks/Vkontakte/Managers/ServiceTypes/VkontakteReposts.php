<?php

namespace App\Networks\Vkontakte\Managers\ServiceTypes;

class VkontakteReposts extends VkontakteServiceTypeManager
{
    protected function shouldRepost(): bool
    {
        return true;
    }
}
