<?php

namespace App\Managers;

use App\Enums\OrderStatus;
use App\Enums\ServiceType;
use App\Jobs\GenerateOrderActionsJob;
use App\Reporters\OrdersReporter;

class OrdersManager
{
    public function generateActionsForProcessingOrders(): void
    {
        app(OrdersReporter::class)
            ->statuses([
                OrderStatus::inProcess,
                OrderStatus::inRefill,
            ])
            ->builder()
            ->orderBy('id')
            ->chunk(5, function ($orders) {
                foreach ($orders as $order) {
                    GenerateOrderActionsJob::dispatch($order);
                }
            });
    }

    public function completeOldCommentOrders(int $daysLimit): void
    {
        app(OrdersReporter::class)
            ->serviceTypes([
                ServiceType::kickComments,
                ServiceType::kickNegativeComments,
                ServiceType::kickPositiveComments,
                ServiceType::twitchComments,
                ServiceType::twitchPositiveComments,
            ])
            ->statuses([
                OrderStatus::onHold,
            ])
            ->builder()
            ->where('updated_at', '<', now()->subDays($daysLimit))
            ->each(function ($order) {
                app(OrderManager::class)
                    ->setOrder($order)
                    ->finishWithQuantity($order->quantity, OrderStatus::completed);
            });
    }
}
