<?php

namespace App\Managers\Abstracts;

use App\Enums\ProxyCategory;
use App\Enums\WorkerJobStatus;
use App\Managers\OrderManager;
use App\Managers\OrderRefillsManager;
use App\Managers\WorkerJobsManager;
use App\Models\AbstractAction;
use App\Models\AndroidAccount;
use App\Models\BrowserProfile;
use App\Models\Order;
use Carbon\Carbon;

abstract class AbstractWorkerJobManager
{
    protected const PROXY_CATEGORY = ProxyCategory::mobileRussian;
    protected const DEFAULT_WORKER_JOB_STATUS = WorkerJobStatus::new;

    abstract protected function workerJobPlannedAt(?int $counter = null): Carbon;

    abstract protected function workerJobPriority(AbstractAction $action): int;

    public static function workerJobProxyCategory(): ProxyCategory
    {
        return static::PROXY_CATEGORY;
    }

    protected function workerJobCreate(
        AbstractAction $action,
        ?BrowserProfile $browserProfile = null,
        ?AndroidAccount $androidAccount = null,
        ?int $counter = null
    ): void {
        app(WorkerJobsManager::class)->create(
            action: $action,
            plannedAt: $this->workerJobPlannedAt($counter),
            priority: $this->workerJobPriority($action),
            proxyCategory: static::workerJobProxyCategory(),
            status: $this->workerJobStatus(),
            browserProfile: $browserProfile,
            androidAccount: $androidAccount,
        );
    }

    protected function workerJobStatus(): WorkerJobStatus
    {
        return static::DEFAULT_WORKER_JOB_STATUS;
    }

    protected function createRefill(Order $order): void
    {
        $orderRefill = $order->refills()->inProgress()->first();
        if (!$orderRefill) {
            app(OrderManager::class)->setOrder($order)->refill(1);
        } else {
            app(OrderRefillsManager::class)->incrementQuantity($orderRefill);
        }
    }
}
