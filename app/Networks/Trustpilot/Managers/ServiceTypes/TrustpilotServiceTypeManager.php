<?php

namespace App\Networks\Trustpilot\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Enums\ProxyCategory;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Models\ScoredReview;
use App\Networks\Trustpilot\Managers\Actions\TrustpilotActionManager;
use App\Networks\Trustpilot\Models\TrustpilotAccount;

class TrustpilotServiceTypeManager extends DefaultServiceTypeManager
{
    protected const PROXY_CATEGORY = ProxyCategory::mobileForeign;
    protected const EXECUTION_SECONDS_PER_JOB = 21600;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::registered,
    ];

    protected const ACCOUNT_CLASS = TrustpilotAccount::class;

    public function createAction(AbstractAccount $account): void
    {
        $order = $this->order;
        $action = app(TrustpilotActionManager::class)->create(
            trustpilotAccount: $account,
            order: $order,
            review: $this->comment()
        );

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    protected function comment(): ?ScoredReview
    {
        return null;
    }
}
