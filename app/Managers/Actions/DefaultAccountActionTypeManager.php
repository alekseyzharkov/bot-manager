<?php

namespace App\Managers\Actions;

use App\Enums\ProxyCategory;
use App\Managers\Abstracts\AbstractActionTypeManager;
use App\Models\AbstractAccount;
use App\Models\AbstractAction;
use App\Models\WorkerJob;
use Carbon\Carbon;

class DefaultAccountActionTypeManager extends AbstractActionTypeManager
{
    protected const PROXY_CATEGORY = ProxyCategory::mobileRussian;
    protected const ACTION_DAYTIME_LIMIT_HOURS = 8;

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
    }

    public function generate(int $quantity): void
    {
        for ($i = 0; $i < $quantity; $i++) {
            $this->create();
        }
    }

    public function createAccountAction(
        AbstractAccount $account,
        AbstractAction $action,
        ?int $counter = null
    ): void {
        $action->account()->associate($account);
        $action->save();

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile, counter: $counter);
    }

    protected function workerJobPlannedAt(?int $counter = null): Carbon
    {
        return now()->addSeconds(random_int(0, static::ACTION_DAYTIME_LIMIT_HOURS * 3600));
    }
}
