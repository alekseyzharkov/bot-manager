<?php

namespace App\Networks\Google\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Google\Managers\Actions\GoogleAccountEnableOtpManager;
use App\Networks\Google\Managers\Actions\GoogleAccountPrewarmupManager;
use App\Networks\Google\Managers\Actions\GoogleAccountRegistrationManager;
use App\Networks\Google\Managers\Actions\GoogleAccountWarmupManager;

trait GoogleActionDrivers
{
    protected function createGoogleAccountPrewarmupActionDriver(): ActionTypeContract
    {
        return app(GoogleAccountPrewarmupManager::class);
    }

    protected function createGoogleAccountWarmupActionDriver(): ActionTypeContract
    {
        return app(GoogleAccountWarmupManager::class);
    }

    protected function createGoogleAccountEnableOtpActionDriver(): ActionTypeContract
    {
        return app(GoogleAccountEnableOtpManager::class);
    }

    protected function createGoogleAccountRegistrationActionDriver(): ActionTypeContract
    {
        return app(GoogleAccountRegistrationManager::class);
    }
}
