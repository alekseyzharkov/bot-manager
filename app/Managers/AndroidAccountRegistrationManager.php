<?php

namespace App\Managers;

use App\Events\AndroidAccountInitialised;
use App\Managers\ActionErrors\AndroidAccountRegistrationActionErrorHandler;
use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Models\AbstractAccount;
use App\Models\AbstractAction;
use App\Models\AndroidAccount;
use App\Models\AndroidAccountAuthenticationAction;
use App\Models\WorkerJob;

class AndroidAccountRegistrationManager extends DefaultAccountActionTypeManager
{
    protected const ERROR_HANDLE_MANAGER = AndroidAccountRegistrationActionErrorHandler::class;

    public function create(): void
    {
        $androidAccount = app(AndroidAccountManager::class)->create();
        if ($androidAccount) {
            $this->createAccountAction($androidAccount, new AndroidAccountAuthenticationAction());
        }
    }

    public function createAccountAction(
        AbstractAccount|AndroidAccount $account,
        AbstractAction $action,
        ?int $counter = null
    ): void {
        $action->account()->associate($account);
        $action->save();

        $this->workerJobCreate(action: $action, androidAccount: $account, counter: $counter);
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(AndroidAccountManager::class)->authenticated(
            $workerJob->action->account,
            data_get($options, 'android_instance_id')
        );

        $this->workerJobComplete($workerJob, $options);

        event(new AndroidAccountInitialised($workerJob->action->account));
    }
}
