<?php

namespace App\Managers;

use App\Managers\Actions\ActionTypeManager;
use App\Models\WorkerJob;
use App\Models\WorkerJobError;

class WorkerJobErrorsManager
{
    public function newError(
        WorkerJob $workerJob,
        string $errorMessage,
        ?int $basExecutionTimeSeconds = null,
        ?array $errorOptions = null,
    ): void {
        $newError = new WorkerJobError();
        $newError->error_message = $errorMessage;
        $newError->bas_execution_time_seconds = $basExecutionTimeSeconds;
        $newError->worker_job_started_at = $workerJob->started_at;
        $newError->created_at = now();
        $newError->proxy_id = $workerJob->thread?->proxy_id;
        $newError->workerJob()->associate($workerJob);
        $newError->save();

        app(ActionTypeManager::class)
            ->setActionType($workerJob->action_type)
            ->handleError($newError, $errorOptions);
    }

    public function removeErrors(array $workerJobIds): void
    {
        WorkerJobError::query()
            ->whereIn('worker_job_id', $workerJobIds)
            ->delete();
    }
}
