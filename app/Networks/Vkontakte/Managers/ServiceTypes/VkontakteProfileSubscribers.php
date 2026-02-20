<?php

namespace App\Networks\Vkontakte\Managers\ServiceTypes;

class VkontakteProfileSubscribers extends VkontakteServiceTypeManager
{
    protected function shouldSubscribeProfile(): bool
    {
        return true;
    }
}
