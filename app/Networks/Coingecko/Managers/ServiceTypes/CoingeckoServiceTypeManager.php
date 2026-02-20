<?php

namespace App\Networks\Coingecko\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Networks\Coingecko\Models\CoingeckoAccount;
use App\Networks\Coingecko\Models\CoingeckoAction;

class CoingeckoServiceTypeManager extends DefaultServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 30;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::registered,
    ];

    protected const ACCOUNT_CLASS = CoingeckoAccount::class;

    public function createAction(AbstractAccount $account): void
    {
        $action = new CoingeckoAction();
        $action->account()->associate($account);
        $action->promotable()->associate($this->order->promotable);
        $action->should_add_to_watchlist = $this->shouldAddToWatchlist();
        $action->save();
        $action->orders()->attach($this->order);

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    protected function shouldAddToWatchlist(): bool
    {
        return false;
    }
}
