<?php

namespace App\Networks\Vkontakte\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Vkontakte\Managers\Promotables\VkontaktePostManager;
use App\Networks\Vkontakte\Managers\Promotables\VkontakteProfileManager;

trait VkontaktePromotableDrivers
{
    protected function createVkontakteProfileDriver(): PromotableManagerContract
    {
        return app(VkontakteProfileManager::class);
    }

    protected function createVkontaktePostDriver(): PromotableManagerContract
    {
        return app(VkontaktePostManager::class);
    }
}
