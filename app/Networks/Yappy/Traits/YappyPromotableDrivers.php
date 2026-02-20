<?php

namespace App\Networks\Yappy\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Yappy\Managers\Promotables\YappyProfileManager;
use App\Networks\Yappy\Managers\Promotables\YappyVideoManager;

trait YappyPromotableDrivers
{
    protected function createYappyProfileDriver(): PromotableManagerContract
    {
        return app(YappyProfileManager::class);
    }

    protected function createYappyVideoDriver(): PromotableManagerContract
    {
        return app(YappyVideoManager::class);
    }
}
