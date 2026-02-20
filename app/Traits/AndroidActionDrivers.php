<?php

namespace App\Traits;

use App\Managers\AndroidAccountRegistrationManager;
use App\Managers\Contracts\ActionTypeContract;
use App\Networks\GooglePlay\Managers\Actions\AndroidApplicationInstallManager;

trait AndroidActionDrivers
{
    protected function createAndroidAccountAuthenticationDriver(): ActionTypeContract
    {
        return app(AndroidAccountRegistrationManager::class);
    }

    protected function createAndroidApplicationActionDriver(): ActionTypeContract
    {
        return app(AndroidApplicationInstallManager::class);
    }
}
