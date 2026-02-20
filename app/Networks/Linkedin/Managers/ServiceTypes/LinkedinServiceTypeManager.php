<?php

namespace App\Networks\Linkedin\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Enums\ProxyCategory;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Networks\Linkedin\Models\LinkedinAccount;
use App\Networks\Linkedin\Models\LinkedinAction;

class LinkedinServiceTypeManager extends DefaultServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 60;
    protected const PROXY_CATEGORY = ProxyCategory::mobileForeign;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::active,
    ];

    protected const ACCOUNT_CLASS = LinkedinAccount::class;

    public function createAction(AbstractAccount $account): void
    {
        $action = new LinkedinAction();
        $action->account()->associate($account);
        $action->promotable()->associate($this->order->promotable);
        $action->should_follow_company = $this->shouldFollowCompany();
        $action->should_follow_profile = $this->shouldFollowProfile();
        $action->should_react = $this->shouldReact();
        $action->save();
        $action->orders()->attach($this->order);

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    protected function shouldFollowCompany(): bool
    {
        return false;
    }

    protected function shouldFollowProfile(): bool
    {
        return false;
    }

    protected function shouldReact(): bool
    {
        return false;
    }
}
