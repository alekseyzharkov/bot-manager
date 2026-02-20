<?php

namespace App\Jobs;

use App\Enums\WorkerJobStatus;
use App\Managers\WorkerJobManager;
use App\Models\WorkerJob;

class DeleteCanceledWorkerJobsJob extends Job
{
    public $queue = 'jobs';

    public function __construct(private readonly array $workerJobIds)
    {
    }

    public function handle(): void
    {
        $query = WorkerJob::query()
            ->whereIn('id', $this->workerJobIds)
            ->where('status', WorkerJobStatus::canceled)
            ->orderBy('id');

        foreach ($query->cursor() as $workerJob) {
            app(WorkerJobManager::class)->setWorkerJob($workerJob)->deleteWithDependencies();
        }
    }
}
