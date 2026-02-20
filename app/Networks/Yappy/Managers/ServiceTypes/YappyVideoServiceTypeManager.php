<?php

namespace App\Networks\Yappy\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Networks\Yappy\Models\YappyAccount;
use App\Networks\Yappy\Models\YappyAction;

class YappyVideoServiceTypeManager extends DefaultServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 30;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::active,
    ];

    protected const ACCOUNT_CLASS = YappyAccount::class;

    public function createAction(AbstractAccount $account): void
    {
        $action = new YappyAction();
        $action->account()->associate($account);
        $action->promotable()->associate($this->order->promotable);
        $action->should_like = $this->shouldLike();
        $action->should_subscribe = $this->shouldSubscribe();
        $action->save();
        $action->orders()->attach($this->order);

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    protected function shouldLike(): bool
    {
        return false;
    }

    protected function shouldSubscribe(): bool
    {
        return false;
    }
}
