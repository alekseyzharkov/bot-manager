<?php

namespace App\Managers;

use App\Enums\WorkerJobStatus;
use App\Models\Order;

class OrdersAdminManager
{
    public function uncompletedWorkerJobs(int $orderId, int $limit, ?bool $withErrors = null)
    {
        $oderActions = Order::query()->find($orderId)->actions();

        $jobs = $oderActions
            ->whereHas('workerJob', function ($query) use ($withErrors) {
                $query
                    ->whereIn('status', WorkerJobStatus::open())
                    ->when($withErrors, function ($query) {
                        $query->whereHas('errors');
                    });
            })
            ->take($limit)
            ->when($withErrors, function ($query) {
                $query->with('workerJob.errors');
            })
            ->get()
            ->pluck('workerJob');

        return $jobs;
    }

    public function completedWorkerJobs(int $orderId, int $limit)
    {
        $jobs = Order::query()
            ->find($orderId)
            ->actions()
            ->whereHas('workerJob', function ($query) {
                $query->whereIn('status', [WorkerJobStatus::completed]);
            })
            ->take($limit)
            ->inRandomOrder()
            ->get()
            ->pluck('workerJob');

        return $jobs;
    }
}
