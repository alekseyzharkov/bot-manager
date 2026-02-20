<?php

namespace App\Networks\Trustpilot\Managers\Actions;

use App\Enums\ProxyCategory;
use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\BrowserProfileManager;
use App\Models\WorkerJob;
use App\Networks\Trustpilot\Managers\ActionErrors\TrustpilotAccountRegistrationErrorHandler;
use App\Networks\Trustpilot\Managers\Persons\TrustpilotAccountManager;
use App\Networks\Trustpilot\Models\TrustpilotAccountRegistrationAction;
use Carbon\Carbon;

class TrustpilotAccountRegistrationManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 4;
    protected const ERROR_HANDLE_MANAGER = TrustpilotAccountRegistrationErrorHandler::class;
    protected const PROXY_CATEGORY = ProxyCategory::mobileForeign;
    private const MIN_INTERVAL_BETWEEN_JOBS_SECONDS = 60;

    public function create(): void
    {
        $browserProfile = app(BrowserProfileManager::class)->getFreeForAccountType('trustpilotAccount');
        $trustpilotAccount = app(TrustpilotAccountManager::class)->create($browserProfile);
        if ($trustpilotAccount) {
            $this->createAccountAction($trustpilotAccount, new TrustpilotAccountRegistrationAction());
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(TrustpilotAccountManager::class)->registered($workerJob->action->account);

        $this->workerJobComplete($workerJob, $options);
    }

    public function allow(int $newJobsCount, int $inProcessJobsCount, Carbon $lastUpdatedAt): bool
    {
        return now()->diffInSeconds($lastUpdatedAt) > self::MIN_INTERVAL_BETWEEN_JOBS_SECONDS
            && $inProcessJobsCount < self::MAX_CONCURRENT_JOBS_QUANTITY;
    }
}
