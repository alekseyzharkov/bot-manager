<?php

namespace App\Managers\Actions;

use App\Enums\OrderCancelReason;
use App\Enums\OrderStatus;
use App\Managers\OrderManager;
use App\Managers\WorkerJobManager;
use App\Models\AbstractAction;
use App\Models\Promotable;
use App\Models\WorkerJob;
use App\Reporters\OrdersReporter;
use Illuminate\Database\Eloquent\Collection;

class ChannelStreamCheckManager extends ChannelCheckActionTypeManager
{
    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        $workerJobManager = app(WorkerJobManager::class)->setWorkerJob($workerJob);
        $streamIsOnlineCheckResult = (bool)data_get($options, 'stream_online');

        if ($streamIsOnlineCheckResult === false) {
            $workerJobManager->refresh(
                $workerJob->planned_at->diffInMinutes(now()) + static::ACTION_DELAY_MINUTES
            );

            return;
        }

        $orders = $this->pausedStreamOrdersWithPromotable($workerJob->action->promotable);
        foreach ($orders as $order) {
            app(OrderManager::class)->setOrder($order)->unPause();
        }
        $workerJobManager->complete(data_get($options, 'job_execution_time_seconds'));
    }

    public function cancel(AbstractAction $action)
    {
        $orders = $this->promotableOrders($action->promotable);
        foreach ($orders as $order) {
            app(OrderManager::class)->setOrder($order)->cancel(OrderCancelReason::badPromotable);
        }

        $this->cancelWorkerJobs([$action->workerJob->id]);
    }

    protected function promotableOrders(Promotable $channel): Collection
    {
        return app(OrdersReporter::class)
            ->statuses([
                OrderStatus::onHold,
            ])
            ->withPromotable($channel)
            ->builder()
            ->get();
    }
}
