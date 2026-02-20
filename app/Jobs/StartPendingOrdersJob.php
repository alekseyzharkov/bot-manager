<?php

namespace App\Jobs;

use App\Enums\OrderStatus;
use App\Enums\WorkerJobStatus;
use App\Models\Order;
use App\Models\Setting;
use App\Models\WorkerJob;

class StartPendingOrdersJob extends Job
{
    public function __construct()
    {
    }

    public function handle(): void
    {
        $openJobsQuantity = WorkerJob::whereIn('status', [
            WorkerJobStatus::new,
            WorkerJobStatus::inProcess,
            WorkerJobStatus::shadowProcess,
        ])
            ->where('planned_at', '<', now())
            ->count();
        $inProcessOrdersCount = Order::where('status', OrderStatus::inProcess)->count();
        if (
            $openJobsQuantity < Setting::get('MAX_OPEN_JOBS_QUANTITY')
            && $inProcessOrdersCount < Setting::get('MAX_OPEN_ORDERS_QUANTITY')
        ) {
            $order = Order::where('status', OrderStatus::pending)
                ->orderBy('id')
                ->first();
            if ($order) {
                $order->status = OrderStatus::inProcess;
                $order->save();
            }
        }
    }
}
