<?php

namespace App\Events;

use Illuminate\Queue\SerializesModels;

class WorkerJobsCanceled
{
    use SerializesModels;

    public function __construct(public array $workerJobIds)
    {
    }
}
