<?php

namespace App\Networks\Telegram\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Managers\ServiceManager;
use App\Models\Order;
use App\Models\WorkerJob;
use App\Networks\Telegram\Managers\ActionErrors\TelegramFirstCommentActionErrorHandler;

class TelegramFirstCommentActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 5;
    protected const ERROR_HANDLE_MANAGER = TelegramFirstCommentActionErrorHandler::class;

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        $action = $workerJob->action;
        $order = $action->orders()->first();

        app(ServiceManager::class)
            ->setService($order->service)
            ->serviceTypeManager()
            ->setOrder($order)
            ->completeAction($action, $options);

        if ($this->cantCompleteWorkerJob($order)) {
            return;
        }
        $this->workerJobComplete($workerJob, $options);
    }

    private function cantCompleteWorkerJob(Order $order): bool
    {
        $order->refresh();

        return $order->quantity > $order->current_quantity;
    }
}
