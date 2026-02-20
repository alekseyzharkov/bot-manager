<?php

namespace App\Networks\GooglePlay\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\GooglePlay\Managers\Promotables\GooglePlayApplicationManager;

trait GoogleplayPromotableDrivers
{
    protected function createAndroidApplicationDriver(): PromotableManagerContract
    {
        return app(GooglePlayApplicationManager::class);
    }
}
