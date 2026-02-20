<?php

namespace App\Jobs;

use App\Enums\OrderStatus;
use App\Reporters\OrdersReporter;
use Illuminate\Database\Eloquent\Builder;

class GenerateChannelFollowersCheckActionsJob extends Job
{
    private const CHECK_INTERVAL_DAYS = 30;
    private const CHECK_ORDERS_AFTER_DAYS = 1;

    public function __construct()
    {
    }

    public function handle(): void
    {
        $orders = app(OrdersReporter::class)
            ->statuses([
                OrderStatus::completed,
            ])
            ->completedAfter(
                now()->subDays(self::CHECK_INTERVAL_DAYS)
            )
            ->completedBefore(
                now()->subDays(self::CHECK_ORDERS_AFTER_DAYS)
            )
            ->builder()
            ->whereHas('service', function (Builder $query) {
                $query->where('is_refillable', true);
            })
            ->get();

        foreach ($orders as $order) {
            app($order->service->type->followersCheckClass())->createCheck($order->promotable);
        }
    }
}
