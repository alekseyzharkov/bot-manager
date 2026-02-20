<?php

namespace App\Console\Commands;

use App\Jobs\GenerateActionsForProcessingOrdersJob;
use Illuminate\Console\Command;

class GenerateActionsForProcessingOrdersCommand extends Command
{
    protected $signature = 'orders:generate-actions';

    protected $description = 'Generate actions for processing orders';

    public function handle(): void
    {
        GenerateActionsForProcessingOrdersJob::dispatch();
    }
}
