<?php

namespace App\Networks\Twitter\Commands;

use App\Enums\AccountStatus;
use App\Enums\WorkerJobStatus;
use App\Networks\Twitter\Managers\Actions\TwitterAccountWarmupActionManager;
use App\Networks\Twitter\Models\TwitterAccount;
use Illuminate\Console\Command;

class CreateTwitterAccountWarmupWorkerJobsCommand extends Command
{
    protected $signature = 'worker-jobs:create-twitter-account-warmups
                                    {quantity : Quantity of accounts}';

    protected $description = 'Create active Twitter accounts warm-up worker-jobs';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        TwitterAccount::query()
            ->whereIn('status', [
                AccountStatus::active,
            ])
            ->whereDoesntHave('actions', function ($query) {
                $query->whereHas('workerJob', function ($query) {
                    $query->whereIn('status', WorkerJobStatus::open());
                });
            })
            ->orderBy('warmup_count')
            ->take($quantity)
            ->get()
            ->each(function (TwitterAccount $twitterAccount) {
                app(TwitterAccountWarmupActionManager::class)->createWarmupAction($twitterAccount);
            });
    }
}
