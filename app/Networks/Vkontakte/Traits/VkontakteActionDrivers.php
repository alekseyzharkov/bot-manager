<?php

namespace App\Networks\Vkontakte\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Vkontakte\Managers\Actions\VkontakteAccountAuthenticationManager;
use App\Networks\Vkontakte\Managers\Actions\VkontakteActionManager;

trait VkontakteActionDrivers
{
    protected function createVkontakteAccountAuthenticationDriver(): ActionTypeContract
    {
        return app(VkontakteAccountAuthenticationManager::class);
    }

    protected function createVkontakteDriver(): ActionTypeContract
    {
        return app(VkontakteActionManager::class);
    }
}
