<?php

namespace App\Networks\Google\Managers\Actions;

use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Models\WorkerJob;
use App\Networks\Google\Managers\ActionErrors\GoogleAccountRegistrationErrorHandler;
use App\Networks\Google\Managers\Persons\GoogleAccountManager;
use Carbon\Carbon;

class GoogleAccountRegistrationManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 2;
    protected const ERROR_HANDLE_MANAGER = GoogleAccountRegistrationErrorHandler::class;

    private const MIN_INTERVAL_BETWEEN_JOBS_SECONDS = 30;

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(GoogleAccountManager::class)
            ->registered($workerJob->action->account, data_get($options, 'phone_number'));

        $this->workerJobComplete($workerJob, $options);
    }

    public function allow(int $newJobsCount, int $inProcessJobsCount, Carbon $lastUpdatedAt): bool
    {
        return now()->diffInSeconds($lastUpdatedAt) > self::MIN_INTERVAL_BETWEEN_JOBS_SECONDS
            && $inProcessJobsCount < self::MAX_CONCURRENT_JOBS_QUANTITY;
    }
}
