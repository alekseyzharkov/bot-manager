<?php

namespace App\Networks\Telegram\Managers\Actions;

use App\Enums\AccountStatus;
use App\Enums\WorkerJobStatus;
use App\Models\AbstractAccount;
use App\Models\AbstractAction;
use App\Models\WorkerJob;
use App\Networks\Telegram\Enums\TelegramAccountType;
use App\Networks\Telegram\Managers\ActionErrors\TelegramAndroidAuthenticationErrorHandler;
use App\Networks\Telegram\Managers\Persons\TelegramAccountManager;
use App\Networks\Telegram\Models\TelegramAccount;
use App\Networks\Telegram\Models\TelegramAndroidAuthenticationAction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class TelegramAndroidAuthenticationManager extends TelegramAccountAuthenticationManager
{
    protected const ERROR_HANDLE_MANAGER = TelegramAndroidAuthenticationErrorHandler::class;

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        /** @var TelegramAccount $telegramAccount */
        $telegramAccount = $workerJob->action->account;
        app(TelegramAccountManager::class)->authenticated(
            $telegramAccount,
            TelegramAccountType::tryFrom(data_get($options, 'account_type')),
            Carbon::parse((data_get($options, 'premium_expiration_date'))),
            true,
            (int)data_get($options, 'app_id')
        );

        $this->workerJobComplete($workerJob, $options);
    }

    public function createAuthenticationAction(TelegramAccount $telegramAccount): void
    {
        $this->createAccountAction($telegramAccount, new TelegramAndroidAuthenticationAction());

        $telegramAccount->android_status = AccountStatus::authorizing;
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
            androidAccount: $account->androidAccount,
            counter: $counter
        );
    }

    public function accountAuthenticationAction(TelegramAccount $telegramAccount): TelegramAndroidAuthenticationAction
    {
        /** @var TelegramAndroidAuthenticationAction $action */
        $action = $telegramAccount
            ->androidAuthenticationActions()
            ->whereHas('workerJob', function (Builder $query) {
                $query->whereIn('status', WorkerJobStatus::open());
            })
            ->first();

        return $action;
    }

    public function saveCode(TelegramAndroidAuthenticationAction $action, string $code): void
    {
        $action->authentication_code = $code;
        $action->save();
    }
}
