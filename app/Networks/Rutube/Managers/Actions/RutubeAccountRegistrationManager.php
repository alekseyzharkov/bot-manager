<?php

namespace App\Networks\Rutube\Managers\Actions;

use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\BrowserProfileManager;
use App\Models\BrowserProfile;
use App\Models\WorkerJob;
use App\Networks\Rutube\Managers\ActionErrors\RutubeAccountRegistrationErrorHandler;
use App\Networks\Rutube\Managers\Persons\RutubeAccountManager;
use App\Networks\Rutube\Models\RutubeAccountRegistrationAction;

class RutubeAccountRegistrationManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 10;
    protected const ERROR_HANDLE_MANAGER = RutubeAccountRegistrationErrorHandler::class;

    public function create(?BrowserProfile $browserProfile = null): void
    {
        if (!$browserProfile) {
            $browserProfile = app(BrowserProfileManager::class)
                ->getFreeForAccountType('rutubeAccount');
        }

        if (!$browserProfile) {
            return;
        }

        $rutubeAccount = app(RutubeAccountManager::class)->create($browserProfile);
        if ($rutubeAccount) {
            $this->createAccountAction($rutubeAccount, new RutubeAccountRegistrationAction());
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(RutubeAccountManager::class)->registered($workerJob->action->account);

        $this->workerJobComplete($workerJob, $options);
    }
}
