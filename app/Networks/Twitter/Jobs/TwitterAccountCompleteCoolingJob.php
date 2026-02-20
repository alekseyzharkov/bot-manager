<?php

namespace App\Networks\Twitter\Jobs;

use App\Jobs\Job;
use App\Networks\Twitter\Managers\Persons\TwitterAccountManager;
use App\Networks\Twitter\Models\TwitterAccount;

class TwitterAccountCompleteCoolingJob extends Job
{
    public $queue = 'default';

    public function __construct(private readonly TwitterAccount $twitterAccount)
    {
    }

    public function handle(): void
    {
        app(TwitterAccountManager::class)->coolingComplete($this->twitterAccount);
    }
}
