<?php

namespace App\Networks\Linkedin\Traits;

use App\Managers\Contracts\ServiceTypeContract;
use App\Networks\Linkedin\Managers\ServiceTypes\LinkedinCompanyFollow;
use App\Networks\Linkedin\Managers\ServiceTypes\LinkedinPostReact;
use App\Networks\Linkedin\Managers\ServiceTypes\LinkedinProfileFollow;

trait LinkedinServiceDrivers
{
    protected function createLinkedinCompanyFollowersDriver(): ServiceTypeContract
    {
        return app(LinkedinCompanyFollow::class);
    }

    protected function createLinkedinProfileFollowersDriver(): ServiceTypeContract
    {
        return app(LinkedinProfileFollow::class);
    }

    protected function createLinkedinPostReactionsDriver(): ServiceTypeContract
    {
        return app(LinkedinPostReact::class);
    }
}
