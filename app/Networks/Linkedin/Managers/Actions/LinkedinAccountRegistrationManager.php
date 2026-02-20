<?php

namespace App\Networks\Linkedin\Managers\Actions;

use App\Enums\ProxyCategory;
use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\BrowserProfileManager;
use App\Models\WorkerJob;
use App\Networks\Linkedin\Managers\ActionErrors\LinkedinErrorHandler;
use App\Networks\Linkedin\Managers\Persons\LinkedinAccountManager;
use App\Networks\Linkedin\Models\LinkedinAccountRegistrationAction;
use App\Networks\Twitch\Managers\Persons\TwitchAccountManager;
use Carbon\Carbon;

class LinkedinAccountRegistrationManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 2;
    protected const ERROR_HANDLE_MANAGER = LinkedinErrorHandler::class;
    protected const PROXY_CATEGORY = ProxyCategory::mobileForeign;
    private const MIN_INTERVAL_BETWEEN_JOBS_SECONDS = 60;

    public function create(): void
    {
        $browserProfile = app(BrowserProfileManager::class)
            ->getFreeForAccountTypeWithActiveGoogleAccount('linkedinAccount', true);
        if (!$browserProfile) {
            return;
        }

        $linkedinAccount = app(LinkedinAccountManager::class)->create($browserProfile);
        if ($linkedinAccount) {
            $this->createAccountAction($linkedinAccount, new LinkedinAccountRegistrationAction());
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
