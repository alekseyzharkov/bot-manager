<?php

namespace App\Networks\Trustpilot\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Trustpilot\Managers\Promotables\TrustpilotManager;

trait TrustpilotPromotableDrivers
{
    protected function createTrustpilotCompanyDriver(): PromotableManagerContract
    {
        return app(TrustpilotManager::class);
    }
}
