<?php

namespace App\Networks\Vkontakte\Managers\Actions;

use App\Enums\AccountStatus;
use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Models\WorkerJob;
use App\Networks\Vkontakte\Managers\ActionErrors\VkontakteAuthenticationErrorHandler;
use App\Networks\Vkontakte\Managers\Persons\VkontakteAccountManager;
use App\Networks\Vkontakte\Models\VkontakteAccount;
use App\Networks\Vkontakte\Models\VkontakteAccountAuthenticationAction;

class VkontakteAccountAuthenticationManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 10;
    protected const ERROR_HANDLE_MANAGER = VkontakteAuthenticationErrorHandler::class;

    public function create(?VkontakteAccount $account = null): void
    {
        if (!$account) {
            $account = app(VkontakteAccountManager::class)->availableForAuthentication(AccountStatus::new);
        }

        if (!$account) {
            return;
        }

        $this->createAccountAction($account, new VkontakteAccountAuthenticationAction());
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(VkontakteAccountManager::class)->setActive($workerJob->action->account);

        $this->workerJobComplete($workerJob, $options);
    }
}
