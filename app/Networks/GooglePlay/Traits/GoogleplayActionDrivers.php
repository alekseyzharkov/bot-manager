<?php

namespace App\Networks\GooglePlay\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\GooglePlay\Managers\Actions\GooglePlayManager;

trait GoogleplayActionDrivers
{
    protected function createGooglePlayDriver(): ActionTypeContract
    {
        return app(GooglePlayManager::class);
    }
}
