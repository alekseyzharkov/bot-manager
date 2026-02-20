<?php

namespace App\Networks\Telegram\Managers\WorkerJobs;

use App\Enums\OrderStatus;
use App\Enums\WorkerJobStatus;
use App\Managers\OrderManager;
use App\Managers\WorkerJobsManager;
use App\Models\Order;
use App\Networks\Telegram\Enums\TelegramAccountBoostStatus;
use App\Networks\Telegram\Models\TelegramAccount;
use App\Reporters\WorkerJobsReporter;
use Illuminate\Support\Facades\DB;
use Throwable;

class TelegramWorkerJobsManager
{
    public function unpauseWorkerJobsForBoostsOrder(Order $order): void
    {
        try {
            DB::beginTransaction();

            $orderRemainingQuantity = $order->quantity - $order->current_quantity;
            $orderWorkerJobs = $order
                ->actions()
                ->with('workerJob')
                ->whereHas('telegramAccountBoost', function ($query) {
                    $query->where('status', TelegramAccountBoostStatus::booked);
                });

            if ($orderWorkerJobs->count() >= $orderRemainingQuantity) {
                app(OrderManager::class)
                    ->setOrder($order)
                    ->setStatus(OrderStatus::inProcess);

                app(WorkerJobsManager::class)->unPauseMany(
                    $orderWorkerJobs->get()->pluck('workerJob.id')->toArray()
                );
            }

            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();

            throw $exception;
        }
    }

    public function unpauseWorkerJobsForAccount(TelegramAccount $account): void
    {
        $telegramAccountWorkerJobIds = app(WorkerJobsReporter::class)
            ->actionAccount($account)
            ->statuses([
                WorkerJobStatus::paused,
            ])
            ->builder()
            ->pluck('id')
            ->all();

        app(WorkerJobsManager::class)->unPauseMany($telegramAccountWorkerJobIds);
    }
}
