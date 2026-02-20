<?php

namespace App\Networks\Trustpilot\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Trustpilot\Managers\Actions\TrustpilotAccountRegistrationManager;
use App\Networks\Trustpilot\Managers\Actions\TrustpilotActionManager;

trait TrustpilotActionDrivers
{
    protected function createTrustpilotActionDriver(): ActionTypeContract
    {
        return app(TrustpilotActionManager::class);
    }

    protected function createTrustpilotAccountRegistrationDriver(): ActionTypeContract
    {
        return app(TrustpilotAccountRegistrationManager::class);
    }
}
