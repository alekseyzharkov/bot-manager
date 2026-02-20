<?php

namespace App\Networks\Google\Managers\Actions;

use App\Models\WorkerJob;
use App\Networks\Google\Managers\Persons\GoogleAccountManager;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Google\Models\GoogleAccountWarmupAction;

class GoogleAccountWarmupManager extends GoogleWarmupActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 30;

    public function create(GoogleAccount $googleAccount, int $quantity): void
    {
        for ($i = 0; $i < $quantity; $i++) {
            $this->createWarmupAction($googleAccount, $i);
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(GoogleAccountManager::class)->warmUpComplete($workerJob->action->account);

        $this->workerJobComplete($workerJob, $options);
    }

    public function createWarmupAction(GoogleAccount $googleAccount, int $counter = 0): void
    {
        $action = new GoogleAccountWarmupAction();
        $action->account()->associate($googleAccount);
        $action = $this->setUnsubscribe($action);
        $action = $this->setPolicies($action);
        $action->save();

        $this->workerJobCreate(action: $action, browserProfile: $googleAccount->browserProfile, counter: $counter);
    }
}
