<?php

namespace App\Managers;

use App\Models\Proxy;
use App\Models\Thread;
use App\Models\WorkerJob;

class ThreadsManager
{
    public function removeThread(WorkerJob $workerJob): void
    {
        $workerJob->thread()->delete();
    }

    public function removeThreadsForWorkerJobs(array $workerJobIds): void
    {
        Thread::whereIn('worker_job_id', $workerJobIds)->delete();
    }

    public function createNewThread(WorkerJob $workerJob, Proxy $proxy): void
    {
        $workerJob->thread()->create([
            'proxy_id' => $proxy->id,
            'browser_profile_id' => $workerJob->browser_profile_id,
            'android_account_id' => $workerJob->android_account_id,
        ]);
    }
}
