<?php

namespace App\Networks\Telegram\Managers\Actions;

use App\Enums\WorkerJobStatus;
use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\DefaultErrorHandler;
use App\Models\AbstractAccount;
use App\Models\AbstractAction;
use App\Models\WorkerJob;
use App\Networks\Telegram\Models\TelegramAccount;
use App\Networks\Telegram\Models\TelegramAccountAuthenticationAction;
use App\Networks\Telegram\Models\TelegramAuthenticationCodeAction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class TelegramAuthenticationCodeActionManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 20;
    protected const ERROR_HANDLE_MANAGER = DefaultErrorHandler::class;

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        $authenticationCode = data_get($options, 'authentication_code');
        if (!$authenticationCode) {
            throw new BadRequestHttpException('authentication_code options parameter required');
        }

        $authenticationAction = $this->authenticationAction($workerJob->action->account);
        if (!$authenticationAction) {
            throw new BadRequestHttpException('requested authentication action not found');
        }

        app(TelegramWebAuthenticationManager::class)->saveCode(
            $authenticationAction,
            $authenticationCode
        );

        $this->workerJobComplete($workerJob, $options);
    }

    public function authenticationCodeAction(TelegramAccount $telegramAccount): ?TelegramAuthenticationCodeAction
    {
        /** @var TelegramAuthenticationCodeAction $action */
        $action = $telegramAccount
            ->authenticationCodeActions()
            ->whereHas('workerJob', function (Builder $query) {
                $query->whereIn('status', [
                    WorkerJobStatus::new,
                    WorkerJobStatus::inProcess,
                    WorkerJobStatus::completed,
                ]);
            })
            ->first();

        return $action;
    }

    public function createAuthenticationCodeAction(TelegramAccount $telegramAccount): void
    {
        $this->createAccountAction($telegramAccount, new TelegramAuthenticationCodeAction());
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

    public function authenticationCodeWorkerJobIds(TelegramAccount $telegramAccount): array
    {
        return $telegramAccount
            ->authenticationCodeActions()
            ->with('workerJob')
            ->get()
            ->pluck('workerJob.id')
            ->filter()
            ->unique()
            ->all();
    }

    protected function workerJobPlannedAt(?int $counter = null): Carbon
    {
        return now();
    }

    private function authenticationAction(TelegramAccount $telegramAccount): TelegramAccountAuthenticationAction
    {
        /** @var TelegramAccountAuthenticationAction $action */
        $action = $telegramAccount
            ->authenticationActions()
            ->whereHas('workerJob', function (Builder $query) {
                $query->whereIn('status', [
                    WorkerJobStatus::new,
                    WorkerJobStatus::inProcess,
                ]);
            })
            ->first();

        return $action;
    }
}
