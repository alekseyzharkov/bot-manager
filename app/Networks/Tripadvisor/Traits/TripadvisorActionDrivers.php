<?php

namespace App\Networks\Tripadvisor\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Tripadvisor\Managers\Actions\TripadvisorAccountRegistrationManager;
use App\Networks\Tripadvisor\Managers\Actions\TripadvisorActionManager;
use App\Networks\Tripadvisor\Managers\Actions\TripadvisorReviewCheckManager;

trait TripadvisorActionDrivers
{
    protected function createTripadvisorAccountRegistrationDriver(): ActionTypeContract
    {
        return app(TripadvisorAccountRegistrationManager::class);
    }

    protected function createTripadvisorDriver(): ActionTypeContract
    {
        return app(TripadvisorActionManager::class);
    }

    protected function createTripadvisorReviewCheckDriver(): ActionTypeContract
    {
        return app(TripadvisorReviewCheckManager::class);
    }
}
