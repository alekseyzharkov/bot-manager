<?php

namespace App\Networks\Linkedin\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Linkedin\Managers\Actions\LinkedinAccountRegistrationManager;
use App\Networks\Linkedin\Managers\Actions\LinkedinActionManager;

trait LinkedinActionDrivers
{
    protected function createLinkedinAccountRegistrationDriver(): ActionTypeContract
    {
        return app(LinkedinAccountRegistrationManager::class);
    }

    protected function createLinkedinDriver(): ActionTypeContract
    {
        return app(LinkedinActionManager::class);
    }
}
