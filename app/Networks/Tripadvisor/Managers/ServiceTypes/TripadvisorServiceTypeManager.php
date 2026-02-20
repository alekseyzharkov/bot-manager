<?php

namespace App\Networks\Tripadvisor\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Enums\ProxyCategory;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Models\ScoredReview;
use App\Networks\Tripadvisor\Models\TripadvisorAccount;
use App\Networks\Tripadvisor\Models\TripadvisorAction;

class TripadvisorServiceTypeManager extends DefaultServiceTypeManager
{
    protected const PROXY_CATEGORY = ProxyCategory::mobileForeign;
    protected const EXECUTION_SECONDS_PER_JOB = 21600;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::registered,
    ];

    protected const ACCOUNT_CLASS = TripadvisorAccount::class;

    public function createAction(AbstractAccount $account): void
    {
        $order = $this->order;
        $action = new TripadvisorAction();
        $action->account()->associate($account);
        $action->promotable()->associate($order->promotable);
        $action->should_comment = $this->shouldComment();
        $action->comment()->associate($this->comment());
        $action->save();
        $action->orders()->attach($order);

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    protected function comment(): ?ScoredReview
    {
        return null;
    }

    protected function shouldComment(): bool
    {
        return false;
    }
}
