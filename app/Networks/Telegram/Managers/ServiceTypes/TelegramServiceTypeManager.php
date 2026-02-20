<?php

namespace App\Networks\Telegram\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Enums\WorkerJobStatus;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Models\AbstractComment;
use App\Networks\Telegram\Enums\TelegramPurpose;
use App\Networks\Telegram\Models\TelegramAccount;
use App\Networks\Telegram\Models\TelegramAction;
use App\Networks\Telegram\Models\TelegramBotReferralsAction;
use App\Networks\Telegram\Models\TelegramFirstCommentAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class TelegramServiceTypeManager extends DefaultServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 10;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;
    protected const ACTION_TELEGRAM_ACCOUNTS_PURPOSE = TelegramPurpose::basic;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::active,
    ];

    protected const ACCOUNT_CLASS = TelegramAccount::class;

    public function createAction(AbstractAccount $account): void
    {
        $action = $this->createTelegramAction($account);
        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    public function getAllocatableAccounts(int $limit): Collection
    {
        return app(static::ACCOUNT_CLASS)::query()
            ->whereIn('status', static::ALLOCATABLE_ACCOUNT_STATUSES)
            ->where('purpose', static::ACTION_TELEGRAM_ACCOUNTS_PURPOSE)
            ->whereDoesntHave(static::PROMOTABLE_ACTIONS_RELATION_NAME, function (Builder $query) {
                $query
                    ->whereHas('orders', function (Builder $query) {
                        $query->where('service_id', $this->order->service_id);
                    })
                    ->whereMorphedTo('promotable', $this->order->promotable)
                    ->whereHas('workerJob', function (Builder $query) {
                        $query->whereIn('status', WorkerJobStatus::activeWithFailed());
                    });
            })
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    protected function shouldBoost(): bool
    {
        return false;
    }

    protected function comment(): ?AbstractComment
    {
        return null;
    }

    protected function shouldComment(): bool
    {
        return false;
    }

    protected function shouldSubscribe(): bool
    {
        return false;
    }

    protected function createTelegramAction(
        AbstractAccount $telegramAccount
    ): TelegramAction|TelegramFirstCommentAction|TelegramBotReferralsAction {
        $telegramAction = new TelegramAction();
        $telegramAction->account()->associate($telegramAccount);
        $telegramAction->promotable()->associate($this->order->promotable);
        $telegramAction->should_subscribe = $this->shouldSubscribe();
        $telegramAction->should_comment = $this->shouldComment();
        $telegramAction->should_boost = $this->shouldBoost();
        $telegramAction->comment()->associate($this->comment());
        $telegramAction->save();
        $telegramAction->orders()->attach($this->order);

        return $telegramAction;
    }
}
