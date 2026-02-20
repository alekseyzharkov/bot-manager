<?php

namespace App\Networks\Vkontakte\Managers\ServiceTypes;

class VkontakteGroupSubscribers extends VkontakteServiceTypeManager
{
    protected function shouldSubscribeGroup(): bool
    {
        return true;
    }
}
