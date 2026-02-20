<?php

namespace App\Networks\Coingecko\Managers\Actions;

use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\BrowserProfileManager;
use App\Models\BrowserProfile;
use App\Models\WorkerJob;
use App\Networks\Coingecko\Managers\ActionErrors\CoingeckoRegistrationErrorHandler;
use App\Networks\Coingecko\Managers\Persons\CoingeckoAccountManager;
use App\Networks\Coingecko\Models\CoingeckoAccountRegistrationAction;

class CoingeckoAccountRegistrationManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 6;
    protected const ERROR_HANDLE_MANAGER = CoingeckoRegistrationErrorHandler::class;

    public function create(?BrowserProfile $browserProfile = null): void
    {
        if (!$browserProfile) {
            $browserProfile = app(BrowserProfileManager::class)
                ->getFreeForAccountTypeWithActiveGoogleAccount('coingeckoAccount', true);
        }

        if (!$browserProfile) {
            return;
        }

        if ($browserProfile->coingeckoAccount) {
            return;
        }

        $coingeckoAccount = app(CoingeckoAccountManager::class)->create($browserProfile);
        if ($coingeckoAccount) {
            $this->createAccountAction($coingeckoAccount, new CoingeckoAccountRegistrationAction());
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(CoingeckoAccountManager::class)->registered($workerJob->action->account);

        $this->workerJobComplete($workerJob, $options);
    }
}
