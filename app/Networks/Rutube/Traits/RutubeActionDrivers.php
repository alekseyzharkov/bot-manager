<?php

namespace App\Networks\Rutube\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Rutube\Managers\Actions\RutubeAccountRegistrationManager;
use App\Networks\Rutube\Managers\Actions\RutubeActionManager;

trait RutubeActionDrivers
{
    protected function createRutubeAccountRegistrationDriver(): ActionTypeContract
    {
        return app(RutubeAccountRegistrationManager::class);
    }

    protected function createRutubeDriver(): ActionTypeContract
    {
        return app(RutubeActionManager::class);
    }
}
