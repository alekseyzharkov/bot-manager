<?php

namespace App\Networks\Trustpilot\Commands;

use App\Networks\Trustpilot\Managers\Checks\TrustpilotRefillChecksManager;
use Illuminate\Console\Command;

class TrustpilorStartRefillChecksCommand extends Command
{
    protected $signature = 'trustpilot:start-refill-checks';

    protected $description = 'Start Trustpilot refills checking';

    public function handle(): void
    {
        app(TrustpilotRefillChecksManager::class)->dispatchCheckJobs();
    }
}
