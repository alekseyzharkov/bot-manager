<?php

namespace App\Networks\Rutube\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Rutube\Managers\ServiceTypes\RutubeComments;
use App\Networks\Rutube\Managers\ServiceTypes\RutubeLikes;
use App\Networks\Rutube\Managers\ServiceTypes\RutubeSubscribers;
use App\Networks\Rutube\Managers\ServiceTypes\RutubeTops;

trait RutubeServiceDrivers
{
    protected function createRutubeSubscribersDriver(): ServiceTypeContract
    {
        return app(RutubeSubscribers::class);
    }

    protected function createRutubeTopsDriver(): ServiceTypeContract
    {
        return app(RutubeTops::class);
    }

    protected function createRutubeLikesDriver(): ServiceTypeContract
    {
        return app(RutubeLikes::class);
    }

    protected function createRutubeCommentsDriver(): ServiceTypeContract
    {
        return app(RutubeComments::class);
    }
}
