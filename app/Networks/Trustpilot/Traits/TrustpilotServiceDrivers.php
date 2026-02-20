<?php

namespace App\Networks\Trustpilot\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Trustpilot\Managers\ServiceTypes\TrustpilotReviews;

trait TrustpilotServiceDrivers
{
    protected function createTrustpilotReviewsDriver(): ServiceTypeContract
    {
        return app(TrustpilotReviews::class);
    }
}
