<?php

namespace App\Jobs;

use App\Enums\WorkerJobStatus;
use App\Managers\WorkerJobManager;
use App\Models\WorkerJob;

class CompleteShadowJob extends Job
{
    public function __construct(private readonly WorkerJob $workerJob)
    {
    }

    public function handle(): void
    {
        $this->workerJob->refresh();

        if ($this->workerJob->status == WorkerJobStatus::shadowProcess) {
            app(WorkerJobManager::class)->setWorkerJob($this->workerJob)->complete();
        }
    }
}
