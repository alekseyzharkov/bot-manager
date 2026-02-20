<?php

namespace App\Console\Commands;

use App\Jobs\GenerateChannelFollowersCheckActionsJob;
use Illuminate\Console\Command;

class GenerateChannelFollowersCheckActionsCommand extends Command
{
    protected $signature = 'refills:followers-check-actions';

    protected $description = 'Generate channel followers check actions for completed refillable orders';

    public function handle(): void
    {
        GenerateChannelFollowersCheckActionsJob::dispatch();
    }
}
