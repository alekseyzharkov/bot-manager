<?php

namespace App\Networks\Tripadvisor\Commands;

use App\Enums\OrderStatus;
use App\Networks\Tripadvisor\Managers\Actions\TripadvisorReviewCheckManager;
use App\Reporters\OrdersReporter;
use Illuminate\Console\Command;

class TripadvisorStartRefillChecksCommand extends Command
{
    private const CHECK_INTERVAL_DAYS = 30;
    private const CHECK_ORDERS_AFTER_DAYS = 1;

    protected $signature = 'tripadvisor:start-refill-checks';

    protected $description = 'Start Tripadvisor refills checking';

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
            ->get();

        foreach ($orders as $order) {
            app(TripadvisorReviewCheckManager::class)->generateCheckWorkerJobs($order);
        }
    }
}
