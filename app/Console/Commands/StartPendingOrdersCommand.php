<?php

namespace App\Console\Commands;

use App\Jobs\StartPendingOrdersJob;
use Illuminate\Console\Command;

class StartPendingOrdersCommand extends Command
{
    protected $signature = 'orders:start-pending';

    protected $description = 'Start pending orders';

    public function handle(): void
    {
        StartPendingOrdersJob::dispatch();
    }
}
