<?php

namespace App\Networks\Rutube\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Models\AbstractComment;
use App\Networks\Rutube\Models\RutubeAccount;
use App\Networks\Rutube\Models\RutubeAction;

class RutubeServiceTypeManager extends DefaultServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 30;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::active,
        AccountStatus::registered,
    ];

    protected const ACCOUNT_CLASS = RutubeAccount::class;

    public function createAction(AbstractAccount $account): void
    {
        $action = new RutubeAction();
        $action->account()->associate($account);
        $action->promotable()->associate($this->order->promotable);
        $action->should_subscribe = $this->shouldSubscribe();
        $action->should_comment = $this->shouldComment();
        $action->should_top = $this->shouldTop();
        $action->should_like = $this->shouldLike();
        $action->comment()->associate($this->comment());
        $action->save();
        $action->orders()->attach($this->order);

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    protected function comment(): ?AbstractComment
    {
        return null;
    }

    protected function shouldTop(): bool
    {
        return false;
    }

    protected function shouldLike(): bool
    {
        return false;
    }

    protected function options(): array
    {
        return [];
    }

    protected function shouldComment(): bool
    {
        return false;
    }

    protected function shouldSubscribe(): bool
    {
        return false;
    }
}
