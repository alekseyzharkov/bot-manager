<?php

namespace App\Networks\GooglePlay\Managers\Actions;

use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\AndroidAccountManager;
use App\Managers\DefaultErrorHandler;
use App\Models\AndroidAccount;
use App\Models\WorkerJob;
use App\Networks\GooglePlay\Managers\Persons\AndroidAccountApplicationManager;
use App\Networks\GooglePlay\Models\AndroidApplication;
use App\Networks\GooglePlay\Models\AndroidApplicationAction;

class AndroidApplicationInstallManager extends DefaultAccountActionTypeManager
{
    protected const ERROR_HANDLE_MANAGER = DefaultErrorHandler::class;
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 20;

    public function generateForApplicationId(int $quantity, int $applicationId): void
    {
        /** @var AndroidApplication $application */
        $application = AndroidApplication::find($applicationId);
        for ($i = 0; $i < $quantity; $i++) {
            $this->create($application);
        }
    }

    public function create(AndroidApplication $androidApplication): void
    {
        $androidAccount = app(AndroidAccountManager::class)->withoutApplication($androidApplication);
        if (!$androidAccount) {
            return;
        }
        $this->createAndroidApplicationAction($androidAccount, $androidApplication);
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(AndroidAccountApplicationManager::class)->installed(
            $workerJob->action->androidAccountApplication
        );

        $this->workerJobComplete($workerJob, $options);
    }

    private function createAndroidApplicationAction(
        AndroidAccount $androidAccount,
        AndroidApplication $androidApplication
    ): void {
        $androidAccountApplication = app(AndroidAccountApplicationManager::class)
            ->create($androidAccount, $androidApplication);

        $action = new AndroidApplicationAction();
        $action->account()->associate($androidAccount);
        $action->androidAccountApplication()->associate($androidAccountApplication);
        $action->should_install = true;
        $action->save();

        $this->workerJobCreate(action: $action, androidAccount: $androidAccount);
    }
}
