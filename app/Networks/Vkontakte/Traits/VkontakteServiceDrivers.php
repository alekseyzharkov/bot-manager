<?php

namespace App\Networks\Vkontakte\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Vkontakte\Managers\ServiceTypes\VkontakteComments;
use App\Networks\Vkontakte\Managers\ServiceTypes\VkontakteGroupSubscribers;
use App\Networks\Vkontakte\Managers\ServiceTypes\VkontakteLikes;
use App\Networks\Vkontakte\Managers\ServiceTypes\VkontakteProfileSubscribers;
use App\Networks\Vkontakte\Managers\ServiceTypes\VkontakteReposts;

trait VkontakteServiceDrivers
{
    protected function createVkontakteProfileSubscribersDriver(): ServiceTypeContract
    {
        return app(VkontakteProfileSubscribers::class);
    }

    protected function createVkontakteGroupSubscribersDriver(): ServiceTypeContract
    {
        return app(VkontakteGroupSubscribers::class);
    }

    protected function createVkontakteLikesDriver(): ServiceTypeContract
    {
        return app(VkontakteLikes::class);
    }

    protected function createVkontakteCommentsDriver(): ServiceTypeContract
    {
        return app(VkontakteComments::class);
    }

    protected function createVkontakteRepostsDriver(): ServiceTypeContract
    {
        return app(VkontakteReposts::class);
    }
}
