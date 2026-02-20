<?php

namespace App\Networks\Youtube\Traits;

use App\Managers\Contracts\ActionTypeContract;
use App\Networks\Youtube\Managers\Actions\YoutubeActionManager;
use App\Networks\Youtube\Managers\Actions\YoutubeOrganicWarmupManager;

trait YoutubeActionDrivers
{
    protected function createYoutubeActionDriver(): ActionTypeContract
    {
        return app(YoutubeActionManager::class);
    }

    protected function createYoutubeOrganicWarmupActionDriver(): ActionTypeContract
    {
        return app(YoutubeOrganicWarmupManager::class);
    }
}
