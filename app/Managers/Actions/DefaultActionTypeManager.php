<?php

namespace App\Managers\Actions;

use App\Managers\Abstracts\AbstractActionTypeManager;
use App\Managers\ServiceManager;
use App\Models\WorkerJob;

class DefaultActionTypeManager extends AbstractActionTypeManager
{
    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        $action = $workerJob->action;
        $order = $action->orders()->first();

        app(ServiceManager::class)
            ->setService($order->service)
            ->serviceTypeManager()
            ->setOrder($order)
            ->completeAction($action, $options);

        $this->workerJobComplete($workerJob, $options);
    }
}
