<?php

namespace App\Networks\Twitter\Managers\ServiceTypes;

use App\Models\WorkerJob;

class TwitterSpaceListen extends TwitterServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 10;

    public function __construct(private readonly int $shouldListenMinutes)
    {
    }

    public function check(WorkerJob $workerJob): bool
    {
        return $this->keepWorkingCheck($workerJob);
    }

    protected function shouldListenMinutes(): ?int
    {
        return $this->shouldListenMinutes;
    }
}
