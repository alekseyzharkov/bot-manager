<?php

namespace App\Networks\Telegram\Managers\Actions;

use App\Enums\AccountStatus;
use App\Managers\WorkerJobsManager;
use App\Models\AbstractAccount;
use App\Models\AbstractAction;
use App\Models\WorkerJob;
use App\Networks\Telegram\Enums\TelegramAccountType;
use App\Networks\Telegram\Managers\ActionErrors\TelegramAccountAuthenticationErrorHandler;
use App\Networks\Telegram\Managers\Persons\TelegramAccountManager;
use App\Networks\Telegram\Models\TelegramAccount;
use App\Networks\Telegram\Models\TelegramAccountAuthenticationAction;
use Carbon\Carbon;

class TelegramWebAuthenticationManager extends TelegramAccountAuthenticationManager
{
    protected const ERROR_HANDLE_MANAGER = TelegramAccountAuthenticationErrorHandler::class;

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        /** @var TelegramAccount $telegramAccount */
        $telegramAccount = $workerJob->action->account;
        app(TelegramAccountManager::class)->authenticated(
            $telegramAccount,
            TelegramAccountType::tryFrom(data_get($options, 'account_type')),
            Carbon::parse((data_get($options, 'premium_expiration_date')))
        );

        $this->workerJobComplete($workerJob, $options);

        app(WorkerJobsManager::class)->cancelMany(
            app(TelegramAuthenticationCodeActionManager::class)->authenticationCodeWorkerJobIds($telegramAccount)
        );
    }

    public function createAuthenticationAction(TelegramAccount $telegramAccount): void
    {
        $this->createAccountAction($telegramAccount, new TelegramAccountAuthenticationAction());

        $telegramAccount->status = AccountStatus::authorizing;
        $telegramAccount->save();
    }

    public function createAccountAction(
        AbstractAccount $account,
        AbstractAction $action,
        ?int $counter = null
    ): void {
        $action->account()->associate($account);
        $action->save();

        $this->workerJobCreate(
            action: $action,
            browserProfile: $account->browserProfile,
            counter: $counter
        );
    }

    public function saveCode(TelegramAccountAuthenticationAction $action, string $code): void
    {
        $action->authentication_code = $code;
        $action->save();
    }
}
