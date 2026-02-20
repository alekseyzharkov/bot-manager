<?php

namespace App\Networks\Yappy\Managers\Actions;

use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\BrowserProfileManager;
use App\Managers\DefaultErrorHandler;
use App\Networks\Yappy\Managers\Persons\YappyAccountManager;

class YappyAccountRegistrationManager extends DefaultAccountActionTypeManager
{
    protected const ERROR_HANDLE_MANAGER = DefaultErrorHandler::class;

    public function create(): void
    {
        $browserProfile = app(BrowserProfileManager::class)
            ->getFreeForAccountTypeWithActiveVkontakteAccount('yappyAccount', true);
        if (!$browserProfile) {
            return;
        }
        app(YappyAccountManager::class)->create($browserProfile);
    }
}
