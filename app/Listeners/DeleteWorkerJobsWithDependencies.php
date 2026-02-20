<?php

namespace App\Listeners;

use App\Events\WorkerJobsCanceled;
use App\Jobs\DeleteCanceledWorkerJobsJob;
use Illuminate\Contracts\Queue\ShouldQueue;

class DeleteWorkerJobsWithDependencies implements ShouldQueue
{
    public $queue = 'default';

    public function handle(WorkerJobsCanceled $event): void
    {
        DeleteCanceledWorkerJobsJob::dispatch($event->workerJobIds);
    }
}
