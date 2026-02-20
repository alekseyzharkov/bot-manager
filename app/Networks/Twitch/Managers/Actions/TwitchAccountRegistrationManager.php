<?php

namespace App\Networks\Twitch\Managers\Actions;

use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\BrowserProfileManager;
use App\Models\WorkerJob;
use App\Networks\Twitch\Managers\ActionErrors\TwitchAccountRegistrationErrorHandler;
use App\Networks\Twitch\Managers\Persons\TwitchAccountManager;
use App\Networks\Twitch\Models\TwitchAccountRegistrationAction;
use Carbon\Carbon;

class TwitchAccountRegistrationManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 20;
    protected const ERROR_HANDLE_MANAGER = TwitchAccountRegistrationErrorHandler::class;

    private const MIN_INTERVAL_BETWEEN_JOBS_SECONDS = 60;

    public function create(): void
    {
        $browserProfile = app(BrowserProfileManager::class)->getFreeForAccountType('twitchAccount');
        $twitchAccount = app(TwitchAccountManager::class)->create($browserProfile);
        if ($twitchAccount) {
            $this->createAccountAction($twitchAccount, new TwitchAccountRegistrationAction());
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(TwitchAccountManager::class)->registered($workerJob->action->account);

        $this->workerJobComplete($workerJob, $options);
    }

    public function allow(int $newJobsCount, int $inProcessJobsCount, Carbon $lastUpdatedAt): bool
    {
        return now()->diffInSeconds($lastUpdatedAt) > self::MIN_INTERVAL_BETWEEN_JOBS_SECONDS
            && $inProcessJobsCount < self::MAX_CONCURRENT_JOBS_QUANTITY;
    }
}
