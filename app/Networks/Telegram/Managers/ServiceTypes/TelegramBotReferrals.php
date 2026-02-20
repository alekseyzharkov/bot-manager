<?php

namespace App\Networks\Telegram\Managers\ServiceTypes;

use App\Enums\WorkerJobStatus;
use App\Models\AbstractAccount;
use App\Models\AndroidAccount;
use App\Networks\Telegram\Models\TelegramBotReferralsAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class TelegramBotReferrals extends TelegramServiceTypeManager
{
    protected const PROMOTABLE_ACTIONS_RELATION_NAME = 'botReferralsActions';

    public function getAllocatableAccounts(int $limit): Collection
    {
        return app(static::ACCOUNT_CLASS)::query()
            ->whereIn('android_status', static::ALLOCATABLE_ACCOUNT_STATUSES)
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

    public function createAction(AbstractAccount|AndroidAccount $account): void
    {
        $action = $this->createTelegramAction($account);
        $this->workerJobCreate(action: $action, androidAccount: $account->androidAccount);
    }

    protected function createTelegramAction(AbstractAccount $telegramAccount): TelegramBotReferralsAction
    {
        $telegramAction = new TelegramBotReferralsAction();
        $telegramAction->promotable()->associate($this->order->promotable);
        $telegramAction->account()->associate($telegramAccount);
        $telegramAction->save();

        $telegramAction->orders()->attach($this->order);

        return $telegramAction;
    }
}
