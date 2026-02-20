<?php

namespace App\Managers\Abstracts;

use App\Enums\OrderStatus;
use App\Enums\ProxyCategory;
use App\Enums\WorkerJobStatus;
use App\Managers\Contracts\ServiceTypeContract;
use App\Models\AbstractAction;
use App\Models\Order;
use App\Models\Promotable;
use App\Models\Service;
use Carbon\Carbon;

abstract class AbstractServiceTypeManager extends AbstractWorkerJobManager implements ServiceTypeContract
{
    protected const PROXY_CATEGORY = ProxyCategory::mobileRussian;
    protected const DEFAULT_WORKER_JOB_STATUS = WorkerJobStatus::new;

    public function promotableOrderQuantity(Service $service, Promotable $promotable): int
    {
        $counter = 0;
        Order::query()
            ->where('service_id', $service->id)
            ->whereMorphedTo('promotable', $promotable)
            ->select([
                'quantity',
                'current_quantity',
                'status',
            ])
            ->get()
            ->map(function ($item) use (&$counter) {
                if (in_array($item['status'], [OrderStatus::canceled, OrderStatus::partial])) {
                    $counter += $item['current_quantity'];
                } else {
                    $counter += $item['quantity'];
                }
            });

        return $counter;
    }

    protected function workerJobPlannedAt(?int $counter = null): Carbon
    {
        return $this->randomizeTimeInsideInterval(
            $this->order->created_at,
            $this->orderExecutionDeadline()
        );
    }

    protected function workerJobPriority(AbstractAction $action): int
    {
        return $this->order->service->type->priority();
    }
}
