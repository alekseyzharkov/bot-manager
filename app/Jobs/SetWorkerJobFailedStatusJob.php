<?php

namespace App\Jobs;

use App\Managers\WorkerJobManager;
use App\Models\WorkerJob;

class SetWorkerJobFailedStatusJob extends Job
{
    public function __construct(private readonly WorkerJob $workerJob)
    {
    }

    public function handle(): void
    {
        app(WorkerJobManager::class)->setWorkerJob($this->workerJob)->setFailed();
    }
}
