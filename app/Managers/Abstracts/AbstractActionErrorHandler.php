<?php

namespace App\Managers\Abstracts;

use App\Managers\Contracts\ActionErrorContract;
use App\Models\BrowserProfile;
use App\Models\WorkerJob;
use App\Models\WorkerJobError;
use App\Reporters\WorkerJobErrorsReporter;

abstract class AbstractActionErrorHandler implements ActionErrorContract
{
    protected WorkerJob $workerJob;

    abstract public function handleError(): void;

    public function __construct(protected WorkerJobError $error)
    {
        $this->workerJob = $error->workerJob;
    }

    protected function countWorkerJobErrors(string $error): int
    {
        return $this->workerJob
            ->errors()
            ->where('error_message', $error)
            ->count();
    }

    protected function countBrowserProfileErrors(string $errorMessage, BrowserProfile $browserProfile): int
    {
        return app(WorkerJobErrorsReporter::class)
            ->errorMessage($errorMessage)
            ->browserProfileIds([$browserProfile->id])
            ->builder()
            ->count();
    }

    protected function countOrderErrorsQuantity(string $errorMessage, ?int $minutes = null): int
    {
        $order = $this->workerJob->action->orders->first();

        $startDate = $minutes ? now()->subMinutes($minutes) : null;

        return app(WorkerJobErrorsReporter::class)
            ->actions($order->actions())
            ->errorMessage($errorMessage)
            ->laterThen($startDate)
            ->builder()
            ->count();
    }
}
