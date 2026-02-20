<?php

namespace App\Networks\Tripadvisor\Managers\Actions;

use App\Enums\ProxyCategory;
use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\BrowserProfileManager;
use App\Models\BrowserProfile;
use App\Models\WorkerJob;
use App\Networks\Tripadvisor\Managers\ActionErrors\TripadvisorRegistrationErrorHandler;
use App\Networks\Tripadvisor\Managers\Persons\TripadvisorAccountManager;
use App\Networks\Tripadvisor\Models\TripadvisorAccountRegistrationAction;

class TripadvisorAccountRegistrationManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 6;
    protected const ERROR_HANDLE_MANAGER = TripadvisorRegistrationErrorHandler::class;
    protected const PROXY_CATEGORY = ProxyCategory::mobileForeign;

    public function create(?BrowserProfile $browserProfile = null): void
    {
        if (!$browserProfile) {
            $browserProfile = app(BrowserProfileManager::class)
                ->getFreeForAccountTypeWithActiveGoogleAccount('tripadvisorAccount', true);
        }

        if (!$browserProfile) {
            return;
        }

        if ($browserProfile->tripadvisorAccount) {
            return;
        }

        $tripadvisorAccount = app(TripadvisorAccountManager::class)->create($browserProfile);
        if ($tripadvisorAccount) {
            $this->createAccountAction($tripadvisorAccount, new TripadvisorAccountRegistrationAction());
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(TripadvisorAccountManager::class)->registered($workerJob->action->account);

        $this->workerJobComplete($workerJob, $options);
    }
}
