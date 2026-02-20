<?php

namespace App\Managers\Contracts;

use App\Models\AbstractAction;
use App\Models\WorkerJob;
use App\Models\WorkerJobError;
use Carbon\Carbon;
use Illuminate\Support\Collection;

interface ActionTypeContract
{
    public function allow(int $newJobsCount, int $inProcessJobsCount, Carbon $lastUpdatedAt): bool;

    public function cancelWorkerJobs(array $workerJobIds): void;

    public function complete(WorkerJob $workerJob, ?array $options = null): void;

    public function handleError(WorkerJobError $error, ?array $options = null): void;

    public function accountPromotableWorkerJobsIds(AbstractAction $action, int $promotableId): ?Collection;
}
