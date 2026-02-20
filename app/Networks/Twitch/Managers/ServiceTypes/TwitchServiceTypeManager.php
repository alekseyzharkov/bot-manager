<?php

namespace App\Networks\Twitch\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Models\AbstractComment;
use App\Networks\Twitch\Managers\Actions\TwitchActionManager;
use App\Networks\Twitch\Models\TwitchAccount;
use App\Networks\Twitch\Models\TwitchAction;

class TwitchServiceTypeManager extends DefaultServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 10;

    protected const FAST_EXECUTION_MAX_ORDER_QUANTITY = 550;

    protected const FAST_EXECUTION_PRIORITY_SHIFTER = 1;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::registered,
    ];

    protected const ACCOUNT_CLASS = TwitchAccount::class;

    public function createAction(AbstractAccount $account): void
    {
        $action = new TwitchAction();
        $action->account()->associate($account);
        $action->promotable()->associate($this->order->promotable);
        $action->should_subscribe = $this->shouldSubscribe();
        $action->should_comment = $this->shouldComment();
        $action->comment()->associate($this->comment());
        $action = app(TwitchActionManager::class)->setUnsubscribe($action);
        $action->save();
        $action->orders()->attach($this->order);

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    protected function comment(): ?AbstractComment
    {
        return null;
    }

    protected function options(): array
    {
        return [];
    }

    protected function shouldSubscribe(): bool
    {
        return false;
    }

    protected function shouldComment(): bool
    {
        return false;
    }

    protected function priority(): int
    {
        $defaultPriority = $this->order->service->type->priority();

        return ($this->order->quantity <= static::FAST_EXECUTION_MAX_ORDER_QUANTITY)
            ? $defaultPriority + static::FAST_EXECUTION_PRIORITY_SHIFTER
            : $defaultPriority;
    }
}
