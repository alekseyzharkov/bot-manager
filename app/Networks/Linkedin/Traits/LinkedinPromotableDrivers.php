<?php

namespace App\Networks\Linkedin\Traits;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Linkedin\Managers\Promotables\LinkedinCompanyManager;
use App\Networks\Linkedin\Managers\Promotables\LinkedinPostManager;
use App\Networks\Linkedin\Managers\Promotables\LinkedinProfileManager;

trait LinkedinPromotableDrivers
{
    protected function createLinkedinCompanyDriver(): PromotableManagerContract
    {
        return app(LinkedinCompanyManager::class);
    }

    protected function createLinkedinProfileDriver(): PromotableManagerContract
    {
        return app(LinkedinProfileManager::class);
    }

    protected function createLinkedinPostDriver(): PromotableManagerContract
    {
        return app(LinkedinPostManager::class);
    }
}
