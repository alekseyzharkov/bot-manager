<?php

namespace App\Console\Commands;

use App\Managers\WorkerJobsManager;
use Illuminate\Console\Command;

class PurgeStuckWorkerJobsCommand extends Command
{
    protected $signature = 'worker-jobs:purge';

    protected $description = 'Purge stuck worker jobs';

    public function handle(): void
    {
        app(WorkerJobsManager::class)->purge();
    }
}
