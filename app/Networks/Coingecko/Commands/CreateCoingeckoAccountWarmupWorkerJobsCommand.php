<?php

namespace App\Networks\Coingecko\Commands;

use App\Enums\AccountStatus;
use App\Enums\WorkerJobStatus;
use App\Networks\Coingecko\Managers\Actions\CoingeckoAccountWarmupActionManager;
use App\Networks\Coingecko\Models\CoingeckoAccount;
use App\Networks\Coingecko\Models\CoingeckoAccountWarmupAction;
use Illuminate\Console\Command;

class CreateCoingeckoAccountWarmupWorkerJobsCommand extends Command
{
    protected $signature = 'worker-jobs:create-coingecko-account-warmups
                            {quantity : Quantity of accounts}';

    protected $description = 'Create active Coingecko accounts warm-up worker-jobs';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        CoingeckoAccount::query()
            ->whereIn('status', [
                AccountStatus::registered,
            ])
            ->whereDoesntHave('actions', function ($query) {
                $query->whereHas('workerJob', function ($query) {
                    $query->whereIn('status', WorkerJobStatus::open());
                });
            })
            ->orderBy('warmup_count')
            ->take($quantity)
            ->get()
            ->each(function (CoingeckoAccount $coingeckoAccount) {
                app(CoingeckoAccountWarmupActionManager::class)
                    ->createAccountAction($coingeckoAccount, new CoingeckoAccountWarmupAction());
            });
    }
}
