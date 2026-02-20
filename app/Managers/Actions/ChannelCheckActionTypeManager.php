<?php

namespace App\Managers\Actions;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Enums\WorkerJobStatus;
use App\Managers\OrderManager;
use App\Models\AbstractAccount;
use App\Models\AbstractAction;
use App\Models\Order;
use App\Models\Promotable;
use App\Models\WorkerJob;
use App\Reporters\OrdersReporter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ChannelCheckActionTypeManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 40;
    protected const CHANNEL_CHECK_FOLLOWERS_INTERVAL_DAYS = 30;

    public function createCheck(Promotable $channel): void
    {
        if ($this->actionDoesNotExist($channel)) {
            $this->createAction($channel);
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        $orders = $this->completedWithinInterval(
            $workerJob->action->promotable,
            now(),
            (int)data_get($options, 'channel_counter')
        );

        foreach ($orders as $order) {
            $orderManager = app(OrderManager::class)->setOrder($order);
            if ($this->isRefillable($order)) {
                $orderManager->refill($order->refill_quantity);
            } else {
                $orderManager->nonrefillable();
            }
        }

        $this->workerJobComplete($workerJob, $options);
    }

    public function cancel(AbstractAction $action)
    {
        $orders = $this->completedWithinInterval(
            $action->promotable,
            $action->workerJob->created_at,
            0
        );
        foreach ($orders as $order) {
            app(OrderManager::class)->setOrder($order)->nonrefillable();
        }

        $this->cancelWorkerJobs([$action->workerJob->id]);
    }

    public function changeAccount(AbstractAction $action)
    {
        $newAccount = $this->randomActiveAccount();
        $action->account()->associate($newAccount);
        $action->save();

        $browserProfile = $newAccount->browserProfile;
        $action->workerJob()->update([
            'browser_profile_id' => $browserProfile->id,
        ]);
    }

    protected function actionDoesNotExist(Promotable $channel): bool
    {
        return app(static::ACTION_CLASS)
            ->query()
            ->whereMorphedTo('promotable', $channel)
            ->whereHas('workerJob', function (Builder $query) {
                $query->whereIn('status', WorkerJobStatus::open());
            })
            ->doesntExist();
    }

    protected function completedWithinInterval(
        Promotable $channel,
        Carbon $startDate,
        int $actualCounter
    ): Collection {
        return app(OrdersReporter::class)
            ->statuses([
                OrderStatus::completed,
            ])
            ->withPromotable($channel)
            ->serviceTypes(static::REFILLABLE_SERVICE_TYPES)
            ->completedAfter($startDate->subDays(static::CHANNEL_CHECK_FOLLOWERS_INTERVAL_DAYS))
            ->builder()
            ->select([
                '*',
                DB::raw('(start_count + quantity - ' . $actualCounter . ') as refill_quantity'),
            ])
            ->whereRaw($actualCounter . ' < (start_count + quantity)')
            ->get();
    }

    protected function createAction(Promotable $channel): void
    {
        $account = $this->randomActiveAccount();
        $action = app(static::ACTION_CLASS);
        $action->account()->associate($account);
        $action->promotable()->associate($channel);
        $action->save();

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    protected function isRefillable(Order $order): bool
    {
        return $order->quantity > $order->refill_quantity;
    }

    protected function workerJobPlannedAt(?int $counter = null): Carbon
    {
        return now();
    }

    private function randomActiveAccount(): AbstractAccount
    {
        return app(static::ACCOUNT_CLASS)
            ->query()
            ->whereIn('status', [
                AccountStatus::registered,
                AccountStatus::active,
            ])
            ->inRandomOrder()
            ->first();
    }
}
