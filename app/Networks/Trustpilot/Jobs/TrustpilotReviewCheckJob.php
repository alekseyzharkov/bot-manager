<?php

namespace App\Networks\Trustpilot\Jobs;

use App\Jobs\Job;
use App\Networks\Trustpilot\Managers\Checks\TrustpilotRefillChecksManager;
use App\Networks\Trustpilot\Models\TrustpilotActionResult;

class TrustpilotReviewCheckJob extends Job
{
    public function __construct(private readonly TrustpilotActionResult $actionResult)
    {
    }

    public function handle(): void
    {
        app(TrustpilotRefillChecksManager::class)->check($this->actionResult);
    }
}
