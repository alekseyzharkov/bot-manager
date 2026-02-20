<?php

namespace App\Networks\Google\Commands;

use App\Enums\AccountStatus;
use App\Enums\WorkerJobStatus;
use App\Networks\Google\Managers\Actions\GoogleAccountWarmupManager;
use App\Networks\Google\Models\GoogleAccount;
use Illuminate\Console\Command;

class CreateGoogleAccountWarmupWorkerJobsCommand extends Command
{
    private const MAX_ACCOUNT_FOR_WARMUP = 200;

    protected $signature = 'worker-jobs:create-google-account-warmups
                            {quantity : Quantity of accounts}';

    protected $description = 'Create active Google accounts warm-up worker-jobs';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        GoogleAccount::query()
            ->whereIn('status', [
                AccountStatus::active,
                AccountStatus::registered,
            ])
            ->whereDoesntHave('youtubeOrganicWarmUpActions.workerJob', function ($query) {
                $query->whereIn('status', WorkerJobStatus::open());
            })
            ->whereDoesntHave('warmUpActions.workerJob', function ($query) {
                $query->whereIn('status', WorkerJobStatus::open());
            })
            ->orderBy('warmup_count')
            ->take($quantity)
            ->get()
            ->each(function (GoogleAccount $googleAccount) {
                app(GoogleAccountWarmupManager::class)->createWarmupAction($googleAccount);
            });
    }
}
