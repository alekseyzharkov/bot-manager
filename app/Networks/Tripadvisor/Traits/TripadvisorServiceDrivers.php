<?php

namespace App\Networks\Tripadvisor\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Tripadvisor\Managers\ServiceTypes\TripadvisorReviews;

trait TripadvisorServiceDrivers
{
    protected function createTripadvisorReviewsDriver(): ServiceTypeContract
    {
        return app(TripadvisorReviews::class);
    }
}
