<?php

namespace App\Networks\Google\Managers\Actions;

use App\Managers\BrowserProfileManager;
use App\Managers\DefaultErrorHandler;
use App\Models\WorkerJob;
use App\Networks\Google\Events\GoogleAccountPrewarmuped;
use App\Networks\Google\Managers\Persons\GoogleAccountManager;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Google\Models\GoogleAccountPrewarmupAction;

class GoogleAccountPrewarmupManager extends GoogleWarmupActionTypeManager
{
    public const PREWARMAUP_ACTIONS_NUMBER = 4;
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 30;
    protected const ERROR_HANDLE_MANAGER = DefaultErrorHandler::class;

    public function generateGoogleAccountsWithPrewarmupActions(int $quantity): void
    {
        for ($i = 0; $i < $quantity; $i++) {
            $this->create();
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        $this->workerJobComplete($workerJob, $options);

        event(new GoogleAccountPrewarmuped($workerJob->action->account));
    }

    private function create(): void
    {
        $browserProfile = app(BrowserProfileManager::class)->getFreeForAccountType('googleAccount');
        $googleAccount = app(GoogleAccountManager::class)->create($browserProfile);
        if ($googleAccount) {
            for ($i = 0; $i < self::PREWARMAUP_ACTIONS_NUMBER; $i++) {
                $this->createPreWarmupAction($googleAccount, $i);
            }
        }
    }

    private function createPreWarmupAction(GoogleAccount $googleAccount, int $counter = 0): void
    {
        $action = new GoogleAccountPrewarmupAction();
        $action = $this->setPolicies($action);
        $action->account()->associate($googleAccount);
        $action->save();

        $this->workerJobCreate(action: $action, browserProfile: $googleAccount->browserProfile, counter: $counter);
    }
}
