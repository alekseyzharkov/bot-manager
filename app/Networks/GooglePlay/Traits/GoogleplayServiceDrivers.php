<?php

namespace App\Networks\GooglePlay\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\GooglePlay\Managers\ServiceTypes\GoogleplayReviews;

trait GoogleplayServiceDrivers
{
    protected function createGoogleplayReviewsDriver(): ServiceTypeContract
    {
        return app(GoogleplayReviews::class);
    }
}
