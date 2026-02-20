<?php

namespace App\Networks\Tripadvisor\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Tripadvisor\Managers\Promotables\TripadvisorManager;

trait TripadvisorPromotableDrivers
{
    protected function createTripadvisorUrlDriver(): PromotableManagerContract
    {
        return app(TripadvisorManager::class);
    }
}
