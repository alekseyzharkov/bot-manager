<?php

namespace App\Networks\Kick\Managers\Actions;

use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\BrowserProfileManager;
use App\Models\WorkerJob;
use App\Networks\Kick\Managers\ActionErrors\KickAccountRegistrationErrorHandler;
use App\Networks\Kick\Managers\Persons\KickAccountManager;
use App\Networks\Kick\Models\KickAccountRegistrationAction;
use Carbon\Carbon;

class KickAccountRegistrationManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 20;
    protected const ERROR_HANDLE_MANAGER = KickAccountRegistrationErrorHandler::class;

    private const MIN_INTERVAL_BETWEEN_JOBS_SECONDS = 60;

    public function create(): void
    {
        $browserProfile = app(BrowserProfileManager::class)->getFreeForAccountType('kickAccount');
        $kickAccount = app(KickAccountManager::class)->create($browserProfile);
        if ($kickAccount) {
            $this->createAccountAction($kickAccount, new KickAccountRegistrationAction());
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(KickAccountManager::class)->registered($workerJob->action->account);

        $this->workerJobComplete($workerJob, $options);
    }

    public function allow(int $newJobsCount, int $inProcessJobsCount, Carbon $lastUpdatedAt): bool
    {
        return now()->diffInSeconds($lastUpdatedAt) > self::MIN_INTERVAL_BETWEEN_JOBS_SECONDS
            && $inProcessJobsCount < self::MAX_CONCURRENT_JOBS_QUANTITY;
    }
}
