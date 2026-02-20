<?php

namespace App\Networks\Yappy\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Yappy\Managers\Actions\YappyActionManager;

trait YappyActionDrivers
{
    protected function createYappyActionDriver(): ActionTypeContract
    {
        return app(YappyActionManager::class);
    }
}
