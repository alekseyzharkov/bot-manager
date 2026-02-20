<?php

namespace App\Networks\Google\Managers\Actions;

use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Models\WorkerJob;
use App\Networks\Google\Managers\ActionErrors\GoogleAccountWarmupErrorHandler;
use App\Networks\Google\Managers\Persons\GoogleAccountManager;
use Carbon\Carbon;

class GoogleAccountEnableOtpManager extends DefaultAccountActionTypeManager
{
    protected const ERROR_HANDLE_MANAGER = GoogleAccountWarmupErrorHandler::class;

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(GoogleAccountManager::class)->otpEnabled($workerJob->action->account);

        $this->workerJobComplete($workerJob, $options);
    }

    protected function workerJobPlannedAt(?int $counter = null): Carbon
    {
        return now();
    }
}
